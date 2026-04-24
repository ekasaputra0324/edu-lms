@php
    // Level badge — use LevelService for centralized logic
    $navCoursesCompleted = \App\Models\Certificate::where('user_id', auth()->id())->count();
    $navLevelData = \App\Services\LevelService::calculateLevel($navCoursesCompleted);
    $navLevel = $navLevelData['level'];
    $navNextLevel = $navLevelData['next_level'];
    $navLevelIsMax = $navLevelData['is_max_level'];
    $navLevelProgress = $navLevelData['level_progress'];
@endphp
<div class="nav-user">
    <button class="nav-user-btn" id="navUserBtn">
        <div class="nav-user-avatar" style="border: 2.5px solid {{ $navLevel['color'] }};">
            @if(auth()->user()->photo_url)
                <img src="{{ auth()->user()->photo_url }}" alt="">
            @else
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            @endif
        </div>
        <span class="nav-user-name">{{ auth()->user()->name }}</span>
        <span class="nav-user-level" style="font-size:11px;font-weight:700;color:{{ $navLevel['color'] }};white-space:nowrap;">{{ $navLevel['name'] }}</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
    </button>
    <div class="nav-user-dropdown" id="navUserDropdown">
        <!-- Level Badge Mini -->
        <a href="/user/profile" style="display:flex;align-items:center;gap:12px;padding:14px 16px;border-bottom:1px solid #f3f4f6;text-decoration:none;color:inherit;transition:background 0.15s;">
            <div style="width:36px;height:36px;border-radius:50%;background:{{ $navLevel['gradient'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:700;color:{{ $navLevel['color'] }};line-height:1.2;">{{ $navLevel['name'] }}</div>
                <div style="font-size:11px;color:#9ca3af;margin-top:1px;">
                    @if($navLevelIsMax) Level Tertinggi! @else {{ $navCoursesCompleted }}/{{ $navNextLevel['min'] }} ke {{ $navNextLevel['name'] }} @endif
                </div>
                <div style="width:100%;height:4px;background:#f3f4f6;border-radius:99px;margin-top:5px;overflow:hidden;">
                    <div style="height:100%;width:{{ $navLevelProgress }}%;background:{{ $navLevel['gradient'] }};border-radius:99px;"></div>
                </div>
            </div>
        </a>
        <a href="/user/overview">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="color:#9ca3af;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
            Kursus Saya
        </a>
        <a href="/user/profile">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="color:#9ca3af;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
            Profil
        </a>
        <div class="nav-divider"></div>
        <form method="POST" action="/logout" id="navLogoutForm">@csrf</form>
        <a href="#" onclick="document.getElementById('navLogoutForm').submit();return false;" class="nav-logout">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
            Keluar
        </a>
    </div>
</div>
