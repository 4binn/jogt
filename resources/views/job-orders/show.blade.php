<x-app-layout>
    <x-slot name="title">Detail Job Order</x-slot>
    <x-slot name="subtitle">{{ $jobOrder->job_number }}</x-slot>

    @php
        $user    = auth()->user();
        $canSign = false;

        if ($user->isSectionHead()) {
            if ($jobOrder->status === 'pending_origin_section_head' && $user->department_id === $jobOrder->origin_department_id) $canSign = true;
            // Section Head Pelaksana signs during in_queue (handled by $canAssignAndSign)
        } elseif ($user->isDeptHead()) {
            if ($jobOrder->status === 'pending_origin_dept_head' && $user->department_id === $jobOrder->origin_department_id) $canSign = true;
            elseif ($jobOrder->status === 'pending_destination_dept_head' && $user->department_id === $jobOrder->destination_department_id) $canSign = true;
        }

        // Tanda tangan & penugasan dipindah ke kolom kanan menggunakan form baru
        $canAssignTL = false; 

        $canAssignAndSign = $user->isSectionHead()
            && $user->department_id === $jobOrder->destination_department_id
            && $jobOrder->status === 'in_queue';

        // Team Leader bisa update status
        $canUpdateStatus = $user->isTeamLeader()
            && $jobOrder->assigned_to_user_id === $user->id
            && in_array($jobOrder->status, ['assigned', 'in_progress']);

        $statusColors = [
            'completed'   => 'bg-green-100 text-green-800',
            'rejected'    => 'bg-red-100 text-red-800',
            'in_queue'    => 'bg-blue-100 text-blue-800',
            'assigned'    => 'bg-indigo-100 text-indigo-800',
            'in_progress' => 'bg-purple-100 text-purple-800',
        ];
        $statusColor = $statusColors[$jobOrder->status] ?? 'bg-yellow-100 text-yellow-800';

        $urgencyColors = [1=>'bg-gray-100 text-gray-700', 2=>'bg-blue-100 text-blue-700', 3=>'bg-orange-100 text-orange-700', 4=>'bg-red-100 text-red-700'];
    @endphp

    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    {{-- Kritis Banner --}}
    @if($jobOrder->urgency_level === 4)
    <div class="mb-4 flex items-center gap-3 bg-red-600 text-white rounded-2xl px-5 py-3">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span class="font-bold text-sm">JOB ORDER KRITIS — Harus segera ditangani!</span>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        {{-- ═══ KIRI: Detail ═══ --}}
        <div class="xl:col-span-2 space-y-4">

            {{-- Header Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-white">
                        <p class="text-xs text-slate-400 uppercase tracking-wider">PT. Gajah Tunggal Tbk</p>
                        <h2 class="text-xl font-bold tracking-widest">JOB ORDER</h2>
                    </div>
                    <div class="text-right text-xs text-slate-300 space-y-1">
                        <p><span class="text-slate-500">No. </span>{{ $jobOrder->job_number }}</p>
                        <p><span class="text-slate-500">Tgl. </span>{{ $jobOrder->job_date->format('d F Y') }}</p>
                        @if($jobOrder->cc)<p><span class="text-slate-500">C.C. </span>{{ $jobOrder->cc }}</p>@endif
                    </div>
                </div>
                <div class="p-5 space-y-4">
                    {{-- Badges --}}
                    <div class="flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">{{ $jobOrder->status_label }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $urgencyColors[$jobOrder->urgency_level] }}">
                            <span class="w-2 h-2 rounded-full mr-1.5 shrink-0 bg-current"></span>
                            {{ $jobOrder->urgency_label }}
                        </span>
                        @if($jobOrder->target_date)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $jobOrder->target_date->isPast() && $jobOrder->status !== 'completed' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-600' }}">
                            <svg class="w-3.5 h-3.5 text-current mr-1.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Target: {{ $jobOrder->target_date->format('d/m/Y') }}
                            <span class="ml-1 text-[10px] opacity-60">(auto)</span>
                        </span>
                        @endif
                    </div>

                    {{-- Assigned Team Leader --}}
                    @if($jobOrder->assignedTeamLeader)
                    <div class="bg-indigo-50 border border-indigo-200/50 rounded-xl p-3 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0">
                            {{ strtoupper(substr($jobOrder->assignedTeamLeader->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-indigo-600 uppercase">Ditugaskan kepada</p>
                            <p class="text-sm font-bold text-indigo-800">{{ $jobOrder->assignedTeamLeader->name }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Deskripsi --}}
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Deskripsi Pekerjaan</p>
                        <p class="text-sm text-slate-700 bg-slate-50 rounded-xl px-4 py-3 leading-relaxed">{{ $jobOrder->job_description }}</p>
                    </div>

                    {{-- Dept --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="bg-slate-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Departemen Pemesan</p>
                            <p class="font-bold text-slate-800">{{ $jobOrder->originDepartment->name }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">oleh {{ $jobOrder->creator->name }}</p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-blue-600 uppercase mb-1">Departemen Pelaksana</p>
                            <p class="font-bold text-blue-800">{{ $jobOrder->destinationDepartment->name }}</p>
                        </div>
                    </div>

                    {{-- Jenis & Tujuan --}}
                    @php
                    $jenis = $jobOrder->jobTypes->pluck('name')->toArray();
                    $tujuan = $jobOrder->jobPurposes->pluck('name')->toArray();
                    @endphp
                    @if(count($jenis) || count($tujuan))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        @if(count($jenis))
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase mb-2">Jenis Pekerjaan</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($jenis as $j)<span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-xs">{{ $j }}</span>@endforeach
                            </div>
                        </div>
                        @endif
                        @if(count($tujuan))
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase mb-2">Tujuan</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($tujuan as $t)<span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-xs">{{ $t }}</span>@endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Detail Teknis --}}
                    @php $techFields = array_filter(['CEP No.' => $jobOrder->cep_no, 'Lampiran' => $jobOrder->attachment, 'DWG No.' => $jobOrder->dwg_no, 'Mesin/No.' => $jobOrder->machine_no, 'EJO No.' => $jobOrder->ejo_no]); @endphp
                    @if(count($techFields))
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach($techFields as $label => $val)
                        <div class="bg-slate-50 rounded-lg p-2.5">
                            <p class="text-xs text-slate-400 mb-0.5">{{ $label }}</p>
                            <p class="text-xs font-semibold text-slate-700">{{ $val }}</p>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    
                    @if($jobOrder->image_path)
                    <div class="mt-4">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Lampiran Gambar</p>
                        <div class="relative group cursor-zoom-in overflow-hidden rounded-2xl border border-slate-200" onclick="openImageModal('{{ asset('storage/' . $jobOrder->image_path) }}')">
                            <img src="{{ asset('storage/' . $jobOrder->image_path) }}" 
                                 class="w-full h-auto max-h-[400px] object-cover hover:scale-105 transition-transform duration-500" 
                                 alt="Lampiran Job Order">
                        </div>
                    </div>
                    @endif

                    @if($jobOrder->work_images && count($jobOrder->work_images) > 0)
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Dokumentasi Hasil Kerja (Team Leader)</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($jobOrder->work_images as $path)
                            <div class="relative group cursor-zoom-in overflow-hidden rounded-2xl border border-slate-200" onclick="openImageModal('{{ asset('storage/' . $path) }}')">
                                <img src="{{ asset('storage/' . $path) }}" 
                                     class="w-full h-auto aspect-video object-cover hover:scale-105 transition-transform duration-500" 
                                     alt="Foto Hasil Kerja">
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($jobOrder->notes)
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Catatan</p>
                        <p class="text-sm text-slate-600 bg-yellow-50 border border-yellow-100 rounded-xl px-4 py-3">{{ $jobOrder->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Tabel Item --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800 text-sm">Daftar Material / Item</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[400px]">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="text-left px-5 py-2.5 text-xs font-semibold text-slate-500 uppercase w-10">No</th>
                                <th class="text-left px-4 py-2.5 text-xs font-semibold text-slate-500 uppercase">Material / Item</th>
                                <th class="text-right px-4 py-2.5 text-xs font-semibold text-slate-500 uppercase w-20">Jumlah</th>
                                <th class="text-left px-4 py-2.5 text-xs font-semibold text-slate-500 uppercase w-20">Satuan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($jobOrder->items as $i => $item)
                            <tr><td class="px-5 py-2.5 text-slate-400 text-xs">{{ $i+1 }}</td>
                                <td class="px-4 py-2.5 font-medium text-slate-700">{{ $item->item_name }}</td>
                                <td class="px-4 py-2.5 text-right text-slate-700">{{ rtrim(rtrim($item->quantity,'0'),'.') }}</td>
                                <td class="px-4 py-2.5 text-slate-500">{{ $item->unit }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ═══ ASSIGN TEAM LEADER (SH Pelaksana) ═══ --}}
            @if($canAssignTL && !empty($teamLeaders) && count($teamLeaders) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-indigo-200 p-5">
                <h3 class="font-semibold text-indigo-800 mb-3 text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Tugaskan ke Team Leader
                </h3>
                <p class="text-xs text-slate-500 mb-3">Pilih Team Leader dari departemen Anda untuk mengerjakan Job Order ini.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($teamLeaders as $tl)
                    <form method="POST" action="{{ route('job-orders.assign', $jobOrder) }}">
                        @csrf
                        <input type="hidden" name="team_leader_id" value="{{ $tl->id }}">
                        <button type="submit" class="w-full flex items-center gap-3 p-3 border border-slate-200 rounded-xl hover:bg-indigo-50 hover:border-indigo-300 transition-colors group cursor-pointer">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm shrink-0 group-hover:bg-indigo-200 transition-colors">
                                {{ strtoupper(substr($tl->name, 0, 2)) }}
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-semibold text-slate-700 group-hover:text-indigo-700 transition-colors">{{ $tl->name }}</p>
                                <p class="text-xs text-slate-400">{{ $tl->nip }}</p>
                            </div>
                        </button>
                    </form>
                    @endforeach
                </div>

                {{-- Reject Option --}}
                <div class="mt-4 pt-4 border-t border-slate-200" x-data="{ rejectOpen: false }">
                    <button @click="rejectOpen = !rejectOpen" type="button"
                        class="text-sm text-red-500 hover:text-red-600 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tolak Job Order Ini
                    </button>
                    <div x-show="rejectOpen" x-transition class="mt-3">
                        <form method="POST" action="{{ route('job-orders.accept', $jobOrder) }}">
                            @csrf
                            <input type="hidden" name="action" value="rejected">
                            <textarea name="notes" rows="3" required placeholder="Alasan penolakan..."
                                class="w-full rounded-xl px-3 py-2 text-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-400 resize-none mb-2"></textarea>
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl text-sm font-semibold">Konfirmasi Tolak</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            {{-- ═══ UPDATE STATUS (Team Leader) ═══ --}}
            @if($canUpdateStatus)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-800 mb-3 text-sm">Update Status Pekerjaan</h3>
                <div class="flex flex-wrap gap-3">
                    @if($jobOrder->status === 'assigned')
                    <form method="POST" action="{{ route('job-orders.update-status', $jobOrder) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="in_progress">
                        <button class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Mulai Kerjakan
                        </button>
                    </form>
                    @endif
                    @if($jobOrder->status === 'in_progress')
                    <button onclick="openCompletionUploadModal()" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Selesaikan Pekerjaan
                    </button>
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- ═══ KANAN: Aksi & Timeline ═══ --}}
        <div class="space-y-4">

            {{-- ═══ SIGNATURE PAD ═══ --}}
            @if($canSign)
            <div class="bg-white rounded-2xl shadow-sm border border-blue-200 overflow-hidden">
                <div class="bg-blue-600 px-5 py-3">
                    <div class="flex items-center gap-2 text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <h3 class="font-semibold">Tanda Tangan Diperlukan</h3>
                    </div>
                    <p class="text-blue-200 text-xs mt-1">Anda perlu meninjau dan menandatangani dokumen ini sebagai <strong>{{ $user->role_label }}</strong></p>
                </div>
                <div class="p-5">
                    <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">Tanda Tangan Digital</p>
                    
                    @if(Auth::user()->signature_template)
                    <div x-data="{ useTemplate: true }" class="mb-3">
                        <label class="flex items-center gap-2 text-xs text-slate-600 font-medium cursor-pointer mb-2">
                            <input type="checkbox" id="useTemplateCheckbox" x-model="useTemplate" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            Gunakan Template Tanda Tangan Anda
                        </label>
                        
                        <div x-show="useTemplate" class="border border-slate-200 rounded-xl p-2 bg-white flex items-center justify-center h-[140px]">
                            <img src="{{ Auth::user()->signature_template }}" alt="Template TTD" class="max-h-full max-w-full object-contain">
                        </div>
                        
                        <div x-show="!useTemplate" class="border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 relative" style="height:140px;">
                            <canvas id="signaturePad" class="w-full h-full rounded-xl cursor-crosshair block" style="touch-action:none;"></canvas>
                            <p id="signHint" class="absolute inset-0 flex items-center justify-center text-xs text-slate-400 pointer-events-none">Tanda tangan di sini...</p>
                        </div>
                        <div x-show="!useTemplate" class="flex gap-2 mt-2">
                            <button type="button" id="clearBtn" class="text-xs text-slate-400 hover:text-slate-600 underline">Hapus</button>
                        </div>
                    </div>
                    @else
                    <div class="border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 relative" style="height:140px;">
                        <canvas id="signaturePad"
                                class="w-full h-full rounded-xl cursor-crosshair block"
                                style="touch-action:none;"></canvas>
                        <p id="signHint" class="absolute inset-0 flex items-center justify-center text-xs text-slate-400 pointer-events-none">Tanda tangan di sini...</p>
                    </div>
                    <div class="flex gap-2 mt-2">
                        <button type="button" id="clearBtn" class="text-xs text-slate-400 hover:text-slate-600 underline">Hapus</button>
                    </div>
                    @endif

                    {{-- Tombol Setujui --}}
                    <form method="POST" action="{{ route('job-orders.approve', $jobOrder) }}" id="approveForm" class="mt-4">
                        @csrf
                        <input type="hidden" name="action" value="approved">
                        <input type="hidden" name="signature_image" id="signatureData">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white py-4 rounded-2xl text-sm font-bold shadow-lg shadow-blue-100 transition-all cursor-pointer flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Setujui & Tanda Tangani
                        </button>
                    </form>

                    {{-- Tombol Tolak --}}
                    <button type="button" id="toggleRejectBtn"
                        class="mt-3 w-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-500 py-3 rounded-2xl text-sm font-bold transition-all cursor-pointer flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tolak Pekerjaan
                    </button>
                    <div id="rejectBox" class="hidden mt-3">
                        <form method="POST" action="{{ route('job-orders.approve', $jobOrder) }}">
                            @csrf
                            <input type="hidden" name="action" value="rejected">
                            <textarea name="notes" rows="3" required placeholder="Alasan penolakan..."
                                class="w-full rounded-xl px-3 py-2 text-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-400 resize-none mb-2"></textarea>
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl text-sm font-semibold">Konfirmasi Tolak</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            {{-- ═══ SIGN & ASSIGN PAD (SH Pelaksana) ═══ --}}
            @if($canAssignAndSign && !empty($teamLeaders) && count($teamLeaders) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-indigo-200 overflow-hidden">
                <div class="bg-indigo-600 px-5 py-3">
                    <div class="flex items-center gap-2 text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <h3 class="font-semibold text-sm">Persetujuan & Penugasan</h3>
                    </div>
                    <p class="text-indigo-200 text-xs mt-1">Anda perlu menyetujui, menandatangani, dan menugaskan Team Leader.</p>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{ route('job-orders.assign', $jobOrder) }}" id="assignAndSignForm">
                        @csrf
                        
                        {{-- Pilih Team Leader --}}
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">Pilih Team Leader</label>
                            <select name="team_leader_id" required class="w-full rounded-xl border border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 text-sm py-2.5 px-3">
                                <option value="" disabled selected>Pilih Team Leader...</option>
                                @foreach($teamLeaders as $tl)
                                    <option value="{{ $tl->id }}">{{ $tl->name }} ({{ $tl->nip }})</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Catatan Opsional --}}
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" placeholder="Catatan persetujuan..." class="w-full rounded-xl border border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 text-sm py-2 px-3 resize-none"></textarea>
                        </div>

                        {{-- Tanda Tangan --}}
                        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">Tanda Tangan Digital</p>
                        
                        @if(Auth::user()->signature_template)
                        <div x-data="{ useTemplate: true }" class="mb-3">
                            <label class="flex items-center gap-2 text-xs text-slate-600 font-medium cursor-pointer mb-2">
                                <input type="checkbox" id="useTemplateCheckboxAssign" x-model="useTemplate" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                Gunakan Template Tanda Tangan Anda
                            </label>
                            
                            <div x-show="useTemplate" class="border border-slate-200 rounded-xl p-2 bg-white flex items-center justify-center h-[140px]">
                                <img src="{{ Auth::user()->signature_template }}" alt="Template TTD" class="max-h-full max-w-full object-contain">
                            </div>
                            
                            <div x-show="!useTemplate" class="border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 relative" style="height:140px;">
                                <canvas id="signaturePadAssign" class="w-full h-full rounded-xl cursor-crosshair block" style="touch-action:none;"></canvas>
                                <p id="signHintAssign" class="absolute inset-0 flex items-center justify-center text-xs text-slate-400 pointer-events-none">Tanda tangan di sini...</p>
                            </div>
                            <div x-show="!useTemplate" class="flex gap-2 mt-2">
                                <button type="button" id="clearBtnAssign" class="text-xs text-slate-400 hover:text-slate-600 underline">Hapus</button>
                            </div>
                        </div>
                        @else
                        <div class="border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 relative mb-2" style="height:140px;">
                            <canvas id="signaturePad"
                                    class="w-full h-full rounded-xl cursor-crosshair block"
                                    style="touch-action:none;"></canvas>
                            <p id="signHint" class="absolute inset-0 flex items-center justify-center text-xs text-slate-400 pointer-events-none">Tanda tangan di sini...</p>
                        </div>
                        <div class="flex gap-2 mt-1 mb-4">
                            <button type="button" id="clearBtn" class="text-xs text-slate-400 hover:text-slate-600 underline">Hapus</button>
                        </div>
                        @endif

                        <input type="hidden" name="signature_image" id="signatureData">
                        
                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white py-4 rounded-2xl text-sm font-bold shadow-lg shadow-indigo-100 transition-all cursor-pointer flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Setujui & Tugaskan
                        </button>
                    </form>

                    {{-- Tombol Tolak --}}
                    <button type="button" id="toggleRejectBtn"
                        class="mt-3 w-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-500 py-3 rounded-2xl text-sm font-bold transition-all cursor-pointer flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tolak Pekerjaan
                    </button>
                    <div id="rejectBox" class="hidden mt-3">
                        <form method="POST" action="{{ route('job-orders.accept', $jobOrder) }}">
                            @csrf
                            <input type="hidden" name="action" value="rejected">
                            <textarea name="notes" rows="3" required placeholder="Alasan penolakan..."
                                class="w-full rounded-xl px-3 py-2 text-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-400 resize-none mb-2"></textarea>
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl text-sm font-semibold">Konfirmasi Tolak</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            {{-- Dokumen PDF --}}
            @if(!auth()->user()->isTeamLeader())
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-800 text-sm mb-3">Dokumen</h3>
                <div class="space-y-2">
                    {{-- Preview PDF --}}
                    <button type="button" onclick="openPdfPreview()"
                        class="w-full flex items-center gap-3 p-3 border border-blue-200 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors group cursor-pointer">
                        <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-blue-700 group-hover:text-blue-800 transition-colors">Preview PDF</p>
                            <p class="text-xs text-blue-500">Lihat dokumen PDF</p>
                        </div>
                    </button>
                </div>
            </div>
            @endif

            {{-- PDF Preview Modal --}}
            <div id="pdf-preview-modal" class="hidden fixed inset-0 z-50 bg-black/80 flex flex-col">
                {{-- Modal Header --}}
                <div class="flex items-center justify-between px-5 py-3 bg-slate-900 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-red-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-white text-sm font-semibold">Preview — {{ $jobOrder->job_number }}</p>
                            <p class="text-slate-400 text-xs">Job Order PDF</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closePdfPreview()"
                            class="bg-white/10 hover:bg-white/20 text-white rounded-lg p-2 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
                {{-- PDF Iframe --}}
                <div class="flex-1 p-4 flex items-center justify-center">
                    <div id="pdf-loading" class="text-center">
                        <div class="w-12 h-12 border-4 border-white/20 border-t-white rounded-full animate-spin mx-auto mb-3"></div>
                        <p class="text-white/60 text-sm">Memuat PDF...</p>
                    </div>
                    <iframe id="pdf-iframe" src="" class="hidden w-full h-full rounded-xl bg-white shadow-2xl"></iframe>
                </div>
            </div>

            {{-- Timeline Tanda Tangan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-800 text-sm mb-4">Riwayat Persetujuan</h3>
                @php
                $steps = [
                    'origin_section_head'      => 'Section Head (Pemesan)',
                    'origin_dept_head'         => 'Dept. Head (Pemesan)',
                    'destination_section_head' => 'Section Head (Pelaksana)',
                    'destination_dept_head'    => 'Dept. Head (Pelaksana)',
                ];
                @endphp
                <div class="space-y-3">
                    @foreach($steps as $role => $label)
                    @php $sig = $jobOrder->getSignature($role); @endphp
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 {{ $sig ? 'bg-green-100' : 'bg-slate-100' }}">
                            @if($sig)<svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else<div class="w-2 h-2 rounded-full bg-slate-300"></div>@endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold {{ $sig ? 'text-slate-800' : 'text-slate-400' }}">{{ $label }}</p>
                            @if($sig)
                                <p class="text-xs text-slate-500 truncate">{{ $sig->user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $sig->signed_at->format('d/m/Y H:i') }}</p>
                                @if($sig->signature_image)
                                <img src="{{ $sig->signature_image }}" alt="Tanda tangan" class="mt-1 h-8 max-w-[120px] object-contain border border-slate-200 rounded bg-white">
                                @endif
                            @else
                                <p class="text-xs text-slate-400">Belum ditandatangani</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Validation Warning Modal -->
    <div id="validationModal" class="hidden fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeValidationModal()"></div>

        <!-- Modal Content -->
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl border border-slate-100 transform transition-all text-center">
                <!-- Warning Icon -->
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-500 mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                
                <h3 class="text-lg font-bold text-slate-800">Tanda Tangan Diperlukan</h3>
                <p class="mt-2 text-sm text-slate-500">Anda harus membubuhkan tanda tangan digital pada pad sebelum dapat menyetujui dokumen ini.</p>
                
                <div class="mt-6">
                    <button type="button" 
                            onclick="closeValidationModal()" 
                            class="w-full rounded-xl bg-blue-500 py-2.5 text-sm font-semibold text-white hover:bg-blue-600 active:bg-blue-700 transition-colors shadow-lg shadow-blue-100 cursor-pointer">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Completion Upload Modal -->
    <div id="completionUploadModal" class="hidden fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeCompletionUploadModal()"></div>

        <!-- Modal Content -->
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-slate-100 transform transition-all">
                <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Selesaikan Pekerjaan
                    </h3>
                    <button type="button" onclick="closeCompletionUploadModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <form method="POST" action="{{ route('job-orders.update-status', $jobOrder) }}" enctype="multipart/form-data" id="completeTaskForm">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="pending_destination_dept_head">
                    
                    <p class="text-xs text-slate-500 mb-4 bg-green-50 text-green-700 p-3 rounded-xl border border-green-100">
                        ℹ️ <strong>Dokumentasi Kerja Wajib</strong>: Unggah minimal <strong>2 foto hasil pekerjaan</strong>. Tersedia opsi pengambilan langsung lewat Kamera HP atau memilih file dari Galeri.
                    </p>
                    
                    {{-- Webcam Live Stream (untuk Laptop/Desktop) --}}
                    <div id="webcamContainer" class="hidden mb-4 border border-slate-200 rounded-xl overflow-hidden bg-slate-950 relative">
                        <video id="webcamVideo" autoplay playsinline class="w-full h-[220px] bg-black object-cover"></video>
                        <div class="absolute bottom-3 left-0 right-0 flex justify-center gap-2">
                            <button type="button" id="snapPhotoBtn" class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-4 py-2 rounded-xl shadow cursor-pointer flex items-center gap-1">
                                📸 Jepret Foto
                            </button>
                            <button type="button" id="closeWebcamBtn" class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold px-4 py-2 rounded-xl shadow cursor-pointer">
                                Tutup Kamera
                            </button>
                        </div>
                    </div>

                    {{-- Opsi Upload --}}
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        {{-- Button Kamera --}}
                        <button type="button" id="cameraBtn" 
                            class="flex flex-col items-center justify-center p-4 border border-dashed border-slate-200 rounded-xl hover:bg-slate-50 hover:border-green-400 transition-colors cursor-pointer text-slate-600 hover:text-green-600 group">
                            <svg class="w-7 h-7 mb-2 text-slate-400 group-hover:text-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-xs font-bold">Ambil Foto (Kamera)</span>
                        </button>
                        
                        {{-- Button Galeri --}}
                        <button type="button" onclick="document.getElementById('galleryInput').click()" 
                            class="flex flex-col items-center justify-center p-4 border border-dashed border-slate-200 rounded-xl hover:bg-slate-50 hover:border-green-400 transition-colors cursor-pointer text-slate-600 hover:text-green-600 group">
                            <svg class="w-7 h-7 mb-2 text-slate-400 group-hover:text-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-bold">Pilih dari Galeri</span>
                        </button>
                    </div>

                    {{-- Input Files Tersembunyi --}}
                    <input type="file" id="cameraInput" accept="image/*" capture="environment" class="hidden">
                    <input type="file" id="galleryInput" accept="image/*" class="hidden" multiple>

                    {{-- Preview Foto --}}
                    <div class="mb-4">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Foto Terpilih (<span id="photoCount">0</span>/2)</p>
                        <div id="photoPreviewGrid" class="grid grid-cols-3 gap-2 max-h-[150px] overflow-y-auto p-1">
                            {{-- Preview items appended here dynamically --}}
                        </div>
                    </div>

                    {{-- Warning Validation --}}
                    <div id="validationWarning" class="hidden mb-3 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-600 font-semibold">
                        ⚠️ Harap pilih minimal 2 foto dokumentasi hasil kerja.
                    </div>

                    @if ($errors->has('work_photos'))
                    <div class="mb-3 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-600 font-semibold">
                        ⚠️ {{ $errors->first('work_photos') }}
                    </div>
                    @endif

                    <div class="grid grid-cols-2 gap-3 mt-6">
                        <button type="button" 
                                onclick="closeCompletionUploadModal()" 
                                class="w-full rounded-xl bg-slate-100 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-200 active:bg-slate-300 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" 
                                class="w-full rounded-xl bg-green-600 py-2.5 text-sm font-semibold text-white hover:bg-green-700 active:bg-green-800 transition-colors shadow-lg shadow-green-100 cursor-pointer flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Selesai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Fullscreen Image Modal -->
    <div id="image-modal" class="hidden fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-6 cursor-zoom-out" onclick="closeImageModal()">
        <img id="image-modal-img" src="" alt="Preview" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl">
        <button type="button" onclick="closeImageModal()" class="absolute top-4 right-4 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white rounded-full p-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

@push('scripts')
<script>
(function () {
    // ─── Elemen ───────────────────────────────────────────
    var canvas            = document.getElementById('signaturePad');
    var hint              = document.getElementById('signHint');
    var clearBtn          = document.getElementById('clearBtn');
    
    var canvasAssign      = document.getElementById('signaturePadAssign');
    var hintAssign        = document.getElementById('signHintAssign');
    var clearBtnAssign    = document.getElementById('clearBtnAssign');
    
    var approveForm       = document.getElementById('approveForm');
    var assignAndSignForm = document.getElementById('assignAndSignForm');
    var sigInput          = document.getElementById('signatureData');
    var rejectBtn         = document.getElementById('toggleRejectBtn');
    var rejectBox         = document.getElementById('rejectBox');

    // ─── Initialize regular signature pad ───
    if (canvas) {
        var ctx     = canvas.getContext('2d');
        var drawing = false;
        var hasSig  = false;

        function resizeCanvas() {
            var rect = canvas.getBoundingClientRect();
            var dpr  = window.devicePixelRatio || 1;
            canvas.width  = rect.width  * dpr;
            canvas.height = rect.height * dpr;
            ctx.scale(dpr, dpr);
            ctx.strokeStyle = '#1e293b';
            ctx.lineWidth   = 2.5;
            ctx.lineCap     = 'round';
            ctx.lineJoin    = 'round';
        }

        function getPos(e) {
            var rect = canvas.getBoundingClientRect();
            var src  = e.touches ? e.touches[0] : e;
            return { x: src.clientX - rect.left, y: src.clientY - rect.top };
        }

        function hideHint() {
            if (hint) hint.style.display = 'none';
        }

        function showHint() {
            if (hint) hint.style.removeProperty('display');
        }

        canvas.addEventListener('mousedown', function (e) {
            drawing = true;
            var p = getPos(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
        });
        canvas.addEventListener('mousemove', function (e) {
            if (!drawing) return;
            var p = getPos(e);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
            hasSig = true;
            hideHint();
        });
        canvas.addEventListener('mouseup',    function () { drawing = false; });
        canvas.addEventListener('mouseleave', function () { drawing = false; });

        canvas.addEventListener('touchstart', function (e) {
            e.preventDefault();
            drawing = true;
            var p = getPos(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
        }, { passive: false });
        canvas.addEventListener('touchmove', function (e) {
            e.preventDefault();
            if (!drawing) return;
            var p = getPos(e);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
            hasSig = true;
            hideHint();
        }, { passive: false });
        canvas.addEventListener('touchend', function () { drawing = false; });

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasSig = false;
                showHint();
            });
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();
    }

    // ─── Initialize assign signature pad ───
    if (canvasAssign) {
        var ctxAssign     = canvasAssign.getContext('2d');
        var drawingAssign = false;
        var hasSigAssign  = false;

        function resizeCanvasAssign() {
            var rect = canvasAssign.getBoundingClientRect();
            var dpr  = window.devicePixelRatio || 1;
            canvasAssign.width  = rect.width  * dpr;
            canvasAssign.height = rect.height * dpr;
            ctxAssign.scale(dpr, dpr);
            ctxAssign.strokeStyle = '#1e293b';
            ctxAssign.lineWidth   = 2.5;
            ctxAssign.lineCap     = 'round';
            ctxAssign.lineJoin    = 'round';
        }

        function getPosAssign(e) {
            var rect = canvasAssign.getBoundingClientRect();
            var src  = e.touches ? e.touches[0] : e;
            return { x: src.clientX - rect.left, y: src.clientY - rect.top };
        }

        function hideHintAssign() {
            if (hintAssign) hintAssign.style.display = 'none';
        }

        function showHintAssign() {
            if (hintAssign) hintAssign.style.removeProperty('display');
        }

        canvasAssign.addEventListener('mousedown', function (e) {
            drawingAssign = true;
            var p = getPosAssign(e);
            ctxAssign.beginPath();
            ctxAssign.moveTo(p.x, p.y);
        });
        canvasAssign.addEventListener('mousemove', function (e) {
            if (!drawingAssign) return;
            var p = getPosAssign(e);
            ctxAssign.lineTo(p.x, p.y);
            ctxAssign.stroke();
            hasSigAssign = true;
            hideHintAssign();
        });
        canvasAssign.addEventListener('mouseup',    function () { drawingAssign = false; });
        canvasAssign.addEventListener('mouseleave', function () { drawingAssign = false; });

        canvasAssign.addEventListener('touchstart', function (e) {
            e.preventDefault();
            drawingAssign = true;
            var p = getPosAssign(e);
            ctxAssign.beginPath();
            ctxAssign.moveTo(p.x, p.y);
        }, { passive: false });
        canvasAssign.addEventListener('touchmove', function (e) {
            e.preventDefault();
            if (!drawingAssign) return;
            var p = getPosAssign(e);
            ctxAssign.lineTo(p.x, p.y);
            ctxAssign.stroke();
            hasSigAssign = true;
            hideHintAssign();
        }, { passive: false });
        canvasAssign.addEventListener('touchend', function () { drawingAssign = false; });

        if (clearBtnAssign) {
            clearBtnAssign.addEventListener('click', function () {
                ctxAssign.clearRect(0, 0, canvasAssign.width, canvasAssign.height);
                hasSigAssign = false;
                showHintAssign();
            });
        }

        window.addEventListener('resize', resizeCanvasAssign);
        resizeCanvasAssign();
    }

    // ─── Form Approve Submit ───
    if (approveForm) {
        approveForm.addEventListener('submit', function (e) {
            var useTemplateChk = document.getElementById('useTemplateCheckbox');
            if (useTemplateChk && useTemplateChk.checked) {
                if (sigInput) {
                    sigInput.value = '{{ Auth::user()->signature_template }}';
                }
                return true;
            }
            
            if (!hasSig) {
                e.preventDefault();
                openValidationModal();
                return false;
            }
            if (sigInput && canvas) {
                sigInput.value = canvas.toDataURL('image/png');
            }
        });
    }

    // ─── Form Assign Submit ───
    if (assignAndSignForm) {
        assignAndSignForm.addEventListener('submit', function (e) {
            var useTemplateChk = document.getElementById('useTemplateCheckboxAssign');
            if (useTemplateChk && useTemplateChk.checked) {
                var assignSigInput = document.querySelector('#assignAndSignForm #signatureData');
                if (assignSigInput) {
                    assignSigInput.value = '{{ Auth::user()->signature_template }}';
                }
                return true;
            }
            
            // If template check is not present or unchecked, require drawing
            var assignSigInput = document.querySelector('#assignAndSignForm #signatureData');
            var assignHasSig = useTemplateChk ? hasSigAssign : hasSig;
            var activeCanvas = canvasAssign || canvas;
            
            if (!assignHasSig) {
                e.preventDefault();
                openValidationModal();
                return false;
            }
            if (assignSigInput && activeCanvas) {
                assignSigInput.value = activeCanvas.toDataURL('image/png');
            }
        });
    }

    // ─── Tombol Tolak ─────────────────────────────────────
    if (rejectBtn && rejectBox) {
        rejectBtn.addEventListener('click', function () {
            rejectBox.classList.toggle('hidden');
        });
    }

    // ─── Init ─────────────────────────────────────────────
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();
})();

// ─── PDF Preview Modal ────────────────────────────────────
function openPdfPreview() {
    var modal   = document.getElementById('pdf-preview-modal');
    var iframe  = document.getElementById('pdf-iframe');
    var loading = document.getElementById('pdf-loading');

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    // Show loading, hide iframe
    loading.style.display = '';
    iframe.classList.add('hidden');

    // Load PDF stream
    iframe.src = "{{ route('job-orders.preview-pdf', $jobOrder) }}";

    iframe.onload = function() {
        loading.style.display = 'none';
        iframe.classList.remove('hidden');
    };
}

function closePdfPreview() {
    var modal  = document.getElementById('pdf-preview-modal');
    var iframe = document.getElementById('pdf-iframe');

    modal.classList.add('hidden');
    document.body.style.overflow = '';
    iframe.src = ''; // Stop loading
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        var pdfModal = document.getElementById('pdf-preview-modal');
        if (pdfModal && !pdfModal.classList.contains('hidden')) {
            closePdfPreview();
        }
        var validationModal = document.getElementById('validationModal');
        if (validationModal && !validationModal.classList.contains('hidden')) {
            closeValidationModal();
        }
        var completionUploadModal = document.getElementById('completionUploadModal');
        if (completionUploadModal && !completionUploadModal.classList.contains('hidden')) {
            closeCompletionUploadModal();
        }
    }
});

// ─── Validation Modal Helpers ─────────────────────────────────────
function openValidationModal() {
    var modal = document.getElementById('validationModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

function closeValidationModal() {
    var modal = document.getElementById('validationModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

// ─── Completion Upload Modal Helpers ─────────────────────────────────────
function openCompletionUploadModal() {
    var modal = document.getElementById('completionUploadModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

function closeCompletionUploadModal() {
    var modal = document.getElementById('completionUploadModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
    if (typeof window.stopWebcamGlobal === 'function') {
        window.stopWebcamGlobal();
    }
}

// ─── Foto Kerja (Team Leader) ───────────────────────────
(function() {
    var cameraInput = document.getElementById('cameraInput');
    var galleryInput = document.getElementById('galleryInput');
    var completeForm = document.getElementById('completeTaskForm');
    var previewGrid = document.getElementById('photoPreviewGrid');
    var photoCountText = document.getElementById('photoCount');
    var valWarning = document.getElementById('validationWarning');
    var cameraBtn = document.getElementById('cameraBtn');

    var webcamStream = null;
    var webcamContainer = document.getElementById('webcamContainer');
    var webcamVideo = document.getElementById('webcamVideo');
    var snapPhotoBtn = document.getElementById('snapPhotoBtn');
    var closeWebcamBtn = document.getElementById('closeWebcamBtn');

    if (!cameraInput && !galleryInput) return;

    var selectedFiles = [];

    var isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

    function startWebcam() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            alert('Browser Anda tidak mendukung akses webcam.');
            cameraInput.click();
            return;
        }

        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
            .then(function(stream) {
                webcamStream = stream;
                if (webcamVideo) webcamVideo.srcObject = stream;
                if (webcamContainer) webcamContainer.classList.remove('hidden');
            })
            .catch(function(err) {
                console.error("Webcam error:", err);
                alert('Gagal mengakses kamera laptop: ' + err.message);
                cameraInput.click();
            });
    }

    function stopWebcam() {
        if (webcamStream) {
            webcamStream.getTracks().forEach(function(track) {
                track.stop();
            });
            webcamStream = null;
        }
        if (webcamVideo) {
            webcamVideo.srcObject = null;
        }
        if (webcamContainer) {
            webcamContainer.classList.add('hidden');
        }
    }

    window.stopWebcamGlobal = stopWebcam;

    if (cameraBtn) {
        cameraBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (isMobile) {
                cameraInput.click();
            } else {
                startWebcam();
            }
        });
    }

    if (closeWebcamBtn) {
        closeWebcamBtn.addEventListener('click', function(e) {
            e.preventDefault();
            stopWebcam();
        });
    }

    if (snapPhotoBtn) {
        snapPhotoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (!webcamVideo || !webcamStream) return;

            var canvas = document.createElement('canvas');
            canvas.width = webcamVideo.videoWidth || 640;
            canvas.height = webcamVideo.videoHeight || 480;
            var ctx = canvas.getContext('2d');
            ctx.drawImage(webcamVideo, 0, 0, canvas.width, canvas.height);

            canvas.toBlob(function(blob) {
                if (!blob) return;

                var fileName = 'captured_photo_' + Date.now() + '.jpg';
                var file = new File([blob], fileName, { type: 'image/jpeg' });

                selectedFiles.push(file);
                renderPreviews();
                stopWebcam();
            }, 'image/jpeg', 0.9);
        });
    }

    function handleFileSelect(e) {
        var files = e.target.files;
        if (!files) return;

        for (var i = 0; i < files.length; i++) {
            selectedFiles.push(files[i]);
        }

        renderPreviews();
        cameraInput.value = '';
        galleryInput.value = '';
    }

    function renderPreviews() {
        if (!previewGrid) return;
        previewGrid.innerHTML = '';
        photoCountText.innerText = selectedFiles.length;

        if (selectedFiles.length >= 2) {
            valWarning.classList.add('hidden');
        }

        selectedFiles.forEach(function (file, index) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var item = document.createElement('div');
                item.className = 'relative aspect-square border border-slate-200 rounded-xl overflow-hidden bg-slate-50';
                
                var img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-full object-cover';
                item.appendChild(img);

                var removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white rounded-full p-1 shadow transition-colors cursor-pointer';
                removeBtn.innerHTML = '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>';
                removeBtn.onclick = function () {
                    selectedFiles.splice(index, 1);
                    renderPreviews();
                };
                item.appendChild(removeBtn);

                previewGrid.appendChild(item);
            }
            reader.readAsDataURL(file);
        });
    }

    if (cameraInput) cameraInput.addEventListener('change', handleFileSelect);
    if (galleryInput) galleryInput.addEventListener('change', handleFileSelect);

    if (completeForm) {
        completeForm.addEventListener('submit', function (e) {
            if (selectedFiles.length < 2) {
                e.preventDefault();
                valWarning.classList.remove('hidden');
                return false;
            }

            var finalInput = document.createElement('input');
            finalInput.type = 'file';
            finalInput.name = 'work_photos[]';
            finalInput.multiple = true;
            finalInput.className = 'hidden';

            var dataTransfer = new DataTransfer();
            selectedFiles.forEach(function (file) {
                dataTransfer.items.add(file);
            });
            finalInput.files = dataTransfer.files;
            
            var oldInput = completeForm.querySelector('.final-work-photos');
            if (oldInput) oldInput.remove();

            finalInput.classList.add('final-work-photos');
            completeForm.appendChild(finalInput);
        });
    }
})();

// ═══ Fullscreen Modal Functions ═══
function openImageModal(src) {
    const modal = document.getElementById('image-modal');
    const modalImg = document.getElementById('image-modal-img');
    modalImg.src = src;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    const modal = document.getElementById('image-modal');
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}
</script>
@endpush
</x-app-layout>
