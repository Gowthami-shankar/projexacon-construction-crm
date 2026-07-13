<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\ProjectEmployee;
use App\Events\EmployeeAssigned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $projects = Project::visibleTo($user)->orderBy('project_name')->get();
        $visibleProjectIds = $projects->pluck('id');

        // Only select employees (role = Employee)
        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        $activeAssignments = ProjectEmployee::with(['project', 'employee', 'assignedBy'])
            ->whereIn('project_id', $visibleProjectIds)
            ->active()
            ->latest('assigned_date')
            ->get();

        $historyAssignments = ProjectEmployee::with(['project', 'employee', 'assignedBy'])
            ->whereIn('project_id', $visibleProjectIds)
            ->whereIn('status', ['Completed', 'Removed'])
            ->latest('assigned_date')
            ->get();

        // PM KPI Overview stats
        $totalEmployees = User::where('role', User::ROLE_EMPLOYEE)->count();
        
        $assignedEmployeeIds = ProjectEmployee::active()->whereIn('project_id', $visibleProjectIds)->pluck('employee_id')->unique();
        $totalAssignedEmployees = $assignedEmployeeIds->count();
        
        $activeAssignmentsCount = ProjectEmployee::active()->whereIn('project_id', $visibleProjectIds)->count();
        
        $unassignedEmployeesCount = User::where('role', User::ROLE_EMPLOYEE)
            ->whereNotIn('id', $assignedEmployeeIds)
            ->count();

        return view('pages.assignments.index', compact(
            'projects',
            'employees',
            'activeAssignments',
            'historyAssignments',
            'totalAssignedEmployees',
            'activeAssignmentsCount',
            'unassignedEmployeesCount',
            'totalEmployees'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:users,id',
            'assignment_role' => 'required|string|max:255',
            'assignment_notes' => 'nullable|string',
            'assigned_date' => 'required|date',
        ]);

        $this->authorizeProjectAccess(Project::findOrFail($validated['project_id']));

        foreach ($validated['employee_ids'] as $employeeId) {
            // Check if there is already an active assignment for this employee on this project
            $existing = ProjectEmployee::where('project_id', $validated['project_id'])
                ->where('employee_id', $employeeId)
                ->active()
                ->first();

            if ($existing) {
                // If it already exists, skip or update it
                $existing->update([
                    'assignment_role' => $validated['assignment_role'],
                    'assignment_notes' => $validated['assignment_notes'],
                    'assigned_date' => $validated['assigned_date'],
                    'assigned_by' => Auth::id(),
                ]);
                $assignment = $existing;
            } else {
                $assignment = ProjectEmployee::create([
                    'project_id' => $validated['project_id'],
                    'employee_id' => $employeeId,
                    'assigned_by' => Auth::id(),
                    'assignment_role' => $validated['assignment_role'],
                    'assignment_notes' => $validated['assignment_notes'],
                    'assigned_date' => $validated['assigned_date'],
                    'status' => 'Active',
                ]);
            }

            // Dispatch EmployeeAssigned notification event
            event(new EmployeeAssigned($assignment));
        }

        return redirect()->route('assignments.index')->with('success', 'Employees successfully assigned to project.');
    }

    public function update(Request $request, ProjectEmployee $assignment)
    {
        $this->authorizeProjectAccess($assignment->project);

        $validated = $request->validate([
            'assignment_role' => 'required|string|max:255',
            'assignment_notes' => 'nullable|string',
            'assigned_date' => 'required|date',
            'status' => 'required|in:Active,Completed,Removed',
        ]);

        $assignment->update($validated);

        return redirect()->route('assignments.index')->with('success', 'Assignment updated successfully.');
    }

    public function destroy(ProjectEmployee $assignment)
    {
        $this->authorizeProjectAccess($assignment->project);

        // Mark as removed rather than hard deleting to preserve assignment history
        $assignment->update([
            'status' => 'Removed'
        ]);

        return redirect()->route('assignments.index')->with('success', 'Employee assignment removed successfully.');
    }

    private function authorizeProjectAccess(Project $project): void
    {
        $user = Auth::user();

        if ($user->role === User::ROLE_ADMIN) {
            return;
        }

        abort_unless(
            Project::visibleTo($user)->where('id', $project->id)->exists(),
            403,
            'You do not have access to this project.'
        );
    }
}
