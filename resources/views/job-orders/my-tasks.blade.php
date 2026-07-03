<x-app-layout>
    <x-slot name="title">{{ $pageTitle ?? 'Tugas Saya' }}</x-slot>
    <x-slot name="subtitle">Daftar Job Order yang ditugaskan kepada Anda</x-slot>

    @php
        $urgencyColors = [1 => 'bg-gray-100 text-gray-700', 2 => 'bg-blue-100 text-blue-700', 3 => 'bg-orange-100 text-orange-700', 4 => 'bg-red-100 text-red-700'];
        $urgencyLabels = [1 => 'Rendah', 2 => 'Sedang', 3 => 'Tinggi', 4 => 'Kritis'];
        $statusColors  = [
            'assigned' => 'bg-indigo-100 text-indigo-800',
            'in_progress' => 'bg-purple-100 text-purple-800',
            'pending_destination_section_head' => 'bg-orange-100 text-orange-800',
            'pending_destination_dept_head' => 'bg-orange-100 text-orange-800',
            'completed' => 'bg-green-100 text-green-800',
        ];
    @endphp

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['assigned'] }}</p>
                    <p class="text-xs text-slate-500">Baru Ditugaskan</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['in_progress'] }}</p>
                    <p class="text-xs text-slate-500">Sedang Dikerjakan</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['pending'] }}</p>
                    <p class="text-xs text-slate-500">Menunggu TTD</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $stats['completed'] }}</p>
                    <p class="text-xs text-slate-500">Selesai</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Search --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-5">
        <form method="GET" class="flex items-end gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nomor JO atau deskripsi..."
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
            </div>
            <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors">Cari</button>
            @if($search ?? false)
                <a href="{{ request()->url() }}" class="text-sm text-slate-400 hover:text-slate-600 underline py-2">Reset</a>
            @endif
        </form>
    </div>

    {{-- Task Cards --}}
    <div class="space-y-3">
        @forelse($jobOrders as $jo)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition-shadow {{ $jo->urgency_level === 4 ? 'border-l-4 border-l-red-500' : ($jo->urgency_level === 3 ? 'border-l-4 border-l-orange-400' : '') }}">
            <div class="p-5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    {{-- Left --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap mb-2">
                            <span class="font-bold text-slate-800 text-sm">{{ $jo->job_number }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $urgencyColors[$jo->urgency_level] }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5 shrink-0 bg-current"></span>
                                {{ $urgencyLabels[$jo->urgency_level] }}
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$jo->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $jo->status_label }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 mb-2">{{ Str::limit($jo->job_description, 150) }}</p>
                        <div class="flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-slate-400">
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                                Dari: <strong class="text-slate-600">{{ $jo->originDepartment?->name }}</strong>
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Oleh: {{ $jo->creator?->name }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $jo->job_date?->format('d/m/Y') }}
                            </span>
                            @if($jo->target_date)
                                <span class="inline-flex items-center gap-1 {{ $jo->target_date->isPast() && !in_array($jo->status, ['completed', 'pending_destination_section_head', 'pending_destination_dept_head']) ? 'text-red-500 font-semibold' : '' }}">
                                    <svg class="w-3.5 h-3.5 {{ $jo->target_date->isPast() && !in_array($jo->status, ['completed', 'pending_destination_section_head', 'pending_destination_dept_head']) ? 'text-red-500' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Target: {{ $jo->target_date->format('d/m/Y') }}
                                </span>
                            @endif
                            @if($jo->items->count() > 0)
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    {{ $jo->items->count() }} item
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Right — Actions --}}
                    <div class="flex items-center gap-2 shrink-0">
                        @if($jo->status === 'assigned')
                        <form method="POST" action="{{ route('job-orders.update-status', $jo) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="in_progress">
                            <button class="inline-flex items-center gap-1.5 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-xs font-semibold transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Mulai Kerjakan
                            </button>
                        </form>
                        @endif

                        @if($jo->status === 'in_progress')
                        <a href="{{ route('job-orders.show', $jo) }}" class="inline-flex items-center gap-1.5 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-xs font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tandai Selesai
                        </a>
                        @endif

                        <a href="{{ route('job-orders.show', $jo) }}" class="inline-flex items-center gap-1 text-primary hover:text-primary/80 px-3 py-2 rounded-xl text-xs font-semibold border border-slate-200 hover:bg-slate-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-12 text-center">
            <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <p class="text-slate-500 font-semibold">Belum ada tugas</p>
            <p class="text-sm text-slate-400 mt-1">Anda belum mendapatkan penugasan Job Order dari Section Head.</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($jobOrders->hasPages())
    <div class="mt-5">
        {{ $jobOrders->links() }}
    </div>
    @endif
</x-app-layout>
