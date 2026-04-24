<!-- Cookie Consent Banner -->
<div id="cookieConsent" style="display:none;position:fixed;bottom:0;left:0;right:0;z-index:9999;background:#1a1a2e;color:#fff;padding:0;box-shadow:0 -4px 24px rgba(0,0,0,0.18);font-family:'Roboto',sans-serif;">
    <div style="max-width:1200px;margin:0 auto;padding:20px 32px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
        <div style="flex:1;min-width:240px;">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="#00BECF" stroke-width="2"/><circle cx="8" cy="10" r="1.5" fill="#00BECF"/><circle cx="14" cy="8" r="1" fill="#00BECF"/><circle cx="11" cy="14" r="1.5" fill="#00BECF"/><circle cx="16" cy="13" r="1" fill="#00BECF"/></svg>
                <span style="font-weight:700;font-size:15px;">Kami menggunakan cookies</span>
            </div>
            <p style="font-size:13px;color:#9ca3af;line-height:1.5;margin:0;">
                Kami menggunakan cookies untuk meningkatkan pengalaman Anda di situs kami, menganalisis lalu lintas, dan personalisasi konten.
                Dengan melanjutkan, Anda menyetujui penggunaan cookies kami.
                <a href="/cookies" style="color:#00BECF;text-decoration:underline;">Pelajari selengkapnya</a>
            </p>
        </div>
        <div style="display:flex;gap:10px;flex-shrink:0;">
            <button onclick="acceptCookies()" style="padding:10px 28px;border:none;border-radius:10px;background:#00BECF;color:#fff;font-weight:700;font-size:14px;cursor:pointer;transition:background 0.2s;font-family:'Roboto',sans-serif;">Terima Semua</button>
            <button onclick="declineCookies()" style="padding:10px 28px;border:1px solid #374151;border-radius:10px;background:transparent;color:#9ca3af;font-weight:600;font-size:14px;cursor:pointer;transition:all 0.2s;font-family:'Roboto',sans-serif;">Tolak</button>
        </div>
    </div>
</div>

<script>
    // Cookie Consent
    (function() {
        var consent = localStorage.getItem('cookie_consent');
        if (!consent) {
            document.getElementById('cookieConsent').style.display = 'block';
        }
    })();

    function acceptCookies() {
        localStorage.setItem('cookie_consent', 'accepted');
        document.getElementById('cookieConsent').style.display = 'none';
    }

    function declineCookies() {
        localStorage.setItem('cookie_consent', 'declined');
        document.getElementById('cookieConsent').style.display = 'none';
    }
</script>
