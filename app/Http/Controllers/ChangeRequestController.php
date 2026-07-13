<?php

namespace App\Http\Controllers;

use App\Models\ChangeRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ChangeRequestController extends Controller
{
    public function index()
    {
        $user              = Auth::user();
        $visibleProjectIds = Project::visibleTo($user)->pluck('id');

        $changeRequests = ChangeRequest::with(['client', 'project', 'requester', 'reviewer'])
            ->whereIn('project_id', $visibleProjectIds)
            ->latest()
            ->get();

        return view('pages.change_requests.index', compact('changeRequests'));
    }

    public function create()
    {
        return view('pages.change_requests.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $this->authorizeProjectAccess(Project::findOrFail($data['project_id']));
        $this->authorizeStatus($data['status']);
        $data['requested_by'] = Auth::user()->id;

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('change_requests');
        }

        ChangeRequest::create($data);

        return redirect()->route('change_requests.index')->with('success', 'Change request created successfully.');
    }

    public function show(ChangeRequest $changeRequest)
    {
        $changeRequest->load(['client', 'project', 'requester', 'reviewer']);
        $this->authorizeProjectAccess($changeRequest->project);

        return view('pages.change_requests.show', compact('changeRequest'));
    }

    public function edit(ChangeRequest $changeRequest)
    {
        $changeRequest->loadMissing('project');
        $this->authorizeProjectAccess($changeRequest->project);

        return view('pages.change_requests.edit', array_merge(
            $this->formData(),
            compact('changeRequest')
        ));
    }

    public function update(Request $request, ChangeRequest $changeRequest)
    {
        $changeRequest->loadMissing('project');
        $this->authorizeProjectAccess($changeRequest->project);

        $data = $request->validate($this->rules());
        $this->authorizeProjectAccess(Project::findOrFail($data['project_id']));
        $this->authorizeStatus($data['status']);

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('change_requests');
        }

        $changeRequest->update($data);

        return redirect()->route('change_requests.index')->with('success', 'Change request updated successfully.');
    }

    public function destroy(ChangeRequest $changeRequest)
    {
        $changeRequest->loadMissing('project');
        $this->authorizeProjectAccess($changeRequest->project);
        $this->authorizeReviewAction();

        $changeRequest->delete();

        return redirect()->route('change_requests.index')->with('success', 'Change request deleted successfully.');
    }

    public function approve(ChangeRequest $changeRequest)
    {
        $changeRequest->loadMissing('project');
        $this->authorizeProjectAccess($changeRequest->project);
        $this->authorizeReviewAction();

        $changeRequest->update($this->reviewData(ChangeRequest::STATUS_APPROVED));
        event(new \App\Events\ChangeRequestStatusChanged($changeRequest, 'Approved'));

        return redirect()->route('change_requests.index')->with('success', 'Change request approved successfully.');
    }

    public function reject(ChangeRequest $changeRequest)
    {
        $changeRequest->loadMissing('project');
        $this->authorizeProjectAccess($changeRequest->project);
        $this->authorizeReviewAction();

        $changeRequest->update($this->reviewData(ChangeRequest::STATUS_REJECTED));
        event(new \App\Events\ChangeRequestStatusChanged($changeRequest, 'Rejected'));

        return redirect()->route('change_requests.index')->with('success', 'Change request rejected successfully.');
    }

    public function complete(ChangeRequest $changeRequest)
    {
        $changeRequest->loadMissing('project');
        $this->authorizeProjectAccess($changeRequest->project);
        $this->authorizeCompleteAction();

        $changeRequest->update($this->reviewData(ChangeRequest::STATUS_COMPLETED));

        return redirect()->route('change_requests.index')->with('success', 'Change request marked as completed.');
    }

    private function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', Rule::in(['Low', 'Medium', 'High'])],
            'requested_date' => ['required', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'status' => ['required', Rule::in(ChangeRequest::statuses())],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function downloadAttachment(ChangeRequest $changeRequest)
    {
        $changeRequest->loadMissing('project');
        $this->authorizeProjectAccess($changeRequest->project);

        if (!$changeRequest->attachment_path || !Storage::exists($changeRequest->attachment_path)) {
            abort(404, 'Attachment not found.');
        }

        return Storage::download(
            $changeRequest->attachment_path,
            'change-request-' . $changeRequest->id . '.' . pathinfo($changeRequest->attachment_path, PATHINFO_EXTENSION)
        );
    }

    private function formData(): array
    {
        $user = Auth::user();
        return [
            'clients'  => Client::orderBy('name')->get(),
            'projects' => Project::visibleTo($user)->with('client')->orderBy('project_name')->get(),
            'statuses' => ChangeRequest::statuses(),
        ];
    }

    private function authorizeReviewAction(): void
    {
        $user = Auth::user();
        if (!in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PROJECT_MANAGER])) {
            abort(403, 'Only Admin and Project Manager can approve, reject, or delete change requests.');
        }
    }

    private function authorizeCompleteAction(): void
    {
        $user = Auth::user();
        if (!in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PROJECT_MANAGER, User::ROLE_SITE_MANAGER])) {
            abort(403, 'Only Admin, Project Manager, and Site Manager can complete change requests.');
        }
    }

    private function authorizeStatus(string $status): void
    {
        if (in_array($status, [ChangeRequest::STATUS_APPROVED, ChangeRequest::STATUS_REJECTED])) {
            $this->authorizeReviewAction();
        }

        if ($status === ChangeRequest::STATUS_COMPLETED) {
            $this->authorizeCompleteAction();
        }
    }

    private function reviewData(string $status): array
    {
        return [
            'status' => $status,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ];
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
