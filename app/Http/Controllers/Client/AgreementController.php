<?php

namespace App\Http\Controllers\Client;

use App\Models\Agreement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgreementController extends BaseClientController
{
    public function index(Request $request)
    {
        $client = $this->requireClient();

        $query = Agreement::where('client_id', $client->id)->with('project');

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

        $agreements = $query->latest()->get();
        $stats = Agreement::computeStats($agreements);
        $searchTerm = $request->input('search', '');

        return view('client.agreements.index', compact('agreements', 'stats', 'searchTerm'));
    }

    public function show(Agreement $agreement)
    {
        $client = $this->requireClient();
        $this->authorizeAgreement($agreement, $client);

        $agreement->load('project');

        return view('client.agreements.show', compact('agreement'));
    }

    public function download(Agreement $agreement)
    {
        $client = $this->requireClient();
        $this->authorizeAgreement($agreement, $client);

        $path = $agreement->storagePath();

        if (!$path || !Storage::disk('local')->exists($path)) {
            return back()->with('error', 'Agreement file not found.');
        }

        $filePath = Storage::disk('local')->path($path);

        return response()->download($filePath, $agreement->displayTitle() . '.pdf');
    }

    public function print(Agreement $agreement)
    {
        $client = $this->requireClient();
        $this->authorizeAgreement($agreement, $client);

        $agreement->load('project', 'client');

        return view('agreements.print', compact('agreement'));
    }
}
