<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
  tailwind.config = {
    darkMode: 'class',
    theme: {
      extend: {
        colors: {
          sidebarBg: '#181c21',
          sidebarBgLight: '#f7fafc',
          sidebarDark: '#23272f',
          sidebarDarkLight: '#e4e9f1',
          mainBg: '#1a2025',
          mainBgLight: '#f1f5fa',
          accent: '#3ec6ff',
          cardText: '#33b481',
          cardTextLight: '#176146'
        },
        fontFamily: {
          inter: ['Inter', 'system-ui', 'sans-serif']
        }
      }
    }
  }
  </script>
  <style>
    .sidebar-collapsed { width: 64px !important; }
    .sidebar-collapsed .sidebar-text { display: none; }
    .sidebar-collapsed .sidebar-main-icon { margin: 0 auto; }
    #sidebar { transition: width 0.3s; }
    .filter-dropdown {
      border: 4px solid #22543d;
      background: #fff;
      border-radius: 4px;
      box-shadow: 1px 1px 3px 0 #0002;
      min-width: 160px;
      padding: 0.25rem 0.25rem 0.25rem 0.25rem;
    }
    .filter-dropdown label {
      font-weight: bold;
      color: #29553b;
      font-family: inherit;
      font-size: 15px;
      margin-bottom: 4px;
      display: block;
      text-shadow: 0 2px 2px #e0e2e0;
    }
    .filter-dropdown select {
      background-color: #e5f1e7;
      color: #161b13;
      font-weight: 500;
      border: 1.5px solid #23543d;
      margin-bottom: 0.5rem;
      border-radius: 2px;
      min-width: 130px;
      font-size: 14px;
      box-shadow: 1px 1px 1px 0 #0001 inset;
      padding: 0.15rem 0.75rem 0.15rem 0.35rem;
    }
    .personnel-simple-list {
      margin-top: 0.75rem;
      border: 2.5px solid #22543d;
      border-radius: 4px;
      background: #fff;
      box-shadow: 1px 2px 5px #0002;
      min-width: 170px;
    }
    .personnel-simple-list ul {
      list-style: none;
      padding: 0;
      margin: 0;
      font-size: 15px;
      font-family: inherit;
    }
    .personnel-simple-list li {
      padding: 2.5px 7px;
      border-bottom: 1px solid #cde5d3;
      color: #204629;
      background: #fff;
    }
    .personnel-simple-list li:last-child {
      border-bottom: 0;
    }
    .sidebar-close-btn {
      position: absolute;
      top: 12px;
      right: 17px;
      z-index: 20;
      background: transparent;
      color: #e5eaf2;
      border: none;
      outline: none;
    }
    body,
    .main-bg {
      transition: background 0.2s, color 0.2s;
    }
    body.light-mode {
      background: #f1f5fa;
      color: #222;
    }
    body.light-mode .main-bg {
      background: #f1f5fa !important;
    }
    body.light-mode .bg-\[\#1a2025\] {
      background-color: #f1f5fa !important;
    }
    body.light-mode .bg-\[\#23272f\] {
      background-color: #e6eaf4 !important;
    }
    body.light-mode .dark\:bg-\[\#1a2025\] {
      background-color: #f1f5fa !important;
    }
    body.light-mode .text-white,
    body.light-mode .force-dark-text {
      color: #211e1e !important;
    }
    body.light-mode #sidebar {
      background: #f7fafc !important;
      color: #28364a !important;
      border-color: #eeecec !important;
    }
    body.light-mode .bg-sidebarBg {
      background-color: #f7fafc !important;
      color: #28364a !important;
    }
    body.light-mode .bg-sidebarDark {
      background-color: #e4e9f1 !important;
      color: #28364a !important;
    }
    body.light-mode .hover\:bg-sidebarDark:hover {
      background-color: #d0d7e4 !important;
    }
    body.light-mode .text-\[\#e5eaf2\],
    body.light-mode .force-dark-text {
      color: #25304e !important;
    }
    body.light-mode .text-\[\#b0bac7\] {
      color: #6580a3 !important;
    }
    body.light-mode .border-\[\#363b48\] {
      border-color: #b8bbbe !important;
    }
    body.light-mode .border-\[\#23272f\] {
      border-color: #e7e7e7 !important;
    }
    body.light-mode .shadow-black\/10 {
      box-shadow: 0 3px 12px 0 rgba(30,45,80,0.07);
    }
    body.light-mode .text-blue-400 { color: #3182ce !important;}
    body.light-mode .text-green-400 { color: #38a169 !important;}
    body.light-mode .text-yellow-300 { color: #ecc94b !important;}
    body.light-mode .text-red-400 { color: #e53e3e !important;}
    body.light-mode .text-gray-400 { color: #615c5c !important;}
    body.light-mode .rounded-lg { background: #f8fafc !important;}
    body.light-mode input,
    body.light-mode select {
      background: #f3f7fa !important;
      color: #232634 !important;
      border-color: #cdd5ea !important;
    }
    body.light-mode .notification-bell {
      color: #1481c6 !important;
    }
    body.light-mode .notification-tooltip {
      background: #eef3fa !important;
      color: #0c2238 !important;
      box-shadow: 0 6px 14px rgba(180,195,220,.13);
    }
    .card-main-text {
      color: #33b481 !important;
      font-weight: bold;
    }
    body.light-mode .card-main-text {
      color: #176146 !important;
    }
    .card-label {
      color: #228b68 !important;
      font-weight: 600;
    }
    body.light-mode .card-label {
      color: #36a380 !important;
    }
    .card-desc {
      color: #89e2bc !important;
    }
    body.light-mode .card-desc {
      color: #25775c !important;
    }
    .sidebar-collapsed {
      width: 64px !important;
    }
    .sidebar-collapsed .sidebar-text { display: none; }
    .sidebar-collapsed .sidebar-main-icon { margin: 0 auto; }
    #sidebar { transition: width 0.3s; }
    .notification-bell {
      position: relative;
      cursor: pointer;
      outline: none;
    }
    .notification-bell .notification-badge {
      position: absolute;
      top: -4px;
      right: -4px;
      background: #22d3ee;
      color: #1a2025;
      font-weight: bold;
      border-radius: 9999px;
      font-size: 0.65rem;
      min-width: 1.1em;
      height: 1.1em;
      line-height: 1.1em;
      padding: 0 0.25em;
      display: none;
    }
    .notification-bell.has-unread .notification-badge {
      display: inline-block;
      animation: bell-pop 0.25s;
    }
    @keyframes bell-pop {
      0% { transform: scale(0); opacity: 0.4; }
      80% { transform: scale(1.2); }
      100% { transform: scale(1); opacity: 1; }
    }
    .notification-tooltip {
      display: none;
      position: absolute;
      bottom: 125%;
      left: 50%;
      transform: translateX(-50%);
      background: #181c21;
      color: #f1f5f9;
      padding: 6px 18px;
      border-radius: 7px;
      font-size: 0.85rem;
      white-space: nowrap;
      box-shadow: 0 6px 14px rgba(30,40,60,.14);
      z-index: 50;
      pointer-events: none;
    }
    .notification-bell:hover .notification-tooltip,
    .notification-bell:focus .notification-tooltip {
      display: block;
    }
    body.dark-mode .force-light-text {
      color: #e5eaf2 !important;
    }
    body.dark-mode .force-dark-text {
      color: #222 !important;
    }
    body.light-mode .force-light-text {
      color: #222 !important;
    }
    body.light-mode .force-dark-text {
      color: #25304e !important;
    }
  </style>
</head>
<body class="min-h-screen font-inter main-bg bg-[#1a2025] dark:bg-[#1a2025]">

<div class="flex min-h-screen">

  <!-- ================= SIDEBAR ================= -->
  <aside id="sidebar" class="bg-sidebarBg w-64 min-w-[64px] text-white flex flex-col px-4 pt-6 pb-4 border-r border-[#23272f] shadow shadow-black/10 relative">
    <button type="button" id="sidebarCloseBtn" class="sidebar-close-btn p-1 hover:bg-sidebarDark rounded transition-colors" title="Close sidebar" aria-label="Close sidebar">
      <svg viewBox="0 0 20 20" fill="currentColor" class="w-6 h-6">
        <path fill-rule="evenodd" d="M10 8.586l4.95-4.95a1 1 0 111.415 1.414L11.415 10l4.95 4.95a1 1 0 01-1.415 1.415L10 11.415l-4.95 4.95a1 1 0 01-1.415-1.415l4.95-4.95-4.95-4.95A1 1 0 015.05 3.636l4.95 4.95z" clip-rule="evenodd"/>
      </svg>
    </button>
    <div class="flex items-center mb-10">
      <span class="sidebar-main-icon mr-3 flex items-center justify-center min-w-[2.5rem] min-h-[2.5rem]">
        <!-- Logo path fixed: use a relative path, fallback to placeholder if missing -->
        <img src="api/assets/img/logo.png" alt="Admin Logo" class="rounded-full w-10 h-10 border-2 border-accent shadow object-cover bg-white flex">
      </span>
      <span class="sidebar-text font-bold text-lg force-light-text">Admin</span>
    </div>
    <nav class="flex-1 space-y-1 mt-2">
      <a href="admin_dashboard.html" class="flex gap-2 items-center px-3 py-2 rounded bg-sidebarDark font-medium">
        <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M4 13h6v6H4zm10 0h6v6h-6zM4 5h6v6H4zm10 0h6v6h-6z"/></svg>
        <span class="sidebar-text force-light-text">Dashboard</span>
      </a>
      <a href="admin_listpersonnel.html" class="flex gap-2 items-center px-3 py-2 rounded hover:bg-sidebarDark font-medium">
        <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 11c0-2.761-2.239-5-5-5s-5 2.239-5 5 2.239 5 5 5 5-2.239 5-5zm4-1v-1a4 4 0 11-8 0v1M18 12h.01M18 14h.01M18 16h.01"/></svg>
        <span class="sidebar-text force-light-text">List of Personnel</span>
      </a>
      <a href="admin_ics.html" class="flex gap-2 items-center px-3 py-2 rounded hover:bg-sidebarDark font-medium">
        <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M13 16h-1v-4h-1m-1-4h.01M12 12v.01"/></svg>
        <span class="sidebar-text force-light-text">ICS</span>
      </a>
      <a href="admin_report.html" class="flex gap-2 items-center px-3 py-2 rounded hover:bg-sidebarDark font-medium">
        <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 10V7a5 5 0 00-10 0v3M12 17v2"/></svg>
        <span class="sidebar-text force-light-text">Report</span>
      </a>
      <a href="admin_archive.html" class="flex gap-2 items-center px-3 py-2 rounded hover:bg-sidebarDark font-medium">
        <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-width="2" d="M4 4h16v16H4V4zm2 2v12h12V6H6zm4 4h4v2h-4v-2z" />
        </svg>
        <span class="sidebar-text force-light-text">Archive Data</span>
      </a>
      <a href="admin_user.html" class="flex gap-2 items-center px-3 py-2 rounded hover:bg-sidebarDark font-medium">
        <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 8a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <span class="sidebar-text force-light-text">Manage Users</span>
      </a>
      <a href="{{ route('admin.audit') }}" class="nav-item">
  <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/><circle cx="17" cy="17" r="4"/><path d="M19.5 19.5L21 21"/></svg>
  <span class="nav-label">Audit Log</span>
</a>
    </nav>

    <button id="themeToggle" class="mt-10 bg-sidebarDark hover:bg-[#20242a] w-full p-2 rounded flex items-center justify-center gap-1 force-light-text">
      <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 3v1m0 16v1m8-9h1m-17 0H3m15.364 6.364l-.707.707m-12.02-12.02l-.707.707m12.02 12.02l.707-.707m-12.02-12.02l.707-.707"/></svg>
      <span class="sidebar-text force-light-text" id="themeToggleText">Toggle Theme</span>
    </button>
  </aside>

  <!-- ================= MAIN ================= -->
  <main class="flex-1 main-bg bg-[#1a2025] dark:bg-[#1a2025] p-7 overflow-y-auto">

    <!-- Header/Search/Logout -->
    <header class="flex flex-wrap justify-between mb-8 items-center gap-4">
      <div class="relative w-80">
        <input id="searchInput" type="text" placeholder="Search by name..." class="bg-[#23272f] text-white border border-[#363b48] rounded px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-accent pr-10 transition-all force-light-text" />
        <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M21 21l-4.35-4.35M5 11a6 6 0 1112 0 6 6 0 01-12 0z"/></svg>
      </div>
      <div class="flex items-center gap-4">
        <!-- Notification Bell -->
        <button
          id="notificationBell"
          class="notification-bell relative text-cyan-400 hover:text-cyan-300 focus:outline-none force-light-text"
          aria-label="Notifications"
          type="button"
        >
          <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11c0-3.074-1.64-5.64-5-5.996V5a2 2 0 10-4 0v.004C6.64 5.36 5 7.926 5 11v3.159c0 .538-.214 1.055-.595 1.436L3 17h5m7 0v1a3 3 0 01-6 0v-1m7 0H8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="notification-badge" id="notificationBadge">1</span>
          <span class="notification-tooltip" id="notificationTooltip">
            Staff has completed emailing personnel.
          </span>
        </button>
        <button id="logoutBtn" class="text-red-400 hover:underline text-base font-semibold tracking-tight force-light-text">Logout</button>
      </div>
    </header>

    <!-- Metrics Section (Personnel) -->
    <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 gap-6 mb-7">
      <!-- Total Users Card -->
      <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2 stat-card">
        <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Total Users</div>
        <div class="flex items-end justify-between gap-3">
          <p id="totalUsers" class="text-3xl font-extrabold card-main-text">3</p>
        </div>
        <p class="text-xs card-desc">Total users managed on the platform.</p>
      </div>
      <!-- Total Renewed Card -->
      <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2 stat-card">
        <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Total Renewed</div>
        <div class="flex items-end">
          <p id="totalRenewed" class="text-3xl font-extrabold card-main-text">--</p>
        </div>
        <p class="text-xs card-desc">Personnel with up-to-date renewal.</p>
      </div>
      <!-- Within Renewal Period Card -->
      <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2 stat-card">
        <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Within Renewal Period</div>
        <div class="flex items-end">
          <p id="withinRenewal" class="text-3xl font-extrabold card-main-text">--</p>
        </div>
        <p class="text-xs card-desc">Personnel within the current renewal window.</p>
      </div>
      <!-- Expired Card -->
      <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2 stat-card">
        <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Expired</div>
        <div class="flex items-end">
          <p id="expired" class="text-3xl font-extrabold card-main-text">--</p>
        </div>
        <p class="text-xs card-desc">Personnel with expired renewal.</p>
      </div>
    </div>

    <!-- List of Personnel Table -->
    <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 mb-10 mt-10 table-card">
      <div class="flex flex-wrap items-center justify-between mb-4 gap-2">
        <h2 class="font-semibold text-base text-[#e5eaf2] tracking-tight force-light-text">List of Personnel</h2>
        <div class="flex flex-wrap gap-2 items-center ml-auto">
          <div class="flex gap-2 items-center">
            <label for="sortSelect" class="text-[#b0bac7] text-xs force-light-text">Sort by:</label>
            <select id="sortSelect" class="bg-[#23272f] text-white border border-[#363b48] rounded px-2 py-1 text-xs force-light-text">
              <option value="itemNumber-asc">Item # (Asc)</option>
              <option value="itemNumber-desc">Item # (Desc)</option>
              <option value="lastName-asc">Last Name (A-Z)</option>
              <option value="lastName-desc">Last Name (Z-A)</option>
              <option value="dateOfValidity-asc">Date of Validity (Earliest)</option>
              <option value="dateOfValidity-desc">Date of Validity (Latest)</option>
            </select>
          </div>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-xs text-left force-light-text">
          <thead>
            <tr class="border-b border-[#252b32] text-[#b0bac7] force-light-text">
              <th class="py-2 px-2 font-semibold force-light-text">Item #</th>
              <th class="py-2 px-2 font-semibold force-light-text">Date of Validity</th>
              <th class="py-2 px-2 font-semibold force-light-text">Last Name</th>
              <th class="py-2 px-2 font-semibold force-light-text">First Name</th>
              <th class="py-2 px-2 font-semibold force-light-text">Middle Name</th>
              <th class="py-2 px-2 font-semibold force-light-text">AFP Serial #</th>
              <th class="py-2 px-2 font-semibold force-light-text">Date of Birth</th>
              <th class="py-2 px-2 font-semibold force-light-text">Nomenclature of Pistol</th>
              <th class="py-2 px-2 font-semibold force-light-text">Pistol Serial #</th>
              <th class="py-2 px-2 font-semibold force-light-text">Qty Ammo</th>
            </tr>
          </thead>
          <tbody id="personnelTableBody"></tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){

  // ================= THEME TOGGLE =================
  function applyTheme() {
    const stored = localStorage.getItem("theme");
    document.body.classList.remove("light-mode");
    document.documentElement.classList.remove("dark");
    document.body.classList.remove("dark-mode");

    if(stored === "dark") {
      document.documentElement.classList.add("dark");
      document.body.classList.remove("light-mode");
      document.body.classList.add("dark-mode");
      document.querySelectorAll('.card-main-text').forEach(el => {
        el.style.color = '#33b481';
      });
      document.querySelectorAll('.card-label').forEach(el => {
        el.style.color = '#228b68';
      });
      document.querySelectorAll('.card-desc').forEach(el => {
        el.style.color = '#89e2bc';
      });
      document.querySelectorAll('.force-light-text').forEach(el => {
        el.style.color = '#e5eaf2';
      });
      document.querySelectorAll('.force-dark-text').forEach(el => {
        el.style.color = '#222';
      });
    } else {
      document.body.classList.add("light-mode");
      document.documentElement.classList.remove("dark");
      document.body.classList.remove("dark-mode");
      document.querySelectorAll('.card-main-text').forEach(el => {
        el.style.color = '#176146';
      });
      document.querySelectorAll('.card-label').forEach(el => {
        el.style.color = '#36a380';
      });
      document.querySelectorAll('.card-desc').forEach(el => {
        el.style.color = '#25775c';
      });
      document.querySelectorAll('.force-light-text').forEach(el => {
        el.style.color = '#222';
      });
      document.querySelectorAll('.force-dark-text').forEach(el => {
        el.style.color = '#25304e';
      });
    }
  }

  function toggleTheme() {
    const isDark = document.documentElement.classList.contains("dark");
    if(isDark){
      localStorage.setItem("theme", "light");
      document.body.classList.add("light-mode");
      document.documentElement.classList.remove("dark");
      document.body.classList.remove("dark-mode");
      document.querySelectorAll('.card-main-text').forEach(el => {
        el.style.color = '#176146';
      });
      document.querySelectorAll('.card-label').forEach(el => {
        el.style.color = '#36a380';
      });
      document.querySelectorAll('.card-desc').forEach(el => {
        el.style.color = '#25775c';
      });
      document.querySelectorAll('.force-light-text').forEach(el => {
        el.style.color = '#222';
      });
      document.querySelectorAll('.force-dark-text').forEach(el => {
        el.style.color = '#25304e';
      });
    } else {
      localStorage.setItem("theme", "dark");
      document.body.classList.remove("light-mode");
      document.documentElement.classList.add("dark");
      document.body.classList.add("dark-mode");
      document.querySelectorAll('.card-main-text').forEach(el => {
        el.style.color = '#33b481';
      });
      document.querySelectorAll('.card-label').forEach(el => {
        el.style.color = '#228b68';
      });
      document.querySelectorAll('.card-desc').forEach(el => {
        el.style.color = '#89e2bc';
      });
      document.querySelectorAll('.force-light-text').forEach(el => {
        el.style.color = '#e5eaf2';
      });
      document.querySelectorAll('.force-dark-text').forEach(el => {
        el.style.color = '#222';
      });
    }
  }

  applyTheme();

  document.getElementById("themeToggle").addEventListener("click", function() {
    toggleTheme();
    const textSpan = document.getElementById("themeToggleText");
    if(document.body.classList.contains("light-mode")) {
      textSpan.innerText = "Switch to Dark Mode";
    } else {
      textSpan.innerText = "Switch to Light Mode";
    }
  });

  const textSpan = document.getElementById("themeToggleText");
  if(document.body.classList.contains("light-mode")) {
    textSpan.innerText = "Switch to Dark Mode";
  } else {
    textSpan.innerText = "Switch to Light Mode";
  }

  // ================= SIDEBAR =================
  let collapsed = false;
  document.getElementById("sidebarCloseBtn").addEventListener("click", function(){
    collapsed = !collapsed;
    document.getElementById("sidebar").classList.toggle("sidebar-collapsed");
  });

  // ================= DATA =================
  const personnel = [
    {
      itemNumber: 1,
      dateOfValidity: "2025-12-15",
      rank: "CPT",
      lastName: "Santos",
      firstName: "Juan",
      middleName: "Dela Cruz",
      afpSerialNumber: "A123456",
      afosMos: "11A",
      branch: "Army",
      dateOfBirth: "1985-06-14",
      pistolNomenclature: "Glock 17",
      pistolSerialNumber: "GLK170001",
      qtyAmmo: 21,
      unit: "1ID"
    },
    {
      itemNumber: 2,
      dateOfValidity: "2026-03-10",
      rank: "LTC",
      lastName: "Garcia",
      firstName: "Maria",
      middleName: "Santos",
      afpSerialNumber: "B654321",
      afosMos: "21B",
      branch: "Air Force",
      dateOfBirth: "1979-11-23",
      pistolNomenclature: "Beretta 92",
      pistolSerialNumber: "BRT920112",
      qtyAmmo: 15,
      unit: "2AFW"
    },
    {
      itemNumber: 3,
      dateOfValidity: "2024-08-22",
      rank: "SGT",
      lastName: "Dela Cruz",
      firstName: "Pedro",
      middleName: "Reyes",
      afpSerialNumber: "C999888",
      afosMos: "12C",
      branch: "Navy",
      dateOfBirth: "1991-04-07",
      pistolNomenclature: "Colt 1911",
      pistolSerialNumber: "CLT111223",
      qtyAmmo: 7,
      unit: "NAVFOR"
    }
  ];

  const totalUsers = personnel.length;
  document.getElementById("totalUsers").innerText = totalUsers;
  document.getElementById("totalRenewed").innerText = "--";
  document.getElementById("withinRenewal").innerText = "--";
  document.getElementById("expired").innerText = "--";

  const personnelTableBody = document.getElementById("personnelTableBody");

  let currentSort = "itemNumber-asc";

  function sortPersonnel(list, sortBy) {
    const [key, dir] = sortBy.split("-");
    let sorted = list.slice();
    sorted.sort((a, b) => {
      let aVal = a[key];
      let bVal = b[key];
      if (key === "itemNumber" || key === "qtyAmmo") {
        aVal = Number(aVal);
        bVal = Number(bVal);
      } else if (key === "dateOfValidity" || key === "dateOfBirth") {
        // date string
      } else {
        aVal = (aVal || "").toString().toLowerCase();
        bVal = (bVal || "").toString().toLowerCase();
      }
      if (aVal < bVal) return dir === "asc" ? -1 : 1;
      if (aVal > bVal) return dir === "asc" ? 1 : -1;
      return 0;
    });
    return sorted;
  }

  function renderPersonnelTable() {
    const nameFilter = (document.getElementById("searchInput")?.value || "").trim().toLowerCase();
    let filtered = personnel.filter(p => {
      const nameMatch = (
        p.firstName.toLowerCase().includes(nameFilter) ||
        p.middleName.toLowerCase().includes(nameFilter) ||
        p.lastName.toLowerCase().includes(nameFilter)
      );
      return nameMatch;
    });

    filtered = sortPersonnel(filtered, currentSort);

    personnelTableBody.innerHTML = "";
    if (filtered.length === 0) {
      personnelTableBody.innerHTML = `<tr><td colspan="10" class="text-center py-4 text-gray-400 force-light-text">No data found.</td></tr>`;
      return;
    }
    filtered.forEach(row => {
      personnelTableBody.innerHTML += `
        <tr>
          <td class="py-2 px-2 force-light-text">${row.itemNumber}</td>
          <td class="py-2 px-2 force-light-text">${row.dateOfValidity}</td>
          <td class="py-2 px-2 force-light-text">${row.lastName}</td>
          <td class="py-2 px-2 force-light-text">${row.firstName}</td>
          <td class="py-2 px-2 force-light-text">${row.middleName}</td>
          <td class="py-2 px-2 force-light-text">${row.afpSerialNumber}</td>
          <td class="py-2 px-2 force-light-text">${row.dateOfBirth}</td>
          <td class="py-2 px-2 force-light-text">${row.pistolNomenclature}</td>
          <td class="py-2 px-2 force-light-text">${row.pistolSerialNumber}</td>
          <td class="py-2 px-2 force-light-text">${row.qtyAmmo}</td>
        </tr>
      `;
    });
  }
  renderPersonnelTable();

  document.getElementById("searchInput").addEventListener("input", renderPersonnelTable);
  document.getElementById("sortSelect").addEventListener("change", function(e){
    currentSort = e.target.value;
    renderPersonnelTable();
  });

  // ========= Notification Bell Logic =========
  const bell = document.getElementById('notificationBell');
  const badge = document.getElementById('notificationBadge');
  let bellHasUnread = true;

  function updateBell() {
    if (bellHasUnread) {
      bell.classList.add('has-unread');
      badge.style.display = 'inline-block';
      badge.innerText = '1';
      document.getElementById('notificationTooltip').innerText = "Staff has completed emailing personnel.";
    } else {
      bell.classList.remove('has-unread');
      badge.style.display = 'none';
      document.getElementById('notificationTooltip').innerText = "No new notifications.";
    }
  }

  updateBell();

  bell.addEventListener('click', function() {
    if (bellHasUnread) {
      bellHasUnread = false;
      updateBell();
    }
  });

});
</script>

<style>
.sidebar-collapsed { width: 64px !important; }
.sidebar-collapsed .sidebar-text { display: none; }
.sidebar-collapsed .sidebar-main-icon { margin: 0 auto; }
#sidebar { transition: width 0.3s; }
</style>