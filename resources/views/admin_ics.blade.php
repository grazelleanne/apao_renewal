<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Inventory Custodian Slip - Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: { extend: { colors: { sidebarBg: '#181c21', sidebarDark: '#23272f', accent: '#3ec6ff', mainBg: '#1a2025' }, fontFamily: { inter: ['Inter', 'system-ui', 'sans-serif'] } } }
    }
  </script>
  <style>
    body { background: #1a2025; color: #e5eaf2; font-family: 'Inter', system-ui, sans-serif; }

    /* ===== SIDEBAR ===== */
    #sidebar { width:240px; min-width:64px; background:#181c21; border-right:1px solid #23272f; display:flex; flex-direction:column; padding:16px 12px; transition:width 0.28s cubic-bezier(.4,0,.2,1); overflow:hidden; position:sticky; top:0; height:100vh; }
    #sidebar.sidebar-collapsed { width:64px; }
    .sb-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; min-height:40px; position:relative; }
    #sidebar.sidebar-collapsed .sb-top { justify-content:center; }
    .sb-logo { display:flex; align-items:center; gap:10px; overflow:hidden; flex:1; }
    .sb-logo img { width:38px; height:38px; border-radius:50%; border:2px solid #3ec6ff; object-fit:cover; flex-shrink:0; background:#23272f; }
    .sb-logo-text { color:#e5eaf2; font-weight:700; font-size:1rem; white-space:nowrap; transition:opacity 0.2s,width 0.2s; overflow:hidden; }
    #sidebar.sidebar-collapsed .sb-logo-text { opacity:0; width:0; }
    .sb-toggle { background:transparent; border:none; color:#94a3b8; cursor:pointer; padding:6px; border-radius:6px; display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:background 0.15s,color 0.15s; }
    .sb-toggle:hover { background:#23272f; color:#e5eaf2; }
    #sidebar.sidebar-collapsed .sb-toggle { position:absolute; top:0; left:50%; transform:translateX(-50%); }
    #sidebar.sidebar-collapsed .sb-logo { flex:0; }
    nav.sb-nav { flex:1; display:flex; flex-direction:column; gap:2px; }
    .nav-item { display:flex; align-items:center; gap:10px; padding:9px 10px; border-radius:8px; color:#94a3b8; text-decoration:none; font-size:0.85rem; font-weight:500; white-space:nowrap; transition:background 0.15s,color 0.15s; overflow:hidden; }
    .nav-item:hover { background:#23272f; color:#e5eaf2; }
    .nav-item.active { background:#23272f; color:#e5eaf2; }
    .nav-item svg { width:20px; height:20px; flex-shrink:0; }
    .nav-label { transition:opacity 0.15s,width 0.15s; overflow:hidden; white-space:nowrap; }
    #sidebar.sidebar-collapsed .nav-label { opacity:0; width:0; }
    #sidebar.sidebar-collapsed .nav-item { justify-content:center; padding:9px 0; gap:0; }
    .sb-bottom { padding-top:12px; border-top:1px solid #23272f; display:flex; justify-content:center; }
    .theme-btn { background:#23272f; border:none; color:#94a3b8; cursor:pointer; padding:8px; border-radius:50%; display:flex; align-items:center; justify-content:center; transition:background 0.15s,color 0.15s; }
    .theme-btn:hover { background:#2d3340; color:#e5eaf2; }

    /* ===== LIGHT MODE ===== */
    body.light-mode { background:#f1f5fa; color:#222; }
    body.light-mode .main-bg { background:#f1f5fa !important; }
    body.light-mode #sidebar { background:#f7fafc; border-color:#e2e8f0; }
    body.light-mode .nav-item { color:#64748b; }
    body.light-mode .nav-item:hover, body.light-mode .nav-item.active { background:#e8edf5; color:#1e293b; }
    body.light-mode .sb-logo-text { color:#1e293b; }
    body.light-mode .sb-bottom { border-color:#e2e8f0; }
    body.light-mode .theme-btn { background:#e8edf5; color:#64748b; }
    body.light-mode .force-light-text { color:#222 !important; }
    .force-light-text { color:#e5eaf2; }

    /* ===== BUTTONS ===== */
    .btn-primary { background:#3ec6ff; color:#181c21; border-radius:6px; font-weight:700; font-size:0.85rem; padding:0.42rem 1rem; transition:background 0.2s; border:none; cursor:pointer; width:100%; }
    .btn-primary:hover { background:#71dbff; }
    .btn-secondary { background:#1e2430; color:#94a3b8; border-radius:6px; font-weight:600; font-size:0.82rem; padding:0.42rem 1rem; border:1px solid #2e3748; cursor:pointer; width:100%; margin-top:0.4rem; transition:background 0.18s; }
    .btn-secondary:hover { background:#252d3d; }
    .input { background:#23272f; color:#e5eaf2; border:1.5px solid #363b48; border-radius:5px; font-size:1rem; padding:0.5rem 1rem; outline:none; width:100%; transition:border 0.2s; }
    .input:focus { border-color:#3ec6ff; }

    /* ===== ICS PAPER ===== */
    .ics-paper { width:min(860px,100%); min-height:860px; background:#fff; border-radius:10px; border:1px solid #d6dde8; box-shadow:0 12px 36px rgba(0,0,0,0.25); overflow:hidden; }
    .ics-paper-grid { min-height:860px; padding:18px 16px 14px 16px; background-color:#fff; background-image:linear-gradient(to right,rgba(21,33,52,0.07) 1px,transparent 1px),linear-gradient(to bottom,rgba(21,33,52,0.07) 1px,transparent 1px); background-size:48px 24px; }
    .ics-header-row { display:flex; align-items:flex-start; gap:6px; }
    .ics-doc-header { flex:1; text-align:center; color:#141b2c; }
    .ics-doc-header .small { font-size:0.88rem; line-height:1.25; font-weight:700; }
    .ics-doc-header .tiny { font-size:0.8rem; line-height:1.25; }
    .ics-doc-header .main-title { font-size:1.85rem; line-height:1.12; margin-top:0.4rem; font-weight:800; letter-spacing:0.02em; }
    .ics-logo { width:70px; height:70px; object-fit:cover; border-radius:9999px; border:2px solid #1e8b46; background:#f8fafc; margin:0 auto 6px auto; display:block; }
    .ics-photo-2x2 { width:152px; min-width:152px; height:152px; border:2px solid #202a39; background:#f0f4f8; border-radius:4px; overflow:hidden; flex-shrink:0; display:flex; align-items:center; justify-content:center; align-self:flex-start; }
    .ics-photo-2x2 img { width:100%; height:100%; object-fit:cover; }
    .ics-meta { width:100%; border-collapse:collapse; margin-top:0.7rem; margin-bottom:0.65rem; }
    .ics-meta td { border:1px solid #1f2938; font-size:0.79rem; padding:0.3rem 0.4rem; color:#111827; }
    .ics-meta .label { font-weight:700; text-align:right; width:20%; background:#f6f9fc; }
    .ics-meta .value { font-weight:700; width:30%; }
    .ics-main-table { width:100%; border-collapse:collapse; table-layout:fixed; margin-top:0.35rem; }
    .ics-main-table th, .ics-main-table td { border:1px solid #1f2938; font-size:0.76rem; color:#101826; padding:0.2rem 0.28rem; vertical-align:top; }
    .ics-main-table th { background:#f1f6fb; font-weight:800; text-align:center; }
    .ics-signatures { width:100%; margin-top:0.6rem; border-collapse:collapse; table-layout:fixed; }
    .ics-signatures td { border:1px solid #1f2938; min-height:128px; height:128px; vertical-align:top; padding:0.24rem 0.32rem; color:#101826; font-size:0.74rem; }
    .ics-sign-wrap { height:100%; display:flex; flex-direction:column; justify-content:space-between; }
    .ics-sign-name { text-align:center; font-weight:800; font-size:0.82rem; margin-top:0.8rem; text-transform:uppercase; }
    .ics-sign-sub { text-align:center; font-size:0.72rem; color:#1f2937; font-weight:600; }
    .ics-sign-date { text-align:center; font-size:0.75rem; font-weight:700; margin-bottom:0.2rem; }
    .ics-sig-preview { max-height:52px; max-width:90%; object-fit:contain; display:none; margin:0 auto 2px auto; }

    /* ===== CONTROL PANEL ===== */
    .side-box { background:#1e2430; border:1px solid #2e3748; border-radius:10px; padding:1.2rem 1rem; margin-bottom:1rem; }
    .side-title { color:#94a3b8; font-size:0.72rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.85rem; }
    .side-mini-input { width:100%; background:#141820; color:#e5eaf2; border:1px solid #2e3748; border-radius:5px; padding:0.38rem 0.55rem; font-size:0.82rem; outline:none; margin-top:0.22rem; transition:border 0.18s; box-sizing:border-box; }
    .side-mini-input:focus { border-color:#3ec6ff; }
    .side-label { display:block; font-size:0.75rem; color:#64748b; font-weight:600; margin-top:0.55rem; }
    .sig-preview-box { border:1.5px dashed #2e3748; border-radius:6px; background:#0d1117; min-height:56px; margin-top:0.5rem; margin-bottom:0.3rem; display:flex; align-items:center; justify-content:center; overflow:hidden; padding:4px; }
    .sig-preview-box img { max-height:48px; max-width:100%; object-fit:contain; display:none; }
    .sig-placeholder { color:#4b5a72; font-size:0.78rem; }
    .side-photo-preview { border-radius:8px; border:2px dashed #2e3748; background:#141820; aspect-ratio:1/1; width:120px; margin:0 auto 0.75rem auto; display:flex; align-items:center; justify-content:center; overflow:hidden; }
    .side-photo-preview img { width:100%; height:100%; object-fit:cover; }

    /* ===== NOTIFICATION BELL ===== */
    .notification-bell { position:relative; cursor:pointer; outline:none; }
    .notification-badge { position:absolute; top:-4px; right:-4px; background:#ef4444; color:white; font-weight:bold; border-radius:50%; font-size:0.62rem; min-width:17px; height:17px; display:none; align-items:center; justify-content:center; border:2px solid #1a2025; }
    .notification-bell.has-unread .notification-badge { display:flex; }
    #adminNotifDropdown { display:none; position:absolute; top:calc(100% + 10px); right:0; width:320px; background:#23272f; border:1px solid #363b48; border-radius:12px; box-shadow:0 12px 32px rgba(0,0,0,0.4); z-index:200; overflow:hidden; }
    #adminNotifDropdown.open { display:block; animation:fadeDown 0.18s ease; }
    @keyframes fadeDown { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
    .notif-header { padding:12px 16px; border-bottom:1px solid #363b48; display:flex; justify-content:space-between; align-items:center; font-size:0.8rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.06em; }
    .notif-mark-read { font-size:0.72rem; color:#3ec6ff; cursor:pointer; font-weight:600; text-transform:none; letter-spacing:0; }
    .notif-mark-read:hover { text-decoration:underline; }
    .notif-list { max-height:340px; overflow-y:auto; }
    .notif-item { padding:12px 16px; border-bottom:1px solid #2e333d; display:flex; gap:10px; align-items:flex-start; font-size:0.8rem; color:#cbd5e0; }
    .notif-item:last-child { border-bottom:none; }
    .notif-item.unread { background:#1c2631; }
    .notif-icon { flex-shrink:0; margin-top:2px; }
    .notif-content { flex:1; min-width:0; }
    .notif-title { font-weight:700; font-size:0.78rem; color:#e5eaf2; margin-bottom:2px; }
    .notif-message { color:#94a3b8; font-size:0.75rem; line-height:1.4; }
    .notif-time { color:#4b5563; font-size:0.7rem; margin-top:4px; }
    .notif-dot { width:7px; height:7px; border-radius:50%; background:#3ec6ff; flex-shrink:0; margin-top:5px; }
    .notif-empty { padding:24px 16px; text-align:center; color:#4b5563; font-size:0.8rem; }
    .notif-footer { padding:10px 16px; border-top:1px solid #363b48; text-align:center; font-size:0.72rem; color:#4b5563; }

    @media print {
      #sidebar, .no-print { display:none !important; }
      body { background:white !important; }
      .ics-paper { box-shadow:none !important; }
      #ics-control-panel { display:none !important; }
    }
  </style>
</head>
<body class="min-h-screen font-inter">
<div class="flex min-h-screen">

  <!-- SIDEBAR -->
  <aside id="sidebar">
    <div class="sb-top">
      <div class="sb-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.src=''">
        <span class="sb-logo-text">Admin</span>
      </div>
      <button class="sb-toggle" id="sidebarToggleBtn" title="Toggle sidebar">
        <svg id="sb-icon-menu" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        <svg id="sb-icon-close" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <nav class="sb-nav">
      <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        <span class="nav-label">Dashboard</span>
      </a>
      <a href="{{ route('admin.personnel') }}" class="nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        <span class="nav-label">List of Personnel</span>
      </a>
      <a href="{{ route('admin.ics') }}" class="nav-item active">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
        <span class="nav-label">ICS</span>
      </a>
      <a href="{{ route('admin.reports') }}" class="nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
        <span class="nav  -label">Report</span>
      </a>
      <a href="{{ route('admin.archive') }}" class="nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 8v13H3V8"/><path d="M23 3H1v5h22V3z"/><path d="M10 12h4"/></svg>
        <span class="nav-label">Archive Data</span>
      </a>
      <a href="{{ route('admin.users') }}" class="nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span class="nav-label">Manage Users</span>
      </a>
      <a href="{{ route('admin.audit') }}" class="nav-item">
  <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/><circle cx="17" cy="17" r="4"/><path d="M19.5 19.5L21 21"/></svg>
  <span class="nav-label">Audit Log</span>
</a>
    </nav>
    <div class="sb-bottom">
      <button class="theme-btn" id="themeToggle" title="Toggle theme">
        <svg id="icon-sun" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        <svg id="icon-moon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none"><path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z"/></svg>
      </button>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="flex-1 bg-[#1a2025] p-7 flex flex-col">

    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4 no-print">
      <div class="flex gap-3 items-center">
        <h1 class="text-lg font-bold force-light-text">Inventory Custodian Slip</h1>
      </div>
      <div class="flex items-center gap-4">
        <button class="bg-[#0a1f2d] text-[#3ec6ff] border border-[#1a3a4f] rounded px-4 py-1.5 text-xs font-semibold hover:bg-[#112840] transition-colors flex items-center gap-1.5" onclick="window.print()">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
          Print ICS
        </button>
        <!-- NOTIFICATION BELL -->
        <div class="relative" id="adminNotifWrapper">
          <button id="notificationBell" class="notification-bell text-cyan-400 focus:outline-none" type="button">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11c0-3.074-1.64-5.64-5-5.996V5a2 2 0 10-4 0v.004C6.64 5.36 5 7.926 5 11v3.159c0 .538-.214 1.055-.595 1.436L3 17h5m7 0v1a3 3 0 01-6 0v-1m7 0H8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="notification-badge" id="notificationBadge"></span>
          </button>
          <div id="adminNotifDropdown">
            <div class="notif-header"><span>Notifications</span><span class="notif-mark-read" id="adminMarkAllRead">Mark all read</span></div>
            <div class="notif-list" id="adminNotifList"><div class="notif-empty">Loading...</div></div>
            <div class="notif-footer" id="adminNotifFooter">Auto-refreshes every 30 seconds</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-red-400 hover:underline text-base font-semibold">Logout</button>
        </form>
      </div>
    </div>

    <!-- ICS Layout -->
    <div class="flex flex-row gap-6 items-start flex-1">

      <!-- ICS Paper -->
      <div class="flex-1 flex justify-center">
        <div class="ics-paper">
          <div class="ics-paper-grid">

            <!-- Header Row: logo+text left, photo right -->
            <div class="ics-header-row">
              <div class="ics-doc-header">
                <img class="ics-logo" src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.style.display='none'" />
                <div class="small">PROPERTY ACCOUNTABILITY OFFICE, GENERAL SUPPORT (GS)</div>
                <div class="small">ARMY PROPERTY ACCOUNTABILITY OFFICE</div>
                <div class="tiny">PHILIPPINE ARMY</div>
                <div class="tiny">Fort Andres Bonifacio, Taguig City</div>
                <div class="main-title">INVENTORY CUSTODIAN SLIP</div>
              </div>
              <div class="ics-photo-2x2">
                <img id="previewPaperPhoto" src="{{ asset('images/logo.png') }}" alt="Personnel Photo" onerror="this.style.opacity='0.3'" />
              </div>
            </div>

            <!-- Meta -->
            <table class="ics-meta">
              <tr><td class="label">ICS No:</td><td class="value" id="previewIcsNo">ICS-0001</td><td class="label">Rank:</td><td class="value" id="previewRank">CPT</td></tr>
              <tr><td class="label">ICS Validity:</td><td class="value" id="previewIcsValidity">01/Jun/2027</td><td class="label">Name:</td><td class="value" id="previewPersonnelName">Juan D. Cruz</td></tr>
              <tr><td class="label">Unit:</td><td class="value" id="previewUnit">8IB, 4ID, PA</td><td class="label">Serial No:</td><td class="value" id="previewSerial">AFP023947</td></tr>
            </table>

            <!-- Main Table -->
            <table class="ics-main-table">
              <colgroup><col style="width:8%"><col style="width:7%"><col style="width:13%"><col style="width:13%"><col style="width:26%"><col style="width:17%"><col style="width:16%"></colgroup>
              <thead><tr><th>Quantity</th><th>Unit</th><th>Unit Cost</th><th>Total Cost</th><th>Description</th><th>Inventory Item No.</th><th>Estimated Useful Life</th></tr></thead>
              <tbody>
                <tr><td class="text-center">1</td><td class="text-center">eu</td><td class="text-center">P 16,450.00</td><td class="text-center">P 16,450.00</td><td><span id="previewFirearm">9mm Glock17</span><br>FASN: <strong id="previewSerialDesc">AFP023947</strong><br>Custodian: <strong id="previewRankName">CPT Juan D. Cruz</strong></td><td class="text-center" id="previewInventoryItem">AFP023947</td><td class="text-center">5 yrs</td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td>Back Straps</td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td>Magazine (17 rds Cap)</td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td>Cleaning Kit</td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td>Speed Loader</td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td>User's Manual</td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td>Gun Case</td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td>Magazine Pouch (3 mag capacity)</td><td></td><td></td></tr>
                <tr><td class="text-center" id="previewAmmo">68</td><td class="text-center">rds</td><td class="text-center">P 15.07</td><td class="text-center" id="previewAmmoTotal">P 1,024.76</td><td>Ctg, 9mm, Ball</td><td></td><td></td></tr>
              </tbody>
            </table>

            <!-- Signatures on paper -->
            <table class="ics-signatures">
              <tr>
                <td>
                  <div class="ics-sign-wrap">
                    <div style="font-size:0.74rem;font-weight:700;color:#101826;">Received by:</div>
                    <div style="display:flex;flex-direction:column;align-items:center;flex:1;justify-content:center;padding:4px 0;">
                      <img id="paperCustodianSig" class="ics-sig-preview" src="" alt="Custodian Sig" />
                      <div class="ics-sign-name" id="previewReceivedBy">JOHN DOE</div>
                      <div class="ics-sign-sub">Signature Over Printed Name</div>
                      <div class="ics-sign-sub" id="previewReceivedOffice">8IB, 4ID, PA</div>
                    </div>
                    <div class="ics-sign-date" id="previewSignDateLeft">—</div>
                  </div>
                </td>
                <td>
                  <div class="ics-sign-wrap">
                    <div style="font-size:0.74rem;font-weight:700;color:#101826;">Received from:</div>
                    <div style="display:flex;flex-direction:column;align-items:center;flex:1;justify-content:center;padding:4px 0;">
                      <img id="paperIssuingSig" class="ics-sig-preview" src="" alt="Issuing Sig" />
                      <div class="ics-sign-name" id="previewIssuedBy">JUAN D. LA CRUZ</div>
                      <div class="ics-sign-sub">Signature Over Printed Name</div>
                      <div class="ics-sign-sub" id="previewIssuedOffice">Chief, PAO GS, APAO, PA</div>
                    </div>
                    <div class="ics-sign-date" id="previewSignDateRight">—</div>
                  </div>
                </td>
              </tr>
            </table>

          </div>
        </div>
      </div>

      <!-- Control Panel -->
      <aside id="ics-control-panel" class="w-72 min-w-[260px] flex flex-col no-print" style="max-height:calc(100vh - 140px);overflow-y:auto;scrollbar-width:thin;">

        <!-- Auto-fill from Personnel -->
        <div class="side-box">
          <div class="side-title">Auto-fill from Personnel</div>
          <p style="color:#4b5a72;font-size:0.75rem;margin-bottom:0.6rem;">Select a personnel record to pre-fill the fields below.</p>
          <input id="icsPersonnelSearch" type="text" placeholder="Search by name or serial…" class="side-mini-input" style="margin-bottom:0.5rem;" />
          <select id="icsPersonnelSelect" class="side-mini-input">
            <option value="">— Select Personnel —</option>
          </select>
          <button class="btn-primary" style="margin-top:0.6rem;" id="icsAutoFillBtn" type="button">Auto-fill Fields</button>
        </div>

        <!-- Paper Details -->
        <div class="side-box">
          <div class="side-title">Paper Details</div>
          <label class="side-label">ICS No. <input id="icsNoField" class="side-mini-input" type="text" placeholder="ICS-0001" /></label>
          <label class="side-label">ICS Validity <input id="icsValidityField" class="side-mini-input" type="date" /></label>
          <label class="side-label">Rank <input id="rankField" class="side-mini-input" type="text" placeholder="CPT" /></label>
          <label class="side-label">Personnel Name <input id="personnelNameField" class="side-mini-input" type="text" placeholder="Juan D. Cruz" /></label>
          <label class="side-label">Unit <input id="unitField" class="side-mini-input" type="text" placeholder="8IB, 4ID, PA" /></label>
          <label class="side-label">Firearm / Pistol <input id="firearmField" class="side-mini-input" type="text" placeholder="9mm Glock17" /></label>
          <label class="side-label">AFP Serial # <input id="serialField" class="side-mini-input" type="text" placeholder="AFP023947" /></label>
          <label class="side-label">Ammo Qty (rds) <input id="ammoField" class="side-mini-input" type="number" min="0" placeholder="68" /></label>
          <label class="side-label">Received By <input id="receivedByField" class="side-mini-input" type="text" placeholder="John Doe" /></label>
          <label class="side-label">Issued By <input id="issuedByField" class="side-mini-input" type="text" placeholder="Juan D. la Cruz" /></label>
          <button class="btn-secondary mt-3" id="resetPaperDetailsBtn" type="button">Reset to Defaults</button>
        </div>

        <!-- Signatures -->
        <div class="side-box">
          <div class="side-title">Signatures</div>

          <label class="side-label">Custodian Signature</label>
          <div class="sig-preview-box" id="custodianSigBox">
            <img id="custodianSigPreviewImg" src="" alt="" />
            <span class="sig-placeholder" id="custodianSigPlaceholder">No signature uploaded</span>
          </div>
          <input id="custodianSigInput" type="file" accept="image/*" class="hidden" />
          <div class="flex gap-2 mt-2">
            <button class="btn-primary" style="flex:1;" id="uploadCustodianSigBtn" type="button">Upload</button>
            <button class="btn-secondary" style="flex:1;margin-top:0;" id="clearCustodianSigBtn" type="button">Clear</button>
          </div>

          <label class="side-label mt-4">Issuing Officer Signature</label>
          <div class="sig-preview-box" id="issuingSigBox">
            <img id="issuingSigPreviewImg" src="" alt="" />
            <span class="sig-placeholder" id="issuingSigPlaceholder">No signature uploaded</span>
          </div>
          <input id="issuingSigInput" type="file" accept="image/*" class="hidden" />
          <div class="flex gap-2 mt-2">
            <button class="btn-primary" style="flex:1;" id="uploadIssuingSigBtn" type="button">Upload</button>
            <button class="btn-secondary" style="flex:1;margin-top:0;" id="clearIssuingSigBtn" type="button">Clear</button>
          </div>
        </div>

        <!-- Personnel Photo -->
        <div class="side-box">
          <div class="side-title">Personnel Photo (2×2)</div>
          <div class="side-photo-preview">
            <img id="sidePhotoPreview" src="{{ asset('images/logo.png') }}" alt="Photo" onerror="this.style.opacity='0.3'" />
          </div>
          <input id="photoUploadInput" type="file" accept="image/*" class="hidden" />
          <button class="btn-primary" id="uploadPhotoBtn" type="button">Upload Photo</button>
          <button class="btn-secondary" id="resetPhotoBtn" type="button">Reset Photo</button>
        </div>

      </aside>
    </div>
  </main>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

document.addEventListener("DOMContentLoaded", function () {

  // ===== SIDEBAR =====
  const sidebar    = document.getElementById('sidebar');
  const toggleBtn  = document.getElementById('sidebarToggleBtn');
  const sbIconMenu = document.getElementById('sb-icon-menu');
  const sbIconClose= document.getElementById('sb-icon-close');
  if (localStorage.getItem('sb') === '1') {
    sidebar.classList.add('sidebar-collapsed');
    sbIconMenu.style.display  = '';
    sbIconClose.style.display = 'none';
  } else {
    sbIconMenu.style.display  = 'none';
    sbIconClose.style.display = '';
  }
  toggleBtn.addEventListener('click', function () {
    const collapsed = sidebar.classList.toggle('sidebar-collapsed');
    localStorage.setItem('sb', collapsed ? '1' : '0');
    sbIconMenu.style.display  = collapsed ? '' : 'none';
    sbIconClose.style.display = collapsed ? 'none' : '';
  });

  // ===== THEME =====
  const iconSun  = document.getElementById('icon-sun');
  const iconMoon = document.getElementById('icon-moon');
  function applyTheme(t) {
    document.body.classList.toggle('light-mode', t === 'light');
    iconSun.style.display  = t === 'light' ? 'none' : '';
    iconMoon.style.display = t === 'light' ? '' : 'none';
  }
  applyTheme(localStorage.getItem('theme') || 'dark');
  document.getElementById('themeToggle').addEventListener('click', function () {
    const next = localStorage.getItem('theme') === 'light' ? 'dark' : 'light';
    localStorage.setItem('theme', next);
    applyTheme(next);
  });

  // ===== NOTIFICATION BELL =====
  const bell        = document.getElementById('notificationBell');
  const badge       = document.getElementById('notificationBadge');
  const dropdown    = document.getElementById('adminNotifDropdown');
  const notifList   = document.getElementById('adminNotifList');
  const notifFooter = document.getElementById('adminNotifFooter');
  const markAllRead = document.getElementById('adminMarkAllRead');
  const ADMIN_NOTIF_URL      = "{{ route('admin.notifications') }}";
  const ADMIN_NOTIF_READ_URL = "{{ route('admin.notifications.read') }}";

  function timeAgo(d) {
    const diff = Math.floor((new Date() - new Date(d)) / 1000);
    if (diff < 60) return "Just now";
    if (diff < 3600) return `${Math.floor(diff/60)}m ago`;
    if (diff < 86400) return `${Math.floor(diff/3600)}h ago`;
    return new Date(d).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' });
  }
  function getNotifIcon(type) {
    const icons = {
      approval_changed:   `<svg class="w-4 h-4" style="color:#3ec6ff" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
      email_sent:         `<svg class="w-4 h-4" style="color:#33b481" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>`,
      personnel_added:    `<svg class="w-4 h-4" style="color:#33b481" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 4v16m8-8H4"/></svg>`,
      personnel_updated:  `<svg class="w-4 h-4" style="color:#ecc94b" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>`,
      personnel_archived: `<svg class="w-4 h-4" style="color:#fc8181" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>`,
    };
    return icons[type] || `<svg class="w-4 h-4" style="color:#94a3b8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`;
  }
  async function loadNotifications() {
    try {
      const res  = await fetch(ADMIN_NOTIF_URL, { headers: { 'Accept':'application/json', 'X-CSRF-TOKEN':CSRF } });
      const json = await res.json();
      if (!json.success) return;
      const count = json.unreadCount || 0;
      if (count > 0) { bell.classList.add('has-unread'); badge.style.display='flex'; badge.textContent=count>99?'99+':String(count); }
      else { bell.classList.remove('has-unread'); badge.style.display='none'; }
      notifFooter.textContent = count > 0 ? `${count} unread notification${count>1?'s':''}` : 'All caught up!';
      if (!json.notifications?.length) { notifList.innerHTML=`<div class="notif-empty">No notifications yet.</div>`; return; }
      notifList.innerHTML = json.notifications.map(n=>`
        <div class="notif-item ${!n.read?'unread':''}">
          <div class="notif-icon">${getNotifIcon(n.type)}</div>
          <div class="notif-content">
            <div class="notif-title">${n.title}</div>
            <div class="notif-message">${n.message}</div>
            <div class="notif-time">${timeAgo(n.createdAt)}</div>
          </div>
          ${!n.read?`<div class="notif-dot"></div>`:''}
        </div>`).join('');
    } catch(e) { notifList.innerHTML=`<div class="notif-empty" style="color:#fc8181;">Failed to load.</div>`; }
  }
  bell.addEventListener('click', function(e) {
    e.stopPropagation();
    dropdown.classList.toggle('open');
    if (dropdown.classList.contains('open')) loadNotifications();
  });
  document.addEventListener('click', function(e) {
    if (!document.getElementById('adminNotifWrapper').contains(e.target)) dropdown.classList.remove('open');
  });
  markAllRead.addEventListener('click', async function() {
    try { await fetch(ADMIN_NOTIF_READ_URL,{method:'POST',headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}}); await loadNotifications(); dropdown.classList.remove('open'); } catch(e){}
  });
  loadNotifications();
  setInterval(loadNotifications, 30000);

  // ===== LOAD PERSONNEL FOR AUTO-FILL =====
  let personnelList = [];

  async function loadPersonnelList() {
    try {
      const res  = await fetch("{{ route('admin.personnel.data') }}", {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
      });
      const json = await res.json();
      personnelList = (json.success && Array.isArray(json.data)) ? json.data : [];
      populatePersonnelSelect();
    } catch (e) {
      console.error('Failed to load personnel list:', e);
    }
  }

  function populatePersonnelSelect(filter = '') {
    const sel = document.getElementById('icsPersonnelSelect');
    if (!sel) return;
    sel.innerHTML = '<option value="">— Select Personnel —</option>';
    const q = filter.trim().toLowerCase();
    personnelList
      .filter(p => !q ||
        (p.lastName  || '').toLowerCase().includes(q) ||
        (p.firstName || '').toLowerCase().includes(q) ||
        (p.afpSerialNumber || '').toLowerCase().includes(q)
      )
      .forEach((p, i) => {
        const name = `${p.lastName || ''}, ${p.firstName || ''} ${p.middleName || ''}`.trim();
        const opt  = document.createElement('option');
        opt.value  = personnelList.indexOf(p);
        opt.textContent = `${name} — ${p.afpSerialNumber || ''}`;
        sel.appendChild(opt);
      });
  }

  document.getElementById('icsPersonnelSearch').addEventListener('input', function () {
    populatePersonnelSelect(this.value);
  });

  document.getElementById('icsAutoFillBtn').addEventListener('click', function () {
    const sel = document.getElementById('icsPersonnelSelect');
    if (!sel || sel.value === '') { alert('Please select a personnel record first.'); return; }
    const p = personnelList[parseInt(sel.value)];
    if (!p) return;

    // Build full name: First MI. Last
    const mi   = p.middleName ? p.middleName.charAt(0) + '.' : '';
    const fullName = `${p.firstName || ''} ${mi} ${p.lastName || ''}`.replace(/\s+/g, ' ').trim();

    // Update icsData fields
    icsData.personnelName = fullName;
    icsData.rank          = p.rank          || icsData.rank;
    icsData.serial        = p.afpSerialNumber || icsData.serial;
    icsData.unit          = p.unit          || icsData.unit;
    icsData.icsValidity   = p.dateOfValidity || icsData.icsValidity;
    icsData.ammo          = p.qtyAmmo != null ? String(p.qtyAmmo) : icsData.ammo;
    icsData.firearm       = p.pistolNomenclature || icsData.firearm;

    fillForm(icsData);
    renderPreview(icsData);
    saveLocal(icsData);
  });

  loadPersonnelList();

  // ===== ICS PAPER DETAILS =====
  const AMMO_COST = 15.07;
  const defaults = { icsNo:"ICS-0001", icsValidity:"", rank:"CPT", personnelName:"Juan D. Cruz", unit:"8IB, 4ID, PA", firearm:"9mm Glock17", serial:"AFP023947", ammo:"68", receivedBy:"John Doe", issuedBy:"Juan D. la Cruz" };
  const fieldMap  = { icsNo:"icsNoField", icsValidity:"icsValidityField", rank:"rankField", personnelName:"personnelNameField", unit:"unitField", firearm:"firearmField", serial:"serialField", ammo:"ammoField", receivedBy:"receivedByField", issuedBy:"issuedByField" };

  function fmtDate(val) {
    if (!val) return "";
    const d = new Date(val); if (isNaN(d)) return val;
    const mo = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
    return `${String(d.getDate()).padStart(2,"0")}/${mo[d.getMonth()]}/${d.getFullYear()}`;
  }
  function todayStr() { const d=new Date(); return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`; }
  function setText(id, v) { const el=document.getElementById(id); if(el) el.textContent=v||""; }

  function renderPreview(data) {
    const rank=(data.rank||"").trim().toUpperCase(), name=(data.personnelName||"").trim(), serial=(data.serial||"").trim();
    const ammoQty=parseInt(data.ammo)||0;
    const ammoTotal=(ammoQty*AMMO_COST).toLocaleString("en-PH",{minimumFractionDigits:2,maximumFractionDigits:2});
    setText("previewIcsNo", data.icsNo||"");
    setText("previewIcsValidity", fmtDate(data.icsValidity));
    setText("previewRank", rank);
    setText("previewPersonnelName", name);
    setText("previewUnit", data.unit||"");
    setText("previewSerial", serial);
    setText("previewFirearm", data.firearm||"");
    setText("previewSerialDesc", serial||"—");
    setText("previewInventoryItem", serial||"—");
    setText("previewRankName", `${rank} ${name}`.trim()||"—");
    setText("previewAmmo", String(ammoQty));
    setText("previewAmmoTotal", `P ${ammoTotal}`);
    setText("previewReceivedBy", (data.receivedBy||"").toUpperCase()||"—");
    setText("previewIssuedBy", (data.issuedBy||"").toUpperCase()||"—");
    setText("previewReceivedOffice", data.unit||"—");
    setText("previewIssuedOffice", "Chief, PAO GS, APAO, PA");
    const sd = fmtDate(todayStr());
    setText("previewSignDateLeft", sd);
    setText("previewSignDateRight", sd);
  }

  function fillForm(data) {
    Object.entries(fieldMap).forEach(([key,fId]) => { const el=document.getElementById(fId); if(el) el.value=data[key]!=null?String(data[key]):""; });
  }

  function collectForm() {
    const d={};
    Object.entries(fieldMap).forEach(([key,fId]) => { const el=document.getElementById(fId); d[key]=el?el.value.trim():""; });
    return d;
  }

  function saveLocal(data) { try { localStorage.setItem("apao_admin_ics_v1", JSON.stringify(data)); } catch(e){} }
  function loadLocal() { try { const r=localStorage.getItem("apao_admin_ics_v1"); if(r) return {...defaults,...JSON.parse(r)}; } catch(e){} return {...defaults}; }

  let icsData = loadLocal();
  fillForm(icsData);
  renderPreview(icsData);

  Object.values(fieldMap).forEach(fId => {
    const el = document.getElementById(fId); if (!el) return;
    el.addEventListener(el.type==="date"?"change":"input", () => { icsData=collectForm(); renderPreview(icsData); saveLocal(icsData); });
  });

  document.getElementById("resetPaperDetailsBtn").addEventListener("click", () => {
    icsData={...defaults}; fillForm(icsData); renderPreview(icsData); saveLocal(icsData);
  });

  // ===== SIGNATURES =====
  const SIG_C_KEY = "apao_admin_ics_sig_c_v1";
  const SIG_I_KEY = "apao_admin_ics_sig_i_v1";

  function applySignature(side, src) {
    const isC = side === "custodian";
    const previewImg   = document.getElementById(isC ? "custodianSigPreviewImg"  : "issuingSigPreviewImg");
    const placeholder  = document.getElementById(isC ? "custodianSigPlaceholder" : "issuingSigPlaceholder");
    const paperSig     = document.getElementById(isC ? "paperCustodianSig"        : "paperIssuingSig");
    const key          = isC ? SIG_C_KEY : SIG_I_KEY;

    if (src) {
      if (previewImg)  { previewImg.src=src; previewImg.style.display="block"; }
      if (placeholder)   placeholder.style.display="none";
      if (paperSig)    { paperSig.src=src; paperSig.style.display="block"; }
      try { localStorage.setItem(key, src); } catch(e){}
    } else {
      if (previewImg)  { previewImg.src=""; previewImg.style.display="none"; }
      if (placeholder)   placeholder.style.display="inline";
      if (paperSig)    { paperSig.src=""; paperSig.style.display="none"; }
      try { localStorage.removeItem(key); } catch(e){}
    }
  }

  // Load saved signatures
  try { const s=localStorage.getItem(SIG_C_KEY); if(s) applySignature("custodian",s); } catch(e){}
  try { const s=localStorage.getItem(SIG_I_KEY); if(s) applySignature("issuing",s); } catch(e){}

  function wireSig(side) {
    const isC      = side==="custodian";
    const inputEl  = document.getElementById(isC?"custodianSigInput":"issuingSigInput");
    const uploadBtn= document.getElementById(isC?"uploadCustodianSigBtn":"uploadIssuingSigBtn");
    const clearBtn = document.getElementById(isC?"clearCustodianSigBtn":"clearIssuingSigBtn");

    uploadBtn.addEventListener("click", () => inputEl.click());
    clearBtn.addEventListener("click", () => { applySignature(side, null); inputEl.value=""; });
    inputEl.addEventListener("change", function() {
      const file=this.files?.[0];
      if (!file || !file.type.startsWith("image/")) return;
      const reader=new FileReader();
      reader.onload=ev=>applySignature(side, ev.target.result);
      reader.readAsDataURL(file);
    });
  }
  wireSig("custodian");
  wireSig("issuing");

  // ===== PHOTO =====
  const PLACEHOLDER = "{{ asset('images/logo.png') }}";
  const PHOTO_KEY   = "apao_admin_ics_photo_v1";

  function applyPhoto(src) {
    const safe = src||PLACEHOLDER;
    document.getElementById("sidePhotoPreview").src  = safe;
    document.getElementById("previewPaperPhoto").src = safe;
  }

  try { const p=localStorage.getItem(PHOTO_KEY); if(p) applyPhoto(p); } catch(e){}

  document.getElementById("uploadPhotoBtn").addEventListener("click", () => document.getElementById("photoUploadInput").click());
  document.getElementById("photoUploadInput").addEventListener("change", function() {
    const file=this.files?.[0];
    if (!file || !file.type.startsWith("image/")) return;
    const reader=new FileReader();
    reader.onload=ev=>{
      const src=ev.target.result;
      applyPhoto(src);
      try { localStorage.setItem(PHOTO_KEY, src); } catch(e){}
    };
    reader.readAsDataURL(file);
  });
  document.getElementById("resetPhotoBtn").addEventListener("click", () => {
    applyPhoto(PLACEHOLDER);
    document.getElementById("photoUploadInput").value="";
    try { localStorage.removeItem(PHOTO_KEY); } catch(e){}
  });

});

  // ===== SESSION TIMEOUT — 15 minutes =====
  (function() {
    const TIMEOUT_MS = 15 * 60 * 1000; // 15 minutes
    const WARN_MS    = 60 * 1000;       // warn 1 minute before
    let timer, warnTimer;

    // Create warning banner
    const banner = document.createElement('div');
    banner.id = 'session-timeout-banner';
    banner.style.cssText = 'display:none;position:fixed;bottom:24px;left:50%;transform:translateX(-50%);z-index:9999;background:#92400e;color:#fef3c7;padding:12px 24px;border-radius:10px;font-size:0.85rem;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,0.4);text-align:center;min-width:320px;';
    banner.innerHTML = '⚠ Your session will expire in <span id="session-countdown">60</span> seconds due to inactivity. <button onclick="resetSessionTimer()" style="margin-left:12px;background:#fde68a;color:#92400e;border:none;border-radius:5px;padding:4px 12px;font-weight:700;cursor:pointer;">Stay Logged In</button>';
    document.body.appendChild(banner);

    window.resetSessionTimer = function() {
      clearTimeout(timer);
      clearTimeout(warnTimer);
      banner.style.display = 'none';
      warnTimer = setTimeout(showWarning, TIMEOUT_MS - WARN_MS);
      timer     = setTimeout(doLogout, TIMEOUT_MS);
    };

    function showWarning() {
      banner.style.display = 'block';
      let secs = 60;
      document.getElementById('session-countdown').textContent = secs;
      const cd = setInterval(() => {
        secs--;
        const el = document.getElementById('session-countdown');
        if (el) el.textContent = secs;
        if (secs <= 0) clearInterval(cd);
      }, 1000);
    }

    function doLogout() {
      banner.style.display = 'none';
      // Submit logout form
      const form = document.getElementById('logoutForm') || document.querySelector('form[action*="logout"]');
      if (form) { form.submit(); return; }
      fetch('/logout', { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content} })
        .finally(() => { window.location.href = '/login'; });
    }

    // Reset on any user activity
    ['mousemove','keydown','click','scroll','touchstart'].forEach(evt =>
      document.addEventListener(evt, window.resetSessionTimer, { passive: true })
    );

    // Start timers
    window.resetSessionTimer();
  })();

</script>
</body>
</html>