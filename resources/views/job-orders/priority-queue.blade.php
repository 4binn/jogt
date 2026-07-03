<x-app-layout>
    <x-slot name="title">Antrian Prioritas</x-slot>
    <x-slot name="subtitle">Job Order diurutkan secara otomatis</x-slot>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach([
            4 => ['bg-red-500', 'KRITIS', 'text-red-500/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>'],
            3 => ['bg-orange-500', 'TINGGI', 'text-orange-500/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>'],
            2 => ['bg-blue-500', 'SEDANG', 'text-blue-500/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 12m-9 0a9 9 0 1118 0 9 9 0 01-18 0 M12 12m-3 0a3 3 0 116 0 3 3 0 01-6 0"/>'],
            1 => ['bg-slate-400', 'RENDAH', 'text-slate-400/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>']
        ] as $level => [$bulletClass, $label, $watermarkColor, $svgPath])
            @php $count = $queue->where('urgency_level', $level)->count(); @endphp
            <div class="relative overflow-hidden bg-white border border-outline-variant/30 rounded-card p-5 shadow-ambient flex flex-col justify-between min-h-[110px]">
                <div>
                    <div class="flex items-center">
                        <span class="inline-block w-2 h-2 rounded-full {{ $bulletClass }} mr-2"></span>
                        <span class="text-[11px] font-bold text-outline uppercase tracking-wider">{{ $label }}</span>
                    </div>
                    <p class="text-[36px] font-bold text-on-surface leading-none mt-2">
                        {{ $count }}
                    </p>
                </div>
                {{-- Watermark Icon --}}
                <svg class="absolute right-4 bottom-4 w-12 h-12 {{ $watermarkColor }} pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    {!! $svgPath !!}
                </svg>
            </div>
        @endforeach
    </div>

    {{-- Section Header --}}
    <div class="flex items-center justify-between mb-4 mt-8">
        <div class="flex items-center gap-2">
            <h2 class="text-[18px] sm:text-[20px] font-semibold text-on-surface">Antrian Aktif</h2>
            <span class="bg-primary/10 text-primary px-2.5 py-0.5 rounded-full text-xs font-semibold">
                {{ $queue->count() }} JO
            </span>
        </div>
        <span class="text-xs text-on-surface-variant">Dept: <strong class="text-on-surface font-semibold">{{ auth()->user()->department?->name }}</strong></span>
    </div>

    @if($queue->isEmpty())
        <div class="bg-white border border-outline-variant/30 rounded-card p-10 shadow-ambient text-center flex flex-col items-center justify-center min-h-[200px]">
            <div class="w-16 h-16 bg-green-50 border border-green-100 rounded-full flex items-center justify-center mb-4 text-green-500 shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-base font-semibold text-on-surface mb-1">Antrian Kosong!</h3>
            <p class="text-sm text-on-surface-variant">Tidak ada Job Order dalam antrian departemen ini.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($queue as $rank => $jo)
                <div class="bg-white border border-outline-variant/30 rounded-card p-6 shadow-ambient hover:shadow-ambient-lg transition-all duration-300">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                        {{-- Rank Badge --}}
                        <div class="flex flex-col items-center gap-1.5 shrink-0 self-center sm:self-auto">
                            <div class="w-14 h-14 rounded-full flex items-center justify-center text-lg font-bold text-white shadow-md
                                        {{ $rank === 0 ? 'bg-red-600 shadow-red-200' :
                                           ($rank === 1 ? 'bg-orange-500 shadow-orange-200' :
                                           ($rank === 2 ? 'bg-amber-500 shadow-amber-200' : 'bg-slate-400 shadow-slate-100')) }}">
                                {{ $rank + 1 }}
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase
                                         {{ $rank === 0 ? 'text-red-600' :
                                            ($rank === 1 ? 'text-orange-500' :
                                            ($rank === 2 ? 'text-amber-500' : 'text-slate-500')) }}">
                                {{ $rank === 0 ? 'PRIORITAS' : ($rank === 1 ? 'KE-2' : ($rank === 2 ? 'KE-3' : 'ANTRIAN')) }}
                            </span>
                        </div>

                        {{-- Details --}}
                        <div class="flex-1 min-w-0 text-center sm:text-left">
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-2">
                                <span class="font-mono text-sm font-bold text-on-surface">{{ $jo->job_number }}</span>
                                
                                {{-- Urgency Badge --}}
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                             {{ $jo->urgency_level === 4 ? 'bg-red-50 text-red-700 border border-red-200' :
                                                ($jo->urgency_level === 3 ? 'bg-orange-50 text-orange-700 border border-orange-200' :
                                                ($jo->urgency_level === 2 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-50 text-slate-700 border border-slate-200')) }}">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                                 {{ $jo->urgency_level === 4 ? 'bg-red-500' :
                                                    ($jo->urgency_level === 3 ? 'bg-orange-500' :
                                                    ($jo->urgency_level === 2 ? 'bg-blue-500' : 'bg-slate-400')) }}"></span>
                                    {{ $jo->urgency_label }}
                                </span>

                                {{-- Status Badge --}}
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                             {{ $jo->status === 'in_progress' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $jo->status_label }}
                                </span>

                                @if($jo->target_date && $jo->target_date->isPast())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 animate-pulse">
                                        <svg class="w-3.5 h-3.5 text-red-800 mr-1 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        TERLAMBAT {{ abs($jo->target_date->diffInDays()) }} hari
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-[18px] sm:text-[20px] font-semibold text-on-surface mb-3 tracking-[-0.01em] leading-tight">
                                {{ $jo->job_description }}
                            </h3>

                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-5 gap-y-2 text-[13px] text-on-surface-variant mb-2">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-outline" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    {{ $jo->originDepartment->name }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-outline" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ $jo->creator->name }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-outline" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    {{ $jo->items->count() }} item
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-outline" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Masuk: {{ $jo->submitted_to_destination_at?->diffForHumans() ?? '-' }}
                                </span>
                            </div>

                             <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-5 gap-y-1 text-[13px] font-medium text-on-surface-variant">
                                @if($jo->target_date)
                                    <span class="flex items-center gap-1.5 {{ $jo->target_date->isPast() ? 'text-red-600 font-semibold' : '' }}">
                                        <svg class="w-4 h-4 {{ $jo->target_date->isPast() ? 'text-red-600' : 'text-outline' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        Target: {{ $jo->target_date->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col justify-center gap-3 shrink-0 w-full sm:w-auto self-stretch sm:self-center">
                            <a href="{{ route('job-orders.show', $jo) }}"
                               class="inline-flex items-center justify-center bg-primary hover:bg-primary/90 text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-sm transition-all duration-200">
                                Detail
                            </a>
                            <a href="{{ route('job-orders.export-pdf', $jo) }}"
                               class="inline-flex items-center justify-center bg-white border border-outline-variant hover:bg-slate-50 text-on-surface text-sm font-semibold px-6 py-2.5 rounded-xl transition-all duration-200 gap-2">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                PDF
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════════
         TABEL PERHITUNGAN METRIK — JO Completed
    ══════════════════════════════════════════════════════════════ --}}
    @if($completedJOs->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 mt-10">
            {{-- AWT Card --}}
            <div class="bg-white border border-outline-variant/30 rounded-card p-5 shadow-ambient flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center gap-2 text-primary font-semibold">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-[11px] font-bold uppercase tracking-wider">Avg. Waiting Time (AWT)</span>
                </div>
                <p class="text-[32px] font-bold text-on-surface mt-2 leading-none">
                    {{ $awt !== null ? \App\Models\JobOrder::formatDuration($awt) : '-' }}
                </p>
                <p class="text-xs text-on-surface-variant mt-2">
                    AWT = (1/n) × Σ WT<sub>i</sub>
                </p>
            </div>

            {{-- ATAT Card --}}
            <div class="bg-white border border-outline-variant/30 rounded-card p-5 shadow-ambient flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center gap-2 text-secondary font-semibold">
                    <svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span class="text-[11px] font-bold uppercase tracking-wider">Avg. Turnaround Time (ATAT)</span>
                </div>
                <p class="text-[32px] font-bold text-on-surface mt-2 leading-none">
                    {{ $atat !== null ? \App\Models\JobOrder::formatDuration($atat) : '-' }}
                </p>
                <p class="text-xs text-on-surface-variant mt-2">
                    ATAT = (1/n) × Σ TAT<sub>i</sub>
                </p>
            </div>

            {{-- Summary Card --}}
            <div class="bg-white border border-outline-variant/30 rounded-card p-5 shadow-ambient flex flex-col justify-between min-h-[120px]">
                <div class="flex items-center gap-2 text-outline font-semibold">
                    <svg class="w-5 h-5 text-outline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="text-[11px] font-bold uppercase tracking-wider">Data Metrik</span>
                </div>
                <p class="text-[32px] font-bold text-on-surface mt-2 leading-none">
                    {{ $metricsAvailable }}<span class="text-lg text-outline-variant">/{{ $totalCompleted }}</span>
                </p>
                <p class="text-xs text-on-surface-variant mt-2">JO dengan data metrik lengkap</p>
            </div>
        </div>

        <div class="bg-white border border-outline-variant/30 rounded-card shadow-ambient overflow-hidden">
            <div class="px-6 py-4 border-b border-outline-variant/20 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-on-surface flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Perhitungan Metrik Priority Scheduling
                    </h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Berdasarkan rumus: TAT = CT − AT &nbsp;|&nbsp; WT = TAT − BT &nbsp;|&nbsp; Referensi: Ginting et al. 2025
                    </p>
                </div>
                <span class="bg-primary/[0.08] text-primary text-xs font-semibold px-3 py-1 rounded-full">
                    {{ $totalCompleted }} JO Selesai
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant text-xs uppercase tracking-wider border-b border-outline-variant/20">
                            <th class="px-4 py-3 text-left font-semibold">No</th>
                            <th class="px-4 py-3 text-left font-semibold">Job Order</th>
                            <th class="px-4 py-3 text-left font-semibold">Prioritas</th>
                            <th class="px-4 py-3 text-center font-semibold">AT</th>
                            <th class="px-4 py-3 text-center font-semibold">BT</th>
                            <th class="px-4 py-3 text-center font-semibold">CT</th>
                            <th class="px-4 py-3 text-center font-semibold">TAT</th>
                            <th class="px-4 py-3 text-center font-semibold">WT</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/20">
                        @foreach($completedJOs as $idx => $jo)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3 text-on-surface-variant text-xs">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('job-orders.show', $jo) }}" class="text-primary hover:underline font-mono text-xs font-bold">
                                    {{ $jo->job_number }}
                                </a>
                                <p class="text-on-surface-variant text-xs truncate max-w-[200px]">{{ $jo->job_description }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="status-badge badge-urgency-{{ $jo->urgency_level }}">
                                    {{ $jo->urgency_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-on-surface-variant">
                                {{ $jo->submitted_to_destination_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-medium {{ $jo->burst_time_hours !== null ? 'text-on-surface' : 'text-outline-variant' }}">
                                {{ \App\Models\JobOrder::formatDuration($jo->burst_time_hours) }}
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-on-surface-variant">
                                {{ $jo->completed_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 text-xs font-semibold">
                                    {{ \App\Models\JobOrder::formatDuration($jo->turnaround_time_hours) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($jo->waiting_time_hours !== null)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-semibold">
                                    {{ \App\Models\JobOrder::formatDuration($jo->waiting_time_hours) }}
                                </span>
                                @else
                                <span class="text-outline-variant text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    {{-- Summary Footer --}}
                    <tfoot>
                        <tr class="bg-on-surface text-inverse-on-surface">
                            <td colspan="6" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">
                                Rata-rata (n = {{ $metricsAvailable }})
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-secondary text-white text-xs font-bold">
                                    ATAT: {{ \App\Models\JobOrder::formatDuration($atat) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-primary text-white text-xs font-bold">
                                    AWT: {{ \App\Models\JobOrder::formatDuration($awt) }}
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Rumus Keterangan --}}
            <div class="px-6 py-4 bg-slate-50 border-t border-outline-variant/20">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-on-surface-variant">
                    <div>
                        <p class="font-semibold text-on-surface mb-1">Rumus Perhitungan:</p>
                        <ul class="space-y-0.5">
                            <li>• <strong>TAT<sub>i</sub></strong> = CT<sub>i</sub> − AT<sub>i</sub> (Turnaround Time)</li>
                            <li>• <strong>WT<sub>i</sub></strong> = TAT<sub>i</sub> − BT<sub>i</sub> (Waiting Time)</li>
                            <li>• <strong>AWT</strong> = (1/n) × Σ WT<sub>i</sub> (Average Waiting Time)</li>
                            <li>• <strong>ATAT</strong> = (1/n) × Σ TAT<sub>i</sub> (Average Turnaround Time)</li>
                        </ul>
                    </div>
                    <div>
                        <p class="font-semibold text-on-surface mb-1">Keterangan:</p>
                        <ul class="space-y-0.5">
                            <li>• <strong>AT</strong> = Arrival Time (waktu masuk antrian)</li>
                            <li>• <strong>BT</strong> = Burst Time (durasi pengerjaan aktual)</li>
                            <li>• <strong>CT</strong> = Completion Time (waktu selesai)</li>
                            <li>• <strong>n</strong> = {{ $metricsAvailable }} (total proses dengan data lengkap)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- No completed JOs yet --}}
        <div class="mt-8 border-2 border-dashed border-outline-variant/60 rounded-card p-10 bg-slate-50/50 text-center flex flex-col items-center justify-center">
            <div class="w-14 h-14 bg-white border border-outline-variant/30 rounded-full flex items-center justify-center shadow-sm mb-4">
                <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <h3 class="text-base font-semibold text-on-surface mb-1">Belum Ada Data Metrik</h3>
            <p class="text-sm text-on-surface-variant max-w-md">Metrik perhitungan akan muncul secara otomatis setelah ada Job Order yang statusnya telah selesai dikerjakan oleh teknisi.</p>
        </div>
    @endif
</x-app-layout>