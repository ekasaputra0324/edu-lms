<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Membership - {{ $plan->name }} - EduGaeni</title>
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary: #00BECF;
            --primary-dark: #00a8b8;
            --primary-text: #008a96;
            --primary-light: #e0f7fa;
            --primary-lighter: #f0fbfc;
            --primary-alpha: rgba(0, 190, 207, 0.12);
            --dark: #1a1a2e;
            --gray-700: #374151;
            --gray-500: #6b7280;
            --gray-400: #9ca3af;
            --gray-200: #e5e7eb;
            --gray-100: #f3f4f6;
            --white: #ffffff;
            --danger: #ef4444;
            --success: #10b981;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--gray-100); }
        .container { max-width: 680px; margin: 0 auto; padding: 0 24px; }

        /* NAVBAR */
        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--gray-200); }
        .navbar .nav-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .navbar-logo { display: flex; align-items: center; text-decoration: none; }
        .navbar-logo img { height: 40px; }
        .back-link { display: flex; align-items: center; gap: 6px; text-decoration: none; color: var(--gray-500); font-size: 14px; font-weight: 500; }
        .back-link:hover { color: var(--primary-text); }

        /* PAGE */
        .page { padding: 100px 0 60px; }
        .page-title { font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 24px; }

        /* CARD */
        .card { background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200); padding: 24px; margin-bottom: 20px; }
        .card-title { font-size: 16px; font-weight: 700; color: var(--dark); margin-bottom: 16px; }

        /* PLAN SUMMARY */
        .plan-name { font-size: 20px; font-weight: 700; color: var(--dark); }
        .plan-duration { font-size: 14px; color: var(--gray-400); margin-top: 4px; }
        .plan-benefits { list-style: none; margin: 16px 0 0; }
        .plan-benefits li { display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 13px; color: var(--gray-500); }
        .plan-benefits li svg { width: 16px; height: 16px; color: var(--primary); flex-shrink: 0; }

        /* PRICE */
        .price-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; }
        .price-row.total { border-top: 2px solid var(--gray-200); margin-top: 8px; padding-top: 16px; }
        .price-label { font-size: 14px; color: var(--gray-500); }
        .price-label.total { font-size: 16px; font-weight: 700; color: var(--dark); }
        .price-value { font-size: 14px; font-weight: 600; color: var(--dark); }
        .price-value.total { font-size: 20px; font-weight: 900; color: var(--primary-text); }

        /* VOUCHER */
        .voucher-form { display: flex; gap: 10px; }
        .voucher-input { flex: 1; padding: 12px 16px; border: 1px solid var(--gray-200); border-radius: 10px; font-size: 14px; font-family: 'Roboto', sans-serif; outline: none; transition: border-color 0.2s; text-transform: uppercase; }
        .voucher-input:focus { border-color: var(--primary); }
        .voucher-input::placeholder { text-transform: none; }
        .btn-voucher { padding: 12px 24px; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: 'Roboto', sans-serif; }
        .btn-apply { background: var(--primary); color: white; }
        .btn-apply:hover { background: var(--primary-dark); }
        .btn-apply:disabled { background: var(--gray-200); color: var(--gray-400); cursor: not-allowed; }
        .btn-remove { background: var(--danger); color: white; }
        .btn-remove:hover { opacity: 0.9; }
        .voucher-result { margin-top: 12px; padding: 12px 16px; border-radius: 10px; font-size: 13px; display: none; }
        .voucher-success { background: #ecfdf5; color: var(--success); border: 1px solid #a7f3d0; }
        .voucher-error { background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; }
        .discount-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; }
        .discount-label { font-size: 14px; color: var(--success); }
        .discount-value { font-size: 14px; font-weight: 600; color: var(--success); }

        /* BANK SELECT */
        .bank-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .bank-option { position: relative; }
        .bank-option input { position: absolute; opacity: 0; width: 0; height: 0; }
        .bank-option label { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; padding: 16px 8px; border: 2px solid var(--gray-200); border-radius: 12px; cursor: pointer; transition: all 0.2s; background: var(--white); min-height: 72px; }
        .bank-option label:hover { border-color: var(--primary); }
        .bank-option input:checked + label { border-color: var(--primary); background: var(--primary-lighter); box-shadow: 0 0 0 1px var(--primary); }
        .bank-name { font-size: 13px; font-weight: 600; color: var(--dark); text-transform: uppercase; }

        /* SUBMIT */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 24px; border-radius: 50px; font-size: 15px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; transition: all 0.2s; width: 100%; }
        .btn-primary { background: var(--primary); color: var(--white); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-primary:disabled { background: var(--gray-400); cursor: not-allowed; }

        /* FLASH */
        .flash-msg { padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; }
        .flash-msg.error { background: #fee2e2; color: #991b1b; }

        @media (max-width: 640px) {
            .bank-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="/" class="navbar-logo">
                <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni">
            </a>
            <a href="/membership" class="back-link">
                <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
        </div>
    </nav>

    <div class="page">
        <div class="container">
            <h1 class="page-title">Checkout Membership</h1>

            @if(session('error'))
                <div class="flash-msg error">{{ session('error') }}</div>
            @endif

            <!-- Plan Summary -->
            <div class="card">
                <div class="card-title">Detail Paket</div>
                <div class="plan-name">{{ $plan->name }}</div>
                <div class="plan-duration">{{ $plan->getDurationLabel() }}</div>
                @if($plan->benefits && count($plan->benefits) > 0)
                <ul class="plan-benefits">
                    @foreach($plan->benefits as $benefit)
                    <li>
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        {{ $benefit }}
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>

            <!-- Voucher -->
            <div class="card">
                <div class="card-title">Kode Voucher</div>
                <div class="voucher-form" id="voucherForm">
                    <input type="text" class="voucher-input" id="voucherInput" placeholder="Masukkan kode voucher" maxlength="50">
                    <button type="button" class="btn-voucher btn-apply" id="btnApplyVoucher">Terapkan</button>
                </div>
                <div class="voucher-form" id="voucherApplied" style="display:none;">
                    <input type="text" class="voucher-input" id="voucherAppliedCode" readonly style="background:var(--gray-100);">
                    <button type="button" class="btn-voucher btn-remove" id="btnRemoveVoucher">Hapus</button>
                </div>
                <div class="voucher-result voucher-success" id="voucherSuccess"></div>
                <div class="voucher-result voucher-error" id="voucherError"></div>
            </div>

            <!-- Price Summary -->
            <div class="card">
                <div class="card-title">Ringkasan Pembayaran</div>
                <div class="price-row">
                    <span class="price-label">Harga Paket</span>
                    <span class="price-value">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                </div>
                <div class="discount-row" id="voucherDiscountRow" style="display:none;">
                    <span class="discount-label">Voucher diskon</span>
                    <span class="discount-value" id="voucherDiscountValue"></span>
                </div>
                <div class="price-row total">
                    <span class="price-label total">Total Bayar</span>
                    <span class="price-value total" id="totalAmount">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Form -->
            <form action="{{ route('membership.pay') }}" method="POST" id="paymentForm">
                @csrf
                <input type="hidden" name="membership_plan_id" value="{{ $plan->id }}">
                <input type="hidden" name="payment_type" value="bank_transfer">
                <input type="hidden" name="voucher_code" id="voucherCodeField" value="">

                <div class="card">
                    <div class="card-title">Pilih Bank Transfer</div>
                    <div class="bank-grid">
                        @foreach(['bca' => 'BCA', 'bni' => 'BNI', 'bri' => 'BRI', 'mandiri' => 'Mandiri', 'permata' => 'Permata'] as $code => $name)
                        <div class="bank-option">
                            <input type="radio" name="bank" value="{{ $code }}" id="bank_{{ $code }}" {{ $loop->first ? 'checked' : '' }}>
                            <label for="bank_{{ $code }}">
                                <span class="bank-name">{{ $name }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" id="payBtn">
                    <span id="payBtnText">Bayar Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                </button>
            </form>
        </div>
    </div>

    <script>
    (function() {
        const planId = '{{ $plan->id }}';
        const baseAmount = {{ $plan->price }};
        let voucherDiscount = 0;
        let appliedVoucherCode = '';

        function formatRp(num) {
            return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function updateTotal() {
            const total = Math.max(0, baseAmount - voucherDiscount);
            document.getElementById('totalAmount').textContent = formatRp(total);
            document.getElementById('payBtnText').textContent = 'Bayar ' + formatRp(total);
        }

        function hideVoucherMessages() {
            document.getElementById('voucherSuccess').style.display = 'none';
            document.getElementById('voucherError').style.display = 'none';
        }

        function showVoucherError(msg) {
            var el = document.getElementById('voucherError');
            el.textContent = msg;
            el.style.display = 'block';
        }

        // Apply voucher
        document.getElementById('btnApplyVoucher').addEventListener('click', function() {
            var code = document.getElementById('voucherInput').value.trim();
            if (!code) return;

            var btn = this;
            btn.disabled = true;
            btn.textContent = 'Memeriksa...';
            hideVoucherMessages();

            fetch('{{ route("membership.check-voucher") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code: code, membership_plan_id: planId })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                btn.disabled = false;
                btn.textContent = 'Terapkan';

                if (data.success) {
                    appliedVoucherCode = code;
                    voucherDiscount = data.data.discount_amount;
                    document.getElementById('voucherCodeField').value = code;

                    // Show applied state
                    document.getElementById('voucherForm').style.display = 'none';
                    document.getElementById('voucherApplied').style.display = 'flex';
                    document.getElementById('voucherAppliedCode').value = code.toUpperCase();

                    // Show discount row
                    document.getElementById('voucherDiscountRow').style.display = 'flex';
                    document.getElementById('voucherDiscountValue').textContent = '-' + formatRp(voucherDiscount);

                    // Show success message
                    var successEl = document.getElementById('voucherSuccess');
                    var discountText = '';
                    if (data.data.voucher.discount_type === 'percentage') {
                        discountText = 'Diskon ' + data.data.voucher.discount_value + '%';
                    } else {
                        discountText = 'Diskon ' + formatRp(data.data.voucher.discount_value);
                    }
                    successEl.textContent = 'Voucher berhasil diterapkan! ' + discountText;
                    successEl.style.display = 'block';

                    updateTotal();
                } else {
                    showVoucherError(data.message);
                }
            })
            .catch(function() {
                btn.disabled = false;
                btn.textContent = 'Terapkan';
                showVoucherError('Terjadi kesalahan. Silakan coba lagi.');
            });
        });

        // Enter key on voucher input
        document.getElementById('voucherInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('btnApplyVoucher').click();
            }
        });

        // Remove voucher
        document.getElementById('btnRemoveVoucher').addEventListener('click', function() {
            appliedVoucherCode = '';
            voucherDiscount = 0;
            document.getElementById('voucherCodeField').value = '';
            document.getElementById('voucherInput').value = '';
            document.getElementById('voucherForm').style.display = 'flex';
            document.getElementById('voucherApplied').style.display = 'none';
            document.getElementById('voucherDiscountRow').style.display = 'none';
            hideVoucherMessages();
            updateTotal();
        });

        // Form submit
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            var btn = document.getElementById('payBtn');
            if (btn.disabled) { e.preventDefault(); return; }
            btn.disabled = true;
            document.getElementById('payBtnText').textContent = 'Memproses...';
        });
    })();
    </script>
</body>
</html>
