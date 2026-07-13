<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AgreementController extends Controller
{
    public function index(Request $request)
    {
        $user             = Auth::user();
        $visibleProjectIds = Project::visibleTo($user)->pluck('id');

        $query = Agreement::with(['project', 'client'])
            ->whereIn('project_id', $visibleProjectIds)
            ->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('agreement_type', 'LIKE', "%{$search}%")
                    ->orWhereHas('project', function ($projectQuery) use ($search) {
                        $projectQuery->where('project_name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $agreements = $query->get();
        $stats      = Agreement::computeStats($agreements);
        $projects   = Project::visibleTo($user)->orderBy('project_name')->get(['id', 'project_name', 'client_id']);
        $searchTerm = $request->input('search', '');

        return view('pages.agreements', compact('agreements', 'projects', 'stats', 'searchTerm'));
    }

    public function show(Agreement $agreement)
    {
        $agreement->load(['project', 'client']);
        $this->authorizeProjectAccess($agreement->project);

        return view('pages.agreements.show', compact('agreement'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'agreement_type' => 'required|string|max:255',
            'agreement_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:agreement_date',
            'status' => 'required|in:Pending,Signed,Expired,Draft',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorizeProjectAccess($project);
        $path = $request->file('file')->store('agreements', 'local');
        $isSigned = $validated['status'] === 'Signed';

        Agreement::create([
            'client_id' => $project->client_id,
            'project_id' => $validated['project_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'agreement_type' => $validated['agreement_type'],
            'agreement_date' => $validated['agreement_date'],
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'],
            'is_signed' => $isSigned,
            'signed_date' => $isSigned ? now()->toDateString() : null,
            'document' => $path,
            'file_path' => $path,
        ]);

        return redirect()->route('agreements.index')->with('success', 'Agreement uploaded successfully.');
    }

    public function download(Agreement $agreement)
    {
        $agreement->loadMissing('project');
        $this->authorizeProjectAccess($agreement->project);

        $path = $agreement->storagePath();

        if (!$path || !Storage::disk('local')->exists($path)) {
            return back()->with('error', 'Agreement file not found.');
        }

        return Storage::disk('local')->download($path, $agreement->displayTitle() . '.pdf');
    }

    public function print(Agreement $agreement)
    {
        $agreement->load(['project', 'client']);
        $this->authorizeProjectAccess($agreement->project);

        return view('agreements.print', compact('agreement'));
    }

    public function destroy(Agreement $agreement)
    {
        $agreement->loadMissing('project');
        $this->authorizeProjectAccess($agreement->project);

        $path = $agreement->storagePath();

        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        $agreement->delete();

        return redirect()->route('agreements.index')->with('success', 'Agreement removed.');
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
