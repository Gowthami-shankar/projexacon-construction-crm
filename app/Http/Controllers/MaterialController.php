<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Project;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'material_name' => 'required|string',
            'quantity' => 'required|string',
            'usage_date' => 'required|date',
            'used_by' => 'nullable|string',
        ]);

        Material::create($validated);
        return back()->with('success', 'Material usage logged.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return back()->with('success', 'Material record deleted.');
    }
}
