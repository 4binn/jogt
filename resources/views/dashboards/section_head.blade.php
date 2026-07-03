<x-app-layout>
    <x-slot name="title">Dashboard Section Head</x-slot>
    <x-slot name="subtitle">Selamat datang kembali, {{ auth()->user()->name }}</x-slot>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- JO Terkirim -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['total_sent'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">dari dept. {{ auth()->user()->department?->code }}</p>
        </div>

        <!-- Belum Ditandatangani -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['pending_count'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">belum ditandatangani</p>
        </div>

        <!-- Sudah Ditandatangani -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['total_processed'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">sudah ditandatangani</p>
        </div>

        <!-- Menunggu Dikerjakan -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['in_queue'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">menunggu dikerjakan</p>
        </div>

        <!-- Sedang Dikerjakan -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['in_progress'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">on progress</p>
        </div>

        <!-- Selesai -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['completed'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">job order selesai</p>
        </div>
    </div>

    {{-- Pending Approvals --}}
    <div class="w-full">
        <div class="mb-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                @if($stats['pending_count'] > 0)
                    <span class="w-2.5 h-2.5 bg-red-500 rounded-full"></span>
                @else
                    <span class="w-2.5 h-2.5 bg-green-500 rounded-full"></span>
                @endif
                <h2 class="text-[18px] text-slate-800 tracking-tight">
                    Job Order Menunggu Tanda Tangan Anda
                    @if($stats['pending_count'] > 0)
                        <span class="ml-2 bg-red-500 text-white text-[11px] rounded-full px-2.5 py-0.5 font-bold">{{ $stats['pending_count'] }}</span>
                    @endif
                </h2>
            </div>
        </div>

        @if($pendingApprovals->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm text-center min-h-[500px] flex flex-col items-center justify-center">
            <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-slate-800 font-bold text-[16px]">Semua sudah ditandatangani!</p>
            <p class="text-slate-400 text-[13px] font-medium mt-1">Tidak ada JO yang perlu persetujuan saat ini.</p>
        </div>
        @else
        <div class="space-y-4">
            @foreach($pendingApprovals as $index => $jo)
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-4">
                <div class="flex items-center gap-5 flex-1 min-w-0">
                    <div class="text-slate-400 font-bold text-[16px] w-8 shrink-0 text-right tabular-nums">
                        {{ sprintf('%02d', $index + 1) }}.
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2.5 mb-1.5 flex-wrap">
                            <span class="text-[12px] font-bold text-slate-500 tracking-wide">{{ $jo->job_number }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md
                                {{ $jo->urgency_level === 4 ? 'bg-red-50 text-red-600' : ($jo->urgency_level === 3 ? 'bg-orange-50 text-orange-600' : ($jo->urgency_level === 2 ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-500')) }}">
                                {{ $jo->urgency_label }}
                            </span>
                        </div>
                        <h3 class="text-[16px] font-normal text-slate-800 tracking-tight mb-2 truncate">
                            {{ $jo->job_description }}
                        </h3>
                        <div class="flex items-center gap-4 text-[12px] text-slate-400 font-medium flex-wrap">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span>{{ $jo->originDepartment->code }} &rarr; {{ $jo->destinationDepartment->code }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $jo->job_date->format('d/m/Y') }}</span>
                            </div>
                            @if($jo->target_date)
                            <div class="flex items-center gap-1.5 text-orange-600">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Target: {{ $jo->target_date->format('d/m/Y') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <a href="{{ route('job-orders.show', $jo) }}"
                   class="shrink-0 inline-flex items-center gap-2 bg-[#ffffff] text-[#2563eb] text-[12px] font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Lihat</span>
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>
