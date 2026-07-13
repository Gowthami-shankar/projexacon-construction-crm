<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'issue_title' => 'required|string',
            'issue_description' => 'required|string',
            'status' => 'required|string',
        ]);

        Issue::create($validated);
        return back()->with('success', 'Issue reported.');
    }

    public function update(Request $request, Issue $issue)
    {
        $issue->update($request->only('status'));
        return back()->with('success', 'Issue status updated.');
    }

    public function destroy(Issue $issue)
    {
        $issue->delete();
        return back()->with('success', 'Issue record deleted.');
    }
}
