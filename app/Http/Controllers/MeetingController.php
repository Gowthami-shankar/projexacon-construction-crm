<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $visibleProjectIds = Project::visibleTo($user)->pluck('id');
        $meetingsQuery = Meeting::with(['project', 'client']);

        if (!in_array($user->role, [User::ROLE_ADMIN, User::ROLE_ACCOUNTANT])) {
            $meetingsQuery->whereIn('project_id', $visibleProjectIds);
        }

        $meetings = $meetingsQuery->latest()->get();
        $projects = Project::visibleTo($user)->orderBy('project_name')->get();
        return view('pages.meetings', compact('meetings', 'projects'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (!in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PROJECT_MANAGER])) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'meeting_date' => 'required|date',
            'topic' => 'required|string|max:255',
            'minutes' => 'nullable|string',
            'status' => 'required|string',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorizeProjectAccess($project);
        $validated['client_id'] = $project->client_id;

        $meeting = Meeting::create($validated);
        event(new \App\Events\MeetingScheduled($meeting));
        return redirect()->route('meetings.index')->with('success', 'Meeting logged successfully.');
    }

    public function update(Request $request, Meeting $meeting)
    {
        $user = auth()->user();

        // 1. Employee / Client cannot update meetings
        if (in_array($user->role, [User::ROLE_EMPLOYEE, User::ROLE_CLIENT])) {
            abort(403, 'Unauthorized.');
        }

        $this->authorizeProjectAccess($meeting->project);

        // 3. Perform role-based update
        if ($user->role === User::ROLE_SITE_MANAGER) {
            // Site Manager can ONLY edit minutes
            $validated = $request->validate([
                'minutes' => 'nullable|string',
            ]);
            $meeting->update([
                'minutes' => $validated['minutes'],
            ]);
        } else {
            // Admin and PM can update everything
            $validated = $request->validate([
                'project_id' => 'required|exists:projects,id',
                'meeting_date' => 'required|date',
                'topic' => 'required|string|max:255',
                'minutes' => 'nullable|string',
                'status' => 'required|string',
            ]);

            // PM assignment check if project_id changes
            $project = Project::findOrFail($validated['project_id']);
            $this->authorizeProjectAccess($project);
            $validated['client_id'] = $project->client_id;

            $meeting->update($validated);
        }

        return redirect()->route('meetings.index')->with('success', 'Meeting updated successfully.');
    }

    public function destroy(Meeting $meeting)
    {
        $user = auth()->user();
        if (!in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PROJECT_MANAGER])) {
            abort(403, 'Unauthorized.');
        }

        $this->authorizeProjectAccess($meeting->project);

        $meeting->delete();
        return redirect()->route('meetings.index')->with('success', 'Meeting deleted.');
    }

    private function authorizeProjectAccess(Project $project): void
    {
        $user = auth()->user();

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
