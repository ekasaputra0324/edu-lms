<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - {{ $course->title }} - EduGaeni</title>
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
            --warning: #f59e0b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--gray-100); }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        @include('partials.navbar-css')

        /* ===== BREADCRUMB ===== */
        .breadcrumb { padding: 100px 0 16px; }
        .breadcrumb-inner { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--gray-400); }
        .breadcrumb-inner a { color: var(--gray-400); text-decoration: none; transition: color 0.2s; }
        .breadcrumb-inner a:hover { color: var(--primary); }
        .breadcrumb-inner .current { color: var(--gray-700); font-weight: 500; }

        /* ===== CHECKOUT LAYOUT ===== */
        .checkout-layout { display: grid; grid-template-columns: 1fr 400px; gap: 24px; padding-bottom: 60px; }

        /* ===== CARDS ===== */
        .card { background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200); padding: 24px; margin-bottom: 20px; }
        .card-title { font-size: 16px; font-weight: 700; color: var(--dark); margin-bottom: 16px; }

        /* ===== COURSE SUMMARY ===== */
        .course-summary { display: flex; gap: 16px; }
        .course-thumb { width: 120px; height: 80px; border-radius: 10px; overflow: hidden; flex-shrink: 0; background: var(--gray-200); }
        .course-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .course-info h3 { font-size: 16px; font-weight: 600; color: var(--dark); margin-bottom: 4px; line-height: 1.4; }
        .course-meta { font-size: 13px; color: var(--gray-500); }
        .course-meta span { margin-right: 12px; }
        .course-instructor { font-size: 13px; color: var(--gray-500); margin-top: 4px; }

        /* ===== VOUCHER ===== */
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

        /* ===== ORDER SUMMARY ===== */
        .summary-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; font-size: 14px; }
        .summary-row + .summary-row { border-top: 1px solid var(--gray-100); }
        .summary-label { color: var(--gray-500); }
        .summary-value { font-weight: 500; color: var(--dark); }
        .summary-discount { color: var(--success); }
        .summary-total { border-top: 2px solid var(--gray-200) !important; padding-top: 14px !important; margin-top: 4px; }
        .summary-total .summary-label { font-weight: 700; color: var(--dark); font-size: 15px; }
        .summary-total .summary-value { font-weight: 700; color: var(--primary-text); font-size: 18px; }

        /* ===== PAYMENT METHODS ===== */
        .payment-section { margin-bottom: 16px; }
        .payment-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: var(--gray-100); border-radius: 10px; cursor: pointer; transition: background 0.2s; user-select: none; }
        .payment-header:hover { background: var(--gray-200); }
        .payment-header-left { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: var(--dark); }
        .payment-header svg { width: 20px; height: 20px; color: var(--gray-400); transition: transform 0.3s; }
        .payment-header.active svg { transform: rotate(180deg); }
        .payment-options { display: none; padding: 8px 0; }
        .payment-options.show { display: block; }
        .payment-option { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 10px; cursor: pointer; transition: background 0.2s; border: 2px solid transparent; }
        .payment-option:hover { background: var(--gray-100); }
        .payment-option.selected { background: var(--primary-lighter); border-color: var(--primary); }
        .payment-option { user-select: none; }
        .radio-custom { width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--gray-300, #d1d5db); display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: border-color 0.2s; }
        .payment-option.selected .radio-custom { border-color: var(--primary); }
        .radio-custom::after { content: ''; width: 10px; height: 10px; border-radius: 50%; background: var(--primary); transform: scale(0); transition: transform 0.2s; }
        .payment-option.selected .radio-custom::after { transform: scale(1); }
        .payment-option-logo { height: 24px; width: auto; }
        .payment-option-name { font-size: 14px; font-weight: 500; color: var(--dark); flex: 1; }

        .btn-pay { display: block; width: 100%; padding: 16px; border: none; border-radius: 14px; background: var(--primary); color: white; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.2s; font-family: 'Roboto', sans-serif; margin-top: 20px; }
        .btn-pay:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,190,207,0.3); }
        .btn-pay:disabled { background: var(--gray-200); color: var(--gray-400); cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-pay .spinner { display: none; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3); border-top-color: white; border-radius: 50%; animation: spin 0.6s linear infinite; margin: 0 auto; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===== ALERT ===== */
        .alert { padding: 14px 18px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; }
        .alert-error { background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; }

        /* ===== FOOTER ===== */
        .footer { background: var(--gray-100); padding: 60px 0 24px; border-top: 1px solid var(--gray-200); }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .footer-brand img { height: 36px; margin-bottom: 12px; }
        .footer-brand .tagline { font-size: 14px; font-weight: 600; color: var(--dark); margin-bottom: 8px; }
        .footer-brand p { font-size: 13px; color: var(--gray-500); line-height: 1.6; max-width: 280px; }
        .footer-col h3 { font-size: 14px; font-weight: 700; color: var(--dark); margin-bottom: 16px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 8px; }
        .footer-col ul li a { font-size: 13px; color: var(--gray-500); text-decoration: none; transition: color 0.2s; }
        .footer-col ul li a:hover { color: var(--primary); }
        .footer-bottom { border-top: 1px solid var(--gray-200); padding-top: 20px; text-align: center; font-size: 13px; color: var(--gray-400); }

        /* ===== MOBILE STICKY ===== */
        .mobile-sticky-pay { display: none; position: fixed; bottom: 0; left: 0; right: 0; background: white; border-top: 1px solid var(--gray-200); padding: 16px 24px; z-index: 999; box-shadow: 0 -4px 20px rgba(0,0,0,0.08); }
        .mobile-sticky-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; max-width: 600px; margin: 0 auto; }
        .mobile-sticky-price { font-size: 18px; font-weight: 700; color: var(--primary-text); }
        .mobile-sticky-btn { padding: 14px 32px; border: none; border-radius: 14px; background: var(--primary); color: white; font-size: 15px; font-weight: 700; cursor: pointer; font-family: 'Roboto', sans-serif; }
        .mobile-sticky-btn:disabled { background: var(--gray-200); color: var(--gray-400); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .checkout-layout { grid-template-columns: 1fr; }
            .mobile-sticky-pay { display: block; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .hamburger { display: block; }
            .navbar-links { display: none; flex-direction: column; position: absolute; top: 72px; left: 0; right: 0; background: white; padding: 16px 24px; border-bottom: 1px solid var(--gray-200); box-shadow: 0 8px 24px rgba(0,0,0,0.08); gap: 12px; }
            .navbar-links.show { display: flex; }
            .course-summary { flex-direction: column; }
            .course-thumb { width: 100%; height: 160px; }
            .footer-grid { grid-template-columns: 1fr; gap: 24px; }
        }
    </style>
</head>
<body>

    @include('partials.navbar', ['active' => 'kursus'])

    <!-- BREADCRUMB -->
    <section class="breadcrumb">
        <div class="container">
            <div class="breadcrumb-inner">
                <a href="/">Home</a>
                <span class="separator">/</span>
                <a href="/courses">Kursus</a>
                <span class="separator">/</span>
                <a href="{{ route('courses.detail', $course) }}">{{ Str::limit($course->title, 40) }}</a>
                <span class="separator">/</span>
                <span class="current">Checkout</span>
            </div>
        </div>
    </section>

    <!-- MAIN -->
    <section style="padding-bottom: 40px;">
        <div class="container">
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form id="checkoutForm" method="POST" action="{{ route('checkout.pay') }}">
                @csrf
                <input type="hidden" name="course_id" value="{{ $course->id }}">
                <input type="hidden" name="payment_type" id="paymentType" value="">
                <input type="hidden" name="bank" id="bankField" value="">
                <input type="hidden" name="voucher_code" id="voucherCodeField" value="">

                <div class="checkout-layout">
                    <!-- LEFT COLUMN -->
                    <div>
                        <!-- Course Summary -->
                        <div class="card">
                            <div class="card-title">Ringkasan Kursus</div>
                            <div class="course-summary">
                                <div class="course-thumb">
                                    @if($course->thumbnail)
                                        <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}">
                                    @else
                                        <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--primary-light),var(--primary));display:flex;align-items:center;justify-content:center;">
                                            <svg style="width:32px;height:32px;color:white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="course-info">
                                    <h3>{{ $course->title }}</h3>
                                    <div class="course-meta">
                                        @if($course->typeCourse)
                                            <span>{{ $course->typeCourse->name }}</span>
                                        @endif
                                        @if($course->level)
                                            <span style="text-transform:capitalize">{{ $course->level }}</span>
                                        @endif
                                    </div>
                                    @if($course->instructors->count())
                                        <div class="course-instructor">
                                            {{ $course->instructors->pluck('name')->join(', ') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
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

                        <!-- Order Summary -->
                        <div class="card">
                            <div class="card-title">Ringkasan Pesanan</div>
                            <div class="summary-row">
                                <span class="summary-label">Harga kursus</span>
                                <span class="summary-value">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                            </div>
                            @if($hasDiscount)
                            <div class="summary-row">
                                <span class="summary-label">Diskon kursus (-{{ $discountPercent }}%)</span>
                                <span class="summary-value summary-discount">-Rp {{ number_format($course->price - $course->discount_price, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            <div class="summary-row" id="voucherDiscountRow" style="display:none;">
                                <span class="summary-label">Voucher diskon</span>
                                <span class="summary-value summary-discount" id="voucherDiscountValue"></span>
                            </div>
                            <div class="summary-row summary-total">
                                <span class="summary-label">Total</span>
                                <span class="summary-value" id="totalAmount">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div>
                        <div class="card" style="position:sticky;top:96px;">
                            <div class="card-title">Metode Pembayaran</div>

                            <!-- Bank Transfer -->
                            <div class="payment-section">
                                <div class="payment-header active" data-target="bankOptions">
                                    <div class="payment-header-left">
                                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 0h.008v.008h-.008V7.5z"/></svg>
                                        Bank Transfer
                                    </div>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </div>
                                <div class="payment-options show" id="bankOptions">
                                    <div class="payment-option" data-type="bank_transfer" data-bank="bca">
                                        <div class="radio-custom"></div>
                                        <span class="payment-option-name">BCA Virtual Account</span>
                                    </div>
                                    <div class="payment-option" data-type="bank_transfer" data-bank="bni">
                                        <div class="radio-custom"></div>
                                        <span class="payment-option-name">BNI Virtual Account</span>
                                    </div>
                                    <div class="payment-option" data-type="bank_transfer" data-bank="bri">
                                        <div class="radio-custom"></div>
                                        <span class="payment-option-name">BRI Virtual Account</span>
                                    </div>
                                    <div class="payment-option" data-type="bank_transfer" data-bank="mandiri">
                                        <div class="radio-custom"></div>
                                        <span class="payment-option-name">Mandiri Bill Payment</span>
                                    </div>
                                    <div class="payment-option" data-type="bank_transfer" data-bank="permata">
                                        <div class="radio-custom"></div>
                                        <span class="payment-option-name">Permata Virtual Account</span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-pay" id="btnPay" disabled>
                                <span id="btnPayText">Bayar Sekarang</span>
                                <div class="spinner" id="btnPaySpinner"></div>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- MOBILE STICKY PAY -->
    <div class="mobile-sticky-pay" id="mobileStickyPay">
        <div class="mobile-sticky-inner">
            <div class="mobile-sticky-price" id="mobileTotalAmount">Rp {{ number_format($amount, 0, ',', '.') }}</div>
            <button type="button" class="mobile-sticky-btn" id="mobileBtnPay" disabled onclick="document.getElementById('checkoutForm').requestSubmit();">Bayar Sekarang</button>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni">
                    <div class="tagline">Educate to Elevate</div>
                    <p>Akses kursus berkualitas, pantau progres, dan raih sertifikat &mdash; semua dalam satu aplikasi yang dirancang untukmu.</p>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/courses">Kursus</a></li>
                        <li><a href="/news-events">Berita & Event</a></li>
                        <li><a href="/#mobile-app">Download</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="/membership">Membership</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Community</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Social Media</h3>
                    <ul>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">LinkedIn</a></li>
                        <li><a href="#">Twitter / X</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Legal</h3>
                    <ul>
                        <li><a href="/terms">Terms & Conditions</a></li>
                        <li><a href="/privacy">Privacy Policy</a></li>
                        <li><a href="/cookies">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
    (function() {
        const courseId = '{{ $course->id }}';
        const baseAmount = {{ $amount }};
        let voucherDiscount = 0;
        let appliedVoucherCode = '';
        let selectedType = '';
        let selectedBank = '';

        // Format currency
        function formatRp(num) {
            return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function updateTotal() {
            const total = Math.max(0, baseAmount - voucherDiscount);
            document.getElementById('totalAmount').textContent = formatRp(total);
            document.getElementById('mobileTotalAmount').textContent = formatRp(total);
        }

        // Helper: select a payment option
        function selectPaymentOption(option) {
            // Clear all selections
            document.querySelectorAll('.payment-option').forEach(function(o) {
                o.classList.remove('selected');
            });

            // Select this option
            option.classList.add('selected');

            selectedType = option.getAttribute('data-type');
            selectedBank = option.getAttribute('data-bank') || '';
            document.getElementById('paymentType').value = selectedType;
            document.getElementById('bankField').value = selectedBank;

            document.getElementById('btnPay').disabled = false;
            document.getElementById('mobileBtnPay').disabled = false;
            console.log('Payment selected:', selectedType, selectedBank);
        }

        function clearPaymentSelection() {
            document.querySelectorAll('.payment-option').forEach(function(o) {
                o.classList.remove('selected');
            });
            selectedType = '';
            selectedBank = '';
            document.getElementById('paymentType').value = '';
            document.getElementById('bankField').value = '';
            document.getElementById('btnPay').disabled = true;
            document.getElementById('mobileBtnPay').disabled = true;
        }

        // Payment method accordion
        document.querySelectorAll('.payment-header').forEach(function(header) {
            header.addEventListener('click', function(e) {
                e.preventDefault();
                var targetId = this.getAttribute('data-target');
                var target = document.getElementById(targetId);
                var isActive = this.classList.contains('active');

                // Close all accordions
                document.querySelectorAll('.payment-header').forEach(function(h) { h.classList.remove('active'); });
                document.querySelectorAll('.payment-options').forEach(function(o) { o.classList.remove('show'); });

                if (!isActive) {
                    // Open this accordion
                    this.classList.add('active');
                    target.classList.add('show');

                    // Auto-select if only one option
                    var options = target.querySelectorAll('.payment-option');
                    if (options.length === 1) {
                        selectPaymentOption(options[0]);
                    }
                } else {
                    // Accordion closed — clear selection
                    clearPaymentSelection();
                }
            });
        });

        // Payment option selection (click on individual option)
        document.querySelectorAll('.payment-option').forEach(function(option) {
            option.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                selectPaymentOption(this);
            });
        });

        // Voucher - Apply
        document.getElementById('btnApplyVoucher').addEventListener('click', function() {
            const code = document.getElementById('voucherInput').value.trim();
            if (!code) return;

            const btn = this;
            btn.disabled = true;
            btn.textContent = 'Memeriksa...';
            hideVoucherMessages();

            fetch('{{ route("checkout.check-voucher") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code: code, course_id: courseId })
            })
            .then(r => r.json())
            .then(data => {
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
                    const successEl = document.getElementById('voucherSuccess');
                    let discountText = '';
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

        // Voucher - Remove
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

        function hideVoucherMessages() {
            document.getElementById('voucherSuccess').style.display = 'none';
            document.getElementById('voucherError').style.display = 'none';
        }

        function showVoucherError(msg) {
            const el = document.getElementById('voucherError');
            el.textContent = msg;
            el.style.display = 'block';
        }

        // Form submit
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            if (!selectedType) {
                e.preventDefault();
                alert('Pilih metode pembayaran terlebih dahulu.');
                return;
            }
            const btn = document.getElementById('btnPay');
            btn.disabled = true;
            document.getElementById('btnPayText').style.display = 'none';
            document.getElementById('btnPaySpinner').style.display = 'block';
            document.getElementById('mobileBtnPay').disabled = true;
            document.getElementById('mobileBtnPay').textContent = 'Memproses...';
        });
    })();
    </script>
@include('partials.navbar-js')
@include('partials.cookie-consent')
</body>
</html>
