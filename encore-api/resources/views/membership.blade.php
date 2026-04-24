<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Plans - EduGaeni</title>
    <meta name="description" content="Pilih paket membership EduGaeni yang sesuai dengan kebutuhanmu. Akses kursus premium dan fitur eksklusif.">
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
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
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--white); }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        *:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

        @include('partials.navbar-css')

        /* HERO */
        .hero { padding: 120px 0 60px; text-align: center; background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--white) 100%); }
        .hero h1 { font-size: 40px; font-weight: 900; color: var(--dark); margin-bottom: 12px; letter-spacing: -0.5px; }
        .hero p { font-size: 18px; color: var(--gray-500); max-width: 600px; margin: 0 auto; }

        /* PRICING */
        .pricing { padding: 40px 0 80px; }
        .pricing-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; max-width: 1100px; margin: 0 auto; }
        .pricing-card { background: var(--white); border: 2px solid var(--gray-200); border-radius: 20px; padding: 32px 28px; display: flex; flex-direction: column; transition: all 0.3s; position: relative; }
        .pricing-card:hover { border-color: var(--primary); box-shadow: 0 8px 30px rgba(0,190,207,0.12); transform: translateY(-4px); }
        .pricing-card.featured { border-color: var(--primary); box-shadow: 0 4px 20px rgba(0,190,207,0.15); }
        .featured-badge { position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--primary); color: var(--white); font-size: 12px; font-weight: 700; padding: 4px 16px; border-radius: 99px; white-space: nowrap; }
        .card-name { font-size: 22px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .card-desc { font-size: 14px; color: var(--gray-500); margin-bottom: 20px; min-height: 40px; }
        .card-price { margin-bottom: 8px; }
        .card-price .amount { font-size: 36px; font-weight: 900; color: var(--dark); }
        .card-price .amount .currency { font-size: 18px; font-weight: 700; vertical-align: top; line-height: 2.5; }
        .card-price .duration { font-size: 14px; color: var(--gray-400); margin-left: 4px; }
        .card-contact { font-size: 16px; font-weight: 600; color: var(--gray-500); margin-bottom: 8px; }
        .card-divider { height: 1px; background: var(--gray-200); margin: 20px 0; }
        .card-benefits { list-style: none; flex: 1; margin-bottom: 24px; }
        .card-benefits li { display: flex; align-items: flex-start; gap: 10px; padding: 6px 0; font-size: 14px; color: var(--gray-700); }
        .card-benefits li svg { flex-shrink: 0; width: 18px; height: 18px; color: var(--primary); margin-top: 2px; }
        .card-cta { margin-top: auto; }
        .card-cta .btn { width: 100%; padding: 14px 24px; font-size: 15px; }

        /* FOOTER */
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

        /* Flash message */
        .flash-msg { max-width: 600px; margin: 0 auto 24px; padding: 14px 20px; border-radius: 12px; font-size: 14px; font-weight: 500; text-align: center; }
        .flash-msg.success { background: #d1fae5; color: #065f46; }
        .flash-msg.error { background: #fee2e2; color: #991b1b; }

        @media (max-width: 1024px) {
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .hero h1 { font-size: 28px; }
            .hero p { font-size: 15px; }
            .pricing-grid { grid-template-columns: 1fr; max-width: 400px; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    @include('partials.navbar', ['active' => 'membership'])

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <h1>Membership Plans</h1>
            <p>Pilih paket membership yang sesuai dengan kebutuhanmu dan nikmati akses ke berbagai fitur premium.</p>
        </div>
    </section>

    <!-- PRICING -->
    <section class="pricing">
        <div class="container">
            @if(session('success'))
                <div class="flash-msg success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash-msg error">{{ session('error') }}</div>
            @endif

            <div class="pricing-grid">
                @foreach($plans as $plan)
                <div class="pricing-card {{ $plan->is_featured ? 'featured' : '' }}">
                    @if($plan->is_featured)
                        <div class="featured-badge">Populer</div>
                    @endif
                    <div class="card-name">{{ $plan->name }}</div>
                    @if($plan->description)
                        <div class="card-desc">{!! strip_tags($plan->description) !!}</div>
                    @else
                        <div class="card-desc"></div>
                    @endif

                    @if($plan->show_price)
                        <div class="card-price">
                            <span class="amount"><span class="currency">Rp</span>{{ number_format($plan->price, 0, ',', '.') }}</span>
                            <span class="duration">/ {{ $plan->getDurationLabel() }}</span>
                        </div>
                    @else
                        <div class="card-contact">Hubungi kami untuk harga</div>
                    @endif

                    <div class="card-divider"></div>

                    @if($plan->benefits && count($plan->benefits) > 0)
                    <ul class="card-benefits">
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

                    <div class="card-cta">
                        @if($plan->show_price && !$hasMembership)
                            <a href="/membership/{{ $plan->slug }}/checkout" class="btn btn-primary">Berlangganan</a>
                        @elseif($plan->show_price && $hasMembership)
                            <span class="btn" style="width:100%;background:var(--gray-100);color:var(--gray-500);cursor:default;justify-content:center;">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                Sudah Aktif
                            </span>
                        @else
                            @php
                                $waNumber = $plan->whatsapp_number ?: '6281234567890';
                                $waMsg = urlencode($plan->whatsapp_message ?: 'Halo, saya tertarik dengan paket membership ' . $plan->name);
                                $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waMsg;
                            @endphp
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                                <svg style="width:18px;height:18px" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Hubungi Sales
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            @if($plans->isEmpty())
            <div style="text-align:center;padding:60px 0;">
                <p style="font-size:16px;color:var(--gray-400);">Belum ada paket membership tersedia saat ini.</p>
            </div>
            @endif
        </div>
    </section>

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
                        <li><a href="/membership">Membership</a></li>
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

    @include('partials.navbar-js')
</body>
</html>
