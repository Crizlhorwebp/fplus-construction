<?php

namespace Tests\Feature;

use App\Models\ProjectMilestone;
use App\Models\ServiceInquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_inquiry_initializes_service_specific_permits_and_30_30_30_10_milestones(): void
    {
        $client = User::factory()->client()->create();

        $this->actingAs($client)->postJson('/ajax/gwapo', [
            'action' => 'gwapo_submit_inquiry',
            'client_name' => $client->name,
            'client_phone' => '09171234567',
            'client_email' => $client->email,
            'project_scope' => 'Commercial Building (COM-CONST)',
            'site_location' => 'Brgy. Ermita, Dumangas, Iloilo',
            'floor_area_sqm' => 200,
            'project_notes' => '2-storey commercial building with parking.',
        ])->assertStatus(200)->assertJsonPath('success', true);

        $inquiry = ServiceInquiry::where('client_email', $client->email)->latest('id')->firstOrFail();
        $this->assertSame('Brgy. Ermita, Dumangas, Iloilo', $inquiry->site_location);
        $this->assertSame(200, $inquiry->floor_area_sqm);
        $this->assertSame(4, $inquiry->milestones()->count());
        $this->assertDatabaseHas('project_permits', [
            'service_inquiry_id' => $inquiry->id,
            'permit_name' => 'DOLE Construction Safety & Health Program (CSHP)',
        ]);
    }

    public function test_printable_proposal_and_milestone_payment_workflow(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $client = User::factory()->client()->create();

        $inquiry = ServiceInquiry::create([
            'user_id' => $client->id,
            'client_name' => $client->name,
            'client_phone' => '09171234567',
            'client_email' => $client->email,
            'project_scope' => 'Residential Construction (RSDTL-CONST)',
            'site_location' => 'Dumangas, Iloilo',
            'floor_area_sqm' => 100,
            'project_notes' => 'Two-storey modern residence.',
            'status' => 'Pending Review',
            'submitted_at' => now(),
        ]);

        // Admin sets quote & inspection date
        $this->actingAs($admin)->patch(route('services.workflow.update', $inquiry), [
            'status' => 'Quoted — Awaiting Approval',
            'quoted_amount' => 1000000,
            'inspection_date' => '2026-12-10',
            'admin_notes' => 'Site verified.',
        ])->assertRedirect(route('portal'));

        $this->assertDatabaseHas('project_milestones', [
            'service_inquiry_id' => $inquiry->id,
            'percentage' => 30,
            'amount' => 300000.00,
        ]);

        // Client views printable BOQ Proposal
        $this->actingAs($client)->get(route('services.workflow.proposal', $inquiry))
            ->assertStatus(200)
            ->assertSee('PCAB License No. 48291-A', false)
            ->assertSee('Engr. Alonday &amp; Principal Civil Engineer Aldep', false)
            ->assertSee('1,000,000.00', false);

        // Client approves proposal and submits Milestone 1 GCash proof
        $this->actingAs($client)->post(route('services.workflow.approve', $inquiry))
            ->assertRedirect(route('portal'));

        /** @var ProjectMilestone $milestone1 */
        $milestone1 = $inquiry->milestones()->orderBy('sort_order')->firstOrFail();
        $this->assertSame('billed', $milestone1->status);

        $this->actingAs($client)->post(route('services.workflow.milestones.payment', $milestone1), [
            'payment_method' => 'gcash',
            'payment_proof' => UploadedFile::fake()->image('mobilization.jpg'),
        ])->assertRedirect(route('portal'));

        $this->assertSame('payment_submitted', $milestone1->fresh()->status);

        // Admin verifies payment -> progress becomes 30%
        $this->actingAs($admin)->patch(route('services.workflow.milestones.status', $milestone1), [
            'status' => 'paid',
        ])->assertRedirect(route('portal'));

        $this->assertSame(30, $inquiry->fresh()->progressPercentage());
    }
}
