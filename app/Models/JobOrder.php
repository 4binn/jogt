<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'job_number',
        'origin_department_id',
        'destination_department_id',
        'created_by',
        'assigned_to_user_id',
        'job_description',
        'cc',
        'job_date',

        'cep_no',
        'attachment',
        'dwg_no',
        'machine_no',
        'ejo_no',
        'notes',
        'image_path',
        'work_images',
        'assigned_to',
        'completed_by_field',
        'checked_by',
        'urgency_level',
        'target_date',
        'priority_score',
        'started_processing_at',
        'status',
        'rejection_reason',
        'submitted_to_destination_at',
        'completed_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            // Tentukan tingkat urgensi secara otomatis jika belum diset atau sedang create
            if (!$model->urgency_level) {
                $model->urgency_level = $model->determineUrgencyLevel();
            }
            
            // Hitung skor prioritas awal
            $model->priority_score = $model->calculatePriorityScore();
        });
    }

    public function determineUrgencyLevel(array $typeIds = null, array $purposeIds = null): int
    {
        if (is_null($typeIds) && is_null($purposeIds)) {
            $typeCodes = $this->jobTypes->pluck('code')->toArray();
            $purposeCodes = $this->jobPurposes->pluck('code')->toArray();
        } else {
            $typeCodes = JobType::whereIn('id', $typeIds ?? [])->pluck('code')->toArray();
            $purposeCodes = JobPurpose::whereIn('id', $purposeIds ?? [])->pluck('code')->toArray();
        }

        $urgency = 1; // Default: Rendah

        // Peringkat 2: Cek apakah ada Jenis Pekerjaan yang dipilih
        $level2Codes = ['new_creation', 'modification', 'installation', 'relocation'];
        if (array_intersect($typeCodes, $level2Codes)) {
            $urgency = 2; // Sedang
        }

        // Peringkat 3: Cek tujuan terkait produksi atau kualitas
        $level3Codes = ['new_production', 'quality', 'production_increase'];
        if (array_intersect($purposeCodes, $level3Codes)) {
            $urgency = 3; // Tinggi
        }

        // Peringkat 4: Kritis - Keselamatan adalah prioritas utama
        if (in_array('safety', $purposeCodes)) {
            $urgency = 4; // Kritis
        }

        return $urgency;
    }

    protected $casts = [
        'job_date'                    => 'date',
        'target_date'                 => 'date',

        'submitted_to_destination_at' => 'datetime',
        'started_processing_at'       => 'datetime',
        'completed_at'                => 'datetime',
        'work_images'                 => 'array',
    ];

    // === RELATIONSHIPS ===
    public function jobTypes()
    {
        return $this->belongsToMany(JobType::class, 'job_order_job_type');
    }

    public function jobPurposes()
    {
        return $this->belongsToMany(JobPurpose::class, 'job_order_job_purpose');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function originDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'origin_department_id');
    }

    public function destinationDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'destination_department_id');
    }

    public function assignedTeamLeader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(JobOrderItem::class)->orderBy('sort_order');
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(JobOrderSignature::class);
    }

    // === ACCESSORS ===
    public function getUrgencyLabelAttribute(): string
    {
        return match ($this->urgency_level) {
            1 => 'Rendah',
            2 => 'Sedang',
            3 => 'Tinggi',
            4 => 'Kritis',
            default => 'Sedang',
        };
    }

    public function getUrgencyColorAttribute(): string
    {
        return match ($this->urgency_level) {
            1 => 'gray',
            2 => 'blue',
            3 => 'orange',
            4 => 'red',
            default => 'blue',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'                          => 'Draft',
            'pending_origin_section_head'    => 'Menunggu Ttd Section Head',
            'pending_origin_dept_head'       => 'Menunggu Ttd Dept. Head',
            'in_queue'                       => 'Dalam Antrian',
            'assigned'                       => 'Ditugaskan',
            'in_progress'                    => 'Sedang Dikerjakan',
            'pending_destination_section_head' => 'Menunggu Ttd Section Head (Pelaksana)',
            'pending_destination_dept_head'  => 'Menunggu Ttd Dept. Head (Pelaksana)',
            'completed'                      => 'Selesai',
            'rejected'                       => 'Ditolak',
            default                          => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft'                            => 'gray',
            'pending_origin_section_head',
            'pending_origin_dept_head'         => 'yellow',
            'in_queue'                         => 'blue',
            'assigned'                         => 'indigo',
            'in_progress'                      => 'purple',
            'pending_destination_section_head',
            'pending_destination_dept_head'    => 'orange',
            'completed'                        => 'green',
            'rejected'                         => 'red',
            default                            => 'gray',
        };
    }

    // === PRIORITY SCHEDULING HELPERS ===

    /**
     * Hitung skor prioritas secara auto
     * Formula: (urgency_level * 100) + poin hari terlambat
     */
    public function calculatePriorityScore(): int
    {
        $score = $this->urgency_level * 100;

        if ($this->target_date) {
            $today = now()->startOfDay();
            $target = $this->target_date->startOfDay();

            if ($today->greaterThan($target)) {
                $daysOverdue = (int) abs($today->diffInDays($target, false));
                $score += $daysOverdue * 10; // +10 poin per hari terlambat
            }
        }

        return $score;
    }

    /**
     * Hitung target penyelesaian otomatis berdasarkan algoritma Priority Scheduling.
     *
     * Faktor kalkulasi:
     * 1. Base days berdasarkan urgency_level (prioritas lebih tinggi = deadline lebih pendek)
     * 2. Faktor kompleksitas berdasarkan jumlah item
     * 3. Faktor beban antrian departemen pelaksana
     *
     * Formula: target = now + base_days + complexity_days + queue_load_days
     */
    public function calculateTargetDate(): \Carbon\Carbon
    {
        // 1. Base days berdasarkan urgency (prioritas lebih tinggi = deadline lebih ketat)
        $baseDays = match ($this->urgency_level) {
            4 => 2,   // Kritis  → 2 hari
            3 => 5,   // Tinggi  → 5 hari
            2 => 10,  // Sedang  → 10 hari
            1 => 14,  // Rendah  → 14 hari
            default => 10,
        };

        // 2. Faktor kompleksitas: +1 hari per 5 item (maks +5 hari)
        $itemCount = $this->items()->count();
        $complexityDays = min(floor($itemCount / 5), 5);

        // 3. Faktor beban antrian: +1 hari per 3 JO aktif di dept pelaksana (maks +5 hari)
        $activeQueueCount = static::whereIn('status', ['in_queue', 'in_progress'])
            ->where('destination_department_id', $this->destination_department_id)
            ->where('id', '!=', $this->id)
            ->count();
        $queueLoadDays = min(floor($activeQueueCount / 3), 5);

        $totalDays = $baseDays + $complexityDays + $queueLoadDays;

        return now()->addDays($totalDays)->startOfDay();
    }

    // Scope: Antrian dengan Priority Scheduling (Urgency DESC, FCFS ASC)
    public function scopePriorityQueue($query, ?int $deptId)
    {
        return $query
            ->whereIn('status', ['in_queue', 'assigned', 'in_progress'])
            ->where('destination_department_id', $deptId)
            ->orderBy('urgency_level', 'desc')
            ->orderBy('submitted_to_destination_at', 'asc');
    }

    // Scope: JO yang sudah completed untuk perhitungan metrik
    public function scopeCompletedForMetrics($query, ?int $deptId)
    {
        return $query
            ->where('status', 'completed')
            ->where('destination_department_id', $deptId)
            ->whereNotNull('submitted_to_destination_at')
            ->whereNotNull('completed_at')
            ->orderBy('completed_at', 'desc');
    }

    // === SCHEDULING METRICS (Ginting et al. 2025; Putra et al. 2024) ===

    /**
     * Burst Time (BT) — Durasi aktual pengerjaan dalam jam.
     * BT = started_processing_at → completed_at
     * Jika started_processing_at tidak tersedia, fallback ke 0.
     */
    public function getBurstTimeHoursAttribute(): ?float
    {
        if (!$this->started_processing_at || !$this->completed_at) {
            return null;
        }

        return round($this->started_processing_at->diffInMinutes($this->completed_at) / 60, 2);
    }

    /**
     * Turnaround Time (TAT) — Total waktu sejak masuk antrian hingga selesai (jam).
     * TAT = CT - AT = completed_at - submitted_to_destination_at
     */
    public function getTurnaroundTimeHoursAttribute(): ?float
    {
        if (!$this->submitted_to_destination_at || !$this->completed_at) {
            return null;
        }

        return round($this->submitted_to_destination_at->diffInMinutes($this->completed_at) / 60, 2);
    }

    /**
     * Waiting Time (WT) — Waktu menunggu di antrian sebelum dikerjakan (jam).
     * WT = TAT - BT
     */
    public function getWaitingTimeHoursAttribute(): ?float
    {
        $tat = $this->turnaround_time_hours;
        $bt  = $this->burst_time_hours;

        if (is_null($tat) || is_null($bt)) {
            return null;
        }

        return round($tat - $bt, 2);
    }

    /**
     * Format durasi jam ke string yang mudah dibaca: "X hari Y jam" atau "X jam".
     */
    public static function formatDuration(?float $hours): string
    {
        if (is_null($hours)) {
            return '-';
        }

        if ($hours >= 24) {
            $days = floor($hours / 24);
            $remainingHours = round($hours - ($days * 24), 1);
            return $remainingHours > 0
                ? "{$days} hari {$remainingHours} jam"
                : "{$days} hari";
        }

        return round($hours, 2) . ' jam';
    }

    /**
     * Hitung Average Waiting Time (AWT) dari koleksi JO.
     * AWT = (1/n) * Σ WT_i
     */
    public static function calculateAWT($jobOrders): ?float
    {
        $waitingTimes = $jobOrders
            ->map(fn($jo) => $jo->waiting_time_hours)
            ->filter(fn($wt) => !is_null($wt));

        if ($waitingTimes->isEmpty()) {
            return null;
        }

        return round($waitingTimes->sum() / $waitingTimes->count(), 2);
    }

    /**
     * Hitung Average Turnaround Time (ATAT) dari koleksi JO.
     * ATAT = (1/n) * Σ TAT_i
     */
    public static function calculateATAT($jobOrders): ?float
    {
        $turnaroundTimes = $jobOrders
            ->map(fn($jo) => $jo->turnaround_time_hours)
            ->filter(fn($tat) => !is_null($tat));

        if ($turnaroundTimes->isEmpty()) {
            return null;
        }

        return round($turnaroundTimes->sum() / $turnaroundTimes->count(), 2);
    }

    // Scope: JO yang perlu aksi dari user
    public function scopePendingAction($query, User $user)
    {
        return match ($user->role) {
            'section_head' => $query->where(function ($q) use ($user) {
                $q->where('status', 'pending_origin_section_head')
                    ->where('origin_department_id', $user->department_id)
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('status', 'in_queue')
                            ->where('destination_department_id', $user->department_id);
                    })
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('status', 'pending_destination_section_head')
                            ->where('destination_department_id', $user->department_id);
                    });
            }),
            'dept_head' => $query->where(function ($q) use ($user) {
                $q->where('status', 'pending_origin_dept_head')
                    ->where('origin_department_id', $user->department_id)
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('status', 'pending_destination_dept_head')
                            ->where('destination_department_id', $user->department_id);
                    });
            }),
            'team_leader' => $query->where('assigned_to_user_id', $user->id)
                ->whereIn('status', ['assigned', 'in_progress']),
            default => $query->whereRaw('1=0'),
        };
    }

    // Cek apakah sudah ditandatangani oleh role tertentu
    public function isSignedBy(string $signerRole): bool
    {
        return $this->signatures()
            ->where('signer_role', $signerRole)
            ->where('action', 'approved')
            ->exists();
    }

    // Ambil signature berdasarkan role
    public function getSignature(string $signerRole): ?JobOrderSignature
    {
        return $this->signatures()
            ->where('signer_role', $signerRole)
            ->where('action', 'approved')
            ->first();
    }
}
