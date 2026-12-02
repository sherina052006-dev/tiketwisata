<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket Digital {{ $booking->ticket->ticket_code }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 24px;
            font-size: 12px;
            line-height: 1.5;
        }
        .ticket-card {
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
        }
        .header {
            background-color: #0f766e;
            color: #ffffff;
            padding: 20px 24px;
        }
        .header-sub {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #99f6e4;
            margin: 0 0 4px 0;
        }
        .header-title {
            font-size: 20px;
            font-weight: bold;
            margin: 0;
        }
        .header-loc {
            font-size: 12px;
            color: #ccfbf1;
            margin: 4px 0 0 0;
        }
        .body {
            padding: 24px;
        }
        .layout-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-col {
            width: 62%;
            vertical-align: top;
            padding-right: 20px;
        }
        .qr-col {
            width: 38%;
            vertical-align: top;
            text-align: center;
            border: 1px dashed #94a3b8;
            background-color: #f8fafc;
            padding: 16px;
            border-radius: 8px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 7px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .meta-label {
            color: #64748b;
            font-size: 11px;
            width: 42%;
        }
        .meta-value {
            font-weight: bold;
            color: #0f172a;
            font-size: 12px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-badge-expired {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            background-color: #ffe4e6;
            color: #9f1239;
            border: 1px solid #fecdd3;
        }
        .terms {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 16px 24px;
            font-size: 10px;
            color: #475569;
        }
        .footer {
            margin-top: 16px;
            text-align: center;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="ticket-card">
        <div class="header">
            <p class="header-sub">{{ $siteName }} &bull; E-Tiket Wisata Resmi</p>
            <h1 class="header-title">{{ $booking->destination->name }}</h1>
            <p class="header-loc">{{ $booking->destination->location }}</p>
        </div>

        <div class="body">
            <table class="layout-table">
                <tr>
                    <td class="info-col">
                        <table class="meta-table">
                            <tr>
                                <td class="meta-label">Kode Tiket</td>
                                <td class="meta-value">{{ $booking->ticket->ticket_code }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Kode Pemesanan</td>
                                <td class="meta-value">{{ $booking->booking_code }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Nama Pelanggan</td>
                                <td class="meta-value">{{ $booking->visitor_name }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Tanggal Kunjungan</td>
                                <td class="meta-value">{{ $booking->ticket->visit_date->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Jumlah Tiket</td>
                                <td class="meta-value">{{ $booking->ticket->quantity }} Orang</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Total Pembayaran</td>
                                <td class="meta-value">{{ $booking->formatted_total }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Status Tiket</td>
                                <td class="meta-value">
                                    <span class="{{ $booking->ticket->isExpired() ? 'status-badge-expired' : 'status-badge' }}">{{ $booking->ticket->statusLabel() }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td class="qr-col">
                        <p style="margin: 0 0 6px 0; font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #64748b;">Kode Tiket Resmi</p>
                        <p style="margin: 0 0 10px 0; font-weight: bold; font-size: 16px; color: #0f766e; letter-spacing: 0.5px;">{{ $booking->ticket->ticket_code }}</p>
                        <p style="margin: 0; font-size: 10px; color: #64748b; line-height: 1.4;">Tunjukkan Kode Tiket ini kepada petugas di pintu masuk destinasi wisata</p>
                    </td>
                </tr>
            </table>
        </div>

        @if ($ticketTerms)
            <div class="terms">
                <strong>Syarat & Ketentuan:</strong><br>
                {!! nl2br(e($ticketTerms)) !!}
            </div>
        @endif
    </div>

    <div class="footer">
        Dicetak dari {{ $siteName }} pada {{ now()->translatedFormat('d F Y H:i') }} WIB. Tiket ini sah dan dilindungi tanda tangan digital.
    </div>
</body>
</html>
