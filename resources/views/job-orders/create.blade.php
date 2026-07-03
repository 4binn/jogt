<x-app-layout>
    <x-slot name="title">Buat Job Order Baru</x-slot>
    <x-slot name="subtitle">Form akan diteruskan ke Section Head untuk persetujuan</x-slot>

    <form method="POST" action="{{ route('job-orders.store') }}" id="jo-form" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- ══ KOLOM KIRI: Info Utama ══ --}}
            <div class="xl:col-span-2 space-y-5">

                {{-- Header Form --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-5">
                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <div class="text-white text-center md:text-left w-full md:w-auto">
                                <p class="text-[10px] text-slate-400 uppercase tracking-[0.2em] mb-1">PT. Gajah Tunggal Tbk</p>
                                <h2 class="text-2xl font-black tracking-[0.15em]">JOB ORDER</h2>
                            </div>
                            <div class="flex-1 w-full md:w-auto mt-4 md:mt-0">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 ml-1">No.</span>
                                        <input type="text" name="job_number" value="{{ old('job_number', $nextNumber) }}" readonly
                                            class="bg-slate-800/50 border border-slate-700 rounded-xl px-3 py-2 text-white text-xs w-full focus:ring-1 focus:ring-blue-500 outline-none font-mono">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 ml-1">Tgl.</span>
                                        <input type="date" name="job_date" value="{{ old('job_date', date('Y-m-d')) }}"
                                            class="bg-slate-800/50 border border-slate-700 rounded-xl px-3 py-2 text-white text-xs w-full focus:ring-1 focus:ring-blue-500 outline-none"
                                            style="color-scheme: dark;">
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 ml-1">C.C</span>
                                        <input type="text" name="cc" value="{{ old('cc') }}"
                                            class="bg-slate-800/50 border border-slate-700 rounded-xl px-3 py-2 text-white text-xs w-full focus:ring-1 focus:ring-blue-500 outline-none"
                                            placeholder="Nomor CC">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        {{-- Pekerjaan / Deskripsi --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">Pekerjaan <span class="text-red-500">*</span></label>
                            <textarea name="job_description" rows="3"
                                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                                placeholder="Deskripsi pekerjaan yang diminta...">{{ old('job_description') }}</textarea>
                            @error('job_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Tujuan Departemen --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wide mb-1.5">Ditujukan ke Departemen <span class="text-red-500">*</span></label>
                            <select name="destination_department_id"
                                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Pilih Departemen Pelaksana --</option>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('destination_department_id') == $dept->id ? 'selected' : '' }}>
                                    [{{ $dept->code }}] {{ $dept->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('destination_department_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Jenis Pekerjaan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
                            <div>
                                <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">Jenis Pekerjaan <span class="text-red-500">*</span></p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-1.5 gap-x-4">
                                    @foreach($jobTypes as $type)
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="job_types[]" value="{{ $type->id }}" {{ is_array(old('job_types')) && in_array($type->id, old('job_types')) ? 'checked' : '' }}
                                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm text-slate-600">{{ $type->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @error('job_types') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">Tujuan <span class="text-red-500">*</span></p>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-y-1.5 gap-x-2">
                                    @foreach($jobPurposes as $purpose)
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="purposes[]" value="{{ $purpose->id }}" {{ is_array(old('purposes')) && in_array($purpose->id, old('purposes')) ? 'checked' : '' }}
                                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-xs lg:text-sm text-slate-600 truncate">{{ $purpose->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @error('purposes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Detail Teknis --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                            @foreach(['cep_no' => 'CEP No.', 'attachment' => 'Lampiran', 'dwg_no' => 'DWG No.', 'machine_no' => 'Mesin / No.', 'ejo_no' => 'EJO No.'] as $name => $label)
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1">{{ $label }}</label>
                                <input type="text" name="{{ $name }}" value="{{ old($name) }}"
                                    class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            @endforeach
                            <div class="col-span-1 sm:col-span-2 lg:col-span-3 xl:col-span-4">
                                <label class="block text-xs font-semibold text-slate-500 mb-1">Catatan</label>
                                <textarea name="notes" rows="2"
                                    class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ TABEL MATERIAL / ITEM ══ --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="font-semibold text-slate-800">Daftar Material / Item</h3>
                        <button type="button" id="add-item"
                            class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-700 text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Item
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase w-8">No</th>
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Nama Material / Item</th>
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase w-28">Jumlah</th>
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase w-28">Satuan</th>
                                    <th class="w-10 px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody id="items-container">
                                <tr class="item-row border-b border-slate-50">
                                    <td class="px-4 py-2 text-slate-400 text-xs item-no">1</td>
                                    <td class="px-4 py-2">
                                        <input type="text" name="items[0][item_name]" placeholder="Nama material..."
                                            class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" name="items[0][quantity]" value="1" step="0.01" min="0.01"
                                            class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="text" name="items[0][unit]" placeholder="pcs, meter..."
                                            class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                    </td>
                                    <td class="px-4 py-2"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @error('items') <p class="text-red-500 text-xs px-6 pb-3">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- ══ KOLOM KANAN: Prioritas & Submit ══ --}}
            <div class="space-y-5">

                {{-- Priority Scheduling --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <h3 class="font-semibold text-slate-800">Tambah Lampiran Gambar</h3>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4">
                            <label class="block text-xs font-semibold text-blue-600 uppercase tracking-wide mb-2">Lampiran Gambar (Opsional)</label>
                            <input type="file" name="job_image" id="job-image-input" accept="image/*"
                                class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-2 italic">* Maksimal 2MB. Format: JPG, PNG, GIF.</p>

                            {{-- Preview Container --}}
                            <div id="image-preview-container" class="hidden mt-3">
                                <div class="relative bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                                    <div class="flex items-start gap-3 p-3">
                                        {{-- Thumbnail --}}
                                        <div class="w-28 h-28 rounded-lg overflow-hidden bg-slate-100 shrink-0 flex items-center justify-center">
                                            <img id="image-preview-img" src="" alt="Preview"
                                                class="w-full h-full object-cover cursor-zoom-in"
                                                onclick="openImageModal(this.src)">
                                        </div>
                                        {{-- Info --}}
                                        <div class="flex-1 min-w-0 py-1">
                                            <p id="image-preview-name" class="text-xs font-semibold text-slate-700 truncate"></p>
                                            <p id="image-preview-size" class="text-[11px] text-slate-400 mt-0.5"></p>
                                            <p id="image-preview-dims" class="text-[11px] text-slate-400 mt-0.5"></p>
                                            <button type="button" onclick="clearImagePreview()"
                                                class="mt-2 inline-flex items-center gap-1 text-xs text-red-500 hover:text-red-700 font-medium transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Hapus gambar
                                            </button>
                                        </div>
                                    </div>
                                    {{-- Error message --}}
                                    <div id="image-preview-error" class="hidden px-3 pb-3">
                                        <p class="text-xs text-red-600 bg-red-50 rounded-lg px-3 py-2 font-medium"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Fullscreen Image Modal --}}
                        <div id="image-modal" class="hidden fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-6 cursor-zoom-out" onclick="closeImageModal()">
                            <img id="image-modal-img" src="" alt="Preview"
                                class="max-w-full max-h-full object-contain rounded-xl shadow-2xl">
                            <button type="button" onclick="closeImageModal()"
                                class="absolute top-4 right-4 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white rounded-full p-2 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>


                        <div>
                            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                <strong class="text-slate-600">ℹ Target Penyelesaian</strong> — akan dihitung otomatis oleh sistem berdasarkan algoritma Priority Scheduling saat JO masuk antrian departemen pelaksana.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Info Alur --}}
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5">
                    <h4 class="text-sm font-semibold text-blue-800 mb-3">Alur Setelah Submit:</h4>
                    <ol class="space-y-2 text-xs text-blue-700">
                        <li class="flex items-start gap-2">
                            <span class="bg-blue-200 text-blue-800 rounded-full w-4 h-4 flex items-center justify-center text-xs shrink-0 mt-0.5">1</span>
                            Section Head dept. Anda menandatangani
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="bg-blue-200 text-blue-800 rounded-full w-4 h-4 flex items-center justify-center text-xs shrink-0 mt-0.5">2</span>
                            Dept. Head dept. Anda menandatangani
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="bg-blue-200 text-blue-800 rounded-full w-4 h-4 flex items-center justify-center text-xs shrink-0 mt-0.5">3</span>
                            JO masuk ke antrian dept. tujuan
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="bg-blue-200 text-blue-800 rounded-full w-4 h-4 flex items-center justify-center text-xs shrink-0 mt-0.5">4</span>
                            Dept. tujuan mengerjakan & menandatangani selesai
                        </li>
                    </ol>
                </div>

                {{-- Submit --}}
                <div class="flex flex-col gap-3">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold text-sm shadow-lg shadow-blue-200 transition-all hover:-translate-y-0.5">
                        Kirim Job Order
                    </button>
                    <a href="{{ route('job-orders.index') }}"
                        class="w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 py-3 rounded-xl font-semibold text-sm transition-colors">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>

@push('scripts')
<script>
let itemIndex = 1;

document.getElementById('add-item').addEventListener('click', function () {
    const tbody = document.getElementById('items-container');
    const row = document.createElement('tr');
    row.className = 'item-row border-b border-slate-50';
    row.innerHTML = `
        <td class="px-4 py-2 text-slate-400 text-xs item-no">${itemIndex + 1}</td>
        <td class="px-4 py-2">
            <input type="text" name="items[${itemIndex}][item_name]" placeholder="Nama material..."
                class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </td>
        <td class="px-4 py-2">
            <input type="number" name="items[${itemIndex}][quantity]" value="1" step="0.01" min="0.01"
                class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </td>
        <td class="px-4 py-2">
            <input type="text" name="items[${itemIndex}][unit]" placeholder="pcs, meter..."
                class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </td>
        <td class="px-4 py-2">
            <button type="button" onclick="removeItem(this)" class="text-red-400 hover:text-red-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </td>`;
    tbody.appendChild(row);
    itemIndex++;
    updateNumbers();
});

function removeItem(btn) {
    btn.closest('tr').remove();
    updateNumbers();
}

function updateNumbers() {
    document.querySelectorAll('.item-no').forEach((el, i) => el.textContent = i + 1);
}

// ═══════════════════════════════════════════════
//  VALIDASI FORM — Alert untuk field wajib
// ═══════════════════════════════════════════════
(function() {
    const form = document.getElementById('jo-form');
    const ERROR_CLASS = 'ring-2 ring-red-400 border-red-300';

    // Definisi field wajib
    const requiredFields = [
        { name: 'job_description', label: 'Deskripsi Pekerjaan', type: 'textarea' },
        { name: 'destination_department_id', label: 'Departemen Pelaksana', type: 'select' },
        { name: 'job_date', label: 'Tanggal', type: 'input' },
    ];

    // Hapus alert & error highlights sebelumnya
    function clearErrors() {
        const existing = document.getElementById('validation-alert');
        if (existing) existing.remove();

        form.querySelectorAll('.' + ERROR_CLASS.split(' ').join('.')).forEach(el => {
            ERROR_CLASS.split(' ').forEach(cls => el.classList.remove(cls));
        });
    }

    // Tampilkan alert banner
    function showAlert(errors) {
        clearErrors();

        const alert = document.createElement('div');
        alert.id = 'validation-alert';
        alert.className = 'mb-5 bg-red-50 border border-red-200 rounded-2xl p-4 animate-in';
        alert.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-red-800 mb-1">Form belum lengkap!</h4>
                    <p class="text-xs text-red-600 mb-2">Mohon lengkapi field berikut sebelum mengirim:</p>
                    <ul class="space-y-1">
                        ${errors.map(e => `<li class="flex items-center gap-1.5 text-xs text-red-700"><span class="w-1.5 h-1.5 bg-red-400 rounded-full shrink-0"></span>${e}</li>`).join('')}
                    </ul>
                </div>
                <button type="button" onclick="this.closest('#validation-alert').remove()"
                    class="text-red-400 hover:text-red-600 shrink-0 p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;

        form.insertBefore(alert, form.firstElementChild);
        alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Highlight field yang error
    function highlightField(fieldEl) {
        if (fieldEl) {
            ERROR_CLASS.split(' ').forEach(cls => fieldEl.classList.add(cls));
        }
    }

    form.addEventListener('submit', function(e) {
        clearErrors();
        const errors = [];
        let firstErrorField = null;

        // 1. Cek field-field wajib
        requiredFields.forEach(f => {
            const el = form.querySelector(`[name="${f.name}"]`);
            if (!el) return;

            const val = el.value.trim();
            if (!val || val === '') {
                errors.push(f.label + ' wajib diisi');
                highlightField(el);
                if (!firstErrorField) firstErrorField = el;
            }
        });

        // 1.5 Cek minimal 1 Jenis Pekerjaan terpilih
        const typeCheckboxes = form.querySelectorAll('input[name="job_types[]"]:checked');
        if (typeCheckboxes.length === 0) {
            errors.push('Minimal 1 Jenis Pekerjaan harus dipilih');
            const typeInput = form.querySelector('input[name="job_types[]"]');
            if (typeInput && !firstErrorField) firstErrorField = typeInput;
        }

        // 1.6 Cek minimal 1 Tujuan terpilih
        const purposeCheckboxes = form.querySelectorAll('input[name="purposes[]"]:checked');
        if (purposeCheckboxes.length === 0) {
            errors.push('Minimal 1 Tujuan harus dipilih');
            const purposeInput = form.querySelector('input[name="purposes[]"]');
            if (purposeInput && !firstErrorField) firstErrorField = purposeInput;
        }

        // 2. Cek minimal 1 item material dengan nama terisi
        const itemNames = form.querySelectorAll('[name*="[item_name]"]');
        let hasValidItem = false;
        itemNames.forEach(input => {
            if (input.value.trim() !== '') hasValidItem = true;
        });
        if (!hasValidItem) {
            errors.push('Minimal 1 item material harus diisi');
            if (itemNames.length > 0) {
                highlightField(itemNames[0]);
                if (!firstErrorField) firstErrorField = itemNames[0];
            }
        }

        // 3. Cek quantity harus > 0
        const quantities = form.querySelectorAll('[name*="[quantity]"]');
        quantities.forEach((input, idx) => {
            const itemName = form.querySelector(`[name="items[${idx}][item_name]"]`);
            if (itemName && itemName.value.trim() !== '' && (!input.value || parseFloat(input.value) <= 0)) {
                errors.push(`Jumlah item #${idx + 1} harus lebih dari 0`);
                highlightField(input);
                if (!firstErrorField) firstErrorField = input;
            }
        });

        // Jika ada error, tampilkan alert & batalkan submit
        if (errors.length > 0) {
            e.preventDefault();
            showAlert(errors);
            if (firstErrorField) {
                firstErrorField.focus();
            }
        }
    });

    // Auto-clear error highlight saat user mulai mengetik/memilih
    form.addEventListener('input', function() {
        clearErrors();
    });
    form.addEventListener('change', function() {
        clearErrors();
    });
})();

// ═══════════════════════════════════════════════
//  PREVIEW GAMBAR — Preview sebelum upload
// ═══════════════════════════════════════════════
(function() {
    const fileInput    = document.getElementById('job-image-input');
    const container    = document.getElementById('image-preview-container');
    const previewImg   = document.getElementById('image-preview-img');
    const previewName  = document.getElementById('image-preview-name');
    const previewSize  = document.getElementById('image-preview-size');
    const previewDims  = document.getElementById('image-preview-dims');
    const errorBox     = document.getElementById('image-preview-error');
    const MAX_SIZE_MB  = 2;

    if (!fileInput) return;

    function formatFileSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(2) + ' MB';
    }

    function showError(message) {
        errorBox.classList.remove('hidden');
        errorBox.querySelector('p').textContent = '⚠ ' + message;
    }

    function hideError() {
        errorBox.classList.add('hidden');
    }

    fileInput.addEventListener('change', function() {
        hideError();

        if (!this.files || !this.files[0]) {
            container.classList.add('hidden');
            return;
        }

        const file = this.files[0];

        // Validasi tipe file
        if (!file.type.startsWith('image/')) {
            container.classList.add('hidden');
            showError('File bukan gambar. Pilih file JPG, PNG, atau GIF.');
            return;
        }

        // Validasi ukuran
        if (file.size > MAX_SIZE_MB * 1024 * 1024) {
            container.classList.remove('hidden');
            showError('Ukuran file ' + formatFileSize(file.size) + ' melebihi batas maksimum ' + MAX_SIZE_MB + 'MB.');
        }

        // Tampilkan info
        previewName.textContent = file.name;
        previewSize.textContent = 'Ukuran: ' + formatFileSize(file.size);

        // Baca & tampilkan preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            container.classList.remove('hidden');

            // Dapatkan dimensi gambar
            const img = new Image();
            img.onload = function() {
                previewDims.textContent = 'Dimensi: ' + img.width + ' × ' + img.height + ' px';
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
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

function clearImagePreview() {
    const fileInput = document.getElementById('job-image-input');
    const container = document.getElementById('image-preview-container');
    const errorBox  = document.getElementById('image-preview-error');
    fileInput.value = '';
    container.classList.add('hidden');
    errorBox.classList.add('hidden');
}

// Tutup modal dengan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeImageModal();
});
</script>
@endpush
</x-app-layout>
