<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi - {{ config('app.name') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #1F2937;
            background-color: #F3F4F6;
            padding: 20px;
        }
        .wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #00BECF, #0097A7);
            padding: 32px 30px;
            text-align: center;
            color: #ffffff;
        }
        .header-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .header-subtitle {
            font-size: 14px;
            opacity: 0.9;
        }

        /* Status */
        .status-section {
            text-align: center;
            padding: 24px 30px;
            border-bottom: 1px solid #F3F4F6;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-success { background: #D1FAE5; color: #065F46; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-failed { background: #FEE2E2; color: #991B1B; }

        /* Content */
        .content { padding: 24px 30px; }
        .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #00BECF;
            display: inline-block;
        }

        /* Course card */
        .course-card {
            background: #F9FAFB;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .course-category {
            font-size: 11px;
            font-weight: 600;
            color: #00BECF;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .course-title {
            font-size: 16px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 4px;
        }
        .course-instructor {
            font-size: 13px;
            color: #6B7280;
        }

        /* Info rows */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 10px 0;
            border-bottom: 1px solid #F3F4F6;
            font-size: 14px;
        }
        .info-table .label {
            color: #6B7280;
            width: 45%;
        }
        .info-table .value {
            color: #1F2937;
            font-weight: 600;
            text-align: right;
        }

        /* Summary */
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-table td {
            padding: 8px 0;
            font-size: 14px;
        }
        .summary-table .label { color: #6B7280; }
        .summary-table .value { text-align: right; color: #1F2937; font-weight: 500; }
        .summary-table .discount { color: #10B981; }
        .summary-table .strikethrough {
            text-decoration: line-through;
            color: #9CA3AF;
            font-weight: 400;
        }
        .total-row td {
            padding: 14px 0;
            border-top: 2px solid #1F2937;
            font-size: 18px;
            font-weight: 700;
        }
        .total-row .total-amount { color: #00BECF; text-align: right; }

        /* Footer */
        .footer {
            padding: 24px 30px;
            background: #F9FAFB;
            text-align: center;
            border-top: 1px solid #E5E7EB;
        }
        .footer-text {
            font-size: 12px;
            color: #9CA3AF;
            line-height: 1.8;
        }

        @media only screen and (max-width: 600px) {
            body { padding: 8px; }
            .header, .content, .footer, .status-section { padding-left: 20px; padding-right: 20px; }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Header -->
        <div class="header">
            <div class="header-title">Nota Transaksi</div>
            <div class="header-subtitle">#{{ $transaction->id }} &middot; {{ $transaction->date ? $transaction->date->format('d F Y') : '-' }}</div>
        </div>

        <!-- Status -->
        <div class="status-section">
            @php
                $status = $transaction->payment->status ?? 'pending';
                $statusClass = match($status) {
                    'success', 'paid' => 'status-success',
                    'pending' => 'status-pending',
                    default => 'status-failed',
                };
                $statusLabel = match($status) {
                    'success', 'paid' => 'Pembayaran Berhasil',
                    'pending' => 'Menunggu Pembayaran',
                    'failed' => 'Pembayaran Gagal',
                    'expired' => 'Kedaluwarsa',
                    default => ucfirst($status),
                };
            @endphp
            <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
        </div>

        <div class="content">
            <!-- Course info -->
            <div class="section-title">Kursus</div>
            <div class="course-card">
                @if ($transaction->course?->typeCourse)
                    <div class="course-category">{{ $transaction->course->typeCourse->name }}</div>
                @endif
                <div class="course-title">{{ $transaction->course?->title ?? '-' }}</div>
                @if ($transaction->course?->instructor)
                    <div class="course-instructor">{{ $transaction->course->instructor->name }}</div>
                @endif
            </div>

            <!-- Payment info -->
            <div class="section-title">Informasi Pembayaran</div>
            <table class="info-table">
                <tr>
                    <td class="label">Nama</td>
                    <td class="value">{{ $transaction->user?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td class="value">{{ $transaction->user?->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Metode Pembayaran</td>
                    <td class="value">
                        @php
                            $method = $transaction->payment?->method;
                            $methodLabel = match($method) {
                                'transfer' => 'Transfer Bank',
                                'ewallet' => 'E-Wallet',
                                'credit_card' => 'Kartu Kredit',
                                default => ucfirst($method ?? '-'),
                            };
                        @endphp
                        {{ $methodLabel }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Tanggal</td>
                    <td class="value">{{ $transaction->date ? $transaction->date->format('d F Y') : '-' }}</td>
                </tr>
                @if ($transaction->apply_voucher && $transaction->voucher)
                    <tr>
                        <td class="label">Kode Voucher</td>
                        <td class="value">{{ $transaction->voucher->code }}</td>
                    </tr>
                @endif
            </table>

            <!-- Payment summary -->
            <div class="section-title">Ringkasan Pembayaran</div>
            <table class="summary-table">
                @php
                    $course = $transaction->course;
                    $originalPrice = $course ? (float) $course->price : 0;
                    $discountPrice = $course && $course->discount_price ? (float) $course->discount_price : null;
                    $hasDiscount = $discountPrice !== null && $discountPrice > 0 && $discountPrice < $originalPrice;
                    $coursePrice = $hasDiscount ? $discountPrice : $originalPrice;
                    $discountAmount = (float) $transaction->discount_amount;
                @endphp

                @if ($hasDiscount)
                    <tr>
                        <td class="label">Harga Asli</td>
                        <td class="value strikethrough">Rp {{ number_format($originalPrice, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Diskon Kursus (-{{ round((($originalPrice - $discountPrice) / $originalPrice) * 100) }}%)</td>
                        <td class="value discount">- Rp {{ number_format($originalPrice - $discountPrice, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Harga Kursus</td>
                        <td class="value">Rp {{ number_format($coursePrice, 0, ',', '.') }}</td>
                    </tr>
                @else
                    <tr>
                        <td class="label">Harga Kursus</td>
                        <td class="value">Rp {{ number_format($coursePrice, 0, ',', '.') }}</td>
                    </tr>
                @endif

                @if ($discountAmount > 0)
                    <tr>
                        <td class="label">Diskon Voucher</td>
                        <td class="value discount">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</td>
                    </tr>
                @endif

                <tr class="total-row">
                    <td>Total Bayar</td>
                    <td class="total-amount">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-text">
                Terima kasih telah berbelanja di {{ config('app.name') }}.<br>
                Ini adalah nota yang dibuat secara otomatis. Mohon tidak membalas email ini.<br><br>
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </div>
</body>

</html>
