<?php

namespace App\Http\Controllers;

use App\Models\SiteUpdate;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteUpdateController extends Controller
{
    protected function siteManagementData(): array
    {
        $siteUpdates = SiteUpdate::with('project')->latest()->get();
        $materials = \App\Models\Material::with('project')->latest()->get();
        $issues = \App\Models\Issue::with('project')->latest()->get();
        $progressProjects = Project::latest()->get();
        $projects = Project::all();

        return compact('siteUpdates', 'projects', 'materials', 'issues', 'progressProjects');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return redirect()->route('site_updates.daily');
    }

    public function daily()
    {
        return view('pages.site_updates.daily', $this->siteManagementData());
    }

    public function material()
    {
        return view('pages.site_updates.material', $this->siteManagementData());
    }

    public function issues()
    {
        return view('pages.site_updates.issues', $this->siteManagementData());
    }

    public function progress()
    {
        return view('pages.site_updates.progress', $this->siteManagementData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'update_date' => 'required|date',
            'work_done' => 'required|string',
            'engineer' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
        ]);

        if (empty($validated['engineer'])) {
            $validated['engineer'] = Auth::user()->name;
        }

        SiteUpdate::create($validated);

        return redirect()->route('site_updates.daily')->with('success', 'Site update logged successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SiteUpdate $siteUpdate)
    {
        return redirect()->route('site_updates.daily');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SiteUpdate $siteUpdate)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'update_date' => 'required|date',
            'work_done' => 'required|string',
            'engineer' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
        ]);

        $siteUpdate->update($validated);

        return redirect()->route('site_updates.daily')->with('success', 'Site update updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SiteUpdate $siteUpdate)
    {
        $siteUpdate->delete();

        return redirect()->route('site_updates.daily')->with('success', 'Site update deleted successfully.');
    }
}
