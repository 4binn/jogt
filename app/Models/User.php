<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nip',
        'email',
        'password',
        'role',
        'department_id',
        'profile_picture',
        'signature_template',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // === RELATIONSHIPS ===
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function createdJobOrders(): HasMany
    {
        return $this->hasMany(JobOrder::class, 'created_by');
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(JobOrderSignature::class);
    }

    // === ROLE HELPERS ===
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSectionHead(): bool
    {
        return $this->role === 'section_head';
    }

    public function isDeptHead(): bool
    {
        return $this->role === 'dept_head';
    }

    public function isTeamLeader(): bool
    {
        return $this->role === 'team_leader';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'        => 'Admin',
            'section_head' => 'Section Head',
            'dept_head'    => 'Department Head',
            'team_leader'  => 'Team Leader',
            default        => (string) ($this->role ?? 'User'),
        };
    }

    // Hitung JO pending untuk badge notifikasi
    public function pendingJobOrdersCount(): int
    {
        if ($this->isAdmin()) {
            return 0;
        }

        if ($this->isTeamLeader()) {
            return JobOrder::where('assigned_to_user_id', $this->id)
                ->whereIn('status', ['assigned', 'in_progress'])
                ->count();
        }

        return JobOrder::pendingAction($this)->count();
    }

    // Relasi: JO yang ditugaskan ke TL ini
    public function assignedJobOrders(): HasMany
    {
        return $this->hasMany(JobOrder::class, 'assigned_to_user_id');
    }
}
