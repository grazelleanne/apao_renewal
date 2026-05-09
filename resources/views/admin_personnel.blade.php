<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin - List of Personnel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: { sidebarBg: '#181c21', sidebarDark: '#23272f', accent: '#3ec6ff', mainBg: '#1a2025' },
          fontFamily: { inter: ['Inter', 'system-ui', 'sans-serif'] },
        },
      },
    };
  </script>
  <style>
    /* ===== SIDEBAR (matches dashboard) ===== */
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
    body, .main-bg { transition:background 0.2s,color 0.2s; }
    body.light-mode { background:#f1f5fa; color:#222; }
    body.light-mode .main-bg { background:#f1f5fa !important; }
    body.light-mode .bg-\[\#1a2025\] { background-color:#f1f5fa !important; }
    body.light-mode #sidebar { background:#f7fafc; border-color:#e2e8f0; }
    body.light-mode .nav-item { color:#64748b; }
    body.light-mode .nav-item:hover, body.light-mode .nav-item.active { background:#e8edf5; color:#1e293b; }
    body.light-mode .sb-logo-text { color:#1e293b; }
    body.light-mode .sb-bottom { border-color:#e2e8f0; }
    body.light-mode .theme-btn { background:#e8edf5; color:#64748b; }
    body.light-mode .force-light-text { color:#222 !important; }
    body.light-mode .notification-bell { color:#0284c7 !important; }

    .force-light-text { color:#e5eaf2; }

    /* ===== NOTIFICATION BELL ===== */
    .notification-bell { position:relative; cursor:pointer; outline:none; transition:color 0.2s ease; }
    .notification-badge { position:absolute; top:-4px; right:-4px; background:#ef4444; color:white; font-weight:bold; border-radius:50%; font-size:0.62rem; min-width:17px; height:17px; display:none; align-items:center; justify-content:center; border:2px solid #1a2025; animation:bell-pop 0.3s ease-out; }
    .notification-bell.has-unread .notification-badge { display:flex; }
    @keyframes bell-pop { 0%{transform:scale(0);opacity:0} 50%{transform:scale(1.2)} 100%{transform:scale(1);opacity:1} }
    #adminNotifDropdown { display:none; position:absolute; top:calc(100% + 10px); right:0; width:320px; background:#23272f; border:1px solid #363b48; border-radius:12px; box-shadow:0 12px 32px rgba(0,0,0,0.4); z-index:200; overflow:hidden; }
    #adminNotifDropdown.open { display:block; animation:fadeDown 0.18s ease; }
    @keyframes fadeDown { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
    .notif-header { padding:12px 16px; border-bottom:1px solid #363b48; display:flex; justify-content:space-between; align-items:center; font-size:0.8rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.06em; }
    .notif-mark-read { font-size:0.72rem; color:#3ec6ff; cursor:pointer; font-weight:600; text-transform:none; letter-spacing:0; }
    .notif-mark-read:hover { text-decoration:underline; }
    .notif-list { max-height:340px; overflow-y:auto; }
    .notif-list::-webkit-scrollbar { width:4px; }
    .notif-list::-webkit-scrollbar-track { background:#1a2025; }
    .notif-list::-webkit-scrollbar-thumb { background:#363b48; border-radius:4px; }
    .notif-item { padding:12px 16px; border-bottom:1px solid #2e333d; display:flex; gap:10px; align-items:flex-start; font-size:0.8rem; color:#cbd5e0; transition:background 0.15s; }
    .notif-item:last-child { border-bottom:none; }
    .notif-item.unread { background:#1c2631; }
    .notif-item:hover { background:#1a2025; }
    .notif-icon { flex-shrink:0; margin-top:2px; }
    .notif-content { flex:1; min-width:0; }
    .notif-title { font-weight:700; font-size:0.78rem; color:#e5eaf2; margin-bottom:2px; }
    .notif-message { color:#94a3b8; line-height:1.4; font-size:0.75rem; }
    .notif-time { color:#4b5563; font-size:0.7rem; margin-top:4px; }
    .notif-dot { width:7px; height:7px; border-radius:50%; background:#3ec6ff; flex-shrink:0; margin-top:5px; }
    .notif-empty { padding:24px 16px; text-align:center; color:#4b5563; font-size:0.8rem; }
    .notif-footer { padding:10px 16px; border-top:1px solid #363b48; text-align:center; font-size:0.72rem; color:#4b5563; }
    body.light-mode #adminNotifDropdown { background:#fff; border-color:#d0d7e4; }
    body.light-mode .notif-header { border-color:#e5e7eb; color:#6b7280; }
    body.light-mode .notif-item { color:#374151; border-color:#e5e7eb; }
    body.light-mode .notif-item.unread { background:#eff6ff; }
    body.light-mode .notif-item:hover { background:#f8fafc; }
    body.light-mode .notif-message { color:#6b7280; }
    body.light-mode .notif-time { color:#9ca3af; }
    body.light-mode .notif-footer { border-color:#e5e7eb; }
    body.light-mode .notification-badge { border-color:#f1f5fa; }

    /* ===== PERSONNEL PANEL ===== */
    .personnel-panel { border:1px solid #313848; border-radius:0.9rem; background:#222831; box-shadow:0 10px 28px rgba(0,0,0,0.16); }
    .control-input, .control-select { background:#1f2530 !important; border:1px solid #3b4456 !important; color:#e5eaf2 !important; border-radius:0.625rem; }
    .control-input::placeholder { color:#8d99ab; }
    .control-input:focus, .control-select:focus { border-color:#3ec6ff !important; box-shadow:0 0 0 2px rgba(62,198,255,0.22); }
    .primary-btn { background:#35b4df !important; color:#10212e !important; border:1px solid transparent; border-radius:0.625rem; font-weight:600; padding:0.47rem 0.9rem; transition:all 0.18s ease; }
    .primary-btn:hover { background:#249bc2 !important; color:#f8fcff !important; }
    body.light-mode .personnel-panel { background:#ffffff !important; border-color:#d5dce8 !important; }
    body.light-mode .control-input, body.light-mode .control-select { background:#f8fafd !important; color:#1f2937 !important; border:1px solid #ced8e6 !important; }

    /* ===== TABLE ===== */
    table.personnel-table th, table.personnel-table td { white-space:nowrap; }
    table.personnel-table th { background:#1d232d; color:#b7c2d0; font-weight:600; font-size:0.74rem; letter-spacing:0.03em; }
    table.personnel-table td { background:#222831; color:#e5eaf2; border-bottom:1px solid #343b4b; }
    table.personnel-table tbody tr:hover td { background:#2a3140; }
    body.light-mode table.personnel-table th { background:#f1f5f9 !important; color:#4b5563 !important; }
    body.light-mode table.personnel-table td { background:#ffffff !important; color:#1f2937 !important; border-bottom:1px solid #e5eaf2 !important; }
    body.light-mode table.personnel-table tbody tr:hover td { background:#eef4fb !important; }

    /* ===== ACTION BUTTONS ===== */
    .action-btn { width:1.95rem; height:1.95rem; padding:0; border-radius:0.5rem; transition:background 0.15s ease,transform 0.15s ease; display:inline-flex; align-items:center; justify-content:center; }
    .action-btn:hover { background:rgba(255,255,255,0.08); transform:translateY(-1px); }
    body.light-mode .action-btn:hover { background:#e7eef8; }

    /* ===== APPROVAL BADGES ===== */
    .abadge { display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:0.68rem; font-weight:700; white-space:nowrap; }
    .abadge-renewed { background:#0d3325; color:#33b481; }
    .abadge-within  { background:#2d2a0a; color:#ecc94b; }
    .abadge-expired { background:#2d0a0a; color:#fc8181; }
    .abadge-pending { background:#1e2430; color:#64748b; }
    body.light-mode .abadge-renewed { background:#d1fae5; color:#065f46; }
    body.light-mode .abadge-within  { background:#fef9c3; color:#92400e; }
    body.light-mode .abadge-expired { background:#fee2e2; color:#991b1b; }
    body.light-mode .abadge-pending { background:#e2e8f0; color:#475569; }

    /* ===== MODALS ===== */
    .modal-bg { position:fixed; inset:0; background:rgba(24,28,33,0.72); backdrop-filter:blur(2px); z-index:1000; display:flex; align-items:center; justify-content:center; padding:1rem; }
    .modal-box { background:#202631; color:#e5eaf2; padding:1.25rem; border-radius:0.95rem; border:1px solid #333b4d; box-shadow:0 20px 42px rgba(0,0,0,0.35); width:min(980px,94vw); max-height:90vh; overflow-y:auto; position:relative; }
    #personnelModal .modal-box { width:min(680px,92vw); }
    body.light-mode .modal-bg { background:rgba(15,23,42,0.35); }
    body.light-mode .modal-box { background:#ffffff; color:#1f2937; border-color:#d2dbe9; }
    .modal-close-btn { position:absolute; right:0.75rem; top:0.75rem; border:none; background:none; color:#b0bac7; font-size:1.25rem; cursor:pointer; line-height:1; }
    .modal-details-table { width:100%; border-collapse:collapse; }
    .modal-details-table th, .modal-details-table td { padding:0.42rem 0.5rem; text-align:left; font-size:0.9rem; vertical-align:top; border-bottom:1px solid #333b4d; }
    .modal-details-table th { background:none; color:#9ec2e5; font-weight:600; width:42%; }
    .modal-details-table td { background:none; color:#e5eaf2; }
    body.light-mode .modal-details-table th { color:#1d4f88; border-bottom-color:#e2e8f0; }
    body.light-mode .modal-details-table td { color:#1f2937; border-bottom-color:#e2e8f0; }
    .modal-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0.9rem; }
    .form-section { border:1px solid #384155; border-radius:0.75rem; background:#1a202a; padding:0.85rem; }
    .form-section-title { font-size:0.72rem; letter-spacing:0.08em; text-transform:uppercase; color:#9ec2e5; margin-bottom:0.7rem; font-weight:700; }
    .field-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0.65rem 0.75rem; }
    #addPersonnelModal .form-row, #editPersonnelModal .form-row { margin-bottom:0; min-width:0; }
    #addPersonnelModal .form-row.span-2, #editPersonnelModal .form-row.span-2 { grid-column:1 / -1; }
    #addPersonnelModal .modal-box input, #addPersonnelModal .modal-box select,
    #editPersonnelModal .modal-box input, #editPersonnelModal .modal-box select { width:100%; background:#262e3a; color:#e5eaf2; border:1px solid #40495c; border-radius:0.5rem; padding:0.45rem 0.6rem; margin-bottom:0; font-size:0.88rem; }
    #addPersonnelModal label, #editPersonnelModal label { font-size:0.76rem; font-weight:600; color:#a8bdd6; margin-bottom:0.25rem; display:block; letter-spacing:0.02em; }
    #addPersonnelModal .actions-row, #editPersonnelModal .actions-row { display:flex; justify-content:flex-end; gap:0.55rem; margin-top:1rem; padding-top:0.85rem; border-top:1px solid #364052; }
    .secondary-btn { background:transparent; color:#c2cede; border:1px solid #52607a; border-radius:0.5rem; padding:0.45rem 0.9rem; font-weight:600; cursor:pointer; transition:all 0.15s ease; }
    .secondary-btn:hover { background:#2a3343; color:#ffffff; }
    #addPersonnelModal .add-btn, #editPersonnelModal .edit-btn { background:#35b4df; color:#10212e; font-weight:700; border-radius:0.5rem; padding:0.45rem 1.1rem; border:none; cursor:pointer; transition:all 0.18s ease; }
    #addPersonnelModal .add-btn:hover, #editPersonnelModal .edit-btn:hover { background:#249bc2; color:#ffffff; }
    body.light-mode .form-section { background:#f8fafc; border-color:#dbe4f0; }
    body.light-mode .form-section-title { color:#486a93; }
    body.light-mode #addPersonnelModal .modal-box input, body.light-mode #addPersonnelModal .modal-box select,
    body.light-mode #editPersonnelModal .modal-box input, body.light-mode #editPersonnelModal .modal-box select { background:#ffffff; color:#1f2937; border-color:#ccd7e7; }
    body.light-mode #addPersonnelModal label, body.light-mode #editPersonnelModal label { color:#4b6079; }
    body.light-mode #addPersonnelModal .actions-row, body.light-mode #editPersonnelModal .actions-row { border-top-color:#d9e1ec; }
    body.light-mode .secondary-btn { color:#334155; border-color:#c3cfe0; background:#ffffff; }
    body.light-mode .secondary-btn:hover { background:#edf2f9; color:#0f172a; }
    @media (max-width:1024px) { .modal-form-grid { grid-template-columns:1fr; } }
    @media (max-width:640px) { .field-grid { grid-template-columns:1fr; } .modal-box { width:95vw; padding:1rem; } #addPersonnelModal .actions-row, #editPersonnelModal .actions-row { flex-direction:column-reverse; } .secondary-btn, #addPersonnelModal .add-btn, #editPersonnelModal .edit-btn { width:100%; } }
    .abadge-new { background:#0a1f3a; color:#3ec6ff; }
body.light-mode .abadge-new { background:#dbeafe; color:#1e40af; }
  </style>
</head>
<body class="min-h-screen font-inter main-bg bg-[#1a2025]">
<div class="flex min-h-screen">

  <!-- ===== SIDEBAR (matches dashboard) ===== -->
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
      <a href="{{ route('admin.personnel') }}" class="nav-item active">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        <span class="nav-label">List of Personnel</span>
      </a>
      <a href="{{ route('admin.ics') }}" class="nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
        <span class="nav-label">ICS</span>
      </a>
      <a href="{{ route('admin.reports') }}" class="nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
        <span class="nav-label">Report</span>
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

  <!-- ===== MAIN ===== -->
  <main class="flex-1 main-bg bg-[#1a2025] p-7 overflow-y-auto">
    <header class="flex flex-wrap justify-between mb-8 items-center gap-4">
      <div class="relative w-80">
        <input id="searchInput" type="text" placeholder="Search personnel..."
          class="control-input bg-[#23272f] text-white border border-[#363b48] rounded px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-accent pr-10 transition-all force-light-text" />
        <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M21 21l-4.35-4.35M5 11a6 6 0 1112 0 6 6 0 01-12 0z"/></svg>
      </div>
      <div class="flex items-center gap-4">
        <span class="text-sm force-light-text opacity-70">Welcome, <strong>{{ $user->name ?? 'Admin' }}</strong></span>
        <!-- NOTIFICATION BELL -->
        <div class="relative" id="adminNotifWrapper">
          <button id="notificationBell" class="notification-bell text-cyan-400 focus:outline-none" aria-label="Notifications" type="button">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11c0-3.074-1.64-5.64-5-5.996V5a2 2 0 10-4 0v.004C6.64 5.36 5 7.926 5 11v3.159c0 .538-.214 1.055-.595 1.436L3 17h5m7 0v1a3 3 0 01-6 0v-1m7 0H8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="notification-badge" id="notificationBadge"></span>
          </button>
          <div id="adminNotifDropdown">
            <div class="notif-header">
              <span>Notifications</span>
              <span class="notif-mark-read" id="adminMarkAllRead">Mark all read</span>
            </div>
            <div class="notif-list" id="adminNotifList"><div class="notif-empty">Loading...</div></div>
            <div class="notif-footer" id="adminNotifFooter">Auto-refreshes every 30 seconds</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-red-400 hover:underline text-base font-semibold tracking-tight">Logout</button>
        </form>
      </div>
    </header>

    <!-- Filter bar -->
    <div class="flex flex-wrap gap-2 items-center mb-4">
      <label class="text-xs text-[#94a3b8] force-light-text">Filter by Approval:</label>
      <select id="approvalFilter" class="control-select bg-[#23272f] text-white border border-[#363b48] rounded px-2 py-1 text-xs force-light-text">
         <option value="">All</option>
  <option value="new">New</option>
  <option value="pending">Pending</option>
  <option value="renewed">Renewed</option>
  <option value="within">Within Renewal</option>
  <option value="expired">Expired</option>
</select>
    </div>

    <section class="personnel-panel bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 mb-10 mt-2">
      <div class="flex flex-wrap items-center justify-between mb-4 gap-2">
        <h2 class="font-semibold text-base text-[#e5eaf2] tracking-tight force-light-text">List of Personnel</h2>
        <div class="flex flex-wrap gap-2 items-center ml-auto">
          <label for="sortSelect" class="text-[#b0bac7] text-xs force-light-text mr-1">Sort by:</label>
          <select id="sortSelect" class="control-select bg-[#23272f] text-white border border-[#363b48] rounded px-2 py-1 text-xs force-light-text">
           <option value="itemNumber-asc">Item # (Asc)</option>
<option value="itemNumber-desc" selected>Item # (Desc)</option>
            <option value="lastName-asc">Last Name (A-Z)</option>
            <option value="lastName-desc">Last Name (Z-A)</option>
            <option value="dateOfValidity-asc">Date of Validity (Earliest)</option>
            <option value="dateOfValidity-desc">Date of Validity (Latest)</option>
          </select>
          <button id="addPersonnelBtn" class="primary-btn ml-2 text-xs px-3 py-1.5 rounded flex items-center gap-1 shadow-sm focus:outline-none transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
            Add Personnel
          </button>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-left personnel-table">
          <thead>
            <tr>
              <th class="py-2 px-2">Item #</th>
              <th class="py-2 px-2">Rank</th>
              <th class="py-2 px-2">Last Name</th>
              <th class="py-2 px-2">First Name</th>
              <th class="py-2 px-2">Date of Validity</th>
              <th class="py-2 px-2">Approved Status</th>
              <th class="py-2 px-2">Actions</th>
            </tr>
          </thead>
          <tbody id="personnelTableBody"></tbody>
        </table>
      </div>
      <div id="personnelCount" class="mt-4 text-xs text-[#b0bac7] force-light-text"></div>
    </section>

    <div id="personnelModal"     style="display:none;"></div>
    <div id="addPersonnelModal"  style="display:none;"></div>
    <div id="editPersonnelModal" style="display:none;"></div>
  </main>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

const ROUTES = {
  personnelData:   "{{ route('admin.personnel.data') }}",
  personnelStore:  "{{ route('admin.personnel.store') }}",
  personnelUpdate: (id) => `/admin/personnel-data/${id}`,
  personnelDelete: (id) => `/admin/personnel-data/${id}`,
};

document.addEventListener("DOMContentLoaded", function () {

  // ===== SIDEBAR (matches dashboard) =====
  const sidebar     = document.getElementById('sidebar');
  const toggleBtn   = document.getElementById('sidebarToggleBtn');
  const sbIconMenu  = document.getElementById('sb-icon-menu');
  const sbIconClose = document.getElementById('sb-icon-close');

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

  // ===== THEME (matches dashboard) =====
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
  (function initNotificationBell() {
    const ADMIN_NOTIF_URL      = "{{ route('admin.notifications') }}";
    const ADMIN_NOTIF_READ_URL = "{{ route('admin.notifications.read') }}";
    const bell        = document.getElementById('notificationBell');
    const badge       = document.getElementById('notificationBadge');
    const dropdown    = document.getElementById('adminNotifDropdown');
    const notifList   = document.getElementById('adminNotifList');
    const notifFooter = document.getElementById('adminNotifFooter');
    const markAllRead = document.getElementById('adminMarkAllRead');

    function timeAgo(dateStr) {
      const diff = Math.floor((new Date() - new Date(dateStr)) / 1000);
      if (diff < 60)    return "Just now";
      if (diff < 3600)  return `${Math.floor(diff / 60)}m ago`;
      if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`;
      return new Date(dateStr).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' });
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
        if (count > 0) {
          bell.classList.add('has-unread');
          badge.style.display = 'flex';
          badge.textContent   = count > 99 ? '99+' : String(count);
        } else {
          bell.classList.remove('has-unread');
          badge.style.display = 'none';
        }
        notifFooter.textContent = count > 0 ? `${count} unread notification${count > 1 ? 's' : ''}` : 'All caught up!';
        if (!json.notifications || !json.notifications.length) {
          notifList.innerHTML = `<div class="notif-empty">No notifications yet.</div>`; return;
        }
        notifList.innerHTML = json.notifications.map(n => `
          <div class="notif-item ${!n.read ? 'unread' : ''}">
            <div class="notif-icon">${getNotifIcon(n.type)}</div>
            <div class="notif-content">
              <div class="notif-title">${n.title}</div>
              <div class="notif-message">${n.message}</div>
              <div class="notif-time">${timeAgo(n.createdAt)}</div>
            </div>
            ${!n.read ? `<div class="notif-dot"></div>` : ''}
          </div>`).join('');
      } catch (e) {
        notifList.innerHTML = `<div class="notif-empty" style="color:#fc8181;">Failed to load notifications.</div>`;
      }
    }

    bell.addEventListener('click', function (e) {
      e.stopPropagation();
      const isOpen = dropdown.classList.contains('open');
      dropdown.classList.toggle('open');
      if (!isOpen) loadNotifications();
    });
    document.addEventListener('click', function (e) {
      if (!document.getElementById('adminNotifWrapper').contains(e.target)) dropdown.classList.remove('open');
    });
    markAllRead.addEventListener('click', async function () {
      try {
        await fetch(ADMIN_NOTIF_READ_URL, { method:'POST', headers:{ 'X-CSRF-TOKEN':CSRF, 'Accept':'application/json' } });
        await loadNotifications();
        dropdown.classList.remove('open');
      } catch (e) {}
    });
    loadNotifications();
    setInterval(loadNotifications, 30000);
  })();

  // ===== PERSONNEL DATA =====
  let personnel = [];

  function asText(v) { return v == null ? "" : String(v).trim(); }

  function normalizeRow(row, index) {
    const s = row || {};
    return {
      itemNumber:         Number(s.itemNumber) || index + 1,
      dateOfValidity:     asText(s.dateOfValidity || s.validity),
      rank:               asText(s.rank).toUpperCase(),
      lastName:           asText(s.lastName),
      firstName:          asText(s.firstName),
      middleName:         asText(s.middleName),
      afpSerialNumber:    asText(s.afpSerialNumber || s.afpSerial),
      afosMos:            asText(s.afosMos),
      branch:             asText(s.branch),
      dateOfBirth:        asText(s.dateOfBirth || s.dob),
      pistolNomenclature: asText(s.pistolNomenclature || s.pistol),
      pistolSerialNumber: asText(s.pistolSerialNumber || s.serial),
      qtyAmmo:            Number(s.qtyAmmo) || 0,
      unit:               asText(s.unit),
      approvedStatus:     asText(s.approvedStatus) || 'pending',
    };
  }

  async function loadPersonnelData() {
    try {
      const res  = await fetch(ROUTES.personnelData);
      const json = await res.json();
     if (json.success && Array.isArray(json.data)) {
  personnel = json.data.map((row, i) => normalizeRow(row, i));
  personnel.sort((a, b) => b.itemNumber - a.itemNumber);
}
    } catch (e) { personnel = []; }
    renderPersonnelTable();
  }

  // ===== APPROVAL BADGE =====
function getValidityStatus(dateOfValidity) {
    if (!dateOfValidity) return 'pending';
    const currDate     = new Date();
    const validityDate = new Date(dateOfValidity);
    const diffDays     = Math.ceil((validityDate - currDate) / (1000 * 60 * 60 * 24));
    if (diffDays > 90) return 'renewed';
    if (diffDays >= 0) return 'within';
    return 'expired';
  }

function resolveStatus(row) {
  const manual = (row.approvedStatus || '').trim().toLowerCase();
  if (manual && manual !== '') return manual;
  return getValidityStatus(row.dateOfValidity);
}

  function approvedStatusBadge(row) {
    const status = resolveStatus(row);
   const map = {
  new:     `<span class="abadge abadge-new"> New</span>`,
  renewed: `<span class="abadge abadge-renewed">✓ Renewed</span>`,
  within:  `<span class="abadge abadge-within">⏱ Within Renewal</span>`,
  expired: `<span class="abadge abadge-expired">✕ Expired</span>`,
  pending: `<span class="abadge abadge-pending">— Pending —</span>`,
};
return map[status] || map['pending'];

  }

  // ===== FORM CONFIG =====
  const FORM_FIELDS = [
    ["rank",               "Rank",                   "text"],
    ["lastName",           "Last Name",              "text"],
    ["firstName",          "First Name",             "text"],
    ["middleName",         "Middle Name",            "text"],
    ["afpSerialNumber",    "AFP Serial #",           "text"],
    ["afosMos",            "AFOS/MOS",               "text"],
    ["branch",             "Branch",                 "text"],
    ["unit",               "Unit",                   "text"],
    ["dateOfValidity",     "Date of Validity",       "date"],
    ["dateOfBirth",        "Date of Birth",          "date"],
    ["pistolNomenclature", "Nomenclature of Pistol", "text"],
    ["pistolSerialNumber", "Pistol Serial #",        "text"],
    ["qtyAmmo",            "Qty Ammo",               "number"],
    ["approvedStatus",     "Approved Status",        "select"],
  ];

  const FORM_SECTIONS = [
    { title: "Identity",        keys: ["rank","lastName","firstName","middleName","dateOfBirth"] },
    { title: "Service Details", keys: ["afpSerialNumber","afosMos","branch","unit","dateOfValidity"] },
    { title: "Firearm Details", keys: ["pistolNomenclature","pistolSerialNumber","qtyAmmo"] },
    { title: "Approval",        keys: ["approvedStatus"] },
  ];

  const WIDE_FIELDS  = new Set(["pistolNomenclature","approvedStatus"]);
  const RANK_OPTIONS = ["LTC","MAJ","CPT","1LT","2LT","MSG","TSG","SSG","SGT","CPL","PFC","PVT"];

  function escapeHtml(v) {
    return String(v).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;").replace(/'/g,"&#39;");
  }

  function buildPersonnelFormRows(prefix, row = {}) {
    const meta = Object.fromEntries(FORM_FIELDS.map(([key, label, type]) => [key, { label, type }]));
    return `<div class="modal-form-grid">
      ${FORM_SECTIONS.map(section => `
        <section class="form-section">
          <h4 class="form-section-title">${section.title}</h4>
          <div class="field-grid">
            ${section.keys.map(key => {
              const field = meta[key]; if (!field) return "";
              let val = row[key] !== undefined ? row[key] : (key === "approvedStatus" ? "pending" : "");
              if (field.type === "date" && val) val = String(val).slice(0, 10);
              const value    = String(val ?? "").trim();
              const rowClass = WIDE_FIELDS.has(key) ? "form-row span-2" : "form-row";
              const isRank   = key === "rank";
              const isApproval = key === "approvedStatus";
            const STATUS_OPTIONS = ['new','pending','renewed','within','expired'];
            const STATUS_LABELS  = { new:'New', pending:'— Pending —', renewed:'✓ Renewed', within:'⏱ Within Renewal', expired:'✕ Expired' };
              const normRank = value.toUpperCase();
              const hasKnown = RANK_OPTIONS.includes(normRank);
              return `<div class="${rowClass}">
  <label for="${prefix}_${key}">${field.label}</label>
  ${isRank
    ? `<select id="${prefix}_${key}" name="${key}" required>
        <option value="" disabled ${normRank ? "" : "selected"}>Select rank</option>
        ${!hasKnown && normRank ? `<option value="${escapeHtml(value)}" selected>${escapeHtml(value)}</option>` : ""}
        ${RANK_OPTIONS.map(r => `<option value="${r}" ${normRank === r ? "selected" : ""}>${r}</option>`).join("")}
      </select>`
    : isApproval
      ? `<select id="${prefix}_${key}" name="${key}">
          ${STATUS_OPTIONS.map(s => `<option value="${s}" ${value === s ? "selected" : ""}>${STATUS_LABELS[s]}</option>`).join("")}
        </select>`
      : `<input id="${prefix}_${key}" name="${key}" type="${field.type}" value="${escapeHtml(val)}" ${field.type !== "number" ? 'required' : ''} />`
  }
</div>`;
            }).join("")}
          </div>
        </section>`).join("")}
    </div>`;
  }

  // ===== TABLE =====
  let currentSort = "itemNumber-desc";

  function sortPersonnel(list, sortBy) {
    const [key, dir] = sortBy.split("-");
    return list.slice().sort((a, b) => {
      let aVal = a[key], bVal = b[key];
      if (key === "itemNumber" || key === "qtyAmmo") { aVal = Number(aVal); bVal = Number(bVal); }
      else if (key !== "dateOfValidity" && key !== "dateOfBirth") { aVal = (aVal || "").toString().toLowerCase(); bVal = (bVal || "").toString().toLowerCase(); }
      if (aVal < bVal) return dir === "asc" ? -1 : 1;
      if (aVal > bVal) return dir === "asc" ? 1 : -1;
      return 0;
    });
  }

  function renderPersonnelTable() {
    const nameFilter     = (document.getElementById("searchInput")?.value || "").trim().toLowerCase();
    const approvalFilter = (document.getElementById("approvalFilter")?.value || "");

    let filtered = personnel.filter(p => {
      const nameMatch     = p.firstName.toLowerCase().includes(nameFilter) ||
                            p.middleName.toLowerCase().includes(nameFilter) ||
                            p.lastName.toLowerCase().includes(nameFilter);
    const approvalMatch = approvalFilter ? resolveStatus(p) === approvalFilter : true;
      return nameMatch && approvalMatch;
    });
    filtered = sortPersonnel(filtered, currentSort);

    const tbody = document.getElementById("personnelTableBody");
    tbody.innerHTML = "";

    if (filtered.length === 0) {
      tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-gray-400 force-light-text">No personnel found.</td></tr>`;
      document.getElementById("personnelCount").innerText = "No personnel found.";
      return;
    }

    filtered.forEach((row, i) => {
      tbody.innerHTML += `<tr>
        <td class="py-2 px-2 force-light-text">${row.itemNumber}</td>
        <td class="py-2 px-2 force-light-text">${row.rank}</td>
        <td class="py-2 px-2 force-light-text">${row.lastName}</td>
        <td class="py-2 px-2 force-light-text">${row.firstName}</td>
        <td class="py-2 px-2 force-light-text">${row.dateOfValidity}</td>
        <td class="py-2 px-2">${approvedStatusBadge(row)}</td>
        <td class="py-2 px-2 text-center">
          <button class="action-btn view-btn" data-idx="${i}" title="View Details">
            <svg fill="none" stroke="currentColor" class="w-4 h-4 text-accent" viewBox="0 0 24 24"><path stroke-width="2" d="M1.777 12C3.397 7.943 7.386 5 12 5s8.603 2.943 10.223 7c-1.62 4.057-5.609 7-10.223 7s-8.603-2.943-10.223-7zm10.223 4a4 4 0 100-8 4 4 0 000 8z"/><circle cx="12" cy="12" r="2" stroke-width="2"/></svg>
          </button>
          <button class="action-btn edit-btn" data-idx="${i}" title="Edit Personnel">
            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12.5 7.5l4 4m1.121-2.121a2 2 0 000-2.828l-2.172-2.172a2 2 0 00-2.828 0L5 10.586V15h4.414l7.207-7.207z"/></svg>
          </button>
          <button class="action-btn remove-btn" data-idx="${i}" title="Archive Personnel">
            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-1"/><path stroke-width="2" d="M9 10v6m6-6v6M10 4h4a1 1 0 011 1v2H9V5a1 1 0 011-1z"/></svg>
          </button>
        </td>
      </tr>`;
    });

    document.getElementById("personnelCount").innerText = `Showing ${filtered.length} of ${personnel.length} personnel.`;

    document.querySelectorAll('.view-btn').forEach(btn =>
      btn.addEventListener('click', function () { showPersonnelModal(filtered[parseInt(this.dataset.idx)]); })
    );
    document.querySelectorAll('.edit-btn').forEach(btn =>
      btn.addEventListener('click', function () { showEditPersonnelModal(filtered[parseInt(this.dataset.idx)]); })
    );
    document.querySelectorAll('.remove-btn').forEach(btn =>
      btn.addEventListener('click', async function () {
        const idx      = parseInt(this.dataset.idx);
        const selected = filtered[idx];
        if (!selected) return;
        const displayName = `${selected.firstName || ""} ${selected.lastName || ""}`.trim() || `Item #${selected.itemNumber}`;
        if (!confirm(`Archive ${displayName}? They will be moved to Archive Data.`)) return;
        const actualIndex = personnel.findIndex(p => p.itemNumber === selected.itemNumber);
        if (actualIndex === -1) return;
        try {
          const res  = await fetch(ROUTES.personnelDelete(selected.itemNumber), { method:'DELETE', headers:{ 'X-CSRF-TOKEN':CSRF } });
          const json = await res.json();
          if (json.success) { personnel.splice(actualIndex, 1); renderPersonnelTable(); }
          else alert(json.error || 'Archive failed.');
        } catch (e) { alert('Archive failed. Please try again.'); }
      })
    );
  }

  // ===== VIEW MODAL =====
  function showPersonnelModal(row) {
    const modal  = document.getElementById("personnelModal");
    const FIELDS = [
      ["itemNumber","Item #"], ["rank","Rank"], ["lastName","Last Name"],
      ["firstName","First Name"], ["middleName","Middle Name"],
      ["afpSerialNumber","AFP Serial #"], ["afosMos","AFOS/MOS"],
      ["branch","Branch"], ["unit","Unit"], ["dateOfValidity","Date of Validity"],
      ["dateOfBirth","Date of Birth"], ["pistolNomenclature","Nomenclature of Pistol"],
      ["pistolSerialNumber","Pistol Serial #"], ["qtyAmmo","Qty Ammo"],
      ["approvedStatus","Approved Status"],
    ];
    let detailsRows = '';
    FIELDS.forEach(([key, label]) => {
      if (row[key] !== undefined) {
        const val = key === "approvedStatus"
          ? `<span style="font-weight:700;text-transform:capitalize;">${row[key] || 'pending'}</span>`
          : escapeHtml(row[key]);
        detailsRows += `<tr><th>${label}</th><td>${val}</td></tr>`;
      }
    });
    modal.innerHTML = `
      <div class="modal-bg">
        <div class="modal-box">
          <button class="modal-close-btn" title="Close">&times;</button>
          <h3 class="font-semibold mb-4 text-lg">Personnel Details</h3>
          <table class="modal-details-table"><tbody>${detailsRows}</tbody></table>
        </div>
      </div>`;
    modal.style.display = '';
    modal.querySelector('.modal-close-btn').onclick = () => { modal.style.display = 'none'; };
    modal.querySelector('.modal-bg').onclick = (e) => { if (e.target === modal.querySelector('.modal-bg')) modal.style.display = 'none'; };
  }

  // ===== EDIT MODAL =====
  function showEditPersonnelModal(row) {
    const modal          = document.getElementById("editPersonnelModal");
    const personnelIndex = personnel.findIndex(p => p.itemNumber === row.itemNumber);
    if (personnelIndex === -1) return;
    modal.innerHTML = `
      <div class="modal-bg">
        <form class="modal-box personnel-form" id="editPersonnelForm" autocomplete="off" onsubmit="return false;">
          <button class="modal-close-btn" title="Close" type="button">&times;</button>
          <h3 class="font-semibold mb-4 text-lg">Edit Personnel</h3>
          ${buildPersonnelFormRows("edit", row)}
          <div class="actions-row">
            <button type="button" class="secondary-btn modal-cancel-btn">Cancel</button>
            <button type="submit" class="edit-btn">Save Changes</button>
          </div>
        </form>
      </div>`;
    modal.style.display = '';
    const close = () => { modal.style.display = 'none'; };
    modal.querySelector('.modal-close-btn').onclick  = close;
    modal.querySelector('.modal-cancel-btn').onclick = close;
    modal.querySelector('.modal-bg').onclick = (e) => { if (e.target === modal.querySelector('.modal-bg')) close(); };
    modal.querySelector("#editPersonnelForm").onsubmit = async function (e) {
      e.preventDefault();
      const payload = { itemNumber: row.itemNumber };
      FORM_FIELDS.forEach(([key,, type]) => {
        const input = modal.querySelector(`[name='${key}']`);
        payload[key] = type === "number" ? Number(input?.value) : (input?.value ?? "");
      });
      try {
        const res  = await fetch(ROUTES.personnelUpdate(row.itemNumber), { method:'PUT', headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN':CSRF }, body:JSON.stringify(payload) });
        const json = await res.json();
        if (json.success) { personnel[personnelIndex] = { ...personnel[personnelIndex], ...payload }; close(); renderPersonnelTable(); }
        else alert(json.error || 'Update failed.');
      } catch (x) { alert('Update failed. Please try again.'); }
    };
  }

  // ===== ADD MODAL =====
  function showAddPersonnelModal() {
    const modal = document.getElementById("addPersonnelModal");
    modal.innerHTML = `
      <div class="modal-bg">
        <form class="modal-box personnel-form" id="addPersonnelForm" autocomplete="off" onsubmit="return false;">
          <button class="modal-close-btn" title="Close" type="button">&times;</button>
          <h3 class="font-semibold mb-4 text-lg">Add Personnel</h3>
          ${buildPersonnelFormRows("add")}
          <div class="actions-row">
            <button type="button" class="secondary-btn modal-cancel-btn">Cancel</button>
            <button type="submit" class="add-btn">Add</button>
          </div>
        </form>
      </div>`;
    modal.style.display = '';
    const close = () => { modal.style.display = 'none'; };
    modal.querySelector('.modal-close-btn').onclick  = close;
    modal.querySelector('.modal-cancel-btn').onclick = close;
    modal.querySelector('.modal-bg').onclick = (e) => { if (e.target === modal.querySelector('.modal-bg')) close(); };
    modal.querySelector("#addPersonnelForm").onsubmit = async function (e) {
      e.preventDefault();
      const payload = {};
      FORM_FIELDS.forEach(([key,, type]) => {
        const input = modal.querySelector(`[name='${key}']`);
        payload[key] = type === "number" ? Number(input?.value) : (input?.value ?? "");
      });
      try {
        const res  = await fetch(ROUTES.personnelStore, { method:'POST', headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN':CSRF }, body:JSON.stringify(payload) });
        const json = await res.json();
       if (json.success) { personnel.unshift(normalizeRow(json.data, 0)); close(); renderPersonnelTable(); }
        else alert(json.error || 'Add failed.');
      } catch (x) { alert('Add failed. Please try again.'); }
    };
  }

  // ===== INIT =====
  loadPersonnelData();
  document.getElementById("searchInput").addEventListener("input", renderPersonnelTable);
  document.getElementById("sortSelect").addEventListener("change", function (e) { currentSort = e.target.value; renderPersonnelTable(); });
  document.getElementById("approvalFilter").addEventListener("change", renderPersonnelTable);
  document.getElementById("addPersonnelBtn").addEventListener("click", showAddPersonnelModal);

});
</script>
</body>
</html>