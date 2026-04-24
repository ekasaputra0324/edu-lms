/* ==================== NAVBAR ==================== */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--gray-200);
    transition: box-shadow 0.3s;
}
.navbar.scrolled { box-shadow: 0 2px 20px rgba(0,0,0,0.08); }
.navbar .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 72px;
}
.navbar-logo { display: flex; align-items: center; gap: 4px; text-decoration: none; }
.navbar-logo img { height: 40px; }
.navbar-links { display: flex; align-items: center; gap: 32px; }
.navbar-links a {
    text-decoration: none;
    color: var(--gray-700);
    font-size: 14px;
    font-weight: 500;
    transition: color 0.2s;
}
.navbar-links a:hover { color: var(--primary-text); }
.navbar-links a.active { color: var(--primary); font-weight: 600; }
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}
.btn-primary {
    background: var(--primary);
    color: var(--white);
}
.btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,190,207,0.35); }
.hamburger { display: none; background: none; border: none; cursor: pointer; padding: 8px; }
.hamburger span { display: block; width: 24px; height: 2px; background: var(--dark); margin: 5px 0; transition: 0.3s; }

/* User dropdown (logged in) */
.nav-user { position: relative; }
.nav-user-btn {
    display: flex; align-items: center; gap: 8px; cursor: pointer;
    background: none; border: 1px solid var(--gray-200); border-radius: 50px;
    padding: 5px 14px 5px 5px; transition: all 0.2s; font-family: inherit;
}
.nav-user-btn:hover { border-color: var(--primary); }
.nav-user-avatar {
    width: 32px; height: 32px; border-radius: 50%; object-fit: cover;
    background: rgba(0,190,207,0.15); display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; color: var(--primary-text); overflow: hidden;
}
.nav-user-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
.nav-user-name { font-size: 13px; font-weight: 500; color: var(--gray-700); }
.nav-user-dropdown {
    position: absolute; top: calc(100% + 8px); right: 0;
    background: var(--white); border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    border: 1px solid var(--gray-200); min-width: 180px; display: none; overflow: hidden; z-index: 100;
}
.nav-user-dropdown.open { display: block; }
.nav-user-dropdown a {
    display: flex; align-items: center; gap: 10px; padding: 10px 16px; text-decoration: none; color: var(--gray-700);
    font-size: 13px; transition: background 0.15s;
}
.nav-user-dropdown a:hover { background: var(--gray-100); }
.nav-user-dropdown .nav-divider { height: 1px; background: var(--gray-200); margin: 4px 0; }
.nav-user-dropdown .nav-logout { color: #ef4444; }
.nav-user-dropdown .nav-logout svg { color: #ef4444; }
