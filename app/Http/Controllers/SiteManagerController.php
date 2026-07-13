<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\MaterialUsage;
use App\Models\Progress;
use App\Models\ProgressUpdatePhoto;
use App\Models\Project;
use App\Models\SiteUpdate;
use App\Models\User;
use App\Models\ProjectEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiteManagerController extends Controller
{
    protected function sharedData(): array
    {
        $user     = Auth::user();
        $projects = Project::visibleTo($user)->orderBy('project_name')->get();
        $engineers = User::where('role', '!=', User::ROLE_CLIENT)->orderBy('name')->get();

        return compact('projects', 'engineers');
    }

    public function daily()
    {
        $user = Auth::user();
        $siteUpdatesQuery = SiteUpdate::with(['project', 'engineerUser']);
        if ($user->role !== User::ROLE_ADMIN) {
            $siteUpdatesQuery->whereIn('project_id', Project::visibleTo($user)->pluck('id'));
        }
        return view('pages.site_updates.daily', array_merge($this->sharedData(), [
            'siteUpdates' => $siteUpdatesQuery->latest('update_date')->latest()->get(),
        ]));
    }

    public function storeDaily(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== User::ROLE_ADMIN && $user->role !== User::ROLE_EMPLOYEE) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'update_date' => 'required|date',
            'work_done' => 'required|string',
            'engineer_id' => $user->role === User::ROLE_ADMIN ? 'required|exists:users,id' : 'nullable|exists:users,id',
            'status' => 'required|in:Ongoing,Completed',
        ]);

        if (!$this->canAccessProjectId($validated['project_id'], $user)) {
            return back()->withErrors(['project_id' => 'You can only submit work updates for projects assigned to you.'])->withInput();
        }

        if ($user->role === User::ROLE_EMPLOYEE) {
            $validated['engineer_id'] = $user->id;
        }

        $engineer = User::findOrFail($validated['engineer_id']);
        $validated['engineer'] = $engineer->name;
        $validated['approval_status'] = 'Pending'; // explicitly default

        $siteUpdate = SiteUpdate::create($validated);
        event(new \App\Events\DailyWorkUpdateSubmitted($siteUpdate));

        return redirect()->route('site_updates.daily')->with('success', 'Update added successfully');
    }

    public function updateDaily(Request $request, SiteUpdate $siteUpdate)
    {
        $user = Auth::user();
        if ($user->role !== User::ROLE_ADMIN && $user->role !== User::ROLE_EMPLOYEE) {
            abort(403, 'Unauthorized.');
        }

        $this->authorizeProjectAccess($siteUpdate->project);

        if ($user->role === User::ROLE_EMPLOYEE) {
            if ($siteUpdate->engineer_id !== $user->id) {
                abort(403, 'You can only edit your own updates.');
            }
            if ($siteUpdate->approval_status !== 'Pending') {
                abort(403, 'You can only edit updates before they are approved or rejected.');
            }
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'update_date' => 'required|date',
            'work_done' => 'required|string',
            'engineer_id' => $user->role === User::ROLE_ADMIN ? 'required|exists:users,id' : 'nullable|exists:users,id',
            'status' => 'required|in:Ongoing,Completed',
        ]);

        if (!$this->canAccessProjectId($validated['project_id'], $user)) {
            return back()->withErrors(['project_id' => 'You can only submit work updates for projects assigned to you.'])->withInput();
        }

        if ($user->role === User::ROLE_EMPLOYEE) {
            $validated['engineer_id'] = $user->id;
        }

        $engineer = User::findOrFail($validated['engineer_id']);
        $validated['engineer'] = $engineer->name;

        $siteUpdate->update($validated);

        return redirect()->route('site_updates.daily')->with('success', 'Site update updated successfully');
    }

    public function destroyDaily(SiteUpdate $siteUpdate)
    {
        $user = Auth::user();
        if ($user->role !== User::ROLE_ADMIN) {
            abort(403, 'Only admins can delete daily updates.');
        }

        $this->authorizeProjectAccess($siteUpdate->project);
        $siteUpdate->delete();

        return redirect()->route('site_updates.daily')->with('success', 'Site update deleted successfully');
    }

    public function approveDaily(Request $request, SiteUpdate $siteUpdate)
    {
        $user = Auth::user();
        if ($user->role !== User::ROLE_ADMIN && ($user->role !== User::ROLE_SITE_MANAGER || $siteUpdate->project->site_manager_id !== $user->id)) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'remarks' => 'nullable|string',
        ]);

        $siteUpdate->update([
            'approval_status' => 'Approved',
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('site_updates.daily')->with('success', 'Daily update approved successfully');
    }

    public function rejectDaily(Request $request, SiteUpdate $siteUpdate)
    {
        $user = Auth::user();
        if ($user->role !== User::ROLE_ADMIN && ($user->role !== User::ROLE_SITE_MANAGER || $siteUpdate->project->site_manager_id !== $user->id)) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'remarks' => 'nullable|string',
        ]);

        $siteUpdate->update([
            'approval_status' => 'Rejected',
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('site_updates.daily')->with('success', 'Daily update rejected successfully');
    }

    public function material()
    {
        $user = Auth::user();
        $materialUsagesQuery = MaterialUsage::with(['project', 'engineer']);

        if ($user->role !== User::ROLE_ADMIN) {
            $materialUsagesQuery->whereIn('project_id', Project::visibleTo($user)->pluck('id'));
        }

        return view('pages.site_updates.material', array_merge($this->sharedData(), [
            'materialUsages' => $materialUsagesQuery->latest('usage_date')->latest()->get(),
        ]));
    }

    public function storeMaterial(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'material_name' => 'required|string|max:255',
            'quantity' => 'required|string|max:255',
            'usage_date' => 'required|date',
            'user_id' => 'required|exists:users,id',
        ]);

        if (!$this->canAccessProjectId($validated['project_id'], Auth::user())) {
            return back()->withErrors(['project_id' => 'You can only submit material usage for projects assigned to you.'])->withInput();
        }

        $user = User::findOrFail($validated['user_id']);
        $validated['used_by'] = $user->name;

        MaterialUsage::create($validated);

        return redirect()->route('site_updates.material')->with('success', 'Material usage added successfully');
    }

    public function updateMaterial(Request $request, MaterialUsage $materialUsage)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'material_name' => 'required|string|max:255',
            'quantity' => 'required|string|max:255',
            'usage_date' => 'required|date',
            'user_id' => 'required|exists:users,id',
        ]);

        $this->authorizeProjectAccess($materialUsage->project);
        if (!$this->canAccessProjectId($validated['project_id'], Auth::user())) {
            return back()->withErrors(['project_id' => 'You can only submit material usage for projects assigned to you.'])->withInput();
        }

        $user = User::findOrFail($validated['user_id']);
        $validated['used_by'] = $user->name;

        $materialUsage->update($validated);

        return redirect()->route('site_updates.material')->with('success', 'Material usage added successfully');
    }

    public function destroyMaterial(MaterialUsage $materialUsage)
    {
        $this->authorizeProjectAccess($materialUsage->project);
        $materialUsage->delete();

        return redirect()->route('site_updates.material')->with('success', 'Material usage added successfully');
    }

    public function issues()
    {
        $user = Auth::user();
        $issuesQuery = Issue::with(['project', 'engineerUser']);
        if ($user->role !== User::ROLE_ADMIN) {
            $issuesQuery->whereIn('project_id', Project::visibleTo($user)->pluck('id'));
        }
        return view('pages.site_updates.issues', array_merge($this->sharedData(), [
            'issues' => $issuesQuery->latest('issue_date')->latest()->get(),
        ]));
    }

    public function storeIssue(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'issue_title' => 'required|string|max:255',
            'issue_description' => 'required|string',
            'status' => 'required|in:Open,In Progress,Closed',
            'issue_date' => 'required|date',
            'engineer_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        if (!$this->canAccessProjectId($validated['project_id'], $user)) {
            return back()->withErrors(['project_id' => 'You can only report issues for projects assigned to you.'])->withInput();
        }

        $engineer = User::findOrFail($validated['engineer_id']);
        $validated['reported_by'] = $engineer->name;

        $issue = Issue::create($validated);
        event(new \App\Events\IssueReported($issue));

        return redirect()->route('site_updates.issues')->with('success', 'Issue reported successfully');
    }

    public function updateIssue(Request $request, Issue $issue)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'issue_title' => 'required|string|max:255',
            'issue_description' => 'required|string',
            'status' => 'required|in:Open,In Progress,Closed',
            'issue_date' => 'required|date',
            'engineer_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        $this->authorizeProjectAccess($issue->project);
        if (!$this->canAccessProjectId($validated['project_id'], $user)) {
            return back()->withErrors(['project_id' => 'You can only report issues for projects assigned to you.'])->withInput();
        }

        $engineer = User::findOrFail($validated['engineer_id']);
        $validated['reported_by'] = $engineer->name;

        $issue->update($validated);

        return redirect()->route('site_updates.issues')->with('success', 'Issue reported successfully');
    }

    public function destroyIssue(Issue $issue)
    {
        $this->authorizeProjectAccess($issue->project);
        $issue->delete();

        return redirect()->route('site_updates.issues')->with('success', 'Issue reported successfully');
    }

    public function progress()
    {
        $user            = Auth::user();
        $visibleProjectIds = Project::visibleTo($user)->pluck('id');
        $progressUpdates = Progress::with(['project', 'engineer', 'photos.uploader'])
            ->whereIn('project_id', $visibleProjectIds)
            ->latest('progress_date')->latest()->get();
        $projects        = Project::visibleTo($user)->orderBy('project_name')->get();
        $engineers       = User::where('role', '!=', User::ROLE_CLIENT)->orderBy('name')->get();
        $progressProjects = $projects;

        return view('pages.site_updates.progress', compact('progressUpdates', 'projects', 'engineers', 'progressProjects'));
    }

    public function storeProgress(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'engineer_id' => 'required|exists:users,id',
            'progress' => 'required|integer|min:0|max:100',
            'remarks' => 'nullable|string',
            'progress_date' => 'required|date',
            'photos' => 'nullable|array|max:8',
            'photos.*' => 'image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $photos = $request->file('photos', []);
        unset($validated['photos']);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorizeProjectAccess($project);
        $previousProgress = $project->progress;

        $progress = Progress::create($validated);
        $this->storeProgressPhotos($progress, $photos);

        $project->update([
            'progress' => $validated['progress'],
            'status' => $validated['progress'] >= 100 ? 'Completed' : 'In Progress',
        ]);

        event(new \App\Events\ProjectProgressChanged($project, $previousProgress, $validated['progress'], $validated['remarks'] ?? null));

        return redirect()->route('site_updates.progress')->with('success', 'Progress updated successfully');
    }

    public function updateProgress(Request $request, Progress $progress)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'engineer_id' => 'required|exists:users,id',
            'progress' => 'required|integer|min:0|max:100',
            'remarks' => 'nullable|string',
            'progress_date' => 'required|date',
            'photos' => 'nullable|array|max:8',
            'photos.*' => 'image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $photos = $request->file('photos', []);
        unset($validated['photos']);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorizeProjectAccess($progress->project);
        $this->authorizeProjectAccess($project);
        $previousProgress = $project->progress;

        $progress->update($validated);
        $this->storeProgressPhotos($progress, $photos);

        $project->update([
            'progress' => $validated['progress'],
            'status' => $validated['progress'] >= 100 ? 'Completed' : 'In Progress',
        ]);

        event(new \App\Events\ProjectProgressChanged($project, $previousProgress, $validated['progress'], $validated['remarks'] ?? null));

        return redirect()->route('site_updates.progress')->with('success', 'Progress updated successfully');
    }

    public function destroyProgress(Progress $progress)
    {
        $this->authorizeProjectAccess($progress->project);
        $progress->load('photos');

        foreach ($progress->photos as $photo) {
            Storage::disk('local')->delete($photo->file_path);
        }

        $progress->delete();

        return redirect()->route('site_updates.progress')->with('success', 'Progress updated successfully');
    }

    public function showProgressPhoto(ProgressUpdatePhoto $photo)
    {
        $photo->load('progress.project.client');
        $user = Auth::user();

        abort_unless($user, 403);

        if ($user->role === User::ROLE_CLIENT) {
            $client = \App\Models\Client::where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })->first();

            abort_unless(
                $client && $photo->progress && $photo->progress->project && $photo->progress->project->client_id === $client->id,
                403,
                'Unauthorized access to this progress photo.'
            );
        } else {
            abort_unless($user->hasAnyRole([
                User::ROLE_ADMIN,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_SITE_MANAGER,
                User::ROLE_EMPLOYEE,
            ]), 403);

            abort_unless(
                $photo->progress && $photo->progress->project && $this->canAccessProjectId($photo->progress->project->id, $user),
                403,
                'Unauthorized access to this progress photo.'
            );
        }

        abort_unless(Storage::disk('local')->exists($photo->file_path), 404);

        return response()->file(Storage::disk('local')->path($photo->file_path), [
            'Content-Type' => $photo->mime_type ?: 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    private function storeProgressPhotos(Progress $progress, array $photos): void
    {
        foreach ($photos as $photo) {
            if (!$photo) {
                continue;
            }

            $path = $photo->store('progress-photos/' . $progress->id, 'local');

            $progress->photos()->create([
                'uploaded_by' => Auth::id(),
                'file_path' => $path,
                'original_name' => $photo->getClientOriginalName(),
                'mime_type' => $photo->getMimeType(),
                'file_size' => $photo->getSize(),
            ]);
        }
    }

    private function canAccessProjectId(int $projectId, User $user): bool
    {
        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_ACCOUNTANT])) {
            return true;
        }

        return Project::visibleTo($user)->where('id', $projectId)->exists();
    }

    private function authorizeProjectAccess(Project $project): void
    {
        abort_unless($this->canAccessProjectId($project->id, Auth::user()), 403, 'You do not have access to this project.');
    }
}
