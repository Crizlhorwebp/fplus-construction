<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMilestone extends Model
{
    protected $fillable = [
        'service_inquiry_id',
        'sort_order',
        'title',
        'percentage',
        'amount',
        'status',
        'payment_method',
        'payment_proof_path',
        'due_date',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'percentage' => 'integer',
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(ServiceInquiry::class, 'service_inquiry_id');
    }
}
