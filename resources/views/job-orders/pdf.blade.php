<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Job Order {{ $jobOrder->job_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #000; }
        .page { padding: 15mm 15mm 15mm 15mm; }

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
<div class="page">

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
                        <td>@if($row[2])<span class="check-box">{{ $jobOrder->jobPurposes->contains('code', $row[2]) ? '✓' : '' }}</span> {{ $row[3] }}@endif</td>
                    </tr>
                    @endforeach
                </table>
            </td>
            <td style="width:50%; vertical-align:top; padding: 0;">
                <table style="width:100%; font-size:9px; border-collapse:collapse;">
                    <tr>
                        <td style="padding:2px 5px; border-bottom:1px solid #ccc; font-weight:bold;">Jenis:</td>
                        <td style="padding:2px 5px; border-bottom:1px solid #ccc;">
                            <span class="check-box">{{ $jobOrder->jobTypes->contains('code', 'new_creation') ? '✓' : '' }}</span> Pembuatan baru &nbsp;
                            <span class="check-box">{{ $jobOrder->jobTypes->contains('code', 'modification') ? '✓' : '' }}</span> Modifikasi
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:2px 5px; border-bottom:1px solid #ccc;"></td>
                        <td style="padding:2px 5px; border-bottom:1px solid #ccc;">
                            <span class="check-box">{{ $jobOrder->jobTypes->contains('code', 'installation') ? '✓' : '' }}</span> Pemasangan &nbsp;
                            <span class="check-box">{{ $jobOrder->jobTypes->contains('code', 'relocation') ? '✓' : '' }}</span> Pemindahan
                        </td>
                    </tr>
                    <tr><td style="padding:2px 5px; border-bottom:1px solid #ccc; font-weight:bold;">CEP No.</td><td style="padding:2px 5px; border-bottom:1px solid #ccc;">{{ $jobOrder->cep_no ?? '' }}</td></tr>
                    <tr><td style="padding:2px 5px; border-bottom:1px solid #ccc; font-weight:bold;">Lampiran</td><td style="padding:2px 5px; border-bottom:1px solid #ccc;">{{ $jobOrder->attachment ?? '' }}</td></tr>
                    <tr><td style="padding:2px 5px; border-bottom:1px solid #ccc; font-weight:bold;">DWG No.</td><td style="padding:2px 5px; border-bottom:1px solid #ccc;">{{ $jobOrder->dwg_no ?? '' }}</td></tr>
                    <tr><td style="padding:2px 5px; border-bottom:1px solid #ccc; font-weight:bold;">Mesin / No.</td><td style="padding:2px 5px; border-bottom:1px solid #ccc;">{{ $jobOrder->machine_no ?? '' }}</td></tr>
                    <tr><td style="padding:2px 5px; border-bottom:1px solid #ccc; font-weight:bold;">EJO No.</td><td style="padding:2px 5px; border-bottom:1px solid #ccc;">{{ $jobOrder->ejo_no ?? '' }}</td></tr>
                    <tr><td style="padding:2px 5px; font-weight:bold;">Catatan</td><td style="padding:2px 5px;">{{ $jobOrder->notes ?? '' }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- ══ DAFTAR ITEM ══ --}}
    <table class="items-table">
        <thead>
            <tr>
                <th class="no">No.</th>
                <th>Nama Material / Item</th>
                <th class="qty">Jumlah</th>
                <th class="unit">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobOrder->items as $index => $item)
            <tr>
                <td class="no">{{ $index + 1 }}</td>
                <td>{{ $item->item_name }}</td>
                <td class="qty">{{ rtrim(rtrim($item->quantity, '0'), '.') }}</td>
                <td class="unit">{{ $item->unit }}</td>
            </tr>
            @endforeach
            @for($i = $jobOrder->items->count(); $i < 10; $i++)
            <tr><td class="no">{{ $i + 1 }}</td><td>&nbsp;</td><td></td><td></td></tr>
            @endfor
        </tbody>
    </table>

    {{-- ══ TANDA TANGAN ══ --}}
    @php
        $sigOriginSH  = $jobOrder->getSignature('origin_section_head');
        $sigOriginDH  = $jobOrder->getSignature('origin_dept_head');
        $sigDestSH    = $jobOrder->getSignature('destination_section_head');
        $sigDestDH    = $jobOrder->getSignature('destination_dept_head');
    @endphp

    <table class="sig-table" style="margin-top:12px;">
        <tr>
            <td><strong>Pemesan</strong></td>
            <td><strong>Department Head<br>(Pemesan)</strong></td>
            <td><strong>Section Head<br>(Pelaksana)</strong></td>
            <td><strong>Department Head<br>(Pelaksana)</strong></td>
        </tr>
        <tr>
            <!-- Column 1: Pemesan -->
            <td style="height: 90px; vertical-align: bottom; padding: 5px;">
                @if($sigOriginSH)
                    <div style="height: 40px; text-align: center; margin-bottom: 5px;">
                        @if($sigOriginSH->signature_image)
                            <img src="{{ $sigOriginSH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                        @else
                            <div style="font-size:9px; color:#1a5276; line-height: 40px;">✓ Disetujui</div>
                        @endif
                    </div>
                @else
                    <div style="height: 45px;"></div>
                @endif
                <div class="sig-name" style="margin-top: 0; border-top: 1px solid #000; padding-top: 2px;">{{ $sigOriginSH?->user->name ?? '________________' }}</div>
                <div class="sig-title">Section Head ({{ $jobOrder->originDepartment->code }})</div>
                @if($sigOriginSH)<div class="sig-title">{{ $sigOriginSH->signed_at->format('d/m/Y') }}</div>@endif
            </td>

            <!-- Column 2: Dept Head Pemesan -->
            <td style="height: 90px; vertical-align: bottom; padding: 5px;">
                @if($sigOriginDH)
                    <div style="height: 40px; text-align: center; margin-bottom: 5px;">
                        @if($sigOriginDH->signature_image)
                            <img src="{{ $sigOriginDH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                        @else
                            <div style="font-size:9px; color:#1a5276; line-height: 40px;">✓ Disetujui</div>
                        @endif
                    </div>
                @else
                    <div style="height: 45px;"></div>
                @endif
                <div class="sig-name" style="margin-top: 0; border-top: 1px solid #000; padding-top: 2px;">{{ $sigOriginDH?->user->name ?? '________________' }}</div>
                <div class="sig-title">Dept. Head ({{ $jobOrder->originDepartment->code }})</div>
                @if($sigOriginDH)<div class="sig-title">{{ $sigOriginDH->signed_at->format('d/m/Y') }}</div>@endif
            </td>

            <!-- Column 3: Section Head Pelaksana -->
            <td style="height: 90px; vertical-align: bottom; padding: 5px;">
                @if($sigDestSH)
                    <div style="height: 40px; text-align: center; margin-bottom: 5px;">
                        @if($sigDestSH->signature_image)
                            <img src="{{ $sigDestSH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                        @else
                            <div style="font-size:9px; color:#1a5276; line-height: 40px;">✓ Disetujui</div>
                        @endif
                    </div>
                @else
                    <div style="height: 45px;"></div>
                @endif
                <div class="sig-name" style="margin-top: 0; border-top: 1px solid #000; padding-top: 2px;">{{ $sigDestSH?->user->name ?? '________________' }}</div>
                <div class="sig-title">Section Head ({{ $jobOrder->destinationDepartment->code }})</div>
                @if($sigDestSH)<div class="sig-title">{{ $sigDestSH->signed_at->format('d/m/Y') }}</div>@endif
            </td>

            <!-- Column 4: Dept Head Pelaksana -->
            <td style="height: 90px; vertical-align: bottom; padding: 5px;">
                @if($sigDestDH)
                    <div style="height: 40px; text-align: center; margin-bottom: 5px;">
                        @if($sigDestDH->signature_image)
                            <img src="{{ $sigDestDH->signature_image }}" alt="TTD" style="max-height:40px; max-width:80px; display: inline-block;">
                        @else
                            <div style="font-size:9px; color:#1a5276; line-height: 40px;">✓ Disetujui</div>
                        @endif
                    </div>
                @else
                    <div style="height: 45px;"></div>
                @endif
                <div class="sig-name" style="margin-top: 0; border-top: 1px solid #000; padding-top: 2px;">{{ $sigDestDH?->user->name ?? '________________' }}</div>
                <div class="sig-title">Dept. Head ({{ $jobOrder->destinationDepartment->code }})</div>
                @if($sigDestDH)<div class="sig-title">{{ $sigDestDH->signed_at->format('d/m/Y') }}</div>@endif
            </td>
        </tr>
    </table>

    {{-- ══ COPIES ══ --}}
    <div class="copies-box">
        <strong>Distribusi Salinan:</strong>
        <ol>
            <li>Putih : Pelaksana</li>
            <li>Merah : Mgr Eng.</li>
            <li>Biru : Gudang Sparepart</li>
            <li>Kuning : Pemeriksa</li>
            <li>Hijau : Pemesan</li>
        </ol>
    </div>

    {{-- Urgency & Priority Info --}}
    <div style="margin-top:8px; font-size:8px; color:#777; border-top:1px solid #ccc; padding-top:4px;">
        Tingkat Urgensi: <strong>{{ $jobOrder->urgency_label }}</strong>
        @if($jobOrder->target_date) &nbsp;|&nbsp; Target: <strong>{{ $jobOrder->target_date->format('d/m/Y') }}</strong> @endif
        &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}
        &nbsp;|&nbsp; Status: {{ $jobOrder->status_label }}
    </div>
</div>
</body>
</html>
