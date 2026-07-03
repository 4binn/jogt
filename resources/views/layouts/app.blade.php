<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' . config('app.name', 'Job Order System') : config('app.name', 'Job Order System') }}</title>

    <!-- Fonts — Hanken Grotesk (Executive Precision) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=hanken-grotesk:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-slate-50">
    @php
        $badgeCount = 0;
        $authUser = auth()->user();
        if (auth()->check()) {
            if ($authUser->isAdmin()) {
                $badgeCount = \App\Models\JobOrder::where('destination_department_id', $authUser->department_id)
                    ->where('status', 'in_queue')
                    ->count();
            } elseif ($authUser->isTeamLeader()) {
                $badgeCount = $authUser->pendingJobOrdersCount();
            } else {
                $badgeCount = $authUser->pendingJobOrdersCount();
            }
        }

        // Counts for sub-menu badges
        $deptId = $authUser->department_id ?? null;
        $countTerbuka = $deptId ? \App\Models\JobOrder::where('status', 'in_queue')
            ->where(fn($q) => $q->where('origin_department_id', $deptId)->orWhere('destination_department_id', $deptId))
            ->count() : 0;
        $countDiproses = $deptId ? \App\Models\JobOrder::whereIn('status', ['assigned', 'in_progress'])
            ->where(fn($q) => $q->where('origin_department_id', $deptId)->orWhere('destination_department_id', $deptId))
            ->count() : 0;
        $countPending = $deptId ? \App\Models\JobOrder::whereIn('status', ['pending_origin_section_head', 'pending_origin_dept_head', 'pending_destination_section_head', 'pending_destination_dept_head'])
            ->where(fn($q) => $q->where('origin_department_id', $deptId)->orWhere('destination_department_id', $deptId))
            ->count() : 0;

        // Team Leader counts
        $countTlAssigned = 0;
        $countTlInProgress = 0;
        $countTlPending = 0;
        if ($authUser->isTeamLeader()) {
            $countTlAssigned = \App\Models\JobOrder::where('assigned_to_user_id', $authUser->id)->where('status', 'assigned')->count();
            $countTlInProgress = \App\Models\JobOrder::where('assigned_to_user_id', $authUser->id)->where('status', 'in_progress')->count();
            $countTlPending = \App\Models\JobOrder::where('assigned_to_user_id', $authUser->id)->whereIn('status', ['pending_destination_section_head', 'pending_destination_dept_head'])->count();
        }

        $isJobOrderSection = request()->routeIs('job-orders.*') && !request()->routeIs('job-orders.my-tasks*') && !request()->routeIs('job-orders.priority-queue');
        $isTlTaskSection = request()->routeIs('job-orders.my-tasks*') || (request()->routeIs('job-orders.show') && $authUser->isTeamLeader());

        $routeJobOrder = request()->route('jobOrder');
        $joStatus = $routeJobOrder instanceof \App\Models\JobOrder ? $routeJobOrder->status : null;
        $isShowingDetail = request()->routeIs('job-orders.show');

        // Active state checking helper variables
        // 1. Team Leader Task submenus
        $activeTlBaru = (request()->routeIs('job-orders.my-tasks') && !request()->routeIs('job-orders.my-tasks.*')) 
            || ($isShowingDetail && $authUser->isTeamLeader() && $joStatus === 'assigned');

        $activeTlDiproses = request()->routeIs('job-orders.my-tasks.diproses')
            || ($isShowingDetail && $authUser->isTeamLeader() && $joStatus === 'in_progress');

        $activeTlPending = request()->routeIs('job-orders.my-tasks.pending')
            || ($isShowingDetail && $authUser->isTeamLeader() && in_array($joStatus, ['pending_destination_section_head', 'pending_destination_dept_head']));

        $activeTlRiwayat = request()->routeIs('job-orders.my-tasks.riwayat')
            || ($isShowingDetail && $authUser->isTeamLeader() && $joStatus === 'completed');

        // 2. Admin Job Order submenus
        $activeAdminCreate = request()->routeIs('job-orders.create');
        $activeAdminMyOrders = request()->routeIs('job-orders.my-orders')
            || ($isShowingDetail && $authUser->isAdmin() && $joStatus !== 'completed');
        $activeAdminSelesai = request()->routeIs('job-orders.selesai')
            || ($isShowingDetail && $authUser->isAdmin() && $joStatus === 'completed');

        // 3. Non-TL, Non-Admin Job Order submenus
        $activeTerbuka = request()->routeIs('job-orders.terbuka')
            || ($isShowingDetail && !$authUser->isTeamLeader() && !$authUser->isAdmin() && $joStatus === 'in_queue');

        $activeDiproses = request()->routeIs('job-orders.diproses')
            || ($isShowingDetail && !$authUser->isTeamLeader() && !$authUser->isAdmin() && in_array($joStatus, ['assigned', 'in_progress']));

        $activePending = request()->routeIs('job-orders.pending')
            || ($isShowingDetail && !$authUser->isTeamLeader() && !$authUser->isAdmin() && in_array($joStatus, [
                'pending_origin_section_head',
                'pending_origin_dept_head',
                'pending_destination_section_head',
                'pending_destination_dept_head'
            ]));

        $activeSelesai = request()->routeIs('job-orders.selesai')
            || ($isShowingDetail && !$authUser->isTeamLeader() && !$authUser->isAdmin() && $joStatus === 'completed');

        $activeDitolak = request()->routeIs('job-orders.ditolak')
            || ($isShowingDetail && !$authUser->isTeamLeader() && !$authUser->isAdmin() && $joStatus === 'rejected');
    @endphp

    <div class="min-h-screen flex flex-col md:flex-row" x-data="{ mobileSidebarOpen: false, joMenuOpen: {{ $isJobOrderSection ? 'true' : 'false' }}, tlMenuOpen: {{ $isTlTaskSection ? 'true' : 'false' }}, logoutModalOpen: false }">

        {{-- ══════════════════════════════════════════
             SIDEBAR DESKTOP — Fixed
             ══════════════════════════════════════════ --}}
        <aside class="hidden md:flex flex-col w-64 bg-white border-r border-outline-variant/20 text-on-surface shrink-0 h-screen fixed top-0 left-0 z-30">
            <!-- Brand -->
            <div class="h-[72px] flex items-center px-6 gap-3 border-b border-outline-variant/20">
                <div class="w-10 h-10 rounded-xl bg-white border border-outline-variant/20 flex items-center justify-center p-1.5 shrink-0 shadow-sm">
                    <x-application-logo class="w-full h-full object-contain" />
                </div>
                <div>
                    <span class="block text-[14px] font-semibold text-on-surface leading-tight tracking-[-0.01em]">Sistem Job Order</span>
                    <span class="block text-[11px] text-on-surface-variant tracking-wide mt-0.5">PT Gajah Tunggal Tbk</span>
                </div>
            </div>



            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.05em] px-6 mt-6 mb-2">Menu Utama</p>

            <!-- Navigation -->
            <nav class="flex-1 min-h-0 px-3 space-y-0.5 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Tugas Kerja — Hanya Team Leader --}}
                @if($authUser->isTeamLeader())
                <div>
                    <button @click="tlMenuOpen = !tlMenuOpen" class="sidebar-link w-full justify-between {{ $isTlTaskSection ? 'active' : '' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                            </svg>
                            <span>Tugas Kerja</span>
                        </div>
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="tlMenuOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <div x-show="tlMenuOpen" x-collapse class="ml-5 pl-3 border-l border-outline-variant/20 space-y-0.5 mt-0.5">
                        <a href="{{ route('job-orders.my-tasks') }}" class="sidebar-link text-[13px] {{ $activeTlBaru ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span class="flex-1">Tugas Baru</span>
                            @if($countTlAssigned > 0)
                                <span class="bg-indigo-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTlAssigned }}</span>
                            @endif
                        </a>
                        <a href="{{ route('job-orders.my-tasks.diproses') }}" class="sidebar-link text-[13px] {{ $activeTlDiproses ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span class="flex-1">Diproses</span>
                            @if($countTlInProgress > 0)
                                <span class="bg-purple-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTlInProgress }}</span>
                            @endif
                        </a>
                        <a href="{{ route('job-orders.my-tasks.pending') }}" class="sidebar-link text-[13px] {{ $activeTlPending ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="flex-1">Pending</span>
                            @if($countTlPending > 0)
                                <span class="bg-yellow-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTlPending }}</span>
                            @endif
                        </a>
                        <a href="{{ route('job-orders.my-tasks.riwayat') }}" class="sidebar-link text-[13px] {{ $activeTlRiwayat ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Riwayat Kerja</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- Job Order Menu — Admin has Selesai, Create, and My Orders as submenus --}}
                @if($authUser->isAdmin())
                <div>
                    <button @click="joMenuOpen = !joMenuOpen" class="sidebar-link w-full justify-between {{ $isJobOrderSection ? 'active' : '' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Job Order</span>
                        </div>
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="joMenuOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <div x-show="joMenuOpen" x-collapse class="ml-5 pl-3 border-l border-outline-variant/20 space-y-0.5 mt-0.5">
                        <a href="{{ route('job-orders.create') }}" class="sidebar-link text-[13px] {{ $activeAdminCreate ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Buat Job Order</span>
                        </a>
                        <a href="{{ route('job-orders.my-orders') }}" class="sidebar-link text-[13px] {{ $activeAdminMyOrders ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                            </svg>
                            <span>Job Order Saya</span>
                        </a>
                        <a href="{{ route('job-orders.selesai') }}" class="sidebar-link text-[13px] {{ $activeAdminSelesai ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Selesai</span>
                        </a>
                    </div>
                </div>
                @elseif(!$authUser->isTeamLeader())
                <div>
                    <button @click="joMenuOpen = !joMenuOpen" class="sidebar-link w-full justify-between {{ $isJobOrderSection ? 'active' : '' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Job Order</span>
                        </div>
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="joMenuOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <div x-show="joMenuOpen" x-collapse class="ml-5 pl-3 border-l border-outline-variant/20 space-y-0.5 mt-0.5">
                        <a href="{{ route('job-orders.terbuka') }}" class="sidebar-link text-[13px] {{ $activeTerbuka ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <span class="flex-1">Terbuka</span>
                            @if($countTerbuka > 0)
                                <span class="bg-blue-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTerbuka }}</span>
                            @endif
                        </a>
                        <a href="{{ route('job-orders.diproses') }}" class="sidebar-link text-[13px] {{ $activeDiproses ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span class="flex-1">Diproses</span>
                            @if($countDiproses > 0)
                                <span class="bg-purple-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countDiproses }}</span>
                            @endif
                        </a>
                        <a href="{{ route('job-orders.pending') }}" class="sidebar-link text-[13px] {{ $activePending ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="flex-1">Pending</span>
                            @if($countPending > 0)
                                <span class="bg-yellow-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countPending }}</span>
                            @endif
                        </a>
                        <a href="{{ route('job-orders.selesai') }}" class="sidebar-link text-[13px] {{ $activeSelesai ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Selesai</span>
                        </a>
                        <a href="{{ route('job-orders.ditolak') }}" class="sidebar-link text-[13px] {{ $activeDitolak ? 'active' : '' }}">
                            <svg class="w-[16px] h-[16px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            <span>Ditolak</span>
                        </a>
                    </div>
                </div>
                @endif


            </nav>

            <!-- Bottom -->
            <div class="px-3 py-4 border-t border-outline-variant/20 space-y-0.5">
                <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Profil Saya</span>
                </a>
                <button type="button" @click="logoutModalOpen = true" class="w-full sidebar-link text-left !text-red-600 hover:!text-red-700 hover:!bg-red-50 cursor-pointer">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </div>
        </aside>

        {{-- ══════════════════════════════════════════
             MOBILE HEADER
             ══════════════════════════════════════════ --}}
        <header class="md:hidden flex items-center justify-between h-16 bg-white border-b border-outline-variant/20 text-on-surface px-4 sticky top-0 z-40">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-white border border-outline-variant/20 flex items-center justify-center p-1 shrink-0">
                    <x-application-logo class="w-full h-full object-contain" />
                </div>
                <div>
                    <span class="block text-xs font-semibold text-on-surface leading-tight">Sistem Job Order</span>
                    <span class="block text-[9px] text-on-surface-variant leading-none">PT Gajah Tunggal Tbk</span>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($badgeCount > 0)
                    <span class="bg-red-500 text-white text-[9px] font-bold rounded-full w-5 h-5 flex items-center justify-center shrink-0">{{ $badgeCount }}</span>
                @endif
                <button @click="mobileSidebarOpen = true" class="p-1 rounded-lg text-outline hover:text-on-surface">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </header>

        {{-- ══════════════════════════════════════════
             MOBILE DRAWER
             ══════════════════════════════════════════ --}}
        <div x-show="mobileSidebarOpen" class="md:hidden fixed inset-0 z-50 overflow-hidden" style="display: none;">
            <div class="absolute inset-0 bg-on-surface/50 backdrop-blur-sm" @click="mobileSidebarOpen = false" x-show="mobileSidebarOpen" x-transition.opacity></div>
            <div class="absolute inset-y-0 left-0 w-64 max-w-full flex">
                <div class="w-64 bg-white border-r border-outline-variant/20 text-on-surface flex flex-col min-h-full shadow-2xl"
                     x-show="mobileSidebarOpen"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="-translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in duration-200 transform"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full">
                    <div class="h-16 flex items-center justify-between px-6 border-b border-outline-variant/20">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-white border border-outline-variant/20 flex items-center justify-center p-1 shrink-0">
                                <x-application-logo class="w-full h-full object-contain" />
                            </div>
                            <span class="text-xs font-semibold text-on-surface">Sistem Job Order</span>
                        </div>
                        <button @click="mobileSidebarOpen = false" class="p-1 text-outline hover:text-on-surface">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="px-6 py-4 border-b border-outline-variant/20 flex items-center gap-3">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" class="w-8 h-8 rounded-full object-cover shrink-0 shadow-sm border border-slate-100" alt="{{ auth()->user()->name }}">
                        @else
                            <div class="w-8 h-8 rounded-full bg-[#2563eb] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="block text-xs font-bold text-slate-800 truncate">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] text-slate-400 font-medium truncate">{{ auth()->user()->role_label }} - {{ auth()->user()->department?->code }}</span>
                        </div>
                    </div>

                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.05em] px-6 mt-4 mb-2">Menu Utama</p>

                    <nav class="flex-1 min-h-0 px-3 space-y-0.5 overflow-y-auto">
                        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Dashboard</span>
                        </a>

                        @if($authUser->isTeamLeader())
                        <div x-data="{ mobileTlOpen: {{ $isTlTaskSection ? 'true' : 'false' }} }">
                            <button @click="mobileTlOpen = !mobileTlOpen" class="sidebar-link w-full justify-between {{ $isTlTaskSection ? 'active' : '' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                                    </svg>
                                    <span>Tugas Kerja</span>
                                </div>
                                <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="mobileTlOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                            <div x-show="mobileTlOpen" x-collapse class="ml-5 pl-3 border-l border-outline-variant/20 space-y-0.5 mt-0.5">
                                <a href="{{ route('job-orders.my-tasks') }}" class="sidebar-link text-[13px] {{ $activeTlBaru ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span class="flex-1">Tugas Baru</span>
                                    @if($countTlAssigned > 0)<span class="bg-indigo-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTlAssigned }}</span>@endif
                                </a>
                                <a href="{{ route('job-orders.my-tasks.diproses') }}" class="sidebar-link text-[13px] {{ $activeTlDiproses ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span class="flex-1">Diproses</span>
                                    @if($countTlInProgress > 0)<span class="bg-purple-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTlInProgress }}</span>@endif
                                </a>
                                <a href="{{ route('job-orders.my-tasks.pending') }}" class="sidebar-link text-[13px] {{ $activeTlPending ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span class="flex-1">Pending</span>
                                    @if($countTlPending > 0)<span class="bg-yellow-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTlPending }}</span>@endif
                                </a>
                                <a href="{{ route('job-orders.my-tasks.riwayat') }}" class="sidebar-link text-[13px] {{ $activeTlRiwayat ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span>Riwayat Kerja</span>
                                </a>
                            </div>
                        </div>
                        @endif

                        @if($authUser->isAdmin())
                        <div x-data="{ mobileJoOpen: {{ $isJobOrderSection ? 'true' : 'false' }} }">
                            <button @click="mobileJoOpen = !mobileJoOpen" class="sidebar-link w-full justify-between {{ $isJobOrderSection ? 'active' : '' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Job Order</span>
                                </div>
                                <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="mobileJoOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                            <div x-show="mobileJoOpen" x-collapse class="ml-5 pl-3 border-l border-outline-variant/20 space-y-0.5 mt-0.5">
                                <a href="{{ route('job-orders.create') }}" class="sidebar-link text-[13px] {{ $activeAdminCreate ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span>Buat Job Order</span>
                                </a>
                                <a href="{{ route('job-orders.my-orders') }}" class="sidebar-link text-[13px] {{ $activeAdminMyOrders ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span>Job Order Saya</span>
                                </a>
                                <a href="{{ route('job-orders.selesai') }}" class="sidebar-link text-[13px] {{ $activeAdminSelesai ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span>Selesai</span>
                                </a>
                            </div>
                        </div>
                        @elseif(!$authUser->isTeamLeader())
                        <div x-data="{ mobileJoOpen: {{ $isJobOrderSection ? 'true' : 'false' }} }">
                            <button @click="mobileJoOpen = !mobileJoOpen" class="sidebar-link w-full justify-between {{ $isJobOrderSection ? 'active' : '' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Job Order</span>
                                </div>
                                <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="mobileJoOpen ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                            <div x-show="mobileJoOpen" x-collapse class="ml-5 pl-3 border-l border-outline-variant/20 space-y-0.5 mt-0.5">
                                <a href="{{ route('job-orders.terbuka') }}" class="sidebar-link text-[13px] {{ $activeTerbuka ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span class="flex-1">Terbuka</span>
                                    @if($countTerbuka > 0)<span class="bg-blue-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countTerbuka }}</span>@endif
                                </a>
                                <a href="{{ route('job-orders.diproses') }}" class="sidebar-link text-[13px] {{ $activeDiproses ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span class="flex-1">Diproses</span>
                                    @if($countDiproses > 0)<span class="bg-purple-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countDiproses }}</span>@endif
                                </a>
                                <a href="{{ route('job-orders.pending') }}" class="sidebar-link text-[13px] {{ $activePending ? 'active' : '' }}" @click="mobileSidebarOpen = false">
                                    <span class="flex-1">Pending</span>
                                    @if($countPending > 0)<span class="bg-yellow-500 text-white text-[9px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center shrink-0 px-1">{{ $countPending }}</span>@endif
                                </a>
                                <a href="{{ route('job-orders.selesai') }}" class="sidebar-link text-[13px] {{ $activeSelesai ? 'active' : '' }}" @click="mobileSidebarOpen = false"><span>Selesai</span></a>
                                <a href="{{ route('job-orders.ditolak') }}" class="sidebar-link text-[13px] {{ $activeDitolak ? 'active' : '' }}" @click="mobileSidebarOpen = false"><span>Ditolak</span></a>
                            </div>
                        </div>
                        @endif


                    </nav>

                    <div class="px-3 py-4 border-t border-outline-variant/20 space-y-0.5">
                        <a href="{{ route('profile.edit') }}" class="sidebar-link" @click="mobileSidebarOpen = false">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>Profil Saya</span>
                        </a>
                        <button type="button" @click="logoutModalOpen = true; mobileSidebarOpen = false" class="w-full sidebar-link text-left !text-red-600 hover:!text-red-700 hover:!bg-red-50 cursor-pointer">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             MAIN CONTENT
             ══════════════════════════════════════════ --}}
        <main class="flex-1 min-w-0 flex flex-col md:pl-64">
            <!-- Page Header -->
            <header class="sticky top-16 md:top-0 z-20 bg-slate-50/90 backdrop-blur-md border-b border-slate-200/50 py-4 px-gutter">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        @isset($title)
                            <h1 class="text-[24px] sm:text-[32px] font-semibold text-on-surface tracking-[-0.01em] leading-[40px]">{{ $title }}</h1>
                        @else
                            <h1 class="text-[24px] sm:text-[32px] font-semibold text-on-surface tracking-[-0.01em] leading-[40px]">Dashboard</h1>
                        @endisset
                        @isset($subtitle)
                            <p class="text-[14px] text-on-surface-variant mt-1">{{ $subtitle }}</p>
                        @else
                            <p class="text-[14px] text-on-surface-variant mt-1">Selamat datang kembali, {{ auth()->user()->name }}</p>
                        @endisset
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-right min-w-0">
                            <span class="block text-[14px] font-bold text-slate-800 truncate leading-tight">{{ auth()->user()->name }}</span>
                            <span class="block text-[11px] text-slate-400 font-medium truncate mt-0.5">{{ auth()->user()->role_label }} - {{ auth()->user()->department?->code }}</span>
                        </div>
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" class="w-10 h-10 rounded-full object-cover shrink-0 shadow-sm border border-slate-100" alt="{{ auth()->user()->name }}">
                        @else
                            <div class="w-10 h-10 rounded-full bg-[#2563eb] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="flex-1 p-gutter">
                {{-- Flash --}}
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200/80 rounded-card p-4 text-sm text-green-700 flex items-center gap-3 shadow-ambient">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200/80 rounded-card p-4 text-sm text-red-700 flex items-center gap-3 shadow-ambient">
                        <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>

        <!-- Logout Confirmation Modal -->
        <div x-show="logoutModalOpen" 
             class="fixed inset-0 z-50 overflow-y-auto" 
             style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
             
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="logoutModalOpen = false"></div>

            <!-- Modal Container -->
            <div class="flex min-h-screen items-center justify-center p-4">
                <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl border border-slate-100 transform transition-all"
                     x-show="logoutModalOpen"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200 transform"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-4">
                    
                    <div class="text-center">
                        <!-- Icon -->
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600 mb-4">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        
                        <h3 class="text-lg font-bold text-slate-800">Konfirmasi Keluar</h3>
                        <p class="mt-2 text-sm text-slate-500">Apakah Anda yakin ingin keluar dari sistem Job Order?</p>
                    </div>
                    
                    <div class="mt-6 flex gap-3">
                        <button type="button" 
                                @click="logoutModalOpen = false" 
                                class="flex-1 rounded-xl border border-slate-200 bg-white py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" 
                                    class="w-full rounded-xl bg-red-600 py-2.5 text-sm font-semibold text-white hover:bg-red-700 active:bg-red-800 transition-colors shadow-lg shadow-red-100">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
