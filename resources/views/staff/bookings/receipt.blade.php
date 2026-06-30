<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pembayaran - {{ $booking->booking_code }}</title>
    <link rel="icon" href="{{ asset('images/letter-c.png') }}" type="image/png">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            padding: 24px;
            font-size: 14px;
        }
        .receipt {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            overflow: hidden;
        }
        .header {
            background: #1e293b;
            color: #fff;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .header img { height: 52px; width: 52px; background:#fff; border-radius:10px; padding:6px; }
        .header .brand h1 { font-size: 24px; letter-spacing: .5px; }
        .header .brand p { font-size: 12px; color: #cbd5e1; margin-top: 2px; }
        .doc-title {
            text-align: center;
            padding: 16px;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            color: #475569;
        }
        .section { padding: 20px 32px; }
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 24px;
            font-size: 13px;
        }
        .meta-grid .label { color: #6b7280; }
        .meta-grid .value { font-weight: 600; text-align: right; }
        .meta-row { display: flex; justify-content: space-between; border-bottom: 1px dashed #e5e7eb; padding: 6px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { text-align: left; padding: 10px 8px; font-size: 13px; }
        thead th { border-bottom: 2px solid #e5e7eb; color: #6b7280; text-transform: uppercase; font-size: 11px; }
        tbody td { border-bottom: 1px solid #f1f5f9; }
        .text-right { text-align: right; }
        .subtotal-row td { border: none; padding: 4px 8px; }
        .grand {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            padding: 16px 8px;
            border-top: 2px solid #1e293b;
            font-size: 18px;
            font-weight: 700;
        }
        .grand .amount { color: #4338ca; }
        .badge { display:inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight:600; }
        .badge-paid { background:#dcfce7; color:#166534; }
        .badge-unpaid { background:#fef3c7; color:#92400e; }
        .sign-area { display:flex; justify-content: space-between; align-items: flex-end; padding: 24px 32px; gap: 24px; }
        .sign-box { text-align:center; flex:1; }
        .sign-box img { height: 90px; border:1px solid #e5e7eb; border-radius:8px; background:#fff; max-width:100%; }
        .sign-box .line { border-top:1px solid #9ca3af; margin-top:8px; padding-top:6px; font-size:12px; color:#6b7280; }
        .footer { text-align:center; padding: 18px 32px 28px; color:#9ca3af; font-size:12px; border-top:1px solid #f1f5f9; }
        .muted { color:#9ca3af; font-size:11px; }
        .actions { max-width:720px; margin: 16px auto 0; text-align:center; }
        .btn { display:inline-block; padding:10px 20px; border-radius:8px; border:none; cursor:pointer; font-size:14px; font-weight:600; text-decoration:none; }
        .btn-print { background:#4338ca; color:#fff; }
        .btn-back { background:#e5e7eb; color:#374151; margin-left:8px; }
        @media print {
            body { background:#fff; padding:0; }
            .receipt { box-shadow:none; border-radius:0; max-width:100%; }
            .actions { display:none; }
        }
    </style>
</head>

<body>
    @php
        $charges = $booking->charges;
        $laundries = $booking->laundryRequests;
    @endphp

    <div class="receipt">
        {{-- HEADER: Logo + Title --}}
        <div class="header">
            <img src="{{ asset('images/letter-c.png') }}" alt="Logo SleepingPPKD">
            <div class="brand">
                <h1>SleepingPPKD</h1>
                <p>Hotel Management &middot; Struk Pembayaran Resmi</p>
            </div>
        </div>

        <div class="doc-title">Receipt / Bukti Pembayaran</div>

        {{-- INFO BOOKING & TAMU --}}
        <div class="section">
            <div class="meta-grid">
                <div><span class="label">Kode Booking</span></div>
                <div class="value">{{ $booking->booking_code }}</div>
                <div><span class="label">Nama Tamu</span></div>
                <div class="value">{{ $booking->customer->name ?? '-' }}</div>
                <div><span class="label">Kamar</span></div>
                <div class="value">{{ $booking->room->room_number ?? '-' }} - {{ $booking->room->type ?? '-' }}</div>
                <div><span class="label">Check-in</span></div>
                <div class="value">{{ $booking->check_in_at?->format('d M Y H:i') ?? $booking->check_in_date->format('d M Y') }}</div>
                <div><span class="label">Check-out</span></div>
                <div class="value">{{ $booking->check_out_at?->format('d M Y H:i') ?? $booking->check_out_date->format('d M Y') }}</div>
                <div><span class="label">Lama Menginap</span></div>
                <div class="value">{{ $booking->total_nights }} malam</div>
                <div><span class="label">Status Pembayaran</span></div>
                <div class="value">
                    @if($booking->payment_status === 'paid')
                    <span class="badge badge-paid">LUNAS</span>
                    @else
                    <span class="badge badge-unpaid">BELUM LUNAS</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- RINCIAN BIAYA --}}
        <div class="section" style="padding-top:0;">
            <table>
                <thead>
                    <tr>
                        <th>Deskripsi</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Kamar --}}
                    <tr>
                        <td>
                            Sewa Kamar {{ $booking->room->type ?? '' }}
                            <div class="muted">{{ $booking->total_nights }} malam &times; Rp {{ number_format($booking->room->price ?? 0, 0, ',', '.') }}</div>
                        </td>
                        <td class="text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>

                    {{-- Laundry --}}
                    @foreach($laundries as $l)
                    <tr>
                        <td>
                            Laundry: {{ $l->description }}
                            <div class="muted">{{ $l->quantity }} item</div>
                        </td>
                        <td class="text-right">Rp {{ number_format($l->cost, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach

                    {{-- Denda --}}
                    @foreach($charges as $c)
                    <tr>
                        <td>
                            {{ $c->label }}
                            @if($c->notes)<div class="muted">{{ $c->notes }}</div>@endif
                        </td>
                        <td class="text-right">Rp {{ number_format($c->amount, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @php
                $laundryTotal = $laundries->sum('cost');
                $chargesTotal = $charges->sum('amount');
            @endphp

            <table style="margin-top:8px;">
                <tbody>
                    <tr class="subtotal-row">
                        <td>Subtotal Kamar</td>
                        <td class="text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @if($laundryTotal > 0)
                    <tr class="subtotal-row">
                        <td>Subtotal Laundry</td>
                        <td class="text-right">Rp {{ number_format($laundryTotal, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($chargesTotal > 0)
                    <tr class="subtotal-row">
                        <td>Subtotal Denda</td>
                        <td class="text-right">Rp {{ number_format($chargesTotal, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>

            <div class="grand">
                <span>TOTAL DIBAYAR</span>
                <span class="amount">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- TANDA TANGAN TAMU & PENANGGUNG JAWAB --}}
        <div class="sign-area">
            <div class="sign-box">
                @if($booking->signature)
                <img src="{{ $booking->signature }}" alt="Tanda tangan tamu">
                @else
                <div style="height:90px;"></div>
                @endif
                <div class="line">Tanda Tangan Tamu<br>{{ $booking->customer->name ?? '' }}</div>
            </div>
            <div class="sign-box">
                <div style="height:90px; display:flex; align-items:flex-end; justify-content:center;">
                    <span style="font-size:13px; color:#374151;">
                        Diproses oleh<br>
                        <strong>{{ $booking->user->name ?? 'SleepingPPKD' }}</strong>
                    </span>
                </div>
                <div class="line">Petugas Front Office</div>
            </div>
        </div>

        <div class="footer">
            Terima kasih telah menginap di SleepingPPKD.<br>
            Struk dicetak pada {{ now()->format('d M Y H:i') }}.
        </div>
    </div>

    <div class="actions">
        <button onclick="window.print()" class="btn btn-print">Cetak / Simpan PDF</button>
        <a href="{{ route('staff.bookings.show', $booking->id) }}" class="btn btn-back">Kembali</a>
    </div>
</body>

</html>
