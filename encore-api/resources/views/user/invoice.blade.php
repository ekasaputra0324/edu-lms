<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $transaction->id }} - EduGaeni</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: #333; background: #f0f2f5; padding: 24px; }

        .invoice-page {
            max-width: 800px; margin: 0 auto; background: #fff;
            border-radius: 18px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        /* Header */
        .inv-header {
            background: linear-gradient(135deg, #00BECF 0%, #008a96 100%);
            padding: 36px 40px; color: #fff; display: flex; align-items: center; justify-content: space-between;
        }
        .inv-header-left h1 { font-size: 28px; font-weight: 800; margin-bottom: 4px; }
        .inv-header-left p { font-size: 14px; opacity: 0.85; }
        .inv-header-right { text-align: right; }
        .inv-header-right .inv-number { font-size: 14px; opacity: 0.8; margin-bottom: 4px; }
        .inv-header-right .inv-date { font-size: 13px; opacity: 0.7; }
        .inv-status {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,0.2); padding: 6px 16px; border-radius: 50px;
            font-size: 13px; font-weight: 700; margin-top: 8px;
        }

        /* Body */
        .inv-body { padding: 36px 40px; }

        /* Info grid */
        .inv-info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-bottom: 36px; }
        .inv-info-block h3 {
            font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
            color: #9ca3af; margin-bottom: 12px;
        }
        .inv-info-row { margin-bottom: 8px; }
        .inv-info-label { font-size: 13px; color: #6b7280; }
        .inv-info-value { font-size: 14px; font-weight: 600; color: #1a1a2e; }

        /* Items table */
        .inv-table { width: 100%; border-collapse: collapse; margin-bottom: 28px; }
        .inv-table thead th {
            padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 700;
            color: #6b7280; text-transform: uppercase; letter-spacing: 0.4px;
            background: #f9fafb; border-bottom: 2px solid #e5e7eb;
        }
        .inv-table thead th:last-child { text-align: right; }
        .inv-table tbody td {
            padding: 16px; font-size: 14px; color: #1a1a2e; border-bottom: 1px solid #f3f4f6;
        }
        .inv-table tbody td:last-child { text-align: right; font-weight: 600; }
        .inv-course-cell { display: flex; align-items: center; gap: 14px; }
        .inv-course-thumb {
            width: 52px; height: 40px; border-radius: 8px; overflow: hidden; flex-shrink: 0;
            background: #e0f7fa;
        }
        .inv-course-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .inv-course-title { font-weight: 600; }
        .inv-course-cat { font-size: 12px; color: #9ca3af; margin-top: 2px; }

        /* Summary */
        .inv-summary {
            border-top: 2px solid #e5e7eb; padding-top: 20px;
            display: flex; flex-direction: column; align-items: flex-end; gap: 10px;
        }
        .inv-summary-row {
            display: flex; justify-content: space-between; width: 280px;
            font-size: 14px; color: #6b7280;
        }
        .inv-summary-row span:last-child { font-weight: 600; color: #1a1a2e; }
        .inv-summary-row.total {
            padding-top: 12px; margin-top: 4px; border-top: 2px solid #1a1a2e;
            font-size: 18px; font-weight: 800; color: #1a1a2e;
        }
        .inv-summary-row.total span:last-child { color: #00BECF; }

        /* Footer */
        .inv-footer {
            padding: 24px 40px; background: #f9fafb; border-top: 1px solid #e5e7eb;
            text-align: center; font-size: 12px; color: #9ca3af;
        }
        .inv-footer strong { color: #6b7280; }

        /* Print button */
        .print-bar {
            max-width: 800px; margin: 0 auto 20px; display: flex; justify-content: flex-end; gap: 12px;
        }
        .print-btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 24px; border-radius: 12px; font-size: 14px; font-weight: 600;
            cursor: pointer; border: none; transition: all 0.2s; font-family: inherit;
            text-decoration: none;
        }
        .print-btn-primary { background: #00BECF; color: #fff; }
        .print-btn-primary:hover { background: #00a8b8; }
        .print-btn-outline { background: #fff; color: #374151; border: 1px solid #e5e7eb; }
        .print-btn-outline:hover { background: #f3f4f6; }

        @media print {
            body { background: #fff; padding: 0; }
            .print-bar { display: none; }
            .invoice-page { box-shadow: none; border-radius: 0; }
        }
        @media (max-width: 600px) {
            body { padding: 12px; }
            .inv-header, .inv-body, .inv-footer { padding-left: 20px; padding-right: 20px; }
            .inv-info-grid { grid-template-columns: 1fr; gap: 20px; }
            .inv-summary-row { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="print-bar">
        <a href="/user/transactions" class="print-btn print-btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
            Kembali
        </a>
        <button onclick="window.print()" class="print-btn print-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m0 0a48.326 48.326 0 0 1 12.5 0M6.75 6.97V3.25c0-.689.559-1.25 1.25-1.25h8c.69 0 1.25.561 1.25 1.25v3.72" /></svg>
            Cetak Invoice
        </button>
    </div>

    <div class="invoice-page">
        <!-- Header -->
        <div class="inv-header">
            <div class="inv-header-left">
                <h1>Invoice</h1>
                <p>EduGaeni Learning Platform</p>
            </div>
            <div class="inv-header-right">
                <div class="inv-number">INV-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="inv-date">{{ $transaction->created_at->translatedFormat('d F Y') }}</div>
                <div class="inv-status">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    Lunas
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="inv-body">
            <!-- Info Grid -->
            <div class="inv-info-grid">
                <div class="inv-info-block">
                    <h3>Dari</h3>
                    <div class="inv-info-row">
                        <div class="inv-info-value">EduGaeni (Gaeni Foundation)</div>
                    </div>
                    <div class="inv-info-row">
                        <div class="inv-info-label">Jl. Kb. Bibit Barat I No.2, Tamansari, Kec. Bandung Wetan, Kota Bandung, Jawa Barat 40116</div>
                    </div>
                    <div class="inv-info-row">
                        <div class="inv-info-label">+62 823-1515-3697 &bull; info@gaeni.org</div>
                    </div>
                </div>
                <div class="inv-info-block">
                    <h3>Ditagihkan Kepada</h3>
                    <div class="inv-info-row">
                        <div class="inv-info-value">{{ auth()->user()->name }}</div>
                    </div>
                    <div class="inv-info-row">
                        <div class="inv-info-label">{{ auth()->user()->email }}</div>
                    </div>
                    @if(auth()->user()->number_phone)
                    <div class="inv-info-row">
                        <div class="inv-info-label">{{ auth()->user()->number_phone }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="inv-info-grid" style="margin-bottom:36px;">
                <div class="inv-info-block">
                    <h3>Detail Pembayaran</h3>
                    <div class="inv-info-row">
                        <div class="inv-info-label">Metode</div>
                        <div class="inv-info-value">{{ ucfirst(str_replace('_', ' ', $transaction->payment->method ?? '-')) }}</div>
                    </div>
                    <div class="inv-info-row">
                        <div class="inv-info-label">Tanggal Bayar</div>
                        <div class="inv-info-value">{{ $transaction->payment->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</div>
                    </div>
                    <div class="inv-info-row">
                        <div class="inv-info-label">ID Transaksi</div>
                        <div class="inv-info-value" style="font-family:monospace;font-size:13px;">{{ $transaction->payment->payment_gateway_id ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>Kursus</th>
                        <th style="text-align:right;">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="inv-course-cell">
                                @if($transaction->course && $transaction->course->thumbnail)
                                <div class="inv-course-thumb">
                                    <img src="{{ $transaction->course->thumbnail }}" alt="">
                                </div>
                                @endif
                                <div>
                                    <div class="inv-course-title">{{ $transaction->course->title ?? '-' }}</div>
                                    @if($transaction->course && $transaction->course->typeCourse)
                                        <div class="inv-course-cat">{{ $transaction->course->typeCourse->name }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>Rp {{ number_format($transaction->course->price ?? $transaction->grand_total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- Summary -->
            <div class="inv-summary">
                @php
                    $originalPrice = $transaction->course->price ?? $transaction->grand_total;
                    $discountCourse = 0;
                    if ($transaction->course && $transaction->course->discount_price && $transaction->course->discount_price < $transaction->course->price) {
                        $discountCourse = $transaction->course->price - $transaction->course->discount_price;
                        $originalPrice = $transaction->course->price;
                    }
                @endphp

                <div class="inv-summary-row">
                    <span>Harga Kursus</span>
                    <span>Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                </div>

                @if($discountCourse > 0)
                <div class="inv-summary-row">
                    <span>Diskon Kursus</span>
                    <span style="color:#16a34a;">- Rp {{ number_format($discountCourse, 0, ',', '.') }}</span>
                </div>
                @endif

                @if($transaction->discount_amount > 0)
                <div class="inv-summary-row">
                    <span>Voucher{{ $transaction->voucher ? ' ('.$transaction->voucher->code.')' : '' }}</span>
                    <span style="color:#16a34a;">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="inv-summary-row total">
                    <span>Total Dibayar</span>
                    <span>Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="inv-footer">
            <strong>EduGaeni</strong> &mdash; Gaeni Foundation | Jl. Kb. Bibit Barat I No.2, Tamansari, Bandung 40116<br>
            +62 823-1515-3697 &bull; info@gaeni.org &bull; gaeni.org<br>
            Invoice ini dibuat secara otomatis dan sah tanpa tanda tangan.<br>
            &copy; {{ date('Y') }} EduGaeni. All rights reserved.
        </div>
    </div>
</body>
</html>
