<?php

namespace Tests\Feature;

use App\Models\Agreement;
use App\Models\Client;
use App\Models\Handover;
use App\Models\Invoice;
use App\Models\Meeting;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function createClientUser(string $email = 'client@example.com'): User
    {
        return User::create([
            'name' => 'Client User',
            'email' => $email,
            'password' => 'password',
            'role' => User::ROLE_CLIENT,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_client_can_view_only_own_project_details()
    {
        $user = $this->createClientUser();
        $client = Client::create([
            'user_id' => $user->id,
            'name' => 'Client One',
            'email' => $user->email,
            'phone' => '1234567890',
            'address' => 'Test Address',
            'portal_access_status' => 'Active',
        ]);

        $project = Project::create([
            'project_name' => 'Owned Project',
            'client_id' => $client->id,
            'status' => 'In Progress',
            'progress' => 45,
        ]);

        $otherClient = Client::create([
            'name' => 'Other Client',
            'email' => 'other@example.com',
            'phone' => '0987654321',
            'address' => 'Other Address',
            'portal_access_status' => 'Active',
        ]);

        $otherProject = Project::create([
            'project_name' => 'Other Project',
            'client_id' => $otherClient->id,
            'status' => 'Planning',
            'progress' => 10,
        ]);

        $response = $this->actingAs($user)->get(route('client.projects.show', $project));
        $response->assertStatus(200);
        $response->assertSee('Owned Project');

        $denied = $this->actingAs($user)->get(route('client.projects.show', $otherProject));
        $denied->assertStatus(403);
    }

    public function test_client_can_request_meeting_with_notes()
    {
        $user = $this->createClientUser('client2@example.com');
        $client = Client::create([
            'user_id' => $user->id,
            'name' => 'Meeting Client',
            'email' => $user->email,
            'phone' => '5555555555',
            'address' => 'Meeting Address',
            'portal_access_status' => 'Active',
        ]);

        $project = Project::create([
            'project_name' => 'Meeting Project',
            'client_id' => $client->id,
            'status' => 'Planning',
            'progress' => 5,
        ]);

        $response = $this->actingAs($user)->post(route('client.meetings.store'), [
            'project_id' => $project->id,
            'topic' => 'Project review',
            'meeting_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'notes' => 'Please discuss payment schedule and handover timeline.',
        ]);

        $response->assertRedirect(route('client.meetings.index'));
        $this->assertDatabaseHas('meetings', [
            'client_id' => $client->id,
            'project_id' => $project->id,
            'topic' => 'Project review',
            'status' => 'Requested',
        ]);
    }

    public function test_client_can_download_own_invoice_file()
    {
        Storage::fake('local');
        $user = $this->createClientUser('billing@example.com');
        $client = Client::create([
            'user_id' => $user->id,
            'name' => 'Billing Client',
            'email' => $user->email,
            'phone' => '0001112222',
            'address' => 'Billing Address',
            'portal_access_status' => 'Active',
        ]);

        $project = Project::create([
            'project_name' => 'Billing Project',
            'client_id' => $client->id,
            'status' => 'In Progress',
            'progress' => 55,
        ]);

        $filePath = 'invoices/test-invoice.pdf';
        Storage::disk('local')->put($filePath, 'PDF CONTENT');

        $invoice = Invoice::create([
            'project_id' => $project->id,
            'client_id' => $client->id,
            'amount' => 12500,
            'payment_status' => 'Pending',
            'invoice_date' => now()->subDays(1),
            'file_path' => $filePath,
            'invoice_number' => 'INV-1001',
        ]);

        $response = $this->actingAs($user)->get(route('client.invoices.download', $invoice));
        $response->assertStatus(200);
        $response->assertHeader('content-disposition');
    }

    public function test_client_cannot_download_other_client_invoice()
    {
        Storage::fake('local');
        $user = $this->createClientUser('notallowed@example.com');
        $client = Client::create([
            'user_id' => $user->id,
            'name' => 'Unauthorized Client',
            'email' => $user->email,
            'phone' => '9998887777',
            'address' => 'Unauthorized Address',
            'portal_access_status' => 'Active',
        ]);

        $otherClient = Client::create([
            'name' => 'Other Billing Client',
            'email' => 'otherbilling@example.com',
            'phone' => '4443332222',
            'address' => 'Other Billing Address',
            'portal_access_status' => 'Active',
        ]);

        $project = Project::create([
            'project_name' => 'Other Billing Project',
            'client_id' => $otherClient->id,
            'status' => 'Completed',
            'progress' => 100,
        ]);

        $filePath = 'invoices/other-invoice.pdf';
        Storage::disk('local')->put($filePath, 'PDF CONTENT');

        $invoice = Invoice::create([
            'project_id' => $project->id,
            'client_id' => $otherClient->id,
            'amount' => 9900,
            'payment_status' => 'Pending',
            'invoice_date' => now()->subDays(5),
            'file_path' => $filePath,
            'invoice_number' => 'INV-1002',
        ]);

        $response = $this->actingAs($user)->get(route('client.invoices.download', $invoice));
        $response->assertStatus(403);
    }

    public function test_client_billing_page_shows_only_own_invoices()
    {
        $user = $this->createClientUser('billing2@example.com');
        $client = Client::create([
            'user_id' => $user->id,
            'name' => 'Billing Client Two',
            'email' => $user->email,
            'phone' => '2223334444',
            'address' => 'Billing Address Two',
            'portal_access_status' => 'Active',
        ]);

        $project = Project::create([
            'project_name' => 'Billing Project Two',
            'client_id' => $client->id,
            'status' => 'In Progress',
            'progress' => 20,
        ]);

        Invoice::create([
            'project_id' => $project->id,
            'client_id' => $client->id,
            'amount' => 5000,
            'payment_status' => 'Pending',
            'invoice_date' => now(),
            'file_path' => null,
            'invoice_number' => 'INV-2001',
        ]);

        $otherClient = Client::create([
            'name' => 'Other Billing Client Two',
            'email' => 'otherbilling2@example.com',
            'phone' => '7776665555',
            'address' => 'Other Billing Address Two',
            'portal_access_status' => 'Active',
        ]);

        $otherProject = Project::create([
            'project_name' => 'Other Billing Project Two',
            'client_id' => $otherClient->id,
            'status' => 'Completed',
            'progress' => 100,
        ]);

        Invoice::create([
            'project_id' => $otherProject->id,
            'client_id' => $otherClient->id,
            'amount' => 7500,
            'payment_status' => 'Paid',
            'invoice_date' => now(),
            'file_path' => null,
            'invoice_number' => 'INV-2002',
        ]);

        $response = $this->actingAs($user)->get(route('client.billing.index'));
        $response->assertStatus(200);
        $response->assertSee('INV-2001');
        $response->assertDontSee('INV-2002');
    }
}
