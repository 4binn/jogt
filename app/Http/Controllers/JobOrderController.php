<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\JobOrder;
use App\Models\JobOrderItem;
use App\Models\JobOrderSignature;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobOrderNotification;

class JobOrderController extends Controller
{
    // ═════════════════════════════════════════
    //  DAFTAR JO — INDEX UTAMA (redirect)
    // ═════════════════════════════════════════
    public function index(Request $request)
    {
        $user = Auth::user();

        // Team Leader langsung ke Tugas Saya
        if ($user->isTeamLeader()) {
            return redirect()->route('job-orders.my-tasks');
        }

        // Admin langsung ke Selesai
        if ($user->isAdmin()) {
            return redirect()->route('job-orders.selesai');
        }

        return redirect()->route('job-orders.terbuka');
    }

    // ═════════════════════════════════════════
    //  SUB-MENU: TERBUKA (in_queue)
    // ═════════════════════════════════════════
    public function indexTerbuka(Request $request)
    {
        $user   = Auth::user();
        $deptId = $user->department_id;

        // Admin dan Team Leader tidak boleh akses menu ini
        abort_if($user->isAdmin() || $user->isTeamLeader(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator', 'assignedTeamLeader'])
            ->where('status', 'in_queue');

        // Filter: hanya JO yang relevan dengan dept user
        $query->where(function ($q) use ($deptId) {
            $q->where('origin_department_id', $deptId)
              ->orWhere('destination_department_id', $deptId);
        });

        // Hitung statistik tingkat urgensi untuk JO Terbuka di departemen ini
        $statsQuery = clone $query;
        $openStats = [
            4 => (clone $statsQuery)->where('urgency_level', 4)->count(),
            3 => (clone $statsQuery)->where('urgency_level', 3)->count(),
            2 => (clone $statsQuery)->where('urgency_level', 2)->count(),
            1 => (clone $statsQuery)->where('urgency_level', 1)->count(),
        ];

        // Algoritma Priority Scheduling
        $query->orderBy('urgency_level', 'desc')
              ->orderBy('submitted_to_destination_at', 'asc');

        $this->applyFilters($query, $request);

        $jobOrders = $query->paginate(15)->withQueryString();

        // Team Leaders untuk assign (hanya untuk SH pelaksana)
        $teamLeaders = [];
        if ($user->isSectionHead()) {
            $teamLeaders = User::where('role', 'team_leader')
                ->where('department_id', $deptId)
                ->get();
        }

        return view('job-orders.index', [
            'jobOrders'   => $jobOrders,
            'user'        => $user,
            'subMenu'     => 'terbuka',
            'pageTitle'   => 'Terbuka',
            'teamLeaders' => $teamLeaders,
            'openStats'   => $openStats,
        ]);
    }

    // ═════════════════════════════════════════
    //  SUB-MENU: DIPROSES (assigned, in_progress)
    // ═════════════════════════════════════════
    public function indexDiproses(Request $request)
    {
        $user   = Auth::user();
        $deptId = $user->department_id;

        abort_if($user->isAdmin() || $user->isTeamLeader(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator', 'assignedTeamLeader'])
            ->whereIn('status', ['assigned', 'in_progress']);

        $query->where(function ($q) use ($deptId) {
            $q->where('origin_department_id', $deptId)
              ->orWhere('destination_department_id', $deptId);
        });

        $query->orderBy('urgency_level', 'desc')
              ->orderBy('submitted_to_destination_at', 'asc');

        $this->applyFilters($query, $request);

        $jobOrders = $query->paginate(15)->withQueryString();

        return view('job-orders.index', [
            'jobOrders' => $jobOrders,
            'user'      => $user,
            'subMenu'   => 'diproses',
            'pageTitle'  => 'Diproses',
            'teamLeaders' => [],
        ]);
    }

    // ═════════════════════════════════════════
    //  SUB-MENU: PENDING (menunggu TTD)
    // ═════════════════════════════════════════
    public function indexPending(Request $request)
    {
        $user   = Auth::user();
        $deptId = $user->department_id;

        abort_if($user->isAdmin() || $user->isTeamLeader(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator'])
            ->whereIn('status', [
                'pending_origin_section_head',
                'pending_origin_dept_head',
                'pending_destination_section_head',
                'pending_destination_dept_head',
            ]);

        $query->where(function ($q) use ($deptId) {
            $q->where('origin_department_id', $deptId)
              ->orWhere('destination_department_id', $deptId);
        });

        $query->latest();

        $this->applyFilters($query, $request);

        $jobOrders = $query->paginate(15)->withQueryString();

        return view('job-orders.index', [
            'jobOrders' => $jobOrders,
            'user'      => $user,
            'subMenu'   => 'pending',
            'pageTitle'  => 'Pending',
            'teamLeaders' => [],
        ]);
    }

    // ═════════════════════════════════════════
    //  SUB-MENU: SELESAI (completed)
    // ═════════════════════════════════════════
    public function indexSelesai(Request $request)
    {
        $user   = Auth::user();
        $deptId = $user->department_id;

        abort_if($user->isTeamLeader(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator', 'assignedTeamLeader'])
            ->where('status', 'completed');

        $query->where(function ($q) use ($deptId) {
            $q->where('origin_department_id', $deptId)
              ->orWhere('destination_department_id', $deptId);
        });

        $query->latest('completed_at');

        $this->applyFilters($query, $request);

        $jobOrders = $query->paginate(15)->withQueryString();

        return view('job-orders.index', [
            'jobOrders' => $jobOrders,
            'user'      => $user,
            'subMenu'   => 'selesai',
            'pageTitle'  => 'Selesai',
            'teamLeaders' => [],
        ]);
    }

    // ═════════════════════════════════════════
    //  DOWNLOAD MASSAL JO SELESAI (PDF Gabungan)
    // ═════════════════════════════════════════
    public function bulkDownload(Request $request)
    {
        $user   = Auth::user();
        $deptId = $user->department_id;

        abort_if($user->isTeamLeader(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator', 'assignedTeamLeader', 'items', 'jobTypes', 'jobPurposes'])
            ->where('status', 'completed');

        $query->where(function ($q) use ($deptId) {
            $q->where('origin_department_id', $deptId)
              ->orWhere('destination_department_id', $deptId);
        });

        $this->applyFilters($query, $request);

        $jobOrders = $query->get();

        if ($jobOrders->isEmpty()) {
            return back()->with('error', 'Tidak ada Job Order selesai yang sesuai dengan kriteria filter.');
        }

        // Optimasi untuk pemrosesan PDF banyak halaman
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $pdf = app('dompdf.wrapper')->loadView('job-orders.bulk-pdf', compact('jobOrders'));
        
        $filename = 'Rekap_JO_Selesai_' . now()->format('Ymd_His') . '.pdf';
        
        return $pdf->download($filename);
    }

    // ═════════════════════════════════════════
    //  SUB-MENU: DITOLAK (rejected)
    // ═════════════════════════════════════════
    public function indexDitolak(Request $request)
    {
        $user   = Auth::user();
        $deptId = $user->department_id;

        abort_if($user->isAdmin() || $user->isTeamLeader(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator'])
            ->where('status', 'rejected');

        $query->where(function ($q) use ($deptId) {
            $q->where('origin_department_id', $deptId)
              ->orWhere('destination_department_id', $deptId);
        });

        $query->latest();

        $this->applyFilters($query, $request);

        $jobOrders = $query->paginate(15)->withQueryString();

        return view('job-orders.index', [
            'jobOrders' => $jobOrders,
            'user'      => $user,
            'subMenu'   => 'ditolak',
            'pageTitle'  => 'Ditolak',
            'teamLeaders' => [],
        ]);
    }

    // ═════════════════════════════════════════
    //  TUGAS SAYA (Team Leader)
    // ═════════════════════════════════════════
    public function myTasks(Request $request)
    {
        return $this->getMyTasksFiltered($request, ['assigned'], 'Tugas Baru', 'baru');
    }

    public function myTasksDiproses(Request $request)
    {
        return $this->getMyTasksFiltered($request, ['in_progress'], 'Tugas Diproses', 'diproses');
    }

    public function myTasksPending(Request $request)
    {
        return $this->getMyTasksFiltered($request, ['pending_destination_section_head', 'pending_destination_dept_head'], 'Tugas Pending', 'pending');
    }

    public function myTasksRiwayat(Request $request)
    {
        return $this->getMyTasksFiltered($request, ['completed'], 'Riwayat Kerja', 'riwayat');
    }

    private function getMyTasksFiltered(Request $request, array $statuses, string $pageTitle, string $subMenu)
    {
        $user = Auth::user();
        abort_unless($user->isTeamLeader(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator', 'items'])
            ->where('assigned_to_user_id', $user->id)
            ->whereIn('status', $statuses);

        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('job_number', 'like', "%{$search}%")
                  ->orWhere('job_description', 'like', "%{$search}%");
            });
        }

        $query->orderBy('urgency_level', 'desc')
              ->orderBy('created_at', 'asc');

        $jobOrders = $query->paginate(15)->withQueryString();

        // Stats
        $stats = [
            'assigned'    => JobOrder::where('assigned_to_user_id', $user->id)->where('status', 'assigned')->count(),
            'in_progress' => JobOrder::where('assigned_to_user_id', $user->id)->where('status', 'in_progress')->count(),
            'completed'   => JobOrder::where('assigned_to_user_id', $user->id)->where('status', 'completed')->count(),
            'pending'     => JobOrder::where('assigned_to_user_id', $user->id)->whereIn('status', ['pending_destination_section_head', 'pending_destination_dept_head'])->count(),
        ];

        return view('job-orders.my-tasks', compact('jobOrders', 'user', 'stats', 'search', 'pageTitle', 'subMenu'));
    }

    // ═════════════════════════════════════════
    //  JOB ORDER SAYA (Admin)
    // ═════════════════════════════════════════
    public function myOrders(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->isAdmin(), 403);

        $query = JobOrder::with(['originDepartment', 'destinationDepartment', 'creator', 'assignedTeamLeader'])
            ->where('created_by', $user->id);

        $query->latest();

        $this->applyFilters($query, $request);

        $jobOrders = $query->paginate(15)->withQueryString();

        return view('job-orders.index', [
            'jobOrders'   => $jobOrders,
            'user'        => $user,
            'subMenu'     => 'my-orders',
            'pageTitle'   => 'Job Order Saya',
            'teamLeaders' => [],
        ]);
    }

    // ═════════════════════════════════════════
    //  FORM BUAT JO BARU (Admin only)
    // ═════════════════════════════════════════
    public function create()
    {
        $user = Auth::user();
        abort_unless($user->isAdmin(), 403, 'Hanya Admin yang dapat membuat Job Order.');

        $departments = Department::where('is_active', true)
            ->where('id', '!=', $user->department_id)
            ->get();

        $nextNumber  = $this->generateJobNumber($user->department?->code ?? 'JO');
        $jobTypes    = \App\Models\JobType::all();
        $jobPurposes = \App\Models\JobPurpose::all();

        return view('job-orders.create', compact('departments', 'nextNumber', 'user', 'jobTypes', 'jobPurposes'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->isAdmin(), 403, 'Hanya Admin yang dapat membuat Job Order.');

        $validated = $request->validate([
            'job_number'                  => 'required|string|unique:job_orders,job_number',
            'destination_department_id'   => 'required|exists:departments,id',
            'job_description'             => 'required|string|max:1000',
            'cc'                          => 'nullable|string|max:100',
            'job_date'                    => 'required|date',
            'job_image'                   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'job_types'                   => 'required|array|min:1',
            'job_types.*'                 => 'exists:job_types,id',
            'purposes'                    => 'required|array|min:1',
            'purposes.*'                  => 'exists:job_purposes,id',
            'cep_no'                      => 'nullable|string|max:50',
            'attachment'                  => 'nullable|string|max:50',
            'dwg_no'                      => 'nullable|string|max:50',
            'machine_no'                  => 'nullable|string|max:50',
            'ejo_no'                      => 'nullable|string|max:50',
            'notes'                       => 'nullable|string|max:500',
            'items'                       => 'required|array|min:1',
            'items.*.item_name'           => 'required|string|max:200',
            'items.*.quantity'            => 'required|numeric|min:0.01',
            'items.*.unit'                => 'nullable|string|max:50',
        ]);

        // Handle Image Upload
        $imagePath = null;
        if ($request->hasFile('job_image')) {
            $imagePath = $request->file('job_image')->store('job-orders', 'public');
        }

        // Tentukan tingkat urgensi secara otomatis berdasarkan input
        $jobOrderModel = new JobOrder();
        $urgencyLevel = $jobOrderModel->determineUrgencyLevel($request->input('job_types'), $request->input('purposes'));

        $jo = DB::transaction(function () use ($validated, $request, $user, $imagePath, $urgencyLevel) {
            $jo = JobOrder::create([
                ...$validated,
                'origin_department_id' => $user->department_id,
                'created_by'           => $user->id,
                'status'               => 'pending_origin_section_head',
                'image_path'           => $imagePath,
                'urgency_level'        => $urgencyLevel,
            ]);

            // Sync relations
            $jo->jobTypes()->sync($request->input('job_types'));
            $jo->jobPurposes()->sync($request->input('purposes'));

            // Simpan items
            foreach ($request->items as $index => $item) {
                if (!empty($item['item_name'])) {
                    JobOrderItem::create([
                        'job_order_id' => $jo->id,
                        'item_name'    => $item['item_name'],
                        'quantity'     => $item['quantity'],
                        'unit'         => $item['unit'] ?? null,
                        'description'  => $item['description'] ?? null,
                        'sort_order'   => $index,
                    ]);
                }
            }
            return $jo;
        });

        // Kirim email ke Section Head Pemohon (Origin Section Head) untuk meminta persetujuan / ttd
        $sectionHead = User::where('department_id', $user->department_id)
            ->where('role', 'section_head')
            ->first();
        if ($sectionHead && $sectionHead->email) {
            try {
                Mail::to($sectionHead->email)->send(new JobOrderNotification($jo, 'pending_signature', 'Section Head'));
            } catch (\Exception $e) {
                logger()->error("Gagal mengirim email store JO: " . $e->getMessage());
            }
        }

        return redirect()->route('dashboard')
            ->with('success', 'Job Order berhasil dibuat dan dikirim ke Section Head untuk persetujuan.');
    }

    // ═════════════════════════════════════════
    //  DETAIL JO
    // ═════════════════════════════════════════
    public function show(JobOrder $jobOrder)
    {
        $user = Auth::user();

        // Team Leader hanya bisa lihat JO yang ditugaskan kepadanya
        if ($user->isTeamLeader()) {
            abort_unless($jobOrder->assigned_to_user_id === $user->id, 403, 'Anda tidak memiliki akses ke Job Order ini.');
        }

        // Admin hanya bisa lihat JO yang selesai (completed) atau dibuat olehnya
        if ($user->isAdmin()) {
            abort_unless($jobOrder->status === 'completed' || $jobOrder->created_by === $user->id, 403, 'Anda hanya memiliki akses untuk melihat Job Order yang telah selesai atau yang Anda buat.');
        }

        $jobOrder->load(['originDepartment', 'destinationDepartment', 'creator', 'items', 'signatures.user', 'jobTypes', 'jobPurposes', 'assignedTeamLeader']);

        // Team Leaders untuk assign (untuk SH pelaksana)
        $teamLeaders = [];
        if ($user->isSectionHead() && $user->department_id === $jobOrder->destination_department_id && $jobOrder->status === 'in_queue') {
            $teamLeaders = User::where('role', 'team_leader')
                ->where('department_id', $user->department_id)
                ->get();
        }

        return view('job-orders.show', compact('jobOrder', 'user', 'teamLeaders'));
    }

    // ═════════════════════════════════════════
    //  SH PELAKSANA ACCEPT JO
    // ═════════════════════════════════════════
    public function acceptJobOrder(Request $request, JobOrder $jobOrder)
    {
        $user   = Auth::user();
        $action = $request->input('action', 'accepted'); // accepted | rejected

        abort_unless($user->isSectionHead(), 403);
        abort_unless($user->department_id === $jobOrder->destination_department_id, 403);
        abort_unless($jobOrder->status === 'in_queue', 422, 'Status JO tidak valid untuk aksi ini.');

        if ($action === 'rejected') {
            $request->validate(['notes' => 'required|string|max:500']);
            $jobOrder->update([
                'status'           => 'rejected',
                'rejection_reason' => $request->input('notes'),
            ]);
            return back()->with('success', 'Job Order telah ditolak.');
        }

        // Accepted — JO tetap in_queue, menunggu assign TL
        // Tidak ada perubahan status, hanya konfirmasi accept
        return back()->with('success', 'Job Order diterima. Silakan tugaskan ke Team Leader.');
    }

    // ═════════════════════════════════════════
    //  SH PELAKSANA ASSIGN TEAM LEADER
    // ═════════════════════════════════════════
    public function assignTeamLeader(Request $request, JobOrder $jobOrder)
    {
        $user = Auth::user();

        abort_unless($user->isSectionHead(), 403);
        abort_unless($user->department_id === $jobOrder->destination_department_id, 403);
        abort_unless($jobOrder->status === 'in_queue', 422, 'JO harus dalam status Antrian untuk ditugaskan.');

        $request->validate([
            'team_leader_id'  => 'required|exists:users,id',
            'signature_image' => 'required|string',
        ], [
            'signature_image.required' => 'Silakan tanda tangan terlebih dahulu pada pad.',
        ]);

        // Verifikasi TL dari departemen yang sama
        $teamLeader = User::where('id', $request->team_leader_id)
            ->where('role', 'team_leader')
            ->where('department_id', $user->department_id)
            ->firstOrFail();

        DB::transaction(function () use ($jobOrder, $user, $teamLeader, $request) {
            // Simpan Tanda Tangan Section Head Pelaksana
            JobOrderSignature::create([
                'job_order_id'    => $jobOrder->id,
                'user_id'         => $user->id,
                'signer_role'     => 'destination_section_head',
                'action'          => 'approved',
                'notes'           => $request->input('notes'),
                'signature_image' => $request->input('signature_image'),
                'signed_at'       => now(),
            ]);

            // Update status dan assign Team Leader
            $jobOrder->update([
                'assigned_to_user_id' => $teamLeader->id,
                'status'              => 'assigned',
            ]);
        });

        // Kirim email penugasan ke Team Leader terpilih
        if ($teamLeader && $teamLeader->email) {
            try {
                Mail::to($teamLeader->email)->send(new JobOrderNotification($jobOrder, 'assigned_to_tl', 'Team Leader'));
            } catch (\Exception $e) {
                logger()->error("Gagal mengirim email penugasan TL: " . $e->getMessage());
            }
        }

        return back()->with('success', "Job Order berhasil ditandatangani dan ditugaskan ke {$teamLeader->name}.");
    }

    // ═════════════════════════════════════════
    //  APPROVAL / TANDA TANGAN (SH & DH)
    // ═════════════════════════════════════════
    public function approve(Request $request, JobOrder $jobOrder)
    {
        $user   = Auth::user();
        $action = $request->input('action', 'approved'); // approved | rejected
        $notes  = $request->input('notes');

        $transitionMap = [
            'section_head' => [
                'pending_origin_section_head'      => ['role' => 'origin_section_head',      'next' => 'pending_origin_dept_head'],
                'pending_destination_section_head' => ['role' => 'destination_section_head', 'next' => 'pending_destination_dept_head'],
            ],
            'dept_head' => [
                'pending_origin_dept_head'      => ['role' => 'origin_dept_head',      'next' => 'in_queue'],
                'pending_destination_dept_head' => ['role' => 'destination_dept_head', 'next' => 'completed'],
            ],
        ];

        $transition = $transitionMap[$user->role][$jobOrder->status] ?? null;

        abort_unless(!empty($transition), 403, 'Anda tidak berhak melakukan aksi ini.');

        // Validasi departemen
        $this->authorizeApproval($user, $jobOrder);

        if ($action === 'approved') {
            $request->validate([
                'signature_image' => 'required|string',
            ], [
                'signature_image.required' => 'Silakan tanda tangan terlebih dahulu pada pad.',
            ]);
        }

        $signatureImage = request()->input('signature_image');

        DB::transaction(function () use ($jobOrder, $user, $transition, $action, $notes, $signatureImage) {
            JobOrderSignature::create([
                'job_order_id'    => $jobOrder->id,
                'user_id'         => $user->id,
                'signer_role'     => $transition['role'],
                'action'          => $action,
                'notes'           => $notes,
                'signature_image' => $signatureImage ?: null,
                'signed_at'       => now(),
            ]);

            if ($action === 'rejected') {
                $jobOrder->update(['status' => 'rejected', 'rejection_reason' => $notes]);
                return;
            }

            $updates = ['status' => $transition['next']];

            // Jika bergerak ke in_queue, tandai kapan dikirim ke pelaksana
            if ($transition['next'] === 'in_queue') {
                $updates['submitted_to_destination_at'] = now();
                // Auto-hitung target penyelesaian berdasarkan algoritma Priority Scheduling
                $updates['target_date'] = $jobOrder->calculateTargetDate();
                // Hitung ulang priority score dengan target date yang baru
                $jobOrder->target_date = $updates['target_date'];
                $updates['priority_score'] = $jobOrder->calculatePriorityScore();
            }

            // Jika selesai sempurna
            if ($transition['next'] === 'completed') {
                $updates['completed_at'] = now();
            }

            $jobOrder->update($updates);
        });

        // Kirim notifikasi email berdasarkan status baru
        $statusAfter = $jobOrder->fresh()->status;

        if ($statusAfter === 'in_queue') {
            // Kirim email ke Section Head Pelaksana (Destination Section Head) untuk ditugaskan ke Team Leader
            $sectionHead = User::where('department_id', $jobOrder->destination_department_id)
                ->where('role', 'section_head')
                ->first();
            if ($sectionHead && $sectionHead->email) {
                try {
                    Mail::to($sectionHead->email)->send(new JobOrderNotification($jobOrder, 'needs_assignment', 'Section Head'));
                } catch (\Exception $e) {
                    logger()->error("Gagal mengirim email in_queue JO: " . $e->getMessage());
                }
            }
        } elseif ($statusAfter === 'pending_origin_dept_head') {
            // Kirim email ke Dept Head Pemohon (Origin Dept Head) untuk meminta persetujuan / ttd
            $deptHead = User::where('department_id', $jobOrder->origin_department_id)
                ->where('role', 'dept_head')
                ->first();
            if ($deptHead && $deptHead->email) {
                try {
                    Mail::to($deptHead->email)->send(new JobOrderNotification($jobOrder, 'pending_signature', 'Department Head'));
                } catch (\Exception $e) {
                    logger()->error("Gagal mengirim email pending_origin_dept_head JO: " . $e->getMessage());
                }
            }
        } elseif ($statusAfter === 'pending_destination_dept_head') {
            // Kirim email ke Dept Head Pelaksana (Destination Dept Head) untuk meminta persetujuan / ttd
            $deptHead = User::where('department_id', $jobOrder->destination_department_id)
                ->where('role', 'dept_head')
                ->first();
            if ($deptHead && $deptHead->email) {
                try {
                    Mail::to($deptHead->email)->send(new JobOrderNotification($jobOrder, 'pending_signature', 'Department Head'));
                } catch (\Exception $e) {
                    logger()->error("Gagal mengirim email pending_destination_dept_head JO: " . $e->getMessage());
                }
            }
        } elseif ($statusAfter === 'completed') {
            // Kirim email ke Section Head Pemohon (Origin Section Head) bahwa perbaikan telah selesai
            $sectionHead = User::where('department_id', $jobOrder->origin_department_id)
                ->where('role', 'section_head')
                ->first();
            if ($sectionHead && $sectionHead->email) {
                try {
                    Mail::to($sectionHead->email)->send(new JobOrderNotification($jobOrder, 'completed', 'Section Head'));
                } catch (\Exception $e) {
                    logger()->error("Gagal mengirim email completed JO (SH): " . $e->getMessage());
                }
            }
            // Kirim email ke Dept Head Pemohon (Origin Dept Head) bahwa perbaikan telah selesai
            $deptHead = User::where('department_id', $jobOrder->origin_department_id)
                ->where('role', 'dept_head')
                ->first();
            if ($deptHead && $deptHead->email) {
                try {
                    Mail::to($deptHead->email)->send(new JobOrderNotification($jobOrder, 'completed', 'Department Head'));
                } catch (\Exception $e) {
                    logger()->error("Gagal mengirim email completed JO (DH): " . $e->getMessage());
                }
            }
        }

        $message = $action === 'approved'
            ? 'Job Order berhasil ditandatangani dan diteruskan.'
            : 'Job Order telah ditolak.';

        return back()->with('success', $message);
    }

    // ═════════════════════════════════════════
    //  UPDATE STATUS OLEH TEAM LEADER
    // ═════════════════════════════════════════
    public function updateStatus(Request $request, JobOrder $jobOrder)
    {
        $user      = Auth::user();
        $newStatus = $request->input('status');

        abort_unless($user->isTeamLeader(), 403, 'Hanya Team Leader yang dapat mengupdate status.');
        abort_unless($jobOrder->assigned_to_user_id === $user->id, 403, 'JO ini tidak ditugaskan kepada Anda.');

        $allowedTransitions = [
            'assigned'    => ['in_progress'],
            'in_progress' => ['pending_destination_dept_head'],
        ];

        abort_unless(
            in_array($newStatus, $allowedTransitions[$jobOrder->status] ?? []),
            422, 'Transisi status tidak valid.'
        );

        $updates = ['status' => $newStatus];

        // Catat waktu mulai dikerjakan untuk perhitungan Burst Time
        if ($newStatus === 'in_progress') {
            $updates['started_processing_at'] = now();
        }

        // Validasi upload foto jika menandai selesai
        if ($newStatus === 'pending_destination_dept_head') {
            $request->validate([
                'work_photos'   => 'required|array|min:2',
                'work_photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            ], [
                'work_photos.required' => 'Dokumentasi foto hasil kerja wajib diunggah.',
                'work_photos.min'      => 'Harap unggah minimal 2 foto hasil kerja.',
                'work_photos.*.image'  => 'Berkas harus berupa gambar.',
                'work_photos.*.max'    => 'Ukuran gambar maksimal adalah 10MB.',
            ]);

            $paths = [];
            if ($request->hasFile('work_photos')) {
                foreach ($request->file('work_photos') as $file) {
                    $paths[] = $file->store('work-photos', 'public');
                }
            }
            $updates['work_images'] = $paths;
        }

        $jobOrder->update($updates);

        $labels = [
            'in_progress'                   => 'Status diubah: Sedang Dikerjakan',
            'pending_destination_dept_head' => 'Pekerjaan selesai! Dikirim ke Dept. Head untuk ditandatangani.',
        ];

        if ($newStatus === 'pending_destination_dept_head') {
            // Kirim email ke Dept Head Pelaksana (Destination Dept Head) untuk meminta persetujuan / ttd
            $deptHead = User::where('department_id', $jobOrder->destination_department_id)
                ->where('role', 'dept_head')
                ->first();
            if ($deptHead && $deptHead->email) {
                try {
                    Mail::to($deptHead->email)->send(new JobOrderNotification($jobOrder, 'pending_signature', 'Department Head'));
                } catch (\Exception $e) {
                    logger()->error("Gagal mengirim email pending_destination_dept_head JO dari TL: " . $e->getMessage());
                }
            }
            return redirect()->route('job-orders.show', $jobOrder)->with('success', $labels[$newStatus]);
        }

        return back()->with('success', $labels[$newStatus] ?? 'Status diperbarui.');
    }

    // ═════════════════════════════════════════
    //  EXPORT PDF
    // ═════════════════════════════════════════
    public function exportPdf(JobOrder $jobOrder)
    {
        $user = Auth::user();
        abort_if($user->isTeamLeader(), 403, 'Team Leader tidak memiliki akses ke dokumen PDF.');
        if ($user->isAdmin()) {
            abort_unless($jobOrder->status === 'completed' || $jobOrder->created_by === $user->id, 403, 'Anda hanya memiliki akses untuk melihat Job Order yang telah selesai atau yang Anda buat.');
        }

        $jobOrder->load(['originDepartment', 'destinationDepartment', 'creator', 'items', 'signatures.user', 'jobTypes', 'jobPurposes']);

        $pdf = app('dompdf.wrapper')
            ->loadView('job-orders.pdf', compact('jobOrder'))
            ->setPaper('a4', 'portrait');

        // Sanitasi karakter '/' agar nama file tidak error
        $safeNumber = preg_replace('/[\/\\\\]+/', '-', $jobOrder->job_number);

        return $pdf->download("JO-{$safeNumber}.pdf");
    }

    // ═════════════════════════════════════════
    //  PREVIEW PDF (tampilkan di browser)
    // ═════════════════════════════════════════
    public function previewPdf(JobOrder $jobOrder)
    {
        $user = Auth::user();
        abort_if($user->isTeamLeader(), 403, 'Team Leader tidak memiliki akses ke dokumen PDF.');
        if ($user->isAdmin()) {
            abort_unless($jobOrder->status === 'completed' || $jobOrder->created_by === $user->id, 403, 'Anda hanya memiliki akses untuk melihat Job Order yang telah selesai atau yang Anda buat.');
        }

        $jobOrder->load(['originDepartment', 'destinationDepartment', 'creator', 'items', 'signatures.user', 'jobTypes', 'jobPurposes']);

        $pdf = app('dompdf.wrapper')
            ->loadView('job-orders.pdf', compact('jobOrder'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream();
    }

    // ═════════════════════════════════════════
    //  ANTRIAN PRIORITAS (priority queue view)
    // ═════════════════════════════════════════
    public function priorityQueue()
    {
        $user   = Auth::user();
        $deptId = $user->department_id;

        abort_unless($user->isSectionHead(), 403);

        // Antrian aktif (in_queue + assigned + in_progress)
        $queue = JobOrder::priorityQueue($deptId)
            ->with(['originDepartment', 'creator', 'items', 'assignedTeamLeader'])
            ->get();

        // JO yang sudah completed untuk perhitungan metrik
        $completedJOs = JobOrder::completedForMetrics($deptId)
            ->with(['originDepartment'])
            ->get();

        // Hitung metrik rata-rata
        $awt  = JobOrder::calculateAWT($completedJOs);
        $atat = JobOrder::calculateATAT($completedJOs);
        $totalCompleted = $completedJOs->count();
        $metricsAvailable = $completedJOs->filter(fn($jo) => !is_null($jo->waiting_time_hours))->count();

        return view('job-orders.priority-queue', compact(
            'queue', 'user', 'completedJOs', 'awt', 'atat', 'totalCompleted', 'metricsAvailable'
        ));
    }

    // ═════════════════════════════════════════
    //  PRIVATE HELPERS
    // ═════════════════════════════════════════
    private function generateJobNumber(string $deptCode): string
    {
        $month = now()->format('m');
        $year  = now()->format('Y');
        $count = JobOrder::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->count() + 1;

        return sprintf('%s/%03d/%s/%s', $deptCode, $count, $month, $year);
    }

    private function authorizeApproval($user, JobOrder $jobOrder): void
    {
        $isOriginDept      = $user->department_id === $jobOrder->origin_department_id;
        $isDestinationDept = $user->department_id === $jobOrder->destination_department_id;

        $validRequests = [
            'pending_origin_section_head'      => $isOriginDept,
            'pending_origin_dept_head'         => $isOriginDept,
            'pending_destination_section_head' => $isDestinationDept,
            'pending_destination_dept_head'    => $isDestinationDept,
        ];

        abort_unless($validRequests[$jobOrder->status] ?? false, 403, 'Anda tidak berwenang.');
    }

    private function applyFilters($query, Request $request): void
    {
        $search  = $request->get('search');
        $urgency = $request->get('urgency');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('job_number', 'like', "%{$search}%")
                  ->orWhere('job_description', 'like', "%{$search}%");
            });
        }

        if ($urgency) {
            $query->where('urgency_level', $urgency);
        }

        // Filter Rentang Waktu (Harian, Mingguan, Bulanan, Tahunan)
        $timeRange = $request->get('time_range');
        if ($timeRange) {
            if ($timeRange === 'daily') {
                $date = $request->get('date', now()->format('Y-m-d'));
                $query->whereDate('created_at', $date);
            } elseif ($timeRange === 'weekly') {
                $weekStr = $request->get('week', now()->format('Y-\WW'));
                if (preg_match('/^(\d{4})-W(\d{2})$/', $weekStr, $matches)) {
                    $year = intval($matches[1]);
                    $week = intval($matches[2]);
                    
                    $dto = new \DateTime();
                    $dto->setISODate($year, $week);
                    $startOfWeek = $dto->format('Y-m-d 00:00:00');
                    $dto->modify('+6 days');
                    $endOfWeek = $dto->format('Y-m-d 23:59:59');
                    
                    $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                }
            } elseif ($timeRange === 'monthly') {
                $monthStr = $request->get('month', now()->format('Y-m'));
                if (preg_match('/^(\d{4})-(\d{2})$/', $monthStr, $matches)) {
                    $year = intval($matches[1]);
                    $month = intval($matches[2]);
                    $query->whereYear('created_at', $year)
                          ->whereMonth('created_at', $month);
                }
            } elseif ($timeRange === 'yearly') {
                $year = $request->get('year', now()->format('Y'));
                $query->whereYear('created_at', $year);
            }
        }
    }
}
