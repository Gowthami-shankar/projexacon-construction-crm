<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\Client;
use App\Models\Handover;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\ProjectDocument;
use Illuminate\Support\Facades\Auth;

abstract class BaseClientController extends Controller
{
    protected function getClient(): ?Client
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        return Client::with('user')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->first();
    }

    protected function requireClient(): Client
    {
        $client = $this->getClient();

        abort_unless($client, 403, 'Client profile not found.');
        abort_unless($client->portal_access_status === 'Active', 403, 'Client portal access is inactive.');

        if (!$client->user_id && Auth::check()) {
            $client->update(['user_id' => Auth::id()]);
        }

        return $client;
    }

    protected function authorizeProject(Project $project, Client $client): Project
    {
        abort_unless($project->client_id === $client->id, 403, 'Unauthorized access to this project.');

        return $project;
    }

    protected function authorizeAgreement(Agreement $agreement, Client $client): Agreement
    {
        abort_unless($agreement->client_id === $client->id, 403, 'Unauthorized access to this agreement.');

        return $agreement;
    }

    protected function authorizeInvoice(Invoice $invoice, Client $client): Invoice
    {
        abort_unless($invoice->client_id === $client->id, 403, 'Unauthorized access to this invoice.');

        return $invoice;
    }

    protected function authorizeProjectDocument(ProjectDocument $document, Client $client): ProjectDocument
    {
        abort_unless($document->project && $document->project->client_id === $client->id, 403, 'Unauthorized access to this project document.');

        return $document;
    }

    protected function authorizeHandover(Handover $handover, Client $client): Handover
    {
        abort_unless($handover->client_id === $client->id, 403, 'Unauthorized access to this handover record.');

        return $handover;
    }
}
