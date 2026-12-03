<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceInquiry extends Model
{
    public const PCAB_LICENSE = 'PCAB License No. 48291-A (Simulated — Academic Proposal)';

    public const SIGNATORIES = 'Engr. Alonday & Principal Civil Engineer Aldep';

    protected $fillable = [
        'id',
        'user_id',
        'client_name',
        'client_phone',
        'client_email',
        'project_scope',
        'site_location',
        'floor_area_sqm',
        'project_notes',
        'status',
        'admin_notes',
        'quoted_amount',
        'inspection_date',
        'client_approved_at',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'floor_area_sqm' => 'integer',
            'quoted_amount' => 'decimal:2',
            'inspection_date' => 'date',
            'client_approved_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class)->orderBy('id');
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('sort_order');
    }

    public function permits(): HasMany
    {
        return $this->hasMany(ProjectPermit::class)->orderBy('id');
    }

    /**
     * Required permits tailored to each of the 5 F+ Construction divisions.
     *
     * @return array<int, string>
     */
    public static function defaultPermitsForScope(string $scope): array
    {
        $lower = strtolower($scope);

        if (str_contains($lower, 'commercial')) {
            return [
                'Barangay Clearance',
                'Zoning / Locational Clearance',
                'OBO Building Permit',
                'BFP Fire Safety Inspection Certificate (FSIC)',
                'DOLE Construction Safety & Health Program (CSHP)',
                'Environmental Compliance (ECC / CNC)',
                'Occupancy Permit',
            ];
        }

        if (str_contains($lower, 'renovation')) {
            return [
                'Barangay Clearance',
                'OBO Renovation / Alteration Permit',
                'HOA / Building Admin Clearance',
            ];
        }

        if (str_contains($lower, 'architectural') || str_contains($lower, 'civil')) {
            return [
                'Lot Survey / TCT Verification',
                'PRC-Sealed Blueprints & Structural Analysis',
                'Soil Bearing / Geotechnical Report',
            ];
        }

        if (str_contains($lower, 'management')) {
            return [
                'Owner Authorization / Special Power of Attorney',
                'Approved Building Permit & Stamped Plans',
                'Contractor Mobilization & Safety Logbook',
            ];
        }

        return [
            'Barangay Clearance',
            'Zoning / Locational Clearance',
            'OBO Building Permit',
            'BFP Fire Safety Evaluation Clearance',
            'Occupancy Permit',
        ];
    }

    /**
     * Populate standard 30/30/30/10 milestones and division-specific permits if missing.
     */
    public function ensureWorkflowInitialized(): void
    {
        if ($this->permits()->count() === 0) {
            foreach (self::defaultPermitsForScope((string) $this->project_scope) as $permitName) {
                $this->permits()->create([
                    'permit_name' => $permitName,
                    'is_required' => true,
                    'status' => 'pending',
                ]);
            }
        }

        if ($this->milestones()->count() === 0) {
            $total = (float) ($this->quoted_amount ?? 0);
            $template = [
                ['sort_order' => 1, 'title' => 'Mobilization & Site Preparation', 'percentage' => 30],
                ['sort_order' => 2, 'title' => 'Structural Works & Framing', 'percentage' => 30],
                ['sort_order' => 3, 'title' => 'Architectural Finishing & MEPFS', 'percentage' => 30],
                ['sort_order' => 4, 'title' => 'Punch-Listing & Final Turnover', 'percentage' => 10],
            ];

            foreach ($template as $row) {
                $this->milestones()->create([
                    ...$row,
                    'amount' => round($total * ($row['percentage'] / 100), 2),
                    'status' => 'pending',
                ]);
            }
        }
    }

    /**
     * Recalculate milestone amounts whenever quoted_amount changes.
     */
    public function syncMilestoneAmounts(): void
    {
        $total = (float) ($this->quoted_amount ?? 0);
        foreach ($this->milestones as $milestone) {
            $milestone->update([
                'amount' => round($total * ($milestone->percentage / 100), 2),
            ]);
        }
    }

    /**
     * Overall project completion percentage based on paid/completed milestones.
     */
    public function progressPercentage(): int
    {
        $milestones = $this->milestones;
        if ($milestones->isEmpty()) {
            return 0;
        }

        return (int) $milestones
            ->whereIn('status', ['paid', 'completed'])
            ->sum('percentage');
    }
}
