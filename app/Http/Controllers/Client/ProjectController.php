<?php

namespace App\Http\Controllers\Client;

use App\Models\Project;
use App\Models\ProjectDocument;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends BaseClientController
{
    public function index()
    {
        $client = $this->requireClient();

        $projects = Project::with(['documents', 'handover'])
            ->where('client_id', $client->id)
            ->latest()
            ->get();

        return view('client.projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $client = $this->requireClient();
        $this->authorizeProject($project, $client);

        $project->load(['client', 'meetings', 'agreements', 'siteUpdates.engineerUser', 'documents', 'handover', 'progressUpdates.engineer', 'progressUpdates.photos.uploader', 'invoices', 'changeRequests.requester']);

        return view('client.projects.show', compact('project'));
    }

    public function downloadDocument(Project $project, ProjectDocument $document)
    {
        $client = $this->requireClient();
        $this->authorizeProject($project, $client);
        $this->authorizeProjectDocument($document, $client);

        abort_unless($document->project_id === $project->id, 403, 'Document does not belong to this project.');

        if (!$document->file_path || !Storage::exists($document->file_path)) {
            return back()->with('error', 'Project document not found.');
        }

        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf';
        $downloadName = Str::slug($document->title ?: 'project-document') . '.' . $extension;

        return Storage::download($document->file_path, $downloadName);
    }
}
