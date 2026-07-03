<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\JobOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $deptId = $user->department_id;

        // Statistik umum
        $stats = [];

        // ═══ ADMIN DASHBOARD ═══
        if ($user->isAdmin()) {
            $stats['total_sent']      = JobOrder::where('origin_department_id', $deptId)->count();
            $stats['total_received']  = JobOrder::where('destination_department_id', $deptId)->count();
            $stats['in_queue']        = JobOrder::where('destination_department_id', $deptId)
                                            ->where('status', 'in_queue')->count();
            $stats['in_progress']     = JobOrder::where('destination_department_id', $deptId)
                                            ->whereIn('status', ['assigned', 'in_progress'])->count();
            $stats['completed']       = JobOrder::where('destination_department_id', $deptId)
                                            ->where('status', 'completed')->count();
            $stats['pending_my_dept'] = JobOrder::where('origin_department_id', $deptId)
                                            ->whereIn('status', [
                                                'pending_origin_section_head',
                                                'pending_origin_dept_head',
                                            ])->count();

            // Job Order yang dibuat oleh Admin ini
            $myJobs = JobOrder::where('created_by', $user->id)
                ->with(['originDepartment', 'destinationDepartment', 'creator', 'items', 'assignedTeamLeader'])
                ->latest()
                ->paginate(5);

            return view('dashboards.admin', compact('stats', 'myJobs', 'user'));
        }

        // ═══ TEAM LEADER DASHBOARD ═══
        if ($user->isTeamLeader()) {
            $stats['assigned']    = JobOrder::where('assigned_to_user_id', $user->id)->where('status', 'assigned')->count();
            $stats['in_progress'] = JobOrder::where('assigned_to_user_id', $user->id)->where('status', 'in_progress')->count();
            $stats['completed']   = JobOrder::where('assigned_to_user_id', $user->id)->where('status', 'completed')->count();
            $stats['pending']     = JobOrder::where('assigned_to_user_id', $user->id)
                                        ->whereIn('status', ['pending_destination_section_head', 'pending_destination_dept_head'])->count();
            $stats['total']       = JobOrder::where('assigned_to_user_id', $user->id)->count();

            // Tugas aktif TL
            $activeTasks = JobOrder::where('assigned_to_user_id', $user->id)
                ->whereIn('status', ['assigned', 'in_progress'])
                ->with(['originDepartment', 'destinationDepartment', 'creator', 'items'])
                ->orderBy('urgency_level', 'desc')
                ->orderBy('created_at', 'asc')
                ->get();

            return view('dashboards.team_leader', compact('stats', 'activeTasks', 'user'));
        }

        // ═══ SECTION HEAD & DEPT HEAD DASHBOARD ═══
        $pendingApprovals = JobOrder::pendingAction($user)
            ->with(['originDepartment', 'destinationDepartment', 'creator', 'assignedTeamLeader'])
            ->orderBy('urgency_level', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();

        $stats['pending_count']   = $pendingApprovals->count();
        $stats['total_processed'] = JobOrder::whereHas('signatures', fn($q) => $q->where('user_id', $user->id))->count();

        // Scoped department stats
        $stats['total_sent']  = JobOrder::where('origin_department_id', $deptId)->count();
        $stats['in_queue']    = JobOrder::where('destination_department_id', $deptId)
                                    ->where('status', 'in_queue')->count();
        $stats['in_progress'] = JobOrder::where('destination_department_id', $deptId)
                                    ->whereIn('status', ['assigned', 'in_progress'])->count();
        $stats['completed']   = JobOrder::where('destination_department_id', $deptId)
                                    ->where('status', 'completed')->count();

        $viewName = $user->isSectionHead() ? 'dashboards.section_head' : 'dashboards.dept_head';
        return view($viewName, compact('stats', 'pendingApprovals', 'user'));
    }
}
