<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Pembayaran - EduGaeni</title>
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00BECF;
            --primary-dark: #00a8b8;
            --primary-text: #008a96;
            --primary-light: #e0f7fa;
            --primary-lighter: #f0fbfc;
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
        .container { max-width: 680px; margin: 0 auto; padding: 0 24px; }

        /* ===== NAVBAR ===== */
        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--gray-200); }
        .navbar .nav-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .navbar-logo { display: flex; align-items: center; text-decoration: none; }
        .navbar-logo img { height: 40px; }

        /* ===== PAGE ===== */
        .page { padding: 100px 0 60px; }

        /* ===== HEADER ===== */
        .pending-header { text-align: center; margin-bottom: 28px; }
        .pending-icon { width: 72px; height: 72px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .pending-icon.waiting { background: #fef3c7; }
        .pending-icon.success { background: #d1fae5; }
        .pending-icon.failed { background: #fee2e2; }
        .pending-icon svg { width: 36px; height: 36px; }
        .pending-title { font-size: 22px; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
        .pending-subtitle { font-size: 14px; color: var(--gray-500); }

        /* ===== COUNTDOWN ===== */
        .countdown-bar { background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 14px 20px; text-align: center; margin-bottom: 20px; }
        .countdown-bar .label { font-size: 13px; color: var(--gray-500); margin-bottom: 2px; }
        .countdown-bar .timer { font-size: 24px; font-weight: 700; color: var(--warning); font-variant-numeric: tabular-nums; }
        .countdown-bar.expired { background: #fef2f2; border-color: #fecaca; }
        .countdown-bar.expired .timer { color: var(--danger); }

        /* ===== CARDS ===== */
        .card { background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200); padding: 24px; margin-bottom: 16px; }
        .card-title { font-size: 14px; font-weight: 600; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; }

        /* ===== VA DISPLAY ===== */
        .va-bank { font-size: 15px; font-weight: 600; color: var(--dark); margin-bottom: 12px; text-transform: uppercase; }
        .va-row { display: flex; align-items: center; justify-content: space-between; background: var(--gray-100); border-radius: 10px; padding: 14px 18px; }
        .va-number { font-size: 22px; font-weight: 700; font-family: 'Roboto Mono', 'Courier New', monospace; color: var(--dark); letter-spacing: 2px; }
        .va-label { font-size: 12px; color: var(--gray-500); margin-bottom: 4px; }
        .btn-copy { background: var(--primary); color: white; border: none; border-radius: 8px; padding: 8px 16px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.2s; font-family: 'Roboto', sans-serif; white-space: nowrap; }
        .btn-copy:hover { background: var(--primary-dark); }
        .btn-copy.copied { background: var(--success); }

        /* ===== MANDIRI DUAL ===== */
        .va-dual { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .va-dual-item { background: var(--gray-100); border-radius: 10px; padding: 14px 18px; }
        .va-dual-label { font-size: 12px; color: var(--gray-500); margin-bottom: 4px; }
        .va-dual-value { font-size: 18px; font-weight: 700; font-family: 'Roboto Mono', 'Courier New', monospace; color: var(--dark); letter-spacing: 1px; }
        .va-dual-copy { margin-top: 8px; }

        /* ===== TOTAL ===== */
        .total-row { display: flex; justify-content: space-between; align-items: center; }
        .total-label { font-size: 14px; color: var(--gray-500); }
        .total-value { font-size: 22px; font-weight: 700; color: var(--primary-text); }

        /* ===== INSTRUCTIONS ===== */
        .accordion { margin-bottom: 8px; }
        .accordion-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; cursor: pointer; user-select: none; border-bottom: 1px solid var(--gray-100); }
        .accordion-header h4 { font-size: 14px; font-weight: 600; color: var(--dark); }
        .accordion-header svg { width: 18px; height: 18px; color: var(--gray-400); transition: transform 0.3s; }
        .accordion-header.open svg { transform: rotate(180deg); }
        .accordion-body { display: none; padding: 12px 0; }
        .accordion-body.show { display: block; }
        .accordion-body ol { padding-left: 20px; }
        .accordion-body ol li { font-size: 13px; color: var(--gray-500); margin-bottom: 6px; line-height: 1.6; }

        /* ===== STATUS ===== */
        .status-indicator { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 16px; background: #fffbeb; border-radius: 12px; margin-bottom: 16px; }
        .status-indicator.success { background: #ecfdf5; }
        .status-indicator.failed { background: #fef2f2; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--warning); animation: pulse 1.5s ease-in-out infinite; }
        .status-indicator.success .status-dot { background: var(--success); animation: none; }
        .status-indicator.failed .status-dot { background: var(--danger); animation: none; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
        .status-text { font-size: 14px; font-weight: 500; color: var(--gray-700); }

        /* ===== BUTTONS ===== */
        .btn-group { display: flex; gap: 12px; margin-top: 8px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 28px; border-radius: 14px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; transition: all 0.2s; font-family: 'Roboto', sans-serif; border: none; }
        .btn-primary { background: var(--primary); color: white; flex: 1; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: transparent; border: 2px solid var(--gray-200); color: var(--gray-700); flex: 1; }
        .btn-outline:hover { border-color: var(--gray-400); }

        /* ===== FOOTER ===== */
        .footer { background: var(--gray-100); padding: 40px 0 24px; border-top: 1px solid var(--gray-200); }
        .footer-bottom { text-align: center; font-size: 13px; color: var(--gray-400); }

        @media (max-width: 600px) {
            .va-number { font-size: 16px; letter-spacing: 1px; }
            .va-dual { grid-template-columns: 1fr; }
            .total-value { font-size: 18px; }
            .btn-group { flex-direction: column; }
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
            @if($isMembership ?? false)
                <a href="/membership" style="font-size:14px;font-weight:500;color:var(--gray-500);text-decoration:none;">
                    <svg style="width:16px;height:16px;vertical-align:middle;margin-right:4px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    Kembali ke Membership
                </a>
            @else
                <a href="{{ route('courses.detail', $transaction->course) }}" style="font-size:14px;font-weight:500;color:var(--gray-500);text-decoration:none;">
                    <svg style="width:16px;height:16px;vertical-align:middle;margin-right:4px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    Kembali ke Kursus
                </a>
            @endif
        </div>
    </nav>

    <!-- PAGE -->
    <div class="page">
        <div class="container">

            <!-- HEADER -->
            <div class="pending-header" id="pendingHeader">
                <div class="pending-icon waiting" id="statusIcon">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#f59e0b"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h1 class="pending-title" id="statusTitle">Menunggu Pembayaran</h1>
                <p class="pending-subtitle" id="statusSubtitle">Selesaikan pembayaran sebelum batas waktu berakhir</p>
            </div>

            <!-- COUNTDOWN -->
            @if($expiryTime)
            <div class="countdown-bar" id="countdownBar">
                <div class="label">Bayar sebelum</div>
                <div class="timer" id="countdown">--:--:--</div>
            </div>
            @endif

            <!-- STATUS INDICATOR -->
            <div class="status-indicator" id="statusIndicator">
                <div class="status-dot"></div>
                <span class="status-text" id="statusText">Menunggu pembayaran...</span>
            </div>

            <!-- BANK TRANSFER -->
            <div class="card">
                <div class="card-title">Nomor Virtual Account</div>
                <div class="va-bank">Bank {{ strtoupper($bank ?? '') }}</div>

                @if($bank === 'mandiri')
                    <!-- Mandiri: Biller Code + Bill Key -->
                    <div class="va-dual">
                        <div class="va-dual-item">
                            <div class="va-dual-label">Biller Code</div>
                            <div class="va-dual-value" id="billerCode">{{ $billerCode }}</div>
                            <div class="va-dual-copy">
                                <button class="btn-copy" onclick="copyText('{{ $billerCode }}', this)">Salin</button>
                            </div>
                        </div>
                        <div class="va-dual-item">
                            <div class="va-dual-label">Bill Key</div>
                            <div class="va-dual-value" id="billKey">{{ $billKey }}</div>
                            <div class="va-dual-copy">
                                <button class="btn-copy" onclick="copyText('{{ $billKey }}', this)">Salin</button>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Standard VA -->
                    <div class="va-row">
                        <div>
                            <div class="va-label">Nomor VA</div>
                            <div class="va-number" id="vaNumber">{{ $vaNumber }}</div>
                        </div>
                        <button class="btn-copy" onclick="copyText('{{ $vaNumber }}', this)">Salin</button>
                    </div>
                @endif
            </div>

            <!-- TOTAL -->
            <div class="card">
                <div class="total-row">
                    <span class="total-label">Total Pembayaran</span>
                    <span class="total-value">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- PAYMENT INSTRUCTIONS -->
            <div class="card">
                <div class="card-title">Cara Pembayaran</div>

                @if($bank === 'bca')
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>ATM BCA</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Masukkan kartu ATM dan PIN</li>
                                <li>Pilih menu <b>Transaksi Lainnya</b></li>
                                <li>Pilih <b>Transfer</b> &rarr; <b>Ke Rek BCA Virtual Account</b></li>
                                <li>Masukkan nomor Virtual Account: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi di layar, pastikan nama dan jumlah benar</li>
                                <li>Pilih <b>Ya</b> untuk konfirmasi</li>
                            </ol>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>m-BCA (Mobile Banking)</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Login ke aplikasi m-BCA</li>
                                <li>Pilih <b>m-Transfer</b> &rarr; <b>BCA Virtual Account</b></li>
                                <li>Masukkan nomor Virtual Account: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi pembayaran, pastikan benar</li>
                                <li>Masukkan PIN m-BCA</li>
                                <li>Pembayaran selesai</li>
                            </ol>
                        </div>
                    </div>
                @elseif($bank === 'bni')
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>ATM BNI</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Masukkan kartu ATM dan PIN</li>
                                <li>Pilih menu <b>Lainnya</b></li>
                                <li>Pilih <b>Transfer</b> &rarr; <b>Ke Rekening BNI</b></li>
                                <li>Masukkan nomor Virtual Account: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi, pastikan nama dan jumlah benar</li>
                                <li>Pilih <b>Ya</b> untuk konfirmasi</li>
                            </ol>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>BNI Mobile Banking</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Login ke aplikasi BNI Mobile Banking</li>
                                <li>Pilih <b>Transfer</b> &rarr; <b>Virtual Account Billing</b></li>
                                <li>Masukkan nomor Virtual Account: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi pembayaran</li>
                                <li>Masukkan password transaksi</li>
                                <li>Pembayaran selesai</li>
                            </ol>
                        </div>
                    </div>
                @elseif($bank === 'bri')
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>ATM BRI</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Masukkan kartu ATM dan PIN</li>
                                <li>Pilih <b>Transaksi Lainnya</b> &rarr; <b>Pembayaran</b></li>
                                <li>Pilih <b>Lainnya</b> &rarr; <b>BRIVA</b></li>
                                <li>Masukkan nomor BRIVA: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi, pastikan benar</li>
                                <li>Pilih <b>Ya</b> untuk konfirmasi</li>
                            </ol>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>BRImo (Mobile Banking)</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Login ke aplikasi BRImo</li>
                                <li>Pilih <b>BRIVA</b></li>
                                <li>Masukkan nomor BRIVA: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi pembayaran</li>
                                <li>Masukkan PIN</li>
                                <li>Pembayaran selesai</li>
                            </ol>
                        </div>
                    </div>
                @elseif($bank === 'mandiri')
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>ATM Mandiri</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Masukkan kartu ATM dan PIN</li>
                                <li>Pilih <b>Bayar/Beli</b></li>
                                <li>Pilih <b>Lainnya</b> &rarr; <b>Multipayment</b></li>
                                <li>Masukkan kode perusahaan (Biller Code): <b>{{ $billerCode }}</b></li>
                                <li>Masukkan nomor virtual account (Bill Key): <b>{{ $billKey }}</b></li>
                                <li>Periksa informasi, pilih <b>Ya</b></li>
                            </ol>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>Livin' by Mandiri</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Login ke aplikasi Livin' by Mandiri</li>
                                <li>Pilih <b>Bayar</b> &rarr; <b>Multipayment</b></li>
                                <li>Masukkan kode perusahaan (Biller Code): <b>{{ $billerCode }}</b></li>
                                <li>Masukkan Bill Key: <b>{{ $billKey }}</b></li>
                                <li>Konfirmasi pembayaran dengan PIN</li>
                                <li>Pembayaran selesai</li>
                            </ol>
                        </div>
                    </div>
                @elseif($bank === 'permata')
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>ATM Permata / Bank Lain</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Masukkan kartu ATM dan PIN</li>
                                <li>Pilih <b>Transaksi Lainnya</b> &rarr; <b>Pembayaran</b></li>
                                <li>Pilih <b>Pembayaran Lainnya</b> &rarr; <b>Virtual Account</b></li>
                                <li>Masukkan nomor Virtual Account: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi pembayaran</li>
                                <li>Pilih <b>Ya</b> untuk konfirmasi</li>
                            </ol>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" onclick="toggleAccordion(this)">
                            <h4>PermataMobile X</h4>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                        <div class="accordion-body">
                            <ol>
                                <li>Login ke aplikasi PermataMobile X</li>
                                <li>Pilih <b>Pembayaran</b> &rarr; <b>Virtual Account</b></li>
                                <li>Masukkan nomor Virtual Account: <b>{{ $vaNumber }}</b></li>
                                <li>Periksa informasi pembayaran</li>
                                <li>Masukkan PIN untuk konfirmasi</li>
                                <li>Pembayaran selesai</li>
                            </ol>
                        </div>
                    </div>
                @endif
            </div>

            <!-- ACTIONS -->
            <div class="btn-group">
                @if($isMembership ?? false)
                    <a href="/membership" class="btn btn-outline">Kembali ke Membership</a>
                @else
                    <a href="{{ route('courses.detail', $transaction->course) }}" class="btn btn-outline">Kembali ke Kursus</a>
                    <a href="/user/transactions" class="btn btn-outline">Lihat Transaksi</a>
                @endif
            </div>

            <!-- Hidden retry button (shown when expired/failed) -->
            <div id="retrySection" style="display:none; margin-top: 16px;">
                @if($isMembership ?? false)
                    <a href="/membership/{{ $membership->membershipPlan->slug ?? '' }}/checkout" class="btn btn-primary" style="width:100%;text-align:center;">Coba Lagi</a>
                @else
                    <a href="{{ route('checkout', $transaction->course) }}" class="btn btn-primary" style="width:100%;text-align:center;">Coba Lagi</a>
                @endif
            </div>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container" style="max-width:1200px;">
            <div class="footer-bottom">
                Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
    (function() {
        const paymentId = '{{ $payment->id }}';
        const isMembership = {{ ($isMembership ?? false) ? 'true' : 'false' }};
        const initialStatus = '{{ $payment->status }}';
        const expiryTime = '{{ $expiryTime ?? '' }}';
        let polling = null;
        let countdownInterval = null;

        // Copy to clipboard
        window.copyText = function(text, btn) {
            navigator.clipboard.writeText(text).then(function() {
                const orig = btn.textContent;
                btn.textContent = 'Tersalin!';
                btn.classList.add('copied');
                setTimeout(function() {
                    btn.textContent = orig;
                    btn.classList.remove('copied');
                }, 2000);
            });
        };

        // Accordion toggle
        window.toggleAccordion = function(header) {
            header.classList.toggle('open');
            const body = header.nextElementSibling;
            body.classList.toggle('show');
        };

        // Countdown timer
        if (expiryTime) {
            const expiryDate = new Date(expiryTime);

            function updateCountdown() {
                const now = new Date();
                const diff = expiryDate - now;

                if (diff <= 0) {
                    document.getElementById('countdown').textContent = '00:00:00';
                    document.getElementById('countdownBar').classList.add('expired');
                    clearInterval(countdownInterval);
                    return;
                }

                const hours = Math.floor(diff / 3600000);
                const minutes = Math.floor((diff % 3600000) / 60000);
                const seconds = Math.floor((diff % 60000) / 1000);
                document.getElementById('countdown').textContent =
                    String(hours).padStart(2, '0') + ':' +
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');
            }

            updateCountdown();
            countdownInterval = setInterval(updateCountdown, 1000);
        }

        // Status polling
        function checkStatus() {
            fetch('/user/payment/' + paymentId + '/status', {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                if (!data.success) return;

                const status = data.data.status;

                if (status === 'success') {
                    clearInterval(polling);
                    clearInterval(countdownInterval);
                    showSuccess();
                    setTimeout(function() {
                        if (isMembership) {
                            window.location.href = '/membership';
                        } else {
                            window.location.href = '{{ $transaction ? route('courses.play', $transaction->course) : '/membership' }}';
                        }
                    }, 2000);
                } else if (status === 'failed' || status === 'expired') {
                    clearInterval(polling);
                    clearInterval(countdownInterval);
                    showFailed(status);
                }
            })
            .catch(function() {});
        }

        function showSuccess() {
            document.getElementById('statusIcon').className = 'pending-icon success';
            document.getElementById('statusIcon').innerHTML = '<svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#10b981"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            document.getElementById('statusTitle').textContent = 'Pembayaran Berhasil!';
            document.getElementById('statusSubtitle').textContent = isMembership ? 'Mengalihkan ke halaman membership...' : 'Mengalihkan ke halaman kursus...';
            document.getElementById('statusIndicator').className = 'status-indicator success';
            document.getElementById('statusText').textContent = 'Pembayaran berhasil dikonfirmasi';
            const cb = document.getElementById('countdownBar');
            if (cb) cb.style.display = 'none';
        }

        function showFailed(status) {
            const isFailed = status === 'failed';
            document.getElementById('statusIcon').className = 'pending-icon failed';
            document.getElementById('statusIcon').innerHTML = '<svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ef4444"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            document.getElementById('statusTitle').textContent = isFailed ? 'Pembayaran Gagal' : 'Pembayaran Kedaluwarsa';
            document.getElementById('statusSubtitle').textContent = isFailed ? 'Pembayaran tidak dapat diproses' : 'Batas waktu pembayaran telah berakhir';
            document.getElementById('statusIndicator').className = 'status-indicator failed';
            document.getElementById('statusText').textContent = isFailed ? 'Pembayaran gagal' : 'Pembayaran kedaluwarsa';
            document.getElementById('retrySection').style.display = 'block';
            const cb = document.getElementById('countdownBar');
            if (cb) cb.style.display = 'none';
        }

        // Start polling if pending
        if (initialStatus === 'pending') {
            polling = setInterval(checkStatus, 5000);
            // Also check immediately
            setTimeout(checkStatus, 1000);
        } else if (initialStatus === 'success') {
            showSuccess();
        } else if (initialStatus === 'failed' || initialStatus === 'expired') {
            showFailed(initialStatus);
        }
    })();
    </script>
@include('partials.cookie-consent')
</body>
</html>
