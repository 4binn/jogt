<x-app-layout>
    <x-slot name="title">{{ $pageTitle }}</x-slot>
    <x-slot name="subtitle">
        @switch($subMenu)
            @case('terbuka') Antrian masuk yang menunggu tindak lanjut @break
            @case('diproses') Job Order yang sedang dikerjakan @break
            @case('pending') Menunggu tanda tangan persetujuan @break
            @case('selesai') Job Order yang telah selesai @break
            @case('ditolak') Job Order yang ditolak @break
            @case('my-orders') Daftar Job Order yang pernah Anda buat @break
        @endswitch
    </x-slot>

    @php
        $statusColors = [
            'draft' => 'bg-gray-100 text-gray-700',
            'pending_origin_section_head' => 'bg-yellow-100 text-yellow-800',
            'pending_origin_dept_head' => 'bg-yellow-100 text-yellow-800',
            'in_queue' => 'bg-blue-100 text-blue-800',
            'assigned' => 'bg-indigo-100 text-indigo-800',
            'in_progress' => 'bg-purple-100 text-purple-800',
            'pending_destination_section_head' => 'bg-orange-100 text-orange-800',
            'pending_destination_dept_head' => 'bg-orange-100 text-orange-800',
            'completed' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
        ];
        $urgencyLabels = [1 => 'Rendah', 2 => 'Sedang', 3 => 'Tinggi', 4 => 'Kritis'];
        $urgencyColors = [1 => 'bg-gray-100 text-gray-700', 2 => 'bg-blue-100 text-blue-700', 3 => 'bg-orange-100 text-orange-700', 4 => 'bg-red-100 text-red-700'];
    @endphp

    @if($subMenu === 'terbuka' && isset($openStats))
    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach([
            4 => ['bg-red-500', 'KRITIS', 'text-red-500/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>'],
            3 => ['bg-orange-500', 'TINGGI', 'text-orange-500/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>'],
            2 => ['bg-blue-500', 'SEDANG', 'text-blue-500/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 12m-9 0a9 9 0 1118 0 9 9 0 01-18 0 M12 12m-3 0a3 3 0 116 0 3 3 0 01-6 0"/>'],
            1 => ['bg-slate-400', 'RENDAH', 'text-slate-400/10', '<path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>']
        ] as $level => [$bulletClass, $label, $watermarkColor, $svgPath])
            @php $count = $openStats[$level] ?? 0; @endphp
            <div class="relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between min-h-[110px]">
                <div>
                    <div class="flex items-center">
                        <span class="inline-block w-2 h-2 rounded-full {{ $bulletClass }} mr-2"></span>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ $label }}</span>
                    </div>
                    <p class="text-[36px] font-bold text-slate-800 leading-none mt-2">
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
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-5">
        <form id="filterForm" method="GET" class="flex flex-wrap items-end gap-3" x-data="{ timeRange: '{{ request('time_range', '') }}' }">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. JO atau deskripsi..."
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
            </div>
            
            <div class="w-36">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Urgensi</label>
                <select name="urgency" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    <option value="">Semua</option>
                    <option value="4" {{ request('urgency') == 4 ? 'selected' : '' }}>Kritis</option>
                    <option value="3" {{ request('urgency') == 3 ? 'selected' : '' }}>Tinggi</option>
                    <option value="2" {{ request('urgency') == 2 ? 'selected' : '' }}>Sedang</option>
                    <option value="1" {{ request('urgency') == 1 ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>

            @if($subMenu === 'selesai')
            <div class="w-40">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Rentang Waktu</label>
                <select name="time_range" x-model="timeRange" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    <option value="">Semua Waktu</option>
                    <option value="daily">Harian</option>
                    <option value="weekly">Mingguan</option>
                    <option value="monthly">Bulanan</option>
                    <option value="yearly">Tahunan</option>
                </select>
            </div>

            <!-- Input Dinamis Berdasarkan Filter Waktu -->
            <div x-show="timeRange === 'daily'" class="w-44" style="display: none;">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Pilih Tanggal</label>
                <input type="date" name="date" value="{{ request('date', now()->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
            </div>

            <div x-show="timeRange === 'weekly'" class="w-44" style="display: none;">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Pilih Minggu</label>
                <input type="week" name="week" value="{{ request('week', now()->format('Y-\WW')) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
            </div>

            <div x-show="timeRange === 'monthly'" class="w-44" style="display: none;">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Pilih Bulan</label>
                <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
            </div>

            <div x-show="timeRange === 'yearly'" class="w-36" style="display: none;">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Pilih Tahun</label>
                <select name="year" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
                    @php $currentYear = now()->format('Y'); @endphp
                    @for($y = $currentYear; $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ request('year', $currentYear) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            @endif

            <div class="flex gap-2">
                <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors cursor-pointer">
                    Cari
                </button>
                
                @if($subMenu === 'selesai')
                <button type="button" onclick="downloadMassal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center gap-1.5 cursor-pointer shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Download Massal
                </button>
                @endif
            </div>

            @if(request('search') || request('urgency') || request('time_range'))
                <a href="{{ request()->url() }}" class="text-sm text-slate-400 hover:text-slate-600 underline py-2">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[800px]">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        @if($subMenu === 'terbuka')
                        <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase w-24">Prioritas</th>
                        @endif
                        <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase">No. JO</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Deskripsi</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Pemesan</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Pelaksana</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Urgensi</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        @if($subMenu === 'diproses')
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Team Leader</th>
                        @endif

                        <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase w-20">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($jobOrders as $jo)
                    <tr class="hover:bg-slate-50/50 transition-colors {{ $jo->urgency_level === 4 ? 'bg-red-50/30' : '' }}">
                        @if($subMenu === 'terbuka')
                        <td class="px-4 py-3 text-center text-sm font-bold text-slate-700">
                            @php
                                $rank = $jobOrders->firstItem() + $loop->index;
                            @endphp
                            {{ $rank }}
                        </td>
                        @endif
                        <td class="px-5 py-3">
                            <span class="font-semibold text-slate-800">{{ $jo->job_number }}</span>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-slate-400">{{ $jo->job_date?->format('d/m/Y') }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-700 line-clamp-2 max-w-xs">{{ $jo->job_description }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-medium text-slate-700">{{ $jo->originDepartment?->code }}</span>
                            <p class="text-xs text-slate-400">{{ $jo->creator?->name }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-medium text-slate-700">{{ $jo->destinationDepartment?->code }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $urgencyColors[$jo->urgency_level] ?? 'bg-gray-100 text-gray-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5 shrink-0 bg-current"></span>
                                {{ $urgencyLabels[$jo->urgency_level] ?? '' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$jo->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $jo->status_label }}
                            </span>
                        </td>
                        @if($subMenu === 'diproses')
                        <td class="px-4 py-3">
                            @if($jo->assignedTeamLeader)
                                <span class="text-sm text-slate-700">{{ $jo->assignedTeamLeader->name }}</span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        @endif

                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('job-orders.show', $jo) }}" class="inline-flex items-center gap-1 text-primary hover:text-primary/80 text-xs font-semibold transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-5 py-12 text-center">
                            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-slate-400 font-medium">Tidak ada Job Order</p>
                            <p class="text-xs text-slate-400 mt-1">Belum ada data untuk kategori ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($jobOrders->hasPages())
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $jobOrders->links() }}
        </div>
        @endif
        @if($subMenu === 'selesai')
        @push('scripts')
        <script>
        function downloadMassal() {
            const form = document.getElementById('filterForm');
            const formData = new FormData(form);
            
            // Hapus parameter pencarian kosong agar URL tetap rapi
            if (!formData.get('search')) {
                formData.delete('search');
            }
            if (!formData.get('urgency')) {
                formData.delete('urgency');
            }
            
            const params = new URLSearchParams(formData);
            window.location.href = "{{ route('job-orders.bulk-download') }}?" + params.toString();
        }
        </script>
        @endpush
        @endif
    </div>
</x-app-layout>
