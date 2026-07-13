<?php

namespace App\Http\Controllers\Client;

use App\Models\ChangeRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ModificationRequestController extends BaseClientController
{
    public function store(Request $request, Project $project)
    {
        $client = $this->requireClient();
        $this->authorizeProject($project, $client);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', Rule::in(['Low', 'Medium', 'High'])],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ]);

        $data['client_id'] = $client->id;
        $data['project_id'] = $project->id;
        $data['requested_by'] = auth()->id();
        $data['requested_date'] = now()->toDateString();
        $data['status'] = ChangeRequest::STATUS_PENDING;

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('change_requests');
        }

        $changeRequest = ChangeRequest::create($data);
        event(new \App\Events\ChangeRequestSubmitted($changeRequest));

        return redirect()->route('client.projects.show', $project)
            ->with('success', 'Your modification request has been submitted and is now pending review.');
    }

    public function downloadAttachment(Project $project, ChangeRequest $changeRequest)
    {
        $client = $this->requireClient();
        $this->authorizeProject($project, $client);

        abort_unless($changeRequest->project_id === $project->id && $changeRequest->client_id === $client->id, 403, 'Unauthorized request attachment access.');
        abort_unless($changeRequest->attachment_path && Storage::exists($changeRequest->attachment_path), 404, 'Attachment not found.');

        return Storage::download(
            $changeRequest->attachment_path,
            'modification-request-' . $changeRequest->id . '.' . pathinfo($changeRequest->attachment_path, PATHINFO_EXTENSION)
        );
    }
}
