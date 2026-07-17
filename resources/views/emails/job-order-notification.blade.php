<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Job Order</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 0; -webkit-text-size-adjust: none; -ms-text-size-adjust: none; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f8fafc; padding: 24px 0; }
        .content { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02); }
        .header { background-color: #0f172a; padding: 24px; text-align: center; color: #ffffff; }
        .company-name { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; color: #94a3b8; }
        .header-title { font-size: 20px; font-weight: bold; margin-top: 6px; color: #ffffff; }
        .body { padding: 32px 24px; }
        .greeting { font-size: 16px; font-weight: bold; margin-bottom: 12px; }
        .intro-text { font-size: 14px; line-height: 1.6; color: #475569; margin-bottom: 24px; }
        .details-box { background-color: #f1f5f9; border-radius: 12px; padding: 20px; margin-bottom: 28px; }
        .detail-row { display: flex; margin-bottom: 10px; font-size: 13px; }
        .detail-row:last-child { margin-bottom: 0; }
        .detail-label { width: 140px; font-weight: bold; color: #64748b; shrink-0; }
        .detail-value { color: #0f172a; word-break: break-word; }
        .desc-box { margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0; font-style: italic; color: #334155; }
        .urgency-badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: bold; }
        .urgency-4 { background-color: #fee2e2; color: #991b1b; }
        .urgency-3 { background-color: #ffedd5; color: #9a3412; }
        .urgency-2 { background-color: #dbeafe; color: #1e40af; }
        .urgency-1 { background-color: #f1f5f9; color: #334155; }
        .cta-container { text-align: center; margin-top: 24px; }
        .cta-button { display: inline-block; background-color: #2563eb; color: #ffffff !important; text-decoration: none; padding: 14px 28px; border-radius: 12px; font-size: 14px; font-weight: bold; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2); transition: background-color 0.2s; }
        .footer { padding: 24px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #f1f5f9; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="content">
            {{-- Header --}}
            <div class="header">
                <div class="company-name">PT. Gajah Tunggal Tbk</div>
                <div class="header-title">
                    @if($type === 'pending_signature')
                        Persetujuan Job Order
                    @elseif($type === 'needs_assignment')
                        Penugasan Job Order Baru
                    @elseif($type === 'completed')
                        Job Order Selesai
                    @endif
                </div>
            </div>

            {{-- Body --}}
            <div class="body">
                <div class="greeting">Halo, {{ $roleName }}</div>
                <p class="intro-text">
                    @if($type === 'pending_signature')
                        Sebuah Job Order baru telah dibuat oleh staf/admin Anda dan membutuhkan tanda tangan persetujuan Anda agar dapat diteruskan ke departemen pelaksana.
                    @elseif($type === 'needs_assignment')
                        Sebuah Job Order dari departemen lain telah disetujui dan dikirimkan ke departemen pelaksana Anda. Silakan tugaskan Team Leader untuk memulai pengerjaan.
                    @elseif($type === 'completed')
                        Kabar baik, permintaan perbaikan Job Order Anda telah selesai dikerjakan oleh tim pelaksana dan diverifikasi secara penuh.
                    @elseif($type === 'assigned_to_tl')
                        Anda telah ditugaskan untuk mengerjakan Job Order berikut oleh Section Head Anda. Silakan pelajari deskripsi pekerjaan dan mulailah proses pengerjaan di lapangan.
                    @endif
                </p>

                {{-- Detail Job Order --}}
                <div class="details-box">
                    <div class="detail-row">
                        <span class="detail-label">No. Job Order</span>
                        <span class="detail-value" style="font-weight: bold; color: #2563eb;">{{ $jobOrder->job_number }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Tgl Pengajuan</span>
                        <span class="detail-value">{{ $jobOrder->job_date->format('d F Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Pemesan</span>
                        <span class="detail-value">{{ $jobOrder->originDepartment?->name }} ({{ $jobOrder->originDepartment?->code }})</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Pelaksana</span>
                        <span class="detail-value">{{ $jobOrder->destinationDepartment?->name }} ({{ $jobOrder->destinationDepartment?->code }})</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Urgensi</span>
                        <span class="detail-value">
                            <span class="urgency-badge urgency-{{ $jobOrder->urgency_level }}">
                                {{ $jobOrder->urgency_level === 4 ? 'Kritis' : ($jobOrder->urgency_level === 3 ? 'Tinggi' : ($jobOrder->urgency_level === 2 ? 'Sedang' : 'Rendah')) }}
                            </span>
                        </span>
                    </div>
                    @if($jobOrder->target_date)
                    <div class="detail-row">
                        <span class="detail-label">Tanggal Target</span>
                        <span class="detail-value" style="font-weight: bold;">{{ $jobOrder->target_date->format('d F Y') }}</span>
                    </div>
                    @endif
                    <div class="desc-box">
                        <strong>Deskripsi Pekerjaan:</strong><br>
                        {{ $jobOrder->job_description }}
                    </div>
                </div>

                {{-- CTA Button --}}
                <div class="cta-container">
                    <a href="{{ route('job-orders.show', $jobOrder) }}" class="cta-button">Lihat Job Order</a>
                </div>
            </div>

            {{-- Footer --}}
            <div class="footer">
                Email ini dikirim secara otomatis oleh Sistem Job Order PT Gajah Tunggal Tbk.<br>
                Harap tidak membalas email ini secara langsung.
            </div>
        </div>
    </div>
</body>
</html>
