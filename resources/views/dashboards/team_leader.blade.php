<x-app-layout>
    <x-slot name="title">Dashboard Team Leader</x-slot>
    <x-slot name="subtitle">Selamat datang kembali, {{ auth()->user()->name }}</x-slot>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['assigned'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">menunggu dikerjakan</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['in_progress'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">sedang diproses</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['completed'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">total selesai</p>
        </div>
    </div>

    {{-- Active Tasks --}}
    <div class="w-full">
        <div class="mb-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                @if(($stats['assigned'] + $stats['in_progress']) > 0)
                    <span class="w-2.5 h-2.5 bg-[#2563eb] rounded-full"></span>
                @else
                    <span class="w-2.5 h-2.5 bg-green-500 rounded-full"></span>
                @endif
                <h2 class="text-[18px] text-slate-800 tracking-tight">
                    Tugas Aktif Anda
                    @if(($stats['assigned'] + $stats['in_progress']) > 0)
                        <span class="ml-2 bg-[#2563eb] text-white text-[11px] rounded-full px-2.5 py-0.5 font-bold">{{ $stats['assigned'] + $stats['in_progress'] }}</span>
                    @endif
                </h2>
            </div>
            <a href="{{ route('job-orders.my-tasks') }}" class="text-[13px] text-[#2563eb] font-bold hover:underline flex items-center gap-1">
                <span>Lihat Semua</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if($activeTasks->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm text-center min-h-[500px] flex flex-col items-center justify-center">
            <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-slate-800 font-bold text-[16px]">Tidak ada tugas aktif</p>
            <p class="text-slate-400 text-[13px] font-medium mt-1">Semua tugas Anda sudah selesai atau menunggu proses.</p>
        </div>
        @else
        <div class="space-y-4">
            @foreach($activeTasks as $jo)
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2.5 mb-1.5 flex-wrap">
                        <span class="text-[12px] font-bold text-slate-500 tracking-wide">{{ $jo->job_number }}</span>
                        @if($jo->status === 'assigned')
                            <span class="bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md">Baru</span>
                        @else
                            <span class="bg-orange-50 text-orange-600 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md">Dikerjakan</span>
                        @endif
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md {{ $jo->urgency_level === 4 ? 'bg-red-50 text-red-600' : ($jo->urgency_level === 3 ? 'bg-orange-50 text-orange-600' : ($jo->urgency_level === 2 ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-500')) }}">{{ $jo->urgency_label }}</span>
                    </div>
                    <h3 class="text-[16px] text-slate-800 tracking-tight truncate">{{ $jo->job_description }}</h3>
                    <div class="flex items-center gap-3 mt-1.5 text-[12px] text-slate-400 font-medium">
                        <span>{{ $jo->originDepartment->code }}</span>
                        @if($jo->target_date)
                        <span class="{{ $jo->target_date->isPast() ? 'text-red-500 font-bold' : '' }}">Target: {{ $jo->target_date->format('d/m/Y') }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    @if($jo->status === 'assigned')
                    <form method="POST" action="{{ route('job-orders.update-status', $jo) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="in_progress">
                        <button class="inline-flex items-center gap-1.5 bg-[#2563eb] hover:bg-blue-700 text-white px-3.5 py-2 rounded-xl text-[11px] font-bold transition-all shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Mulai
                        </button>
                    </form>
                    @endif
                    <a href="{{ route('job-orders.show', $jo) }}" class="text-[12px] font-bold text-slate-400 hover:text-[#2563eb] transition-colors uppercase shrink-0 flex items-center gap-1.5 tracking-wider">
                        <span>DETAIL</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>
