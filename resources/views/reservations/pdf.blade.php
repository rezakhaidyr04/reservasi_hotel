<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Reservasi #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .hotel-name {
            font-size: 28px;
            font-weight: bold;
            color: #d4a853;
            margin-bottom: 5px;
        }
        .hotel-tagline {
            font-size: 12px;
            color: #ccc;
        }
        .reservation-number {
            margin-top: 15px;
            font-size: 14px;
        }
        .content {
            padding: 30px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 25px;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-confirmed {
            background: #d1fae5;
            color: #065f46;
        }
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        .status-completed {
            background: #dbeafe;
            color: #1e40af;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1a1a2e;
            border-bottom: 2px solid #d4a853;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 8px 0;
            vertical-align: top;
        }
        .info-table .label {
            color: #666;
            width: 40%;
        }
        .info-table .value {
            font-weight: bold;
            color: #1a1a2e;
        }
        .room-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .room-name {
            font-size: 18px;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 5px;
        }
        .room-desc {
            color: #666;
            font-size: 11px;
        }
        .price-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .price-table td {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .price-table .total-row td {
            border-bottom: none;
            border-top: 2px solid #1a1a2e;
            font-size: 16px;
            font-weight: bold;
            padding-top: 15px;
        }
        .price-table .total-row .amount {
            color: #d4a853;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #eee;
        }
        .footer-contact {
            margin-top: 10px;
        }
        .note-box {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }
        .note-title {
            font-weight: bold;
            color: #9a3412;
            margin-bottom: 5px;
        }
        .note-text {
            color: #c2410c;
            font-size: 11px;
        }
        .grid {
            display: table;
            width: 100%;
        }
        .grid-col {
            display: table-cell;
            width: 50%;
            padding-right: 15px;
        }
        .grid-col:last-child {
            padding-right: 0;
            padding-left: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="hotel-name">GRAND HOTEL</div>
        <div class="hotel-tagline">Luxury & Comfort</div>
        <div class="reservation-number">
            <strong>BUKTI RESERVASI</strong><br>
            #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}
        </div>
    </div>

    <div class="content">
        <div style="text-align: center; margin-bottom: 20px;">
            <span class="status-badge status-{{ $reservation->status }}">
                @if($reservation->status == 'pending')
                    ⏳ MENUNGGU KONFIRMASI
                @elseif($reservation->status == 'confirmed')
                    ✓ DIKONFIRMASI
                @elseif($reservation->status == 'cancelled')
                    ✗ DIBATALKAN
                @else
                    ✓✓ SELESAI
                @endif
            </span>
        </div>

        <!-- Room Info -->
        <div class="section">
            <div class="section-title">INFORMASI KAMAR</div>
            <div class="room-box">
                <div class="room-name">{{ $reservation->room->name }}</div>
                <div class="room-desc">{{ Str::limit($reservation->room->description, 100) }}</div>
            </div>
        </div>

        <!-- Reservation Details -->
        <div class="section">
            <div class="section-title">DETAIL RESERVASI</div>
            <div class="grid">
                <div class="grid-col">
                    <table class="info-table">
                        <tr>
                            <td class="label">Check-in</td>
                            <td class="value">{{ $reservation->check_in->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Waktu Check-in</td>
                            <td class="value">14:00 WIB</td>
                        </tr>
                        <tr>
                            <td class="label">Durasi Menginap</td>
                            <td class="value">{{ $reservation->nights }} Malam</td>
                        </tr>
                    </table>
                </div>
                <div class="grid-col">
                    <table class="info-table">
                        <tr>
                            <td class="label">Check-out</td>
                            <td class="value">{{ $reservation->check_out->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Waktu Check-out</td>
                            <td class="value">12:00 WIB</td>
                        </tr>
                        <tr>
                            <td class="label">Jumlah Tamu</td>
                            <td class="value">{{ $reservation->guests }} Orang</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Guest Info -->
        <div class="section">
            <div class="section-title">INFORMASI TAMU</div>
            <table class="info-table">
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td class="value">{{ $reservation->user->name }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td class="value">{{ $reservation->user->email }}</td>
                </tr>
                <tr>
                    <td class="label">Nomor Telepon</td>
                    <td class="value">{{ $reservation->phone ?? '-' }}</td>
                </tr>
                @if($reservation->special_requests)
                <tr>
                    <td class="label">Permintaan Khusus</td>
                    <td class="value">{{ $reservation->special_requests }}</td>
                </tr>
                @endif
            </table>
        </div>

        <!-- Payment -->
        <div class="section">
            <div class="section-title">RINCIAN PEMBAYARAN</div>
            <table class="price-table">
                <tr>
                    <td>Harga Kamar (per malam)</td>
                    <td style="text-align: right;">Rp {{ number_format($reservation->room->price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Durasi Menginap</td>
                    <td style="text-align: right;">× {{ $reservation->nights }} malam</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL PEMBAYARAN</td>
                    <td style="text-align: right;" class="amount">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <!-- Notes -->
        <div class="note-box">
            <div class="note-title">📋 Catatan Penting</div>
            <div class="note-text">
                • Harap tunjukkan bukti reservasi ini saat check-in<br>
                • Pembatalan reservasi dapat dilakukan maksimal 24 jam sebelum check-in<br>
                • Early check-in dan late check-out dapat diatur sesuai ketersediaan
            </div>
        </div>
    </div>

    <div class="footer">
        <strong>GRAND HOTEL</strong><br>
        Jl. Sudirman No. 123, Jakarta Pusat 10110<br>
        <div class="footer-contact">
            📞 (021) 555-0123 | ✉ info@grandhotel.com | 🌐 www.grandhotel.com
        </div>
        <div style="margin-top: 15px; font-size: 10px; color: #999;">
            Dokumen ini dicetak pada {{ now()->format('d F Y, H:i') }} WIB
        </div>
    </div>
</body>
</html>
