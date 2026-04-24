<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #1F2937;
        }

        /* Outer frame */
        .frame {
            border: 3px solid #00BECF;
            margin: 18px;
            padding: 0;
            position: relative;
        }

        /* Inner frame */
        .inner-frame {
            border: 1px solid #B0E8ED;
            margin: 6px;
            padding: 50px 50px 24px 50px;
            text-align: center;
            position: relative;
        }

        /* Top teal banner strip */
        .top-strip {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: #00BECF;
        }

        /* Bottom teal banner strip */
        .bottom-strip {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: #00BECF;
        }

        /* Corner ornaments - small squares */
        .corner {
            position: absolute;
            width: 18px;
            height: 18px;
            border: 3px solid #00BECF;
        }
        .corner-tl { top: -2px; left: -2px; border-right: none; border-bottom: none; }
        .corner-tr { top: -2px; right: -2px; border-left: none; border-bottom: none; }
        .corner-bl { bottom: -2px; left: -2px; border-right: none; border-top: none; }
        .corner-br { bottom: -2px; right: -2px; border-left: none; border-top: none; }

        /* Decorative side accents */
        .side-accent-left {
            position: absolute;
            top: 50%;
            left: -10px;
            width: 20px;
            height: 40px;
            margin-top: -20px;
            background: #00BECF;
            border-radius: 0 4px 4px 0;
        }

        .side-accent-right {
            position: absolute;
            top: 50%;
            right: -10px;
            width: 20px;
            height: 40px;
            margin-top: -20px;
            background: #00BECF;
            border-radius: 4px 0 0 4px;
        }

        .logo {
            width: 48px;
            height: auto;
        }

        .brand-name {
            font-size: 13px;
            font-weight: bold;
            color: #00BECF;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-top: 3px;
            margin-bottom: 6px;
        }

        .ornament-line {
            width: 60px;
            height: 3px;
            background: #00BECF;
            margin: 0 auto 12px auto;
        }

        .title {
            font-size: 30px;
            font-weight: bold;
            color: #1F2937;
            margin-bottom: 2px;
        }

        .subtitle {
            font-size: 9px;
            color: #9CA3AF;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .label-text {
            font-size: 11px;
            color: #6B7280;
            margin-bottom: 5px;
        }

        .recipient-name {
            font-size: 28px;
            font-weight: bold;
            color: #1F2937;
            display: inline-block;
            padding: 0 40px 5px 40px;
            border-bottom: 2px solid #00BECF;
        }

        .description {
            font-size: 12px;
            color: #4B5563;
            line-height: 1.5;
            margin-top: 8px;
            margin-bottom: 10px;
        }

        .course-title {
            font-weight: bold;
            color: #00BECF;
        }

        /* Meta info with decorative borders */
        .meta-table {
            width: 85%;
            margin: 0 auto 10px auto;
            border-collapse: collapse;
        }

        .meta-table td {
            text-align: center;
            padding: 6px 12px;
            width: 33.33%;
        }

        .meta-table td:first-child {
            border-right: 1px solid #E5E7EB;
        }

        .meta-table td:last-child {
            border-left: 1px solid #E5E7EB;
        }

        .meta-label {
            font-size: 8px;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 2px;
        }

        .meta-value {
            font-size: 12px;
            color: #1F2937;
            font-weight: bold;
        }

        .badge-row {
            margin-top: 8px;
            margin-bottom: 6px;
        }

        .badge {
            display: inline-block;
            background: #E0F7FA;
            color: #00838F;
            font-size: 9px;
            font-weight: bold;
            padding: 4px 14px;
            border: 1px solid #B2EBF2;
            border-radius: 12px;
            letter-spacing: 0.5px;
        }

        .footer-line {
            width: 200px;
            height: 1px;
            background: #E5E7EB;
            margin: 8px auto 6px auto;
        }

        .footer-text {
            font-size: 8px;
            color: #9CA3AF;
        }
    </style>
</head>
<body>
    <div class="frame">
        <div class="side-accent-left"></div>
        <div class="side-accent-right"></div>

        <div class="inner-frame">
            <div class="top-strip"></div>
            <div class="bottom-strip"></div>
            <div class="corner corner-tl"></div>
            <div class="corner corner-tr"></div>
            <div class="corner corner-bl"></div>
            <div class="corner corner-br"></div>

            @if(file_exists(public_path('images/logo-app.png')))
                <img src="{{ public_path('images/logo-app.png') }}" class="logo" alt="EduGaeni">
            @endif

            <div class="brand-name">EDUGAENI</div>

            <div class="ornament-line"></div>

            <div class="title">Sertifikat Kelulusan</div>
            <div class="subtitle">Certificate of Completion</div>

            <div class="label-text">Diberikan kepada:</div>

            <div class="recipient-name">{{ $userName }}</div>

            <div class="description">
                Telah berhasil menyelesaikan kursus
                <span class="course-title">"{{ $courseTitle }}"</span>
                dan dinyatakan lulus dengan hasil yang memuaskan.
            </div>

            <table class="meta-table">
                <tr>
                    <td>
                        <div class="meta-label">Instruktur</div>
                        <div class="meta-value">{{ $instructorName }}</div>
                    </td>
                    <td>
                        <div class="meta-label">Tanggal</div>
                        <div class="meta-value">{{ $claimedAt }}</div>
                    </td>
                    <td>
                        <div class="meta-label">No. Sertifikat</div>
                        <div class="meta-value">{{ $certificateNumber }}</div>
                    </td>
                </tr>
            </table>

            <div class="badge-row">
                <span class="badge">TERVERIFIKASI</span>
            </div>

            <div class="footer-line"></div>

            <div class="footer-text">
                Sertifikat ini diterbitkan secara resmi oleh EduGaeni Learning Platform.
            </div>
        </div>
    </div>
</body>
</html>
