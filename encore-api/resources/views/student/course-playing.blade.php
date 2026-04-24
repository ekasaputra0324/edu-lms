<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $activeMaterial?->name ?? $course->title }} - EduGaeni</title>
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00BECF;
            --primary-dark: #00a8b8;
            --primary-light: #e0f7fa;
            --dark: #1a1a2e;
            --gray-700: #374151;
            --gray-500: #6b7280;
            --gray-400: #9ca3af;
            --gray-300: #d1d5db;
            --gray-200: #e5e7eb;
            --gray-100: #f3f4f6;
            --gray-50: #f9fafb;
            --white: #ffffff;
            --sidebar-width: 280px;
            --topbar-height: 60px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            color: var(--gray-700);
            line-height: 1.6;
            background: var(--gray-50);
            overflow-x: hidden;
        }

        /* ─── Topbar ─── */
        .topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--topbar-height);
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 100;
        }
        .topbar-left { display: flex; align-items: center; gap: 16px; }
        .topbar-logo {
            width: 36px; height: 36px;
            border-radius: 10px;
            object-fit: contain;
        }
        .topbar-back {
            display: flex; align-items: center; gap: 8px;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
        }
        .topbar-back:hover { color: var(--primary); }
        .topbar-back svg { width: 18px; height: 18px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }

        /* Nav User (same style as main site) */
        .nav-user { position: relative; }
        .nav-user-btn {
            display: flex; align-items: center; gap: 10px; cursor: pointer;
            background: none; border: 1px solid var(--gray-200); border-radius: 50px;
            padding: 6px 16px 6px 6px; transition: all 0.2s;
        }
        .nav-user-btn:hover { border-color: var(--primary); }
        .nav-user-avatar {
            width: 36px; height: 36px; border-radius: 50%; object-fit: cover;
            background: var(--primary-light); display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: #008a96; overflow: hidden;
        }
        .nav-user-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
        .nav-user-name { font-size: 14px; font-weight: 500; color: var(--gray-700); }
        .nav-user-dropdown {
            position: absolute; top: calc(100% + 8px); right: 0;
            background: var(--white); border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            border: 1px solid var(--gray-200); min-width: 200px;
            display: none; overflow: hidden; z-index: 100;
        }
        .nav-user-dropdown.open { display: block; }
        .nav-user-dropdown a {
            display: flex; align-items: center; gap: 10px; padding: 12px 16px;
            text-decoration: none; color: var(--gray-700); font-size: 14px; transition: background 0.15s;
        }
        .nav-user-dropdown a:hover { background: var(--gray-100); }
        .nav-user-dropdown a svg { width: 18px; height: 18px; color: var(--gray-400); }
        .nav-user-dropdown .nav-divider { height: 1px; background: var(--gray-200); margin: 4px 0; }
        .nav-user-dropdown .nav-logout { color: #EF4444; }
        .nav-user-dropdown .nav-logout svg { color: #EF4444; }

        /* ─── Sidebar Course Title ─── */
        .sidebar-course-title {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 18px 20px 14px; margin: 0 14px 8px; font-size: 15px; font-weight: 700;
            color: var(--dark); line-height: 1.35;
            border-bottom: 1px solid var(--gray-200);
        }
        .sidebar-course-title svg { flex-shrink: 0; color: var(--primary); margin-top: 1px; }

        /* ─── Sidebar ─── */
        .sidebar {
            position: fixed;
            top: var(--topbar-height);
            left: 0;
            width: var(--sidebar-width);
            height: calc(100vh - var(--topbar-height));
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            overflow-y: auto;
            z-index: 90;
            padding: 16px 0;
            transition: transform 0.3s ease;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--gray-300); border-radius: 4px; }

        .sidebar-section {
            margin: 0 14px 12px;
            background: var(--gray-100);
            border-radius: 16px;
            overflow: hidden;
        }
        .sidebar-section-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 18px 14px;
            cursor: pointer;
            transition: background 0.2s;
            border: none;
            background: transparent;
        }
        .sidebar-section-header:hover { background: rgba(0,0,0,0.03); }
        .sidebar-section-title {
            font-weight: 700; font-size: 14px; color: var(--dark);
            line-height: 1.3;
        }
        .sidebar-section-meta { font-size: 12px; color: var(--gray-500); margin-top: 4px; }
        .sidebar-section-arrow-wrap {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--white);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        .sidebar-section-arrow {
            width: 18px; height: 18px;
            transition: transform 0.25s;
            color: var(--gray-500);
        }
        .sidebar-section-header.open .sidebar-section-arrow { transform: rotate(180deg); }

        .sidebar-items { display: none; padding: 0 10px 10px; }
        .sidebar-items.show { display: block; }
        .sidebar-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 14px;
            margin: 0 0 6px;
            border-radius: 14px;
            cursor: pointer;
            text-decoration: none;
            color: var(--gray-700);
            font-size: 13px;
            transition: all 0.15s;
            background: var(--white);
            border: none;
        }
        .sidebar-item:last-child { margin-bottom: 0; }
        .sidebar-item:hover { background: #eaedf2; color: var(--dark); }
        .sidebar-item.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
            font-weight: 500;
        }
        .sidebar-item.active .sidebar-item-meta { color: rgba(255,255,255,0.7); }
        .sidebar-item-icon {
            width: 32px; height: 32px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 12px;
        }
        .sidebar-item-icon.video { background: var(--gray-200); color: var(--dark); }
        .sidebar-item.active .sidebar-item-icon.video { background: rgba(255,255,255,0.25); color: var(--white); }
        .sidebar-item-icon.quiz { background: #fef3c7; color: #d97706; }
        .sidebar-item-info { flex: 1; min-width: 0; }
        .sidebar-item-name { font-size: 13px; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .sidebar-item-meta { font-size: 11px; color: var(--gray-500); margin-top: 2px; }
        .sidebar-item-check {
            width: 24px; height: 24px;
            border-radius: 50%;
            background: #10b981;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: var(--white);
        }
        .sidebar-item.locked {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
            background: var(--gray-100);
        }
        .sidebar-item-lock {
            width: 24px; height: 24px;
            border-radius: 50%;
            background: var(--gray-300);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: var(--gray-500);
        }

        /* Purchase CTA Banner */
        .purchase-cta {
            background: linear-gradient(135deg, #fff7ed 0%, #fef3c7 100%);
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 28px;
            text-align: center;
            margin-top: 24px;
        }
        .purchase-cta-icon {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: #fde68a;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            color: #d97706;
        }
        .purchase-cta h3 { font-size: 18px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .purchase-cta p { font-size: 14px; color: var(--gray-500); margin-bottom: 20px; }
        .purchase-cta-btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 32px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }
        .purchase-cta-btn:hover { background: var(--primary-dark); }

        /* ─── Main Content ─── */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 24px;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ─── Video Player ─── */
        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            border-radius: 14px;
            overflow: hidden;
            background: #000;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .video-container iframe,
        .video-container video {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            border: none;
        }
        .video-container .yt-blocker {
            position: absolute;
            z-index: 10;
            cursor: default;
        }
        .video-container .yt-blocker-top {
            top: 0; left: 0; right: 0;
            height: 42px;
        }
        .video-container .yt-blocker-right {
            top: 0; right: 0; bottom: 50px;
            width: 80px;
        }
        .video-placeholder {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: var(--white);
        }
        .video-placeholder svg { width: 64px; height: 64px; opacity: 0.5; margin-bottom: 12px; }
        .video-placeholder p { opacity: 0.6; font-size: 14px; }

        /* ─── Title Row ─── */
        .title-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-top: 20px;
            gap: 16px;
        }
        .material-title { font-size: 22px; font-weight: 700; color: var(--dark); }
        .material-section-label { font-size: 13px; color: var(--gray-500); margin-top: 4px; }
        .btn-primary-custom {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 24px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-primary-custom:hover { background: var(--primary-dark); color: var(--white); }

        /* ─── Tabs ─── */
        .tabs-container { margin-top: 24px; }
        .tabs-nav {
            display: flex; gap: 8px;
            border-bottom: 2px solid var(--gray-200);
            padding-bottom: 0;
        }
        .tab-btn {
            padding: 10px 24px;
            border: 1px solid var(--gray-300);
            border-bottom: none;
            border-radius: 10px 10px 0 0;
            background: var(--white);
            font-size: 14px;
            font-weight: 500;
            color: var(--gray-500);
            cursor: pointer;
            transition: all 0.2s;
        }
        .tab-btn:hover { color: var(--dark); }
        .tab-btn.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }
        .tab-content { display: none; padding: 20px 0; }
        .tab-content.active { display: block; }

        /* ─── Resources ─── */
        .resource-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            margin-bottom: 8px;
            text-decoration: none;
            color: var(--gray-700);
            transition: border-color 0.2s;
        }
        .resource-item:hover { border-color: var(--primary); color: var(--dark); }
        .resource-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--primary-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }
        .resource-name { font-size: 14px; font-weight: 500; }
        .resource-type { font-size: 11px; color: var(--gray-400); text-transform: uppercase; }
        .empty-state {
            padding: 24px;
            text-align: center;
            color: var(--gray-400);
            font-size: 14px;
            background: var(--gray-50);
            border-radius: 10px;
            border: 1px dashed var(--gray-300);
        }

        /* ─── About ─── */
        .about-content {
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            font-size: 14px;
            line-height: 1.8;
            color: var(--gray-700);
        }
        .about-content h3 { color: var(--dark); margin-bottom: 8px; }

        /* ─── Tools ─── */
        .tools-section { margin-top: 28px; }
        .tools-section h3 {
            font-size: 18px; font-weight: 700;
            color: var(--dark); margin-bottom: 14px;
        }
        .tools-grid {
            display: flex; gap: 12px; flex-wrap: wrap;
        }
        .tool-card {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 18px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            min-width: 140px;
            transition: border-color 0.2s;
        }
        .tool-card:hover { border-color: var(--primary); }
        .tool-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--primary-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary);
            font-weight: 700;
            font-size: 14px;
        }
        .tool-name { font-size: 13px; font-weight: 500; color: var(--dark); }

        /* ─── Quiz ─── */
        .quiz-container {
            background: var(--white);
            border-radius: 14px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }
        .quiz-header {
            padding: 24px 28px;
            background: linear-gradient(135deg, #fef3c7 0%, #fff7ed 100%);
            border-bottom: 1px solid #fde68a;
        }
        .quiz-header h2 { font-size: 20px; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
        .quiz-header p { font-size: 14px; color: var(--gray-500); }
        .quiz-header-meta {
            display: flex; gap: 16px; margin-top: 10px; flex-wrap: wrap;
        }
        .quiz-header-meta span {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 13px; font-weight: 500; color: var(--gray-700);
            background: rgba(255,255,255,0.7); padding: 4px 12px; border-radius: 20px;
        }
        .quiz-body { padding: 28px; }

        /* Quiz - Previous Result */
        .quiz-result-card { text-align: center; padding: 20px 0; }
        .quiz-score-circle {
            width: 140px; height: 140px;
            border-radius: 50%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            margin: 0 auto 20px;
            position: relative;
        }
        .quiz-score-circle .score-value { font-size: 36px; font-weight: 900; }
        .quiz-score-circle .score-label { font-size: 12px; font-weight: 500; opacity: 0.7; }
        .quiz-score-circle.passed { background: #dcfce7; color: #16a34a; }
        .quiz-score-circle.failed { background: #fee2e2; color: #dc2626; }
        .quiz-score-circle.perfect { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        .quiz-badge {
            display: inline-block;
            padding: 6px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .quiz-badge.passed { background: #dcfce7; color: #16a34a; }
        .quiz-badge.failed { background: #fee2e2; color: #dc2626; }
        .quiz-badge.perfect { background: #fef3c7; color: #d97706; }
        .quiz-stats {
            display: flex; justify-content: center; gap: 24px;
            margin-bottom: 24px; flex-wrap: wrap;
        }
        .quiz-stat {
            text-align: center; padding: 12px 20px;
            background: var(--gray-50); border-radius: 12px;
            min-width: 100px;
        }
        .quiz-stat-value { font-size: 18px; font-weight: 700; color: var(--dark); }
        .quiz-stat-label { font-size: 11px; color: var(--gray-500); margin-top: 2px; }
        .quiz-attempts-info {
            font-size: 13px; color: var(--gray-500); margin-bottom: 20px;
        }

        /* Quiz - Questions */
        .quiz-progress {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 24px;
        }
        .quiz-progress-bar {
            flex: 1; height: 8px;
            background: var(--gray-200);
            border-radius: 999px;
            overflow: hidden;
        }
        .quiz-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), #38bdf8);
            border-radius: 999px;
            transition: width 0.3s ease;
        }
        .quiz-progress-text { font-size: 13px; font-weight: 600; color: var(--gray-500); white-space: nowrap; }
        .quiz-timer {
            display: none; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: #fef3c7;
            color: #d97706;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            position: sticky;
            top: 0;
            z-index: 10;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .quiz-timer.active { display: flex; }
        .quiz-timer.danger { background: #fee2e2; color: #dc2626; animation: pulse 1s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.6; } }

        .quiz-question {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 16px;
            transition: border-color 0.2s;
        }
        .quiz-question.answered { border-color: var(--primary); }
        .quiz-question-number {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--white);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .quiz-question-text {
            font-size: 15px; font-weight: 600; color: var(--dark);
            margin-bottom: 14px; line-height: 1.6;
        }
        .quiz-question-image {
            max-width: 100%; border-radius: 10px;
            margin-bottom: 14px;
        }
        .quiz-options { display: flex; flex-direction: column; gap: 8px; }
        .quiz-option {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 18px;
            background: var(--white);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .quiz-option:hover { border-color: var(--primary); background: var(--primary-light); }
        .quiz-option.selected { border-color: var(--primary); background: var(--primary-light); }
        .quiz-option-radio {
            width: 22px; height: 22px;
            border-radius: 50%;
            border: 2px solid var(--gray-300);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            transition: all 0.15s;
        }
        .quiz-option.selected .quiz-option-radio {
            border-color: var(--primary);
            background: var(--primary);
        }
        .quiz-option.selected .quiz-option-radio::after {
            content: '';
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--white);
        }
        .quiz-option-label {
            width: 28px; height: 28px;
            border-radius: 8px;
            background: var(--gray-100);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: var(--gray-500);
            flex-shrink: 0;
        }
        .quiz-option.selected .quiz-option-label { background: var(--primary); color: var(--white); }
        .quiz-option-text { font-size: 14px; color: var(--gray-700); flex: 1; }
        .quiz-actions {
            display: flex; justify-content: flex-end; gap: 12px;
            margin-top: 24px; padding-top: 20px;
            border-top: 1px solid var(--gray-200);
        }
        .btn-quiz {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 28px;
            border: none;
            border-radius: 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-quiz.primary { background: var(--primary); color: var(--white); }
        .btn-quiz.primary:hover { background: var(--primary-dark); }
        .btn-quiz.success { background: linear-gradient(135deg, #16a34a, #22c55e); color: var(--white); }
        .btn-quiz.success:hover { transform: translateY(-1px); }
        .btn-quiz.outline { background: var(--white); color: var(--gray-700); border: 1px solid var(--gray-300); }
        .btn-quiz.outline:hover { border-color: var(--primary); color: var(--primary); }
        .btn-quiz.warning { background: #f59e0b; color: var(--white); }
        .btn-quiz.warning:hover { background: #d97706; }
        .btn-quiz:disabled { opacity: 0.5; cursor: not-allowed; }

        /* ─── Certificate Section ─── */
        .cert-section {
            margin-top: 28px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 16px;
            padding: 28px;
            text-align: center;
        }
        .cert-section.completed {
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
            border-color: #86efac;
        }
        .cert-section.claimed {
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-color: #93c5fd;
        }
        .cert-icon {
            width: 64px; height: 64px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .cert-icon.progress { background: var(--gray-100); color: var(--gray-400); }
        .cert-icon.ready { background: #dcfce7; color: #16a34a; }
        .cert-icon.done { background: #dbeafe; color: #2563eb; }
        .cert-title {
            font-size: 18px; font-weight: 700; color: var(--dark);
            margin-bottom: 6px;
        }
        .cert-desc {
            font-size: 14px; color: var(--gray-500);
            margin-bottom: 20px;
        }
        .cert-progress-bar {
            width: 100%; max-width: 400px;
            height: 10px;
            background: var(--gray-200);
            border-radius: 999px;
            margin: 0 auto 8px;
            overflow: hidden;
        }
        .cert-progress-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.5s ease;
        }
        .cert-progress-fill.in-progress { background: linear-gradient(90deg, var(--primary), #38bdf8); }
        .cert-progress-fill.complete { background: linear-gradient(90deg, #22c55e, #4ade80); }
        .cert-progress-text {
            font-size: 13px; font-weight: 600; color: var(--gray-500);
            margin-bottom: 16px;
        }
        .btn-claim {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 32px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: var(--white);
            border: none;
            border-radius: 24px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.3);
        }
        .btn-claim:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(22, 163, 74, 0.4); }
        .btn-download {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 32px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: var(--white);
            border: none;
            border-radius: 24px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
        }
        .btn-download:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4); color: var(--white); }
        .cert-number {
            font-size: 13px; color: var(--gray-500);
            margin-top: 12px;
        }
        .cert-alert {
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 16px;
            display: inline-block;
        }
        .cert-alert.success { background: #dcfce7; color: #166534; }
        .cert-alert.error { background: #fee2e2; color: #991b1b; }

        /* ─── Course Info Banner ─── */
        .info-banner {
            display: flex; align-items: center; gap: 16px;
            padding: 18px 24px;
            background: linear-gradient(135deg, var(--primary-light) 0%, #f0fbfc 100%);
            border: 1px solid #b2ebf2;
            border-radius: 14px;
            margin-top: 28px;
        }
        .info-banner-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            color: var(--white);
            flex-shrink: 0;
        }
        .info-banner-text h4 { font-size: 15px; font-weight: 700; color: var(--dark); }
        .info-banner-text p { font-size: 13px; color: var(--gray-500); margin-top: 2px; }

        /* ─── Mobile ─── */
        .sidebar-toggle {
            display: none;
            align-items: center; justify-content: center;
            width: 36px; height: 36px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            cursor: pointer;
            color: var(--gray-500);
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.4);
            z-index: 85;
        }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: flex; }
            .nav-user-name { display: none; }
            .nav-user-level { display: none; }
            .nav-user-btn { padding: 4px 8px 4px 4px; }
            .nav-user-btn svg { width: 14px; height: 14px; }
        }
        @media (max-width: 600px) {
            .main-content { padding: 16px; }
            .title-row { flex-direction: column; }
            .topbar { padding: 0 12px; }
            .tabs-nav { gap: 4px; }
            .tab-btn { padding: 8px 16px; font-size: 13px; }
            .nav-user-btn { padding: 3px; border-radius: 50%; }
            .nav-user-btn svg { display: none; }
        }
    </style>
</head>
<body>

<!-- ─── Topbar ─── -->
<header class="topbar">
    <div class="topbar-left">
        <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni" class="topbar-logo">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
        </button>
        <a href="{{ auth()->check() && $hasPurchased ? url('/user/my-classes') : url('/courses/' . $course->slug) }}" class="topbar-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>
    <div class="topbar-right">
        @auth
            @include('partials.nav-user')
        @else
            <a href="/login" style="display:inline-flex;align-items:center;padding:8px 20px;background:#00BECF;color:#fff;border-radius:8px;font-weight:600;font-size:14px;text-decoration:none;">Masuk</a>
            <a href="/register" style="display:inline-flex;align-items:center;padding:8px 20px;background:#00BECF;color:#fff;border-radius:8px;font-weight:600;font-size:14px;text-decoration:none;">Daftar</a>
        @endauth
    </div>
</header>

<!-- ─── Sidebar Overlay (Mobile) ─── -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ─── Sidebar ─── -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-course-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
        {{ $course->title }}
    </div>
    @foreach($sections as $sectionKey => $section)
        <div class="sidebar-section">
            <div class="sidebar-section-header {{ $activeMaterial && $section->materials->contains('id', $activeMaterial->id) ? 'open' : '' }}"
                 onclick="toggleSection(this)">
                <div>
                    <div class="sidebar-section-title">{{ $section->name }}</div>
                    <div class="sidebar-section-meta">{{ $section->video_count }} video{{ $section->quiz_count ? ' · ' . $section->quiz_count . ' quiz' : '' }} ({{ $section->total_duration }} menit)</div>
                </div>
                <div class="sidebar-section-arrow-wrap">
                    <svg class="sidebar-section-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                </div>
            </div>
            <div class="sidebar-items {{ $activeMaterial && $section->materials->contains('id', $activeMaterial->id) ? 'show' : '' }}">
                @foreach($section->materials as $idx => $material)
                    @php
                        $isWatched = $material->video_id && in_array($material->video_id, $watchedVideoIds);
                        $isQuizPassed = false;
                        if ($material->type === 'quiz' && $material->quiz_id) {
                            $quizBest = $completionData['quiz_best_scores'][$material->quiz_id] ?? 0;
                            $isQuizPassed = $quizBest >= ($course->passing_score ?? 70);
                        }
                        $duration = $material->type === 'quiz'
                            ? ($material->quiz?->time_limit_minutes ?? 0)
                            : ($material->video?->duration ?? 0);

                        // Determine if this material is locked (not first material & not purchased & not free)
                        $isFirstMaterial = $course->materials->first() && $material->id === $course->materials->first()->id;
                        $isLocked = !$hasPurchased && !$isFree && !$isFirstMaterial;
                    @endphp
                    @if($isLocked)
                        <div class="sidebar-item locked">
                            <div class="sidebar-item-icon {{ $material->type === 'quiz' ? 'quiz' : 'video' }}">
                                @if($material->type === 'quiz')
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                                @else
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                @endif
                            </div>
                            <div class="sidebar-item-info">
                                <div class="sidebar-item-name">{{ $material->name }}</div>
                                <div class="sidebar-item-meta">{{ $duration }} menit</div>
                            </div>
                            <div class="sidebar-item-lock">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('courses.play', ['course' => $course, 'material' => $material->id]) }}"
                           class="sidebar-item {{ $activeMaterial && $activeMaterial->id === $material->id ? 'active' : '' }}">
                            <div class="sidebar-item-icon {{ $material->type === 'quiz' ? 'quiz' : 'video' }}">
                                @if($material->type === 'quiz')
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                                @else
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                @endif
                            </div>
                            <div class="sidebar-item-info">
                                <div class="sidebar-item-name">{{ $material->name }}</div>
                                <div class="sidebar-item-meta">{{ $duration }} menit</div>
                            </div>
                            @if($isWatched || $isQuizPassed)
                                <div class="sidebar-item-check">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach
</aside>

<!-- ─── Main Content ─── -->
<main class="main-content">

    @if($activeMaterial && $activeMaterial->type === 'quiz' && $quizData && $quizData['quiz'])
        {{-- ═══════════ QUIZ MODE ═══════════ --}}
        @php
            $quiz = $quizData['quiz'];
            $attempts = $quizData['attempts'];
            $bestScore = $quizData['best_score'];
            $passingScore = $quizData['passing_score'];
            // $quizResult is passed from controller (via query params after submit)
            $hasAttempts = $attempts->count() > 0;
            $lastAttempt = $attempts->first();
        @endphp

        <div class="quiz-container">
            <div class="quiz-header">
                <h2>{{ $quiz->title }}</h2>
                @if($quiz->description)
                    <p>{{ $quiz->description }}</p>
                @endif
                <div class="quiz-header-meta">
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                        {{ $quiz->questions->count() }} Soal
                    </span>
                    @if($quiz->time_limit_minutes)
                        <span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            {{ $quiz->time_limit_minutes }} Menit
                        </span>
                    @endif
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        KKM: {{ $passingScore }}%
                    </span>
                </div>
            </div>

            <div class="quiz-body">
                {{-- Live countdown timer (shown when quiz is active) --}}
                @if($quiz->time_limit_minutes)
                    <div class="quiz-timer" id="quizTimer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Sisa Waktu:</span>
                        <span id="timerText">{{ $quiz->time_limit_minutes }}:00</span>
                    </div>
                @endif

                {{-- Flash messages --}}
                @if(session('quiz_error'))
                    <div style="padding: 14px 20px; background: #fee2e2; color: #991b1b; border-radius: 10px; margin-bottom: 16px; font-size: 14px; font-weight: 500;">
                        {{ session('quiz_error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div style="padding: 14px 20px; background: #fee2e2; color: #991b1b; border-radius: 10px; margin-bottom: 16px; font-size: 14px; font-weight: 500;">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- State 1: Show quiz result (just submitted) --}}
                @if($quizResult)
                    <div class="quiz-result-card" id="quizResultView">
                        @php
                            $rScore = $quizResult['score'];
                            $rPassed = $quizResult['passed'];
                            $rPerfect = $rScore === 100;
                            $rClass = $rPerfect ? 'perfect' : ($rPassed ? 'passed' : 'failed');
                        @endphp

                        <div class="quiz-score-circle {{ $rClass }}">
                            <span class="score-value">{{ $rScore }}</span>
                            <span class="score-label">SKOR</span>
                        </div>

                        <div class="quiz-badge {{ $rClass }}">
                            @if($rPerfect) Sempurna! @elseif($rPassed) Lulus! @else Belum Lulus @endif
                        </div>

                        <div class="quiz-stats">
                            <div class="quiz-stat">
                                <div class="quiz-stat-value">{{ $quizResult['correct_count'] }}/{{ $quizResult['total_questions'] }}</div>
                                <div class="quiz-stat-label">Benar</div>
                            </div>
                            <div class="quiz-stat">
                                <div class="quiz-stat-value">{{ $rScore }}%</div>
                                <div class="quiz-stat-label">Skor</div>
                            </div>
                            <div class="quiz-stat">
                                <div class="quiz-stat-value">{{ $passingScore }}%</div>
                                <div class="quiz-stat-label">KKM</div>
                            </div>
                            @if($quizResult['best_score'] > $rScore)
                                <div class="quiz-stat">
                                    <div class="quiz-stat-value">{{ $quizResult['best_score'] }}%</div>
                                    <div class="quiz-stat-label">Skor Terbaik</div>
                                </div>
                            @endif
                        </div>

                        <div class="quiz-actions" style="justify-content: center; border: none;">
                            @if($rScore < 100)
                                <button class="btn-quiz warning" onclick="startQuiz()">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>
                                    Coba Lagi
                                </button>
                            @endif
                            <a href="{{ route('courses.play', ['course' => $course, 'material' => $course->materials->where('order', '>', $activeMaterial->order)->first()?->id ?? $activeMaterial->id]) }}"
                               class="btn-quiz primary">
                                Lanjut Materi
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>
                    </div>

                {{-- State 2: Show previous results (has attempts, not just submitted) --}}
                @elseif($hasAttempts)
                    <div class="quiz-result-card" id="quizPreviousView">
                        @php
                            $lScore = $lastAttempt->score;
                            $lPassed = $lScore >= $passingScore;
                            $lPerfect = $lScore === 100;
                            $lClass = $lPerfect ? 'perfect' : ($lPassed ? 'passed' : 'failed');
                        @endphp

                        <div class="quiz-score-circle {{ $bestScore >= $passingScore ? ($bestScore == 100 ? 'perfect' : 'passed') : 'failed' }}">
                            <span class="score-value">{{ $bestScore }}</span>
                            <span class="score-label">SKOR TERBAIK</span>
                        </div>

                        <div class="quiz-badge {{ $bestScore >= $passingScore ? ($bestScore == 100 ? 'perfect' : 'passed') : 'failed' }}">
                            @if($bestScore == 100) Sempurna!
                            @elseif($bestScore >= $passingScore) Lulus!
                            @else Belum Lulus
                            @endif
                        </div>

                        <div class="quiz-stats">
                            <div class="quiz-stat">
                                <div class="quiz-stat-value">{{ $lastAttempt->correct_count }}/{{ $lastAttempt->total_questions }}</div>
                                <div class="quiz-stat-label">Benar (Terakhir)</div>
                            </div>
                            <div class="quiz-stat">
                                <div class="quiz-stat-value">{{ $lastAttempt->score }}%</div>
                                <div class="quiz-stat-label">Skor Terakhir</div>
                            </div>
                            <div class="quiz-stat">
                                <div class="quiz-stat-value">{{ $passingScore }}%</div>
                                <div class="quiz-stat-label">KKM</div>
                            </div>
                            <div class="quiz-stat">
                                <div class="quiz-stat-value">{{ $bestScore }}%</div>
                                <div class="quiz-stat-label">Skor Terbaik</div>
                            </div>
                        </div>

                        <div class="quiz-attempts-info">Percobaan: {{ $attempts->count() }}x</div>

                        <div class="quiz-actions" style="justify-content: center; border: none;">
                            @if($bestScore < 100)
                                <button class="btn-quiz warning" onclick="startQuiz()">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>
                                    Coba Lagi
                                </button>
                            @endif
                            <a href="{{ route('courses.play', ['course' => $course, 'material' => $course->materials->where('order', '>', $activeMaterial->order)->first()?->id ?? $activeMaterial->id]) }}"
                               class="btn-quiz primary">
                                Lanjut Materi
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                            </a>
                        </div>
                    </div>
                @endif

                {{-- State 3: Quiz Questions Form (hidden by default if has attempts/result) --}}
                <div id="quizQuestionsView" style="{{ ($hasAttempts || $quizResult) ? 'display:none;' : '' }}">
                    <form action="{{ route('courses.submit-quiz', $course) }}" method="POST" id="quizForm">
                        @csrf
                        <input type="hidden" name="material_id" value="{{ $activeMaterial->id }}">
                        <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                        <input type="hidden" name="started_at" id="quizStartedAt">

                        {{-- Progress --}}
                        <div class="quiz-progress">
                            <div class="quiz-progress-bar">
                                <div class="quiz-progress-fill" id="quizProgressFill" style="width: 0%"></div>
                            </div>
                            <div class="quiz-progress-text">
                                <span id="answeredCount">0</span>/{{ $quiz->questions->count() }} Dijawab
                            </div>
                        </div>

                        {{-- Questions --}}
                        @foreach($quiz->questions as $qIdx => $question)
                            <div class="quiz-question" id="question-{{ $question->id }}">
                                <div class="quiz-question-number">{{ $qIdx + 1 }}</div>
                                <div class="quiz-question-text">{!! nl2br(e($question->question)) !!}</div>
                                @if($question->image)
                                    <img src="{{ $question->image }}" alt="Gambar soal" class="quiz-question-image">
                                @endif
                                <div class="quiz-options">
                                    @foreach($question->options as $option)
                                        <label class="quiz-option" data-question="{{ $question->id }}" data-option="{{ $option->id }}"
                                               onclick="selectOption(this, {{ $question->id }}, {{ $option->id }})">
                                            <div class="quiz-option-radio"></div>
                                            <div class="quiz-option-label">{{ $option->label }}</div>
                                            <div class="quiz-option-text">{{ $option->text }}</div>
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" style="display:none;">
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        {{-- Submit --}}
                        <div class="quiz-actions">
                            <button type="button" class="btn-quiz outline" onclick="cancelQuiz()">Batalkan</button>
                            <button type="submit" class="btn-quiz success" id="quizSubmitBtn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                Submit Jawaban
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @else
        {{-- ═══════════ VIDEO MODE ═══════════ --}}
        {{-- Video Player --}}
        <div class="video-container">
            @if($activeMaterial && $activeMaterial->video)
                @php
                    $video = $activeMaterial->video;
                    $ytId = null;
                    if ($video->link) {
                        if (str_contains($video->link, 'youtube.com/watch')) {
                            parse_str(parse_url($video->link, PHP_URL_QUERY) ?? '', $qs);
                            $ytId = $qs['v'] ?? null;
                        } elseif (str_contains($video->link, 'youtu.be/')) {
                            $ytId = basename(parse_url($video->link, PHP_URL_PATH));
                        } elseif (str_contains($video->link, 'youtube.com/embed/')) {
                            $ytId = basename(parse_url($video->link, PHP_URL_PATH));
                        }
                    }
                @endphp
                @if($ytId)
                    <iframe src="https://www.youtube.com/embed/{{ $ytId }}?autoplay=1&mute=1&rel=0&modestbranding=1&iv_load_policy=3" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                    <div class="yt-blocker yt-blocker-top"></div>
                    <div class="yt-blocker yt-blocker-right"></div>
                @else
                    <div class="video-placeholder">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                        <p>Video tidak tersedia</p>
                    </div>
                @endif
            @else
                <div class="video-placeholder">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                    <p>Pilih materi untuk mulai belajar</p>
                </div>
            @endif
        </div>

        {{-- Purchase CTA Banner (shown for non-purchased paid courses) --}}
        @if(!$hasPurchased && !$isFree)
            <div class="purchase-cta">
                <div class="purchase-cta-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                </div>
                <h3>Beli Kursus untuk Akses Penuh</h3>
                <p>Anda sedang melihat preview gratis. Beli kursus ini untuk mengakses semua {{ $course->materials->count() }} materi pembelajaran.</p>
                <a href="{{ route('checkout', $course) }}" class="purchase-cta-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
                    Beli Kursus — Rp {{ number_format($course->discount_price ?? $course->price, 0, ',', '.') }}
                </a>
            </div>
        @endif

        {{-- Title + Button --}}
        <div class="title-row">
            <div>
                <h1 class="material-title">{{ $activeMaterial?->name ?? $course->title }}</h1>
                @if($activeMaterial)
                    <p class="material-section-label">Materi bagian: {{ $activeMaterial->section ?: 'Umum' }}</p>
                @endif
            </div>

            @if($activeMaterial && ($hasPurchased || $isFree))
                <form action="{{ route('courses.complete', $course) }}" method="POST" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="material_id" value="{{ $activeMaterial->id }}">
                    <button type="submit" class="btn-primary-custom">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Selesai & Lanjut
                    </button>
                </form>
            @endif
        </div>

        {{-- Tabs --}}
        <div class="tabs-container">
            <div class="tabs-nav">
                <button class="tab-btn active" onclick="switchTab('desc', this)">Deskripsi</button>
                <button class="tab-btn" onclick="switchTab('resources', this)">Resources</button>
                <button class="tab-btn" onclick="switchTab('tools', this)">Tools</button>
            </div>

            {{-- Deskripsi Tab --}}
            <div class="tab-content active" id="tab-desc">
                @if($activeMaterial && $activeMaterial->video && $activeMaterial->video->desc)
                    <div class="about-content">
                        <p>{!! nl2br(e($activeMaterial->video->desc)) !!}</p>
                    </div>
                @else
                    <div class="empty-state">Belum ada deskripsi untuk materi ini.</div>
                @endif
            </div>

            {{-- Resources Tab --}}
            <div class="tab-content" id="tab-resources">
                @if($activeMaterial && $activeMaterial->video && $activeMaterial->video->teachingMaterials->count() > 0)
                    @foreach($activeMaterial->video->teachingMaterials as $tm)
                        <a href="{{ $tm->type === 'link' ? $tm->url : $tm->file }}"
                           target="_blank"
                           class="resource-item">
                            <div class="resource-icon">
                                @if($tm->type === 'link')
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
                                @else
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                @endif
                            </div>
                            <div>
                                <div class="resource-name">{{ $tm->name }}</div>
                                <div class="resource-type">{{ $tm->type === 'link' ? 'Link Eksternal' : 'File Download' }}</div>
                            </div>
                        </a>
                    @endforeach
                @else
                    <div class="empty-state">Belum ada resources untuk materi ini.</div>
                @endif
            </div>

            {{-- Tools Tab --}}
            <div class="tab-content" id="tab-tools">
                @if($activeMaterial && $activeMaterial->video && $activeMaterial->video->tools->count() > 0)
                    <div class="tools-grid">
                        @foreach($activeMaterial->video->tools as $tool)
                            <div class="tool-card">
                                <div class="tool-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                                </div>
                                <span class="tool-name">{{ $tool->name }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">Belum ada tools untuk materi ini.</div>
                @endif
            </div>
        </div>
    @endif

    {{-- Course Info Banner --}}
    <div class="info-banner">
        <div class="info-banner-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
        </div>
        <div class="info-banner-text" style="flex: 1;">
            <h4>{{ $course->title }}</h4>
            <p>{{ $course->materials->count() }} materi &bull; {{ $course->typeCourse?->name ?? 'Kursus' }} &bull; {{ ucfirst($course->level ?? 'semua level') }}</p>
        </div>
        @if($course->certificate && ($hasPurchased || $isFree))
            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: var(--primary); color: white; border-radius: 20px; font-size: 13px; font-weight: 600; white-space: nowrap;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                Bersertifikat
            </span>
        @endif
    </div>

    {{-- Certificate Claim Section (only for purchased or free courses) --}}
    @if($course->certificate && $completionData['total'] > 0 && ($hasPurchased || $isFree))
        <div class="cert-section {{ $completionData['certificate'] ? 'claimed' : ($completionData['all_done'] ? 'completed' : '') }}">

            {{-- Flash messages --}}
            @if(session('cert_success'))
                <div class="cert-alert success">{{ session('cert_success') }}</div><br>
            @endif
            @if(session('cert_error'))
                <div class="cert-alert error">{{ session('cert_error') }}</div><br>
            @endif

            @if($completionData['certificate'])
                {{-- Already claimed --}}
                <div class="cert-icon done">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 12l3 3 7-7"/></svg>
                </div>
                <div class="cert-title">Sertifikat Anda Sudah Tersedia!</div>
                <div class="cert-desc">Selamat! Anda telah menyelesaikan seluruh materi kursus ini.</div>

                <div class="cert-progress-bar">
                    <div class="cert-progress-fill complete" style="width: 100%"></div>
                </div>
                <div class="cert-progress-text">{{ $completionData['completed'] }}/{{ $completionData['total'] }} materi selesai (100%)</div>

                <a href="{{ route('courses.download-certificate', $course) }}" class="btn-download">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Download Sertifikat
                </a>
                <div class="cert-number">No. {{ $completionData['certificate']->certificate_number }}</div>

            @elseif($completionData['all_done'])
                {{-- All done, ready to claim --}}
                <div class="cert-icon ready">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                </div>
                <div class="cert-title">Selamat! Semua Materi Selesai!</div>
                <div class="cert-desc">Anda telah menyelesaikan seluruh materi. Klaim sertifikat Anda sekarang.</div>

                <div class="cert-progress-bar">
                    <div class="cert-progress-fill complete" style="width: 100%"></div>
                </div>
                <div class="cert-progress-text">{{ $completionData['completed'] }}/{{ $completionData['total'] }} materi selesai (100%)</div>

                <form action="{{ route('courses.claim-certificate', $course) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-claim">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                        Klaim Sertifikat
                    </button>
                </form>

            @else
                {{-- In progress --}}
                <div class="cert-icon progress">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                </div>
                <div class="cert-title">Sertifikat Kursus</div>
                <div class="cert-desc">Selesaikan semua materi untuk mendapatkan sertifikat.</div>

                <div class="cert-progress-bar">
                    <div class="cert-progress-fill in-progress" style="width: {{ $completionData['percentage'] }}%"></div>
                </div>
                <div class="cert-progress-text">{{ $completionData['completed'] }}/{{ $completionData['total'] }} materi selesai ({{ $completionData['percentage'] }}%)</div>
            @endif
        </div>
    @endif
</main>

<script>
    // Tab switching
    function switchTab(tabId, btn) {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + tabId).classList.add('active');
        btn.classList.add('active');
    }

    // Sidebar section toggle
    function toggleSection(header) {
        const items = header.nextElementSibling;
        const isOpen = header.classList.contains('open');

        header.classList.toggle('open');
        items.classList.toggle('show');
    }

    // Nav user dropdown toggle
    (function() {
        var btn = document.getElementById('navUserBtn');
        var dd = document.getElementById('navUserDropdown');
        if (btn && dd) {
            btn.addEventListener('click', function(e) { e.stopPropagation(); dd.classList.toggle('open'); });
            document.addEventListener('click', function(e) { if (!dd.contains(e.target) && !btn.contains(e.target)) dd.classList.remove('open'); });
        }
    })();

    // Mobile sidebar toggle
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        }

        toggle?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);

        window.addEventListener('resize', function() {
            if (window.innerWidth > 900) {
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
            }
        });
    });

    // ─── Quiz Functions ───
    var quizAnswered = {};
    var quizTotalQuestions = {{ ($activeMaterial && $activeMaterial->type === 'quiz' && $quizData && $quizData['quiz']) ? $quizData['quiz']->questions->count() : 0 }};
    var quizTimerInterval = null;

    function selectOption(el, questionId, optionId) {
        // Deselect all options in this question
        var question = document.getElementById('question-' + questionId);
        question.querySelectorAll('.quiz-option').forEach(function(opt) {
            opt.classList.remove('selected');
        });
        // Select clicked option
        el.classList.add('selected');
        el.querySelector('input[type="radio"]').checked = true;

        // Mark question as answered
        question.classList.add('answered');
        quizAnswered[questionId] = optionId;

        // Update progress
        updateQuizProgress();
    }

    function updateQuizProgress() {
        var count = Object.keys(quizAnswered).length;
        var pct = quizTotalQuestions > 0 ? Math.round((count / quizTotalQuestions) * 100) : 0;
        var fill = document.getElementById('quizProgressFill');
        var countEl = document.getElementById('answeredCount');
        var submitBtn = document.getElementById('quizSubmitBtn');

        if (fill) fill.style.width = pct + '%';
        if (countEl) countEl.textContent = count;
    }

    function startQuiz() {
        // Hide result/previous views
        var resultView = document.getElementById('quizResultView');
        var prevView = document.getElementById('quizPreviousView');
        var questionsView = document.getElementById('quizQuestionsView');

        if (resultView) resultView.style.display = 'none';
        if (prevView) prevView.style.display = 'none';
        if (questionsView) questionsView.style.display = 'block';

        // Reset answers
        quizAnswered = {};
        document.querySelectorAll('.quiz-option').forEach(function(opt) { opt.classList.remove('selected'); });
        document.querySelectorAll('.quiz-question').forEach(function(q) { q.classList.remove('answered'); });
        document.querySelectorAll('.quiz-option input[type="radio"]').forEach(function(r) { r.checked = false; });
        updateQuizProgress();

        // Set started_at
        var startedAtEl = document.getElementById('quizStartedAt');
        if (startedAtEl) startedAtEl.value = new Date().toISOString();

        // Start timer if applicable
        startQuizTimer();

        // Scroll to top of quiz
        document.querySelector('.quiz-container')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function cancelQuiz() {
        if (!confirm('Keluar dari quiz? Jawaban yang sudah diisi tidak akan tersimpan.')) return;

        var questionsView = document.getElementById('quizQuestionsView');
        var prevView = document.getElementById('quizPreviousView');
        var resultView = document.getElementById('quizResultView');

        if (questionsView) questionsView.style.display = 'none';

        // Show previous view if exists, otherwise just stay
        if (prevView) {
            prevView.style.display = 'block';
        } else if (resultView) {
            resultView.style.display = 'block';
        }

        stopQuizTimer();
    }

    function startQuizTimer() {
        var timerEl = document.getElementById('quizTimer');
        var timerText = document.getElementById('timerText');
        if (!timerEl || !timerText) return;

        var timeLimit = {{ ($activeMaterial && $activeMaterial->type === 'quiz' && $quizData && $quizData['quiz'] && $quizData['quiz']->time_limit_minutes) ? $quizData['quiz']->time_limit_minutes : 0 }};
        if (timeLimit <= 0) return;

        var totalSeconds = timeLimit * 60;

        // Clear any existing timer first
        stopQuizTimer();

        // Show timer and reset display
        timerEl.classList.add('active');
        timerEl.classList.remove('danger');
        timerText.textContent = timeLimit + ':00';

        quizTimerInterval = setInterval(function() {
            totalSeconds--;
            if (totalSeconds <= 0) {
                stopQuizTimer();
                timerText.textContent = '0:00';
                // Auto-submit
                document.getElementById('quizForm')?.submit();
                return;
            }

            var mins = Math.floor(totalSeconds / 60);
            var secs = totalSeconds % 60;
            timerText.textContent = mins + ':' + (secs < 10 ? '0' : '') + secs;

            // Danger mode when < 60 seconds
            if (totalSeconds <= 60) {
                timerEl.classList.add('danger');
            }
        }, 1000);
    }

    function stopQuizTimer() {
        if (quizTimerInterval) {
            clearInterval(quizTimerInterval);
            quizTimerInterval = null;
        }
        var timerEl = document.getElementById('quizTimer');
        if (timerEl) timerEl.classList.remove('active');
    }

    // Submit quiz — scroll to first unanswered if incomplete
    document.getElementById('quizForm')?.addEventListener('submit', function(e) {
        var count = Object.keys(quizAnswered).length;
        if (count < quizTotalQuestions) {
            e.preventDefault();
            // Find first unanswered question
            var allQuestions = document.querySelectorAll('.quiz-question');
            for (var i = 0; i < allQuestions.length; i++) {
                if (!allQuestions[i].classList.contains('answered')) {
                    allQuestions[i].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    allQuestions[i].style.transition = 'box-shadow 0.3s';
                    allQuestions[i].style.boxShadow = '0 0 0 3px #EF4444, 0 8px 24px rgba(239,68,68,0.15)';
                    setTimeout(function(el) { el.style.boxShadow = ''; }, 2000, allQuestions[i]);
                    break;
                }
            }
            return;
        }
        stopQuizTimer();
        // Loading state
        var btn = document.getElementById('quizSubmitBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation: spin 1s linear infinite;"><path d="M21 12a9 9 0 11-6.219-8.56"/></svg> Memproses...';
        }
    });

    // Auto-start quiz if no previous attempts and not just submitted
    @if($activeMaterial && $activeMaterial->type === 'quiz' && $quizData && $quizData['quiz'] && !$quizData['attempts']->count() && !$quizResult)
    document.addEventListener('DOMContentLoaded', function() {
        var startedAtEl = document.getElementById('quizStartedAt');
        if (startedAtEl) startedAtEl.value = new Date().toISOString();
        startQuizTimer();
    });
    @endif
</script>

<style>
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>
@include('partials.cookie-consent')
<script>
// Disable right-click
document.addEventListener('contextmenu', function(e) { e.preventDefault(); });
// Disable inspect shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'F12') { e.preventDefault(); return false; }
    if (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'i' || e.key === 'J' || e.key === 'j' || e.key === 'C' || e.key === 'c')) { e.preventDefault(); return false; }
    if (e.ctrlKey && (e.key === 'U' || e.key === 'u')) { e.preventDefault(); return false; }
});
</script>
</body>
</html>
