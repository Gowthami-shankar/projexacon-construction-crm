<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HandoverController extends Controller
{
    public function index()
    {
        $user              = Auth::user();
        $visibleProjectIds = Project::visibleTo($user)->pluck('id');
        $handovers         = Handover::with(['project.client', 'approvedBy'])
            ->whereIn('project_id', $visibleProjectIds)
            ->latest()
            ->get();
        $projects = Project::visibleTo($user)->get();
        return view('handover.index', compact('handovers', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'handover_date' => 'required|date',
            'checklist_status' => 'required|string',
            'certificate_issued' => 'required|boolean',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorizeProjectAccess($project);

        if (!$project->client_id) {
            return redirect()
                ->route('handover.index')
                ->withErrors(['project_id' => 'The selected project is not linked to a client.'])
                ->withInput();
        }

        $validated['client_id'] = $project->client_id;

        $handover = Handover::create($validated);
        event(new \App\Events\HandoverReady($handover));
        return redirect()->route('handover.index')->with('success', 'Handover record created.');
    }

    public function update(Request $request, Handover $handover)
    {
        $handover->loadMissing('project');
        $this->authorizeProjectAccess($handover->project);

        if ($handover->isApproved()) {
            return redirect()
                ->route('handover.index')
                ->withErrors(['handover' => 'This handover has been approved by the client and is locked for edits.']);
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'handover_date' => 'required|date',
            'checklist_status' => 'required|string',
            'certificate_issued' => 'required|boolean',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorizeProjectAccess($project);

        if (!$project->client_id) {
            return redirect()
                ->route('handover.index')
                ->withErrors(['project_id' => 'The selected project is not linked to a client.'])
                ->withInput();
        }

        $validated['client_id'] = $project->client_id;

        $handover->update($validated);
        event(new \App\Events\HandoverReady($handover));

        return redirect()->route('handover.index')->with('success', 'Handover record updated.');
    }

    public function destroy(Handover $handover)
    {
        $handover->loadMissing('project');
        $this->authorizeProjectAccess($handover->project);

        if ($handover->isApproved()) {
            return redirect()
                ->route('handover.index')
                ->withErrors(['handover' => 'This handover has been approved by the client and cannot be deleted.']);
        }

        $handover->delete();
        return redirect()->route('handover.index')->with('success', 'Handover record removed.');
    }

    public function signature(Handover $handover)
    {
        $user = Auth::user();

        abort_unless($user && $handover->signature_path, 404);

        if ($user->role === User::ROLE_CLIENT) {
            $client = \App\Models\Client::where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })->first();

            abort_unless($client && $handover->client_id === $client->id, 403);
        } else {
            abort_unless($user->hasAnyRole([
                User::ROLE_ADMIN,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_SITE_MANAGER,
            ]), 403);

            $handover->loadMissing('project');
            $this->authorizeProjectAccess($handover->project);
        }

        abort_unless(Storage::disk('local')->exists($handover->signature_path), 404);

        return response()->file(Storage::disk('local')->path($handover->signature_path), [
            'Content-Type' => 'image/' . pathinfo($handover->signature_path, PATHINFO_EXTENSION),
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    private function authorizeProjectAccess(Project $project): void
    {
        $user = Auth::user();

        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_ACCOUNTANT])) {
            return;
        }

        abort_unless(
            Project::visibleTo($user)->where('id', $project->id)->exists(),
            403,
            'You do not have access to this project.'
        );
    }
}
