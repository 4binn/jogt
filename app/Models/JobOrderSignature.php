<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobOrderSignature extends Model
{
    protected $fillable = [
        'job_order_id',
        'user_id',
        'signer_role',
        'action',
        'notes',
        'signature_image',
        'signed_at',
    ];

    protected $casts = ['signed_at' => 'datetime'];

    public function jobOrder(): BelongsTo
    {
        return $this->belongsTo(JobOrder::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->signer_role) {
            'origin_section_head'      => 'Section Head (Pemesan)',
            'origin_dept_head'         => 'Dept. Head (Pemesan)',
            'destination_section_head' => 'Section Head (Pelaksana)',
            'destination_dept_head'    => 'Dept. Head (Pelaksana)',
            default                    => $this->signer_role,
        };
    }
}
