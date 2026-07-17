<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Job Orders Selesai</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #000; }
        .page { padding: 15mm 15mm 15mm 15mm; page-break-inside: avoid; }
        .page-break { page-break-after: always; }

        /* Header */
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 8px; }
        .company-name { font-weight: bold; font-size: 11px; }
        .jo-title { font-size: 22px; font-weight: bold; text-align: center; flex: 1; letter-spacing: 3px; }
        .jo-info { border: 1px solid #000; font-size: 9px; }
        .jo-info td { padding: 2px 6px; border-bottom: 1px solid #ccc; }
        .jo-info td:first-child { border-right: 1px solid #ccc; width: 40px; font-weight: bold; }

        /* Sections */
        .section { margin-bottom: 6px; }
        .section-table { width: 100%; border-collapse: collapse; }
        .section-table td, .section-table th { border: 1px solid #000; padding: 3px 5px; vertical-align: top; }
        .label { font-weight: bold; background: #f5f5f5; width: 100px; }
        .value { }

        /* Checkboxes */
        .check-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2px; }
        .check-item { display: flex; align-items: center; gap: 4px; font-size: 9px; }
        .check-box { width: 10px; height: 10px; border: 1px solid #000; display: inline-flex; align-items: center; justify-content: center; font-size: 8px; }
        .check-box.checked { }

        /* Items Table */
        .items-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .items-table th { border: 1px solid #000; padding: 3px 5px; background: #f5f5f5; font-size: 9px; text-align: center; }
        .items-table td { border: 1px solid #000; padding: 3px 5px; font-size: 9px; }
        .items-table .no { text-align: center; width: 25px; }
        .items-table .qty { text-align: right; width: 50px; }
        .items-table .unit { text-align: center; width: 60px; }

        /* Signature Table */
        .sig-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .sig-table td { border: 1px solid #000; padding: 4px 6px; text-align: center; font-size: 9px; }
        .sig-table .sig-name { font-weight: bold; font-size: 9px; margin-top: 40px; border-top: 1px solid #000; padding-top: 2px; }
        .sig-title { font-size: 8px; color: #555; }
        .sig-box { height: 55px; }

        /* Urgency */
        .urgency-critical { color: #c0392b; font-weight: bold; }
        .urgency-high { color: #e67e22; font-weight: bold; }

        /* Copies info */
        .copies-box { border: 1px solid #000; padding: 4px 6px; font-size: 8px; margin-top: 6px; }
        .copies-box ol { margin-left: 12px; }
        .copies-box li { margin-bottom: 1px; }
    </style>
</head>
<body>

@foreach($jobOrders as $index => $jobOrder)
<div class="page {{ $index < count($jobOrders) - 1 ? 'page-break' : '' }}">

    {{-- ══ HEADER ══ --}}
    <div class="header">
        <div>
            <div class="company-name">PT. GAJAH TUNGGAL Tbk</div>
            &nbsp;
        </div>
        <div class="jo-title">JOB ORDER</div>
        <div>
            <table class="jo-info">
                <tr><td>No.</td><td>{{ $jobOrder->job_number }}</td></tr>
                <tr><td>Tgl</td><td>{{ $jobOrder->job_date->format('d F Y') }}</td></tr>
                <tr><td>C.C</td><td>{{ $jobOrder->cc ?? '-' }}</td></tr>
            </table>
        </div>
    </div>

    {{-- ══ PEKERJAAN ══ --}}
    <table class="section-table" style="margin-bottom: 5px;">
        <tr>
            <td class="label" style="width:80px;">Pekerjaan</td>
            <td colspan="3">{{ $jobOrder->job_description }}</td>
        </tr>
    </table>

    {{-- ══ JENIS & INFO KANAN ══ --}}
    <table class="section-table" style="margin-bottom: 5px;">
        <tr>
            <td style="width:50%; vertical-align:top; border-right: 2px solid #000;">
                <table style="width:100%; font-size:9px; border-collapse:collapse;">
                    <tr>
                        <td colspan="2" style="padding-bottom:3px; font-weight:bold;">Tujuan:</td>
                    </tr>
                    @foreach([
                        ['new_production','Produksi Baru','production_increase','Produksi Naik'],
                        ['quality','Quality Naik','reduce_manpower','Mengurangi Tenaga'],
                        ['reduce_waste','Menurunkan Scrap','safety','Keselamatan'],
                        ['replacement','Penggantian','cadangan','Cadangan'],
                        ['dll','Dll.','',''],
                    ] as $row)
                    <tr>
                        <td><span class="check-box">{{ $jobOrder->jobPurposes->contains('code', $row[0]) ? '✓' : '' }}</span> {{ $row[1] }}</td>
                        @if($row[2])
                        <td><span class="check-box">{{ $jobOrder->jobPurposes->contains('code', $row[2]) ? '✓' : '' }}</span> {{ $row[3] }}</td>
                        @else
                        <td></td>
                        @endif
                    </tr>
                    @endforeach
                </table>
            </td>
            <td style="width:50%; vertical-align:top;">
                <table style="width:100%; font-size:9px; border-collapse:collapse;">
                    <tr>
                        <td colspan="2" style="padding-bottom:3px; font-weight:bold;">Jenis Pekerjaan:</td>
                    </tr>
                    @foreach([
                        ['new_creation','Pembuatan Baru','relocation','Pemindahan'],
                        ['modification','Modifikasi','',''],
                        ['installation','Pemasangan','',''],
                    ] as $row)
                    <tr>
                        <td><span class="check-box">{{ $jobOrder->jobTypes->contains('code', $row[0]) ? '✓' : '' }}</span> {{ $row[1] }}</td>
                        @if($row[2])
                        <td><span class="check-box">{{ $jobOrder->jobTypes->contains('code', $row[2]) ? '✓' : '' }}</span> {{ $row[3] }}</td>
                        @else
                        <td></td>
                        @endif
                    </tr>
                    @endforeach
                </table>
            </td>
        </tr>
    </table>

    {{-- Detail Pelaksana & Urgensi --}}
    <table class="section-table" style="margin-bottom: 5px;">
        <tr>
            <td class="label" style="width:120px;">Bagian Pemohon</td>
            <td class="value" style="width:180px;">{{ $jobOrder->originDepartment?->name }} ({{ $jobOrder->originDepartment?->code }})</td>
            <td class="label" style="width:120px;">Sifat Urgensi</td>
            <td class="value">
                <span class="{{ $jobOrder->urgency_level === 4 ? 'urgency-critical' : ($jobOrder->urgency_level === 3 ? 'urgency-high' : '') }}">
                    {{ $jobOrder->urgency_level === 4 ? 'KRITIS' : ($jobOrder->urgency_level === 3 ? 'TINGGI' : ($jobOrder->urgency_level === 2 ? 'SEDANG' : 'BIASA')) }}
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Tanggal Target</td>
            <td class="value">{{ $jobOrder->target_date ? $jobOrder->target_date->format('d F Y') : '-' }}</td>
            <td class="label">Status Saat Ini</td>
            <td class="value font-semibold">{{ $jobOrder->status_label }}</td>
        </tr>
    </table>

    {{-- ══ DAFTAR BARANG/MATERIAL ══ --}}
    @if($jobOrder->items->count() > 0)
    <table class="items-table">
        <thead>
            <tr>
                <th class="no">No.</th>
                <th>Nama Barang / Deskripsi Material</th>
                <th class="qty">Jumlah</th>
                <th class="unit">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobOrder->items->sortBy('sort_order') as $indexItem => $item)
            <tr>
                <td class="no">{{ $indexItem + 1 }}</td>
                <td>{{ $item->item_name }}</td>
                <td class="qty">{{ number_format($item->quantity, 0, ',', '.') }}</td>
                <td class="unit">{{ $item->unit }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="border: 1px solid #000; padding: 10px; text-align: center; margin-top: 8px; font-size: 9px; font-style: italic;">
        Tidak ada daftar barang/material untuk Job Order ini.
    </div>
    @endif

    {{-- ══ SIGNATURES TABLE ══ --}}
    <table class="sig-table">
        @php
            $sigOriginSH  = $jobOrder->getSignature('origin_section_head');
            $sigOriginDH  = $jobOrder->getSignature('origin_dept_head');
            $sigDestSH    = $jobOrder->getSignature('destination_section_head');
            $sigDestDH    = $jobOrder->getSignature('destination_dept_head');
        @endphp
        <tr>
            <td style="width: 25%;">
                <div class="sig-title">Diminta Oleh (Pemohon)</div>
                <div class="sig-box">
                    @if($sigOriginSH && $sigOriginSH->signature_image)
                        <img src="{{ $sigOriginSH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                    @endif
                </div>
                <div class="sig-name">{{ $sigOriginSH ? $sigOriginSH->user->name : ($jobOrder->creator ? $jobOrder->creator->name : '-') }}</div>
                <div class="sig-title">Section Head</div>
            </td>
            <td style="width: 25%;">
                <div class="sig-title">Disetujui Oleh (Pemohon)</div>
                <div class="sig-box">
                    @if($sigOriginDH && $sigOriginDH->signature_image)
                        <img src="{{ $sigOriginDH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                    @endif
                </div>
                <div class="sig-name">{{ $sigOriginDH ? $sigOriginDH->user->name : '-' }}</div>
                <div class="sig-title">Department Head</div>
            </td>
            <td style="width: 25%;">
                <div class="sig-title">Diterima Oleh (Pelaksana)</div>
                <div class="sig-box">
                    @if($sigDestSH && $sigDestSH->signature_image)
                        <img src="{{ $sigDestSH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                    @endif
                </div>
                <div class="sig-name">{{ $sigDestSH ? $sigDestSH->user->name : '-' }}</div>
                <div class="sig-title">Section Head</div>
            </td>
            <td style="width: 25%;">
                <div class="sig-title">Disetujui Oleh (Pelaksana)</div>
                <div class="sig-box">
                    @if($sigDestDH && $sigDestDH->signature_image)
                        <img src="{{ $sigDestDH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                    @endif
                </div>
                <div class="sig-name">{{ $sigDestDH ? $sigDestDH->user->name : '-' }}</div>
                <div class="sig-title">Department Head</div>
            </td>
        </tr>
    </table>

    {{-- ══ KETENTUAN LEMBAR CONVENSIONAL ══ --}}
    <div class="copies-box">
        <strong>Lembar Distribusi Copy:</strong>
        <ol>
            <li>Lembar Asli (Putih): Departemen Pelaksana (IEM/Maintenance) untuk arsip pengerjaan</li>
            <li>Lembar Copy 2 (Merah): Departemen Pemohon untuk arsip pengajuan</li>
            <li>Lembar Copy 3 (Kuning): Departemen Accounting (jika perbaikan membutuhkan kapitalisasi aset)</li>
        </ol>
    </div>

</div>
@endforeach

</body>
</html>
