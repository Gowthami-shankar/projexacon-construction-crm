<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\User;
use App\Models\ProjectEmployee;
use App\Mail\ProjectManagerAssignedMail;
use App\Mail\SiteManagerAssignedMail;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        return view('pages.projects', $this->projectPageData());
    }

    public function create()
    {
        return view('pages.projects', $this->projectPageData());
    }

    public function store(Request $request)
    {
        $rules = [
            'project_name' => 'required|string|max:255',
            'client_id'    => 'required|exists:clients,id',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'phase'        => 'nullable|string|max:255',
            'milestone'    => 'nullable|string|max:255',
            'progress'     => 'nullable|integer|min:0|max:100',
            'status'       => 'nullable|string|max:50',
            'budget'       => 'nullable|numeric|min:0',
            'description'  => 'nullable|string',
        ];

        $user = Auth::user();
        if ($user->role === User::ROLE_ADMIN) {
            $rules['assigned_project_manager_id'] = 'required|exists:users,id';
            $rules['site_manager_id'] = 'nullable|exists:users,id';
        }

        $validated = $request->validate($rules);

        if ($user->role === User::ROLE_PROJECT_MANAGER) {
            $validated['created_by']                  = $user->id;
            $validated['assigned_project_manager_id'] = $user->id;
        } elseif ($user->role === User::ROLE_ADMIN) {
            $validated['created_by'] = $user->id;
        }

        $project = Project::create($validated);
        event(new \App\Events\ProjectCreated($project));

        if ($user->role === User::ROLE_ADMIN && !empty($project->assigned_project_manager_id)) {
            $assignedManager = User::find($project->assigned_project_manager_id);
            if ($assignedManager && $assignedManager->email) {
                EmailService::send($assignedManager->email, new ProjectManagerAssignedMail($project));
            }
        }

        if ($user->role === User::ROLE_ADMIN && !empty($project->site_manager_id)) {
            $assignedSiteManager = User::find($project->site_manager_id);
            if ($assignedSiteManager && $assignedSiteManager->email) {
                EmailService::send($assignedSiteManager->email, new SiteManagerAssignedMail($project));
            }
        }

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $project->load('client');
        return view('pages.projects', array_merge($this->projectPageData(), compact('project')));
    }

    public function edit(Project $project)
    {
        $this->authorizeProjectAccess($project);
        return view('pages.projects', array_merge($this->projectPageData(), compact('project')));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeProjectAccess($project);

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'client_id'    => 'required|exists:clients,id',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'phase'        => 'nullable|string|max:255',
            'milestone'    => 'nullable|string|max:255',
            'progress'     => 'nullable|integer|min:0|max:100',
            'status'       => 'nullable|string|max:50',
            'budget'       => 'nullable|numeric|min:0',
            'description'  => 'nullable|string',
            // Admin-only: allow reassigning the project manager and site manager
            'assigned_project_manager_id' => 'nullable|exists:users,id',
            'site_manager_id' => 'nullable|exists:users,id',
        ]);

        $originalManagerId = $project->assigned_project_manager_id;
        $originalSiteManagerId = $project->site_manager_id;
        if (Auth::user()->role !== User::ROLE_ADMIN) {
            unset($validated['assigned_project_manager_id']);
            unset($validated['site_manager_id']);
        }

        $project->update($validated);

        if (Auth::user()->role === User::ROLE_ADMIN && array_key_exists('assigned_project_manager_id', $validated)) {
            $newManagerId = $project->assigned_project_manager_id;
            if ($newManagerId && $newManagerId !== $originalManagerId) {
                $newManager = User::find($newManagerId);
                if ($newManager && $newManager->email) {
                    EmailService::send($newManager->email, new ProjectManagerAssignedMail($project));
                }
            }
        }

        if (Auth::user()->role === User::ROLE_ADMIN && array_key_exists('site_manager_id', $validated)) {
            $newSiteManagerId = $project->site_manager_id;
            if ($newSiteManagerId && $newSiteManagerId !== $originalSiteManagerId) {
                $newSiteManager = User::find($newSiteManagerId);
                if ($newSiteManager && $newSiteManager->email) {
                    EmailService::send($newSiteManager->email, new SiteManagerAssignedMail($project));
                }
            }
        }

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }

    /**
     * Abort 403 if the authenticated user has no visibility over this project.
     * Admin and Accountant always pass through.
     */
    private function authorizeProjectAccess(Project $project): void
    {
        $user = Auth::user();

        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_ACCOUNTANT])) {
            return;
        }

        $visible = Project::visibleTo($user)->where('id', $project->id)->exists();
        abort_unless($visible, 403, 'You do not have access to this project.');
    }

    private function projectPageData(): array
    {
        $user = Auth::user();

        return [
            'projects' => Project::visibleTo($user)->with('client')->latest()->get(),
            'clients' => Client::all(),
            'projectManagers' => User::where('role', User::ROLE_PROJECT_MANAGER)
                ->where('status', User::STATUS_ACTIVE)
                ->orderBy('name')
                ->get(),
            'siteManagers' => User::where('role', User::ROLE_SITE_MANAGER)
                ->where('status', User::STATUS_ACTIVE)
                ->orderBy('name')
                ->get(),
        ];
    }
}
