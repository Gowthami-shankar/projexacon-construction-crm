<?php

namespace App\Http\Controllers\Client;

use App\Models\Meeting;
use App\Models\Project;
use Illuminate\Http\Request;

class MeetingController extends BaseClientController
{
    public function index()
    {
        $client = $this->requireClient();

        $meetings = Meeting::where('client_id', $client->id)->with('project')->latest()->get();
        $projects = Project::where('client_id', $client->id)->get();
        
        return view('client.meetings.index', compact('meetings', 'projects'));
    }

    public function store(Request $request)
    {
        $client = $this->requireClient();

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'topic' => 'required|string|max:255',
            'meeting_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $project = $this->authorizeProject(Project::findOrFail($request->project_id), $client);

        $meeting = Meeting::create([
            'client_id' => $client->id,
            'project_id' => $project->id,
            'topic' => $validated['topic'],
            'meeting_date' => $validated['meeting_date'],
            'status' => 'Requested',
            'minutes' => $validated['notes'] ?: 'Client requested this meeting from the portal.',
        ]);

        event(new \App\Events\MeetingScheduled($meeting));

        return redirect()->route('client.meetings.index')->with('success', 'Meeting requested successfully.');
    }
}
