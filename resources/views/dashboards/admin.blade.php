<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>
    <x-slot name="subtitle">Selamat datang kembali, {{ auth()->user()->name }}</x-slot>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- JO Terkirim -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[44px] text-slate-800 leading-none tracking-tight">{{ $stats['total_sent'] }}</p>
            <p class="text-[13px] text-slate-500 mt-3 font-medium">dari dept. {{ auth()->user()->department?->code }}</p>
        </div>

        <!-- Antrian -->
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

    {{-- Job Order Saya Terbaru --}}
    <div class="w-full">
        <div class="mb-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 bg-[#2563eb] rounded-full"></span>
                <h2 class="text-[18px] text-slate-800 tracking-tight">Job Order Saya Terbaru</h2>
            </div>
            <a href="{{ route('job-orders.my-orders') }}" class="text-[13px] text-[#2563eb] font-bold hover:underline flex items-center gap-1">
                <span>Lihat Semua</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if($myJobs->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm text-center min-h-[500px] flex flex-col items-center justify-center">
            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
            </div>
            <p class="text-slate-400 text-[13px] font-medium">Anda belum pernah membuat Job Order</p>
        </div>
        @else
        <div class="space-y-4">
            @foreach($myJobs as $index => $jo)
            @php $rankNumber = ($myJobs->currentPage() - 1) * $myJobs->perPage() + $index + 1; @endphp
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-4">
                <div class="flex items-center gap-5 flex-1 min-w-0">
                    {{-- Rank --}}
                    <div class="text-slate-400 font-bold text-[16px] w-8 shrink-0 text-right tabular-nums">
                        {{ sprintf('%02d', $rankNumber) }}.
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                            <span class="text-[12px] font-bold text-slate-500 tracking-wide">{{ $jo->job_number }}</span>
                            @php
                                $badgeColors = [
                                    'draft' => 'bg-slate-50 text-slate-600 border border-slate-200/50',
                                    'pending_origin_section_head' => 'bg-yellow-50 text-yellow-600 border border-yellow-200/50',
                                    'pending_origin_dept_head' => 'bg-yellow-50 text-yellow-600 border border-yellow-200/50',
                                    'in_queue' => 'bg-blue-50 text-blue-600 border border-blue-200/50',
                                    'assigned' => 'bg-indigo-50 text-indigo-600 border border-indigo-200/50',
                                    'in_progress' => 'bg-purple-50 text-purple-600 border border-purple-200/50',
                                    'pending_destination_section_head' => 'bg-orange-50 text-orange-600 border border-orange-200/50',
                                    'pending_destination_dept_head' => 'bg-orange-50 text-orange-600 border border-orange-200/50',
                                    'completed' => 'bg-green-50 text-green-600 border border-green-200/50',
                                    'rejected' => 'bg-red-50 text-red-600 border border-red-200/50',
                                ];
                                $colorClass = $badgeColors[$jo->status] ?? 'bg-slate-50 text-slate-600 border border-slate-200/50';
                            @endphp
                            <span class="{{ $colorClass }} text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md">
                                {{ $jo->status_label }}
                            </span>
                        </div>

                        <h3 class="text-[16px] text-slate-800 tracking-tight mb-2 truncate">
                            {{ $jo->job_description }}
                        </h3>

                        <div class="flex items-center gap-4 text-[12px] text-slate-400 font-medium flex-wrap">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span>{{ $jo->originDepartment->name }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>{{ $jo->items->count() }} {{ $jo->items->count() > 1 ? 'items' : 'item' }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Tgl Buat: {{ $jo->job_date->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Detail --}}
                <a href="{{ route('job-orders.show', $jo) }}" class="text-[12px] font-semibold text-slate-400 hover:text-[#2563eb] transition-colors uppercase shrink-0 flex items-center gap-1.5 tracking-wider">
                    <span>DETAIL</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($myJobs->hasPages())
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12px] text-slate-400">
                <div class="font-medium">
                    Menampilkan {{ $myJobs->firstItem() }}-{{ $myJobs->lastItem() }} dari {{ $myJobs->total() }} data
                </div>
                <div class="flex items-center gap-1">
                    @if($myJobs->onFirstPage())
                        <span class="px-3 py-1.5 text-slate-300 cursor-not-allowed select-none">Kembali</span>
                    @else
                        <a href="{{ $myJobs->previousPageUrl() }}" class="px-3 py-1.5 text-slate-400 hover:text-[#2563eb] transition-colors font-medium">Kembali</a>
                    @endif

                    @php
                        $startPage = max(1, $myJobs->currentPage() - 2);
                        $endPage = min($myJobs->lastPage(), $myJobs->currentPage() + 2);
                    @endphp

                    @if($startPage > 1)
                        <a href="{{ $myJobs->url(1) }}" class="w-7 h-7 rounded-full text-slate-400 hover:bg-slate-100 flex items-center justify-center transition-colors font-semibold">1</a>
                        @if($startPage > 2)
                            <span class="w-7 h-7 flex items-center justify-center text-slate-300">...</span>
                        @endif
                    @endif

                    @for($page = $startPage; $page <= $endPage; $page++)
                        @if($page == $myJobs->currentPage())
                            <span class="w-7 h-7 rounded-full bg-[#2563eb] text-white flex items-center justify-center font-bold shadow-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $myJobs->url($page) }}" class="w-7 h-7 rounded-full text-slate-400 hover:bg-slate-100 flex items-center justify-center transition-colors font-semibold">{{ $page }}</a>
                        @endif
                    @endfor

                    @if($endPage < $myJobs->lastPage())
                        @if($endPage < $myJobs->lastPage() - 1)
                            <span class="w-7 h-7 flex items-center justify-center text-slate-300">...</span>
                        @endif
                        <a href="{{ $myJobs->url($myJobs->lastPage()) }}" class="w-7 h-7 rounded-full text-slate-400 hover:bg-slate-100 flex items-center justify-center transition-colors font-semibold">{{ $myJobs->lastPage() }}</a>
                    @endif

                    @if($myJobs->hasMorePages())
                        <a href="{{ $myJobs->nextPageUrl() }}" class="px-3 py-1.5 text-slate-400 hover:text-[#2563eb] transition-colors font-medium">Lanjut</a>
                    @else
                        <span class="px-3 py-1.5 text-slate-300 cursor-not-allowed select-none">Lanjut</span>
                    @endif
                </div>
            </div>
        @endif
        @endif
    </div>
</x-app-layout>
