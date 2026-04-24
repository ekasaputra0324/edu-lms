<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Invoice - {{ config('app.name') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .email-wrapper {
            max-width: 700px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Header Section */
        .header {
            padding: 40px 40px 35px 40px;
            border-bottom: 3px solid #000000;
            background-color: #ffffff;
            text-align: center;
        }

        .logo-image {
            max-width: 280px;
            height: auto;
            display: inline-block;
        }

        /* Invoice Title Section */
        .invoice-title-section {
            padding: 30px 40px;
            background-color: #fafafa;
            border-bottom: 1px solid #e0e0e0;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: 600;
            color: #000000;
            margin-bottom: 8px;
        }

        .invoice-subtitle {
            font-size: 14px;
            color: #666666;
        }

        /* Content Section */
        .content {
            padding: 40px;
        }

        /* Invoice Info Grid */
        .invoice-info-grid {
            display: table;
            width: 100%;
            margin-bottom: 35px;
        }

        .invoice-info-row {
            display: table-row;
        }

        .invoice-info-label,
        .invoice-info-value {
            display: table-cell;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .invoice-info-label {
            width: 40%;
            font-size: 14px;
            color: #666666;
            font-weight: 500;
        }

        .invoice-info-value {
            width: 60%;
            font-size: 14px;
            color: #000000;
            font-weight: 600;
            text-align: right;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-succeeded {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #4caf50;
        }

        .status-pending {
            background-color: #fff3e0;
            color: #e65100;
            border: 1px solid #ff9800;
        }

        .status-failed {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #f44336;
        }

        /* Section Title */
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #000000;
            margin: 35px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #000000;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }

        .items-table thead th {
            background-color: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #333333;
            border-bottom: 2px solid #000000;
            border-top: 1px solid #e0e0e0;
        }

        .items-table thead th:last-child,
        .items-table tbody td:last-child {
            text-align: right;
        }

        .items-table tbody td {
            padding: 12px;
            font-size: 14px;
            color: #333333;
            border-bottom: 1px solid #f0f0f0;
        }

        .items-table tbody tr:hover {
            background-color: #fafafa;
        }

        /* Total Row */
        .total-row {
            background-color: #000000 !important;
            color: #ffffff !important;
        }

        .total-row td {
            font-weight: 700 !important;
            font-size: 16px !important;
            color: #ffffff !important;
            padding: 15px 12px !important;
            border-bottom: none !important;
        }

        /* Alert Box */
        .alert-box {
            padding: 20px;
            margin: 30px 0;
            border-left: 4px solid #000000;
            background-color: #f5f5f5;
        }

        .alert-box-success {
            border-left-color: #4caf50;
            background-color: #e8f5e9;
        }

        .alert-box-pending {
            border-left-color: #ff9800;
            background-color: #fff3e0;
        }

        .alert-box-failed {
            border-left-color: #f44336;
            background-color: #ffebee;
        }

        .alert-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #000000;
        }

        .alert-message {
            font-size: 14px;
            color: #666666;
            line-height: 1.6;
        }

        /* Notes Section */
        .notes-section {
            background-color: #fafafa;
            padding: 20px;
            border-left: 3px solid #000000;
            margin: 25px 0;
        }

        .notes-title {
            font-size: 14px;
            font-weight: 600;
            color: #000000;
            margin-bottom: 8px;
        }

        .notes-content {
            font-size: 14px;
            color: #666666;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            padding: 30px 40px;
            background-color: #fafafa;
            border-top: 1px solid #e0e0e0;
            text-align: center;
        }

        .footer-company {
            font-size: 15px;
            font-weight: 600;
            color: #000000;
            margin-bottom: 12px;
        }

        .footer-info {
            font-size: 13px;
            color: #666666;
            line-height: 1.8;
            margin-bottom: 8px;
        }

        .footer-disclaimer {
            font-size: 12px;
            color: #999999;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        /* Responsive */
        @media only screen and (max-width: 600px) {
            body {
                padding: 0;
            }

            .header,
            .content,
            .footer,
            .invoice-title-section {
                padding: 20px;
            }

            .logo-image {
                max-width: 200px;
            }

            .invoice-title {
                font-size: 20px;
            }

            .invoice-info-label,
            .invoice-info-value {
                display: block;
                width: 100%;
                padding: 8px 0;
            }

            .invoice-info-value {
                text-align: left;
                font-weight: 700;
                padding-top: 2px;
            }

            .items-table {
                font-size: 12px;
            }

            .items-table thead th,
            .items-table tbody td {
                padding: 8px 6px;
            }
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <!-- Header with Logo -->
        <div class="header">
            <img src="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595"
                 alt="Encore Creative Center"
                 class="logo-image">
        </div>

        <!-- Invoice Title -->
        <div class="invoice-title-section">
            <div class="invoice-title">Payment Invoice</div>
            <div class="invoice-subtitle">Invoice #{{ $payment->id }}</div>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Invoice Information -->
            <div class="invoice-info-grid">
                <div class="invoice-info-row">
                    <div class="invoice-info-label">Invoice Number</div>
                    <div class="invoice-info-value">#{{ $payment->id }}</div>
                </div>
                <div class="invoice-info-row">
                    <div class="invoice-info-label">Invoice Date</div>
                    <div class="invoice-info-value">{{ $payment->created_at->format('F d, Y') }}</div>
                </div>
                <div class="invoice-info-row">
                    <div class="invoice-info-label">Payment Method</div>
                    <div class="invoice-info-value">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</div>
                </div>
                <div class="invoice-info-row">
                    <div class="invoice-info-label">Payment Status</div>
                    <div class="invoice-info-value">
                        <span class="status-badge status-{{ $payment->status }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                </div>
                @if ($payment->paid_at)
                    <div class="invoice-info-row">
                        <div class="invoice-info-label">Payment Date</div>
                        <div class="invoice-info-value">{{ $payment->paid_at->format('F d, Y H:i') }}</div>
                    </div>
                @endif
            </div>

            <!-- Family Information -->
            @if ($payment->family)
                <div class="section-title">Bill To</div>
                <div class="invoice-info-grid">
                    <div class="invoice-info-row">
                        <div class="invoice-info-label">Name</div>
                        <div class="invoice-info-value">{{ $payment->family->guardians_name }} {{ $payment->family->last_name }}</div>
                    </div>
                    <div class="invoice-info-row">
                        <div class="invoice-info-label">Email Address</div>
                        <div class="invoice-info-value">{{ $payment->user->email }}</div>
                    </div>
                    <div class="invoice-info-row">
                        <div class="invoice-info-label">Phone Number</div>
                        <div class="invoice-info-value">{{ $payment->family->phone ?? 'Not available' }}</div>
                    </div>
                    @if ($payment->family->address)
                        <div class="invoice-info-row">
                            <div class="invoice-info-label">Address</div>
                            <div class="invoice-info-value">{{ $payment->family->address }}</div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Student Information -->
            @if ($payment->student)
                <div class="section-title">Student Information</div>
                <div class="invoice-info-grid">
                    <div class="invoice-info-row">
                        <div class="invoice-info-label">Student Name</div>
                        <div class="invoice-info-value">{{ $payment->student->name }}</div>
                    </div>
                    @if ($payment->student->date_of_birth)
                        <div class="invoice-info-row">
                            <div class="invoice-info-label">Date of Birth</div>
                            <div class="invoice-info-value">{{ $payment->student->date_of_birth->format('F d, Y') }}</div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Payment Items -->
            @if ($payment->items && $payment->items->count() > 0)
                <div class="section-title">Payment Details</div>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Unit Price</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payment->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->item_name }}</strong>
                                    @if ($item->item_description)
                                        <br><span style="font-size: 12px; color: #666;">{{ $item->item_description }}</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">{{ $item->quantity }}</td>
                                <td style="text-align: right;">{{ number_format($item->unit_price, 0) }}</td>
                                <td style="text-align: right;">{{ number_format($item->total_price, 0) }}</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right;">TOTAL AMOUNT</td>
                            <td style="text-align: right;">{{ strtoupper($payment->currency) }} {{ number_format($payment->amount, 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <!-- Single Payment Amount -->
                <div class="section-title">Payment Amount</div>
                <table class="items-table">
                    <tbody>
                        <tr class="total-row">
                            <td style="text-align: right;">TOTAL AMOUNT</td>
                            <td style="text-align: right; width: 200px;">{{ strtoupper($payment->currency) }} {{ number_format($payment->amount, 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            @endif

            <!-- Payment Notes/Description -->
            @if ($payment->description)
                <div class="notes-section">
                    <div class="notes-title">Notes</div>
                    <div class="notes-content">{{ $payment->description }}</div>
                </div>
            @endif

            <!-- Payment Status Alert -->
            @if ($payment->status === 'succeeded')
                <div class="alert-box alert-box-success">
                    <div class="alert-title">✓ Payment Successful</div>
                    <div class="alert-message">
                        Thank you for your payment. Your transaction has been successfully processed and confirmed.
                    </div>
                </div>
            @elseif($payment->status === 'pending')
                <div class="alert-box alert-box-pending">
                    <div class="alert-title">⏳ Payment Processing</div>
                    <div class="alert-message">
                        Your payment is currently being processed. You will receive a confirmation email once the payment has been verified.
                    </div>
                </div>
            @elseif($payment->status === 'failed')
                <div class="alert-box alert-box-failed">
                    <div class="alert-title">✕ Payment Failed</div>
                    <div class="alert-message">
                        Unfortunately, your payment could not be processed. Please contact our customer service for assistance.
                    </div>
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-info">
                @if (config('mail.from.address'))
                    Email: {{ config('mail.from.address') }}
                @endif
            </div>
            <div class="footer-info">
                If you have any questions regarding this invoice, please contact our customer service.
            </div>
            <div class="footer-disclaimer">
                This is an automatically generated invoice. Please do not reply to this email.
                <br>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </div>
</body>

</html>
