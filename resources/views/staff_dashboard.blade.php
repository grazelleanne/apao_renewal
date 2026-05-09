<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Staff Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: { sidebarBg: '#181c21', sidebarDark: '#23272f', mainBg: '#1a2025', accent: '#3ec6ff' },
          fontFamily: { inter: ['Inter', 'system-ui', 'sans-serif'] }
        }
      }
    }
  </script>
  <style>
    /* ===== SIDEBAR ===== */
    #sidebar{width:240px;min-width:64px;background:#181c21;border-right:1px solid #23272f;display:flex;flex-direction:column;padding:16px 12px;transition:width 0.28s cubic-bezier(.4,0,.2,1);overflow:hidden;position:sticky;top:0;height:100vh;}
    #sidebar.sidebar-collapsed{width:64px;}
    .sb-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;min-height:40px;position:relative;}
    #sidebar.sidebar-collapsed .sb-top{justify-content:center;}
    .sb-logo{display:flex;align-items:center;gap:10px;overflow:hidden;flex:1;}
    .sb-logo img{width:38px;height:38px;border-radius:50%;border:2px solid #3ec6ff;object-fit:cover;flex-shrink:0;background:#23272f;}
    .sb-logo-text{color:#e5eaf2;font-weight:700;font-size:1rem;white-space:nowrap;transition:opacity 0.2s,width 0.2s;overflow:hidden;}
    #sidebar.sidebar-collapsed .sb-logo-text{opacity:0;width:0;}
    .sb-toggle{background:transparent;border:none;color:#94a3b8;cursor:pointer;padding:6px;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background 0.15s,color 0.15s;}
    .sb-toggle:hover{background:#23272f;color:#e5eaf2;}
    #sidebar.sidebar-collapsed .sb-toggle{position:absolute;top:0;left:50%;transform:translateX(-50%);}
    #sidebar.sidebar-collapsed .sb-logo{flex:0;}
    nav.sb-nav{flex:1;display:flex;flex-direction:column;gap:2px;}
    .nav-item{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;color:#94a3b8;text-decoration:none;font-size:0.85rem;font-weight:500;white-space:nowrap;transition:background 0.15s,color 0.15s;overflow:hidden;cursor:pointer;border:none;background:transparent;width:100%;text-align:left;}
    .nav-item:hover{background:#23272f;color:#e5eaf2;}
    .nav-item.active{background:#23272f;color:#e5eaf2;}
    .nav-item svg{width:20px;height:20px;flex-shrink:0;}
    .nav-label{transition:opacity 0.15s,width 0.15s;overflow:hidden;white-space:nowrap;}
    #sidebar.sidebar-collapsed .nav-label{opacity:0;width:0;}
    #sidebar.sidebar-collapsed .nav-item{justify-content:center;padding:9px 0;gap:0;}
    .sb-bottom{padding-top:12px;border-top:1px solid #23272f;display:flex;justify-content:center;}
    .theme-btn{background:#23272f;border:none;color:#94a3b8;cursor:pointer;padding:8px;border-radius:50%;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;}
    .theme-btn:hover{background:#2d3340;color:#e5eaf2;}

    /* NOTIFICATION */
    .notification-bell{position:relative;cursor:pointer;outline:none;transition:color 0.2s ease;}
    .notification-badge{position:absolute;top:-4px;right:-4px;background:#ef4444;color:white;font-weight:bold;border-radius:50%;font-size:0.62rem;min-width:17px;height:17px;display:none;align-items:center;justify-content:center;border:2px solid #1a2025;animation:bell-pop 0.3s ease-out;}
    .notification-bell.has-unread .notification-badge{display:flex;}
    @keyframes bell-pop{0%{transform:scale(0);opacity:0}50%{transform:scale(1.2)}100%{transform:scale(1);opacity:1}}
    #notifDropdown{display:none;position:absolute;top:calc(100% + 10px);right:0;width:320px;background:#23272f;border:1px solid #363b48;border-radius:12px;box-shadow:0 12px 32px rgba(0,0,0,0.4);z-index:200;overflow:hidden;}
    #notifDropdown.open{display:block;animation:fadeDown 0.18s ease;}
    @keyframes fadeDown{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
    .notif-header{padding:12px 16px;border-bottom:1px solid #363b48;display:flex;justify-content:space-between;align-items:center;font-size:0.8rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;}
    .notif-mark-read{font-size:0.72rem;color:#3ec6ff;cursor:pointer;font-weight:600;text-transform:none;letter-spacing:0;}
    .notif-mark-read:hover{text-decoration:underline;}
    .notif-list{max-height:340px;overflow-y:auto;}
    .notif-list::-webkit-scrollbar{width:4px;}
    .notif-list::-webkit-scrollbar-track{background:#1a2025;}
    .notif-list::-webkit-scrollbar-thumb{background:#363b48;border-radius:4px;}
    .notif-item{padding:12px 16px;border-bottom:1px solid #2e333d;display:flex;gap:10px;align-items:flex-start;font-size:0.8rem;color:#cbd5e0;transition:background 0.15s;}
    .notif-item:last-child{border-bottom:none;}
    .notif-item.unread{background:#1c2631;}
    .notif-item:hover{background:#1a2025;}
    .notif-icon{flex-shrink:0;margin-top:2px;}
    .notif-content{flex:1;min-width:0;}
    .notif-title{font-weight:700;font-size:0.78rem;margin-bottom:2px;}
    .notif-title.expired{color:#fc8181;}
    .notif-title.within_renewal{color:#f6e05e;}
    .notif-title.renewed{color:#68d391;}
    .notif-message{color:#94a3b8;line-height:1.4;font-size:0.75rem;}
    .notif-time{color:#4b5563;font-size:0.7rem;margin-top:4px;}
    .notif-dot{width:7px;height:7px;border-radius:50%;flex-shrink:0;margin-top:5px;}
    .notif-dot.expired{background:#fc8181;}
    .notif-dot.within_renewal{background:#f6e05e;}
    .notif-dot.renewed{background:#68d391;}
    .notif-dot.read{background:#4b5563;}
    .notif-empty{padding:24px 16px;text-align:center;color:#4b5563;font-size:0.8rem;}
    .notif-footer{padding:10px 16px;border-top:1px solid #363b48;text-align:center;font-size:0.72rem;color:#4b5563;}

    /* PAGES */
    .page-section{display:none;}
    .page-section.active{display:block;}

    /* BADGES */
    .badge{display:inline-block;padding:2px 8px;border-radius:999px;font-size:0.7rem;font-weight:600;}
    .badge-renewed{background:#0d3325;color:#33b481;}
    .badge-within{background:#2d2a0a;color:#ecc94b;}
    .badge-expired{background:#2d0a0a;color:#fc8181;}
    .badge-pending{background:#1a1a2e;color:#94a3b8;}
    .badge-new{background:#0a1f3a;color:#3ec6ff;}

    .card-main-text{color:#33b481!important;font-weight:bold;}
    .card-label{color:#228b68!important;font-weight:600;}
    .card-desc{color:#89e2bc!important;}
    .force-light-text{color:#e5eaf2;}

    /* SPINNING */
    @keyframes spin{to{transform:rotate(360deg);}}
    .saving-spinner{display:inline-block;width:10px;height:10px;border:2px solid #3ec6ff;border-top-color:transparent;border-radius:50%;animation:spin 0.6s linear infinite;vertical-align:middle;margin-left:4px;}

    /* NOTIFY MODAL */
    .notify-modal-overlay{position:fixed;inset:0;background:rgba(10,14,20,0.80);z-index:1000;display:none;align-items:center;justify-content:center;padding:1rem;animation:fadeIn 0.15s ease;}
    @keyframes fadeIn{from{opacity:0}to{opacity:1}}
    .notify-modal-box{background:#1a2330;border:1px solid #2e3d52;border-radius:14px;padding:1.6rem;width:min(500px,94vw);box-shadow:0 24px 48px rgba(0,0,0,0.5);position:relative;animation:slideUp 0.18s ease;}
    @keyframes slideUp{from{transform:translateY(16px);opacity:0}to{transform:translateY(0);opacity:1}}
    .notify-modal-close{position:absolute;right:1rem;top:1rem;background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer;line-height:1;transition:color 0.15s;}
    .notify-modal-close:hover{color:#e5eaf2;}
    .notify-input{width:100%;background:#111827;color:#e5eaf2;border:1px solid #2e3748;border-radius:7px;padding:0.55rem 0.75rem;font-size:0.85rem;outline:none;box-sizing:border-box;transition:border-color 0.18s;font-family:inherit;}
    .notify-input:focus{border-color:#3ec6ff;}
    .notify-label{display:block;font-size:0.72rem;font-weight:700;color:#64748b;margin-bottom:0.3rem;text-transform:uppercase;letter-spacing:0.06em;}
    .notify-send-btn{background:#e53e3e;color:#fff;border:none;border-radius:7px;padding:0.5rem 1.2rem;font-size:0.85rem;font-weight:700;cursor:pointer;transition:background 0.18s;}
    .notify-send-btn:hover{background:#c53030;}
    .notify-send-btn:disabled{opacity:0.6;cursor:not-allowed;}
    .notify-cancel-btn{background:transparent;color:#94a3b8;border:1px solid #2e3748;border-radius:7px;padding:0.5rem 1rem;font-size:0.85rem;font-weight:600;cursor:pointer;transition:all 0.15s;}
    .notify-cancel-btn:hover{background:#1e2a3a;color:#e5eaf2;}
    .notify-within-btn{background:#92400e;color:#fef3c7;border:none;border-radius:7px;padding:0.5rem 1.2rem;font-size:0.85rem;font-weight:700;cursor:pointer;transition:background 0.18s;}
    .notify-within-btn:hover{background:#b45309;}

    /* REGISTER MODAL */
    .register-modal-overlay{position:fixed;inset:0;background:rgba(10,14,20,0.85);z-index:1000;display:none;align-items:center;justify-content:center;padding:1rem;}
    .register-modal-box{background:#1a2330;border:1px solid #2e3d52;border-radius:14px;padding:1.6rem;width:min(760px,96vw);max-height:90vh;overflow-y:auto;box-shadow:0 24px 48px rgba(0,0,0,0.5);position:relative;animation:slideUp 0.18s ease;}
    .register-modal-close{position:absolute;right:1rem;top:1rem;background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer;line-height:1;transition:color 0.15s;}
    .register-modal-close:hover{color:#e5eaf2;}
    .reg-input{width:100%;background:#111827;color:#e5eaf2;border:1px solid #2e3748;border-radius:7px;padding:0.5rem 0.7rem;font-size:0.85rem;outline:none;box-sizing:border-box;transition:border-color 0.18s;font-family:inherit;}
    .reg-input:focus{border-color:#3ec6ff;}
    .reg-label{display:block;font-size:0.72rem;font-weight:700;color:#64748b;margin-bottom:0.28rem;text-transform:uppercase;letter-spacing:0.05em;}
    .reg-section{background:#0d1420;border:1px solid #1e2d42;border-radius:9px;padding:1rem;margin-bottom:1rem;}
    .reg-section-title{font-size:0.7rem;font-weight:700;color:#3ec6ff;text-transform:uppercase;letter-spacing:0.09em;margin-bottom:0.7rem;}
    .reg-field-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:0.65rem 0.85rem;}
    .reg-field-grid .span-2{grid-column:1/-1;}
    .reg-submit-btn{background:#3ec6ff;color:#0a1520;border:none;border-radius:8px;padding:0.55rem 1.4rem;font-size:0.87rem;font-weight:800;cursor:pointer;transition:background 0.18s;}
    .reg-submit-btn:hover{background:#71dbff;}
    .reg-submit-btn:disabled{opacity:0.6;cursor:not-allowed;}
    .reg-cancel-btn{background:transparent;color:#94a3b8;border:1px solid #2e3748;border-radius:8px;padding:0.55rem 1.1rem;font-size:0.87rem;font-weight:600;cursor:pointer;transition:all 0.15s;}
    .reg-cancel-btn:hover{background:#1e2a3a;color:#e5eaf2;}

    /* ===== EMAIL GENERATE SECTION ===== */
    .email-section{background:#0a1628;border:1px solid #1a3a5c;border-radius:9px;padding:1rem;margin-bottom:1rem;}
    .email-section-title{font-size:0.7rem;font-weight:700;color:#3ec6ff;text-transform:uppercase;letter-spacing:0.09em;margin-bottom:0.55rem;display:flex;align-items:center;gap:6px;}
    .email-manual-row{margin-bottom:0.7rem;}
    .email-divider{display:flex;align-items:center;gap:8px;margin:0.65rem 0;color:#374151;font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;}
    .email-divider::before,.email-divider::after{content:'';flex:1;height:1px;background:#1e2d42;}
    .email-gen-controls{display:flex;flex-wrap:wrap;align-items:center;gap:0.4rem;margin-bottom:0.5rem;}
    .email-fmt-btn{background:#0d2240;color:#7dd3fc;border:1px solid #1e4a7a;border-radius:5px;padding:3px 9px;font-size:0.71rem;font-weight:700;cursor:pointer;transition:all 0.15s;line-height:1.5;}
    .email-fmt-btn.active{background:#1a4a8a;color:#3ec6ff;border-color:#3ec6ff;}
    .email-fmt-btn:hover{background:#153366;}
    .email-domain-row{display:flex;align-items:center;gap:0.5rem;margin-bottom:0.55rem;flex-wrap:wrap;}
    .email-domain-label{font-size:0.72rem;color:#64748b;font-weight:600;white-space:nowrap;}
    .email-domain-input{background:#111827;color:#e5eaf2;border:1px solid #2e3748;border-radius:5px;padding:0.3rem 0.5rem;font-size:0.78rem;outline:none;font-family:monospace;width:170px;transition:border-color 0.18s;}
    .email-domain-input:focus{border-color:#3ec6ff;}
    .email-gen-btn{background:#1a4a8a;color:#7dd3fc;border:1px solid #3ec6ff;border-radius:5px;padding:4px 13px;font-size:0.75rem;font-weight:700;cursor:pointer;transition:all 0.15s;white-space:nowrap;}
    .email-gen-btn:hover{background:#1f5eae;}
    .email-preview-wrap{display:flex;align-items:center;gap:0.5rem;}
    .email-preview{flex:1;background:#060e18;border:1px solid #1a3a5c;border-radius:6px;padding:0.45rem 0.7rem;font-size:0.8rem;font-family:monospace;word-break:break-all;min-height:2rem;line-height:1.6;color:#7dd3fc;transition:background 0.18s;}
    .email-preview.empty{color:#374151;font-style:italic;font-family:inherit;font-size:0.75rem;}
    .email-use-btn{background:#0d3325;color:#33b481;border:1px solid #1a5c3a;border-radius:5px;padding:4px 10px;font-size:0.72rem;font-weight:700;cursor:pointer;transition:all 0.15s;white-space:nowrap;display:none;}
    .email-use-btn:hover{background:#154d32;}

    /* CHART */
    .chart-legend{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:12px;}
    .chart-legend-item{display:flex;align-items:center;gap:6px;font-size:0.72rem;color:#94a3b8;}
    .chart-legend-dot{width:10px;height:10px;border-radius:2px;flex-shrink:0;}

    /* ===== LIGHT MODE ===== */
    body.light-mode{background:#f1f5fa!important;color:#1e293b!important;}
    body.light-mode .main-bg,body.light-mode main{background:#f1f5fa!important;}
    body.light-mode .bg-\[\#23272f\],body.light-mode .bg-\[\#1d232d\]{background-color:#ffffff!important;border:1px solid #e2e8f0!important;box-shadow:0 1px 4px rgba(0,0,0,0.06)!important;}
    body.light-mode table td{background:#ffffff!important;color:#1e293b!important;border-color:#e5e7eb!important;}
    body.light-mode table th{background:#f1f5f9!important;color:#475569!important;border-color:#e5e7eb!important;}
    body.light-mode table tbody tr:hover td{background:#f8fafc!important;}
    body.light-mode #sidebar{background:#f7fafc!important;border-color:#e2e8f0!important;}
    body.light-mode .nav-item{color:#64748b!important;}
    body.light-mode .nav-item:hover,body.light-mode .nav-item.active{background:#e8edf5!important;color:#1e293b!important;}
    body.light-mode .sb-logo-text{color:#1e293b!important;}
    body.light-mode .sb-bottom{border-color:#e2e8f0!important;}
    body.light-mode .theme-btn{background:#e8edf5!important;color:#64748b!important;}
    body.light-mode .card-main-text{color:#0d6641!important;}
    body.light-mode .card-label{color:#1a7a55!important;}
    body.light-mode .card-desc{color:#2d8a65!important;}
    body.light-mode .force-light-text{color:#1e293b!important;}
    body.light-mode input,body.light-mode select,body.light-mode textarea{background:#f8fafc!important;color:#1e293b!important;border-color:#cbd5e1!important;}
    body.light-mode #searchInput{background:#f0f4f9!important;color:#1e293b!important;border-color:#cbd5e1!important;}
    body.light-mode .badge-new{background:#dbeafe!important;color:#1e40af!important;}
    body.light-mode .notification-bell{color:#0284c7!important;}
    body.light-mode #notifDropdown{background:#ffffff!important;border-color:#d0d7e4!important;}
    body.light-mode .notif-item.unread{background:#eff6ff!important;}
    body.light-mode .reg-input{background:#f8fafc!important;color:#1e293b!important;border-color:#cbd5e1!important;}
    body.light-mode .reg-section{background:#f1f5f9!important;border-color:#e2e8f0!important;}
    body.light-mode .reg-label{color:#475569!important;}
    body.light-mode .notify-modal-box,.light-mode .register-modal-box{background:#ffffff!important;border-color:#d1d9e6!important;color:#1e293b!important;}
    body.light-mode .notify-input{background:#f8fafc!important;color:#1f2937!important;border-color:#cbd5e1!important;}
    body.light-mode .notify-label{color:#475569!important;}
    body.light-mode .email-section{background:#eff6ff!important;border-color:#bfdbfe!important;}
    body.light-mode .email-preview{background:#dbeafe!important;color:#1e40af!important;border-color:#93c5fd!important;}
    body.light-mode .email-fmt-btn{background:#dbeafe!important;color:#1e40af!important;border-color:#93c5fd!important;}
    body.light-mode .email-fmt-btn.active{background:#bfdbfe!important;border-color:#3b82f6!important;}
    body.light-mode .email-domain-input{background:#f8fafc!important;color:#1e293b!important;border-color:#93c5fd!important;}
    body.light-mode .quick-nav{background:#ffffff!important;border:1px solid #e2e8f0!important;}
    body.light-mode .quick-nav:hover{background:#f0f4f9!important;}

    /* NEW STATUS BANNER */
    .new-status-banner{background:linear-gradient(90deg,#0a1f3a 0%,#0d2d4a 100%);border:1px solid #1a4a7a;border-radius:8px;padding:10px 14px;margin-bottom:10px;display:flex;align-items:center;gap:8px;font-size:0.78rem;color:#7dd3fc;}

    /* ICS styles */
    .ics-paper{width:min(860px,100%);min-height:860px;background:#fff;border-radius:10px;border:1px solid #d6dde8;box-shadow:0 12px 36px rgba(0,0,0,0.25);overflow:hidden;}
    .ics-paper-grid{min-height:860px;padding:18px 16px 14px 16px;background-color:#fff;background-image:linear-gradient(to right,rgba(21,33,52,0.07) 1px,transparent 1px),linear-gradient(to bottom,rgba(21,33,52,0.07) 1px,transparent 1px);background-size:48px 24px;}
    .ics-header-row{display:flex;align-items:flex-start;gap:6px;}
    .ics-doc-header{flex:1;text-align:center;color:#141b2c;}
    .ics-doc-header .small{font-size:0.88rem;line-height:1.25;font-weight:700;}
    .ics-doc-header .tiny{font-size:0.8rem;line-height:1.25;}
    .ics-doc-header .main-title{font-size:1.85rem;line-height:1.12;margin-top:0.4rem;font-weight:800;letter-spacing:0.02em;}
    .ics-logo{width:70px;height:70px;object-fit:cover;border-radius:9999px;border:2px solid #1e8b46;background:#f8fafc;margin:0 auto 6px auto;display:block;}
    .ics-photo-2x2{width:152px;min-width:152px;height:152px;border:2px solid #202a39;background:#f0f4f8;border-radius:4px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;align-self:flex-start;}
    .ics-photo-2x2 img{width:100%;height:100%;object-fit:cover;}
    .ics-meta{width:100%;border-collapse:collapse;margin-top:0.7rem;margin-bottom:0.65rem;}
    .ics-meta td{border:1px solid #1f2938;font-size:0.79rem;padding:0.3rem 0.4rem;color:#111827;}
    .ics-meta .label{font-weight:700;text-align:right;width:20%;background:#f6f9fc;}
    .ics-meta .value{font-weight:700;width:30%;}
    .ics-main-table{width:100%;border-collapse:collapse;table-layout:fixed;margin-top:0.35rem;}
    .ics-main-table th,.ics-main-table td{border:1px solid #1f2938;font-size:0.76rem;color:#101826;padding:0.2rem 0.28rem;vertical-align:top;}
    .ics-main-table th{background:#f1f6fb;font-weight:800;text-align:center;}
    .ics-signatures{width:100%;margin-top:0.6rem;border-collapse:collapse;table-layout:fixed;}
    .ics-signatures td{border:1px solid #1f2938;min-height:128px;height:128px;vertical-align:top;padding:0.24rem 0.32rem;color:#101826;font-size:0.74rem;}
    .ics-sign-wrap{height:100%;display:flex;flex-direction:column;justify-content:space-between;}
    .ics-sign-name{text-align:center;font-weight:800;font-size:0.82rem;margin-top:0.8rem;text-transform:uppercase;}
    .ics-sign-sub{text-align:center;font-size:0.72rem;color:#1f2937;font-weight:600;}
    .ics-sign-date{text-align:center;font-size:0.75rem;font-weight:700;margin-bottom:0.2rem;}
    .ics-side-box{background:#1e2430;border:1px solid #2e3748;border-radius:10px;padding:1.2rem 1rem;margin-bottom:1rem;}
    .ics-side-title{color:#94a3b8;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.85rem;}
    .ics-mini-input{width:100%;background:#141820;color:#e5eaf2;border:1px solid #2e3748;border-radius:5px;padding:0.38rem 0.55rem;font-size:0.82rem;outline:none;margin-top:0.22rem;transition:border 0.18s;}
    .ics-mini-input:focus{border-color:#3ec6ff;}
    .ics-label{display:block;font-size:0.75rem;color:#64748b;font-weight:600;margin-top:0.55rem;}
    .ics-btn-primary{background:#3ec6ff;color:#0a0e14;border-radius:6px;font-weight:700;font-size:0.82rem;padding:0.42rem 1rem;border:none;cursor:pointer;width:100%;transition:background 0.18s;}
    .ics-btn-primary:hover{background:#71dbff;}
    .ics-btn-secondary{background:#1e2430;color:#94a3b8;border-radius:6px;font-weight:600;font-size:0.82rem;padding:0.42rem 1rem;border:1px solid #2e3748;cursor:pointer;width:100%;margin-top:0.5rem;transition:background 0.18s;}
    .ics-btn-secondary:hover{background:#252d3d;}
    .ics-sig-box{border:1.5px dashed #2e3748;border-radius:6px;background:#141820;min-height:40px;margin-top:0.5rem;margin-bottom:0.3rem;color:#4b5a72;display:flex;align-items:center;justify-content:center;font-size:0.8rem;}
    .ics-photo-preview{border-radius:8px;border:2px dashed #2e3748;background:#141820;aspect-ratio:1/1;width:120px;margin:0 auto 0.75rem auto;display:flex;align-items:center;justify-content:center;overflow:hidden;}
    .ics-photo-preview img{width:100%;height:100%;object-fit:cover;}
    @media(max-width:1050px){#ics-layout{flex-direction:column!important;}#ics-panel{width:100%!important;min-width:unset!important;}}
    @media print{#sidebar,.no-print{display:none!important;}body{background:white!important;}#page-ics .ics-paper{box-shadow:none!important;}#ics-panel{display:none!important;}}
  </style>
</head>
<body class="min-h-screen font-inter main-bg bg-[#1a2025]">
<div class="flex min-h-screen">

  {{-- ===== SIDEBAR ===== --}}
  <aside id="sidebar">
    <div class="sb-top">
      <div class="sb-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.src=''">
        <span class="sb-logo-text">Staff</span>
      </div>
      <button class="sb-toggle" id="sidebarToggleBtn" title="Toggle sidebar">
        <svg id="sb-icon-menu" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        <svg id="sb-icon-close" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <nav class="sb-nav" id="mainNav">
      <button data-page="dashboard" class="nav-link nav-item active">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        <span class="nav-label">Dashboard</span>
      </button>
      <button data-page="personnel" class="nav-link nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        <span class="nav-label">List of Personnel</span>
      </button>
      <button data-page="ics" class="nav-link nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
        <span class="nav-label">ICS</span>
      </button>
      <button data-page="report" class="nav-link nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
        <span class="nav-label">Report</span>
      </button>
      <button data-page="archive" class="nav-link nav-item">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 8v13H3V8"/><path d="M23 3H1v5h22V3z"/><path d="M10 12h4"/></svg>
        <span class="nav-label">Archive Data</span>
      </button>
    </nav>
    <div class="sb-bottom">
      <button class="theme-btn" id="themeToggle" title="Toggle theme">
        <svg id="icon-sun" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        <svg id="icon-moon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none"><path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z"/></svg>
      </button>
    </div>
  </aside>

  <main class="flex-1 main-bg bg-[#1a2025] p-7 overflow-y-auto">

    {{-- HEADER --}}
    <header class="flex flex-wrap justify-between mb-8 items-center gap-4">
      <div class="relative w-80">
        <input id="searchInput" type="text" placeholder="Search by name..."
          class="bg-[#23272f] text-white border border-[#363b48] rounded px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-accent pr-10 force-light-text" />
        <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M21 21l-4.35-4.35M5 11a6 6 0 1112 0 6 6 0 01-12 0z"/></svg>
      </div>
      <div class="flex items-center gap-4">
        <span class="text-sm force-light-text opacity-70">Welcome, <strong>{{ $user->name }}</strong></span>
        <div class="relative" id="notifWrapper">
          <button id="notificationBell" class="notification-bell text-cyan-400 focus:outline-none" aria-label="Notifications" type="button">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11c0-3.074-1.64-5.64-5-5.996V5a2 2 0 10-4 0v.004C6.64 5.36 5 7.926 5 11v3.159c0 .538-.214 1.055-.595 1.436L3 17h5m7 0v1a3 3 0 01-6 0v-1m7 0H8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="notification-badge" id="notificationBadge">0</span>
          </button>
          <div id="notifDropdown">
            <div class="notif-header"><span>Notifications</span><span class="notif-mark-read" id="markAllRead">Mark all read</span></div>
            <div class="notif-list" id="notifList"><div class="notif-empty">Loading notifications...</div></div>
            <div class="notif-footer" id="notifFooter">Auto-refreshes every 30 seconds</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
          @csrf
          <button type="submit" class="text-red-400 hover:underline text-base font-semibold tracking-tight">Logout</button>
        </form>
      </div>
    </header>

    {{-- ===== DASHBOARD PAGE ===== --}}
    <div id="page-dashboard" class="page-section active">
      <div class="grid lg:grid-cols-6 md:grid-cols-3 grid-cols-2 gap-6 mb-7">
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2">
          <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Total Personnel</div>
          <p id="totalPersonnel" class="text-3xl font-extrabold card-main-text">--</p>
          <p class="text-xs card-desc">All personnel records.</p>
        </div>
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2">
          <div class="text-xs uppercase font-semibold tracking-wide mb-1" style="color:#1a6090!important;">New</div>
          <p id="totalNew" class="text-3xl font-extrabold" style="color:#3ec6ff!important;">--</p>
          <p class="text-xs" style="color:#7dd3fc!important;">Awaiting admin inspection.</p>
        </div>
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2">
          <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Renewed</div>
          <p id="totalRenewed" class="text-3xl font-extrabold card-main-text">--</p>
          <p class="text-xs card-desc">Approved as renewed.</p>
        </div>
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2">
          <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Within Renewal</div>
          <p id="withinRenewal" class="text-3xl font-extrabold card-main-text">--</p>
          <p class="text-xs card-desc">Within renewal period.</p>
        </div>
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2">
          <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Expired</div>
          <p id="expired" class="text-3xl font-extrabold card-main-text">--</p>
          <p class="text-xs card-desc">Approved as expired.</p>
        </div>
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 flex flex-col gap-2">
          <div class="text-xs uppercase font-semibold card-label tracking-wide mb-1">Pending</div>
          <p id="pending" class="text-3xl font-extrabold card-main-text">--</p>
          <p class="text-xs card-desc">Awaiting admin approval.</p>
        </div>
      </div>

      <div class="grid lg:grid-cols-2 gap-6 mb-7">
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10">
          <h3 class="font-semibold text-base force-light-text tracking-tight mb-3">Approval Status Breakdown</h3>
          <div class="chart-legend">
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#3ec6ff;"></span>New</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#33b481;"></span>Renewed</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#ecc94b;"></span>Within Renewal</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#e53e3e;"></span>Expired</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#64748b;"></span>Pending</span>
          </div>
          <div class="relative" style="height:220px;"><canvas id="lineChart"></canvas></div>
        </div>
        <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10">
          <h3 class="font-semibold text-base force-light-text tracking-tight mb-3">Personnel Distribution</h3>
          <div class="chart-legend">
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#3ec6ff;"></span>New</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#33b481;"></span>Renewed</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#ecc94b;"></span>Within Renewal</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#e53e3e;"></span>Expired</span>
            <span class="chart-legend-item"><span class="chart-legend-dot" style="background:#64748b;"></span>Pending</span>
          </div>
          <div class="relative" style="height:220px;"><canvas id="pieChart"></canvas></div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-7">
        <button data-page="personnel" class="quick-nav bg-[#23272f] rounded-lg p-5 text-left hover:bg-[#2a3040] transition-colors shadow shadow-black/10">
          <div class="flex items-center gap-3 mb-2"><div class="w-9 h-9 rounded-lg bg-[#0d2d3a] flex items-center justify-center"><svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5M12 12a4 4 0 100-8 4 4 0 000 8z"/></svg></div><span class="font-semibold force-light-text">List of Personnel</span></div>
          <p class="text-xs card-desc">View and register new personnel records.</p>
        </button>
        <button data-page="report" class="quick-nav bg-[#23272f] rounded-lg p-5 text-left hover:bg-[#2a3040] transition-colors shadow shadow-black/10">
          <div class="flex items-center gap-3 mb-2"><div class="w-9 h-9 rounded-lg bg-[#1a2d1a] flex items-center justify-center"><svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 17H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v10a2 2 0 01-2 2h-2M9 17v4h6v-4M9 17h6"/></svg></div><span class="font-semibold force-light-text">Report</span></div>
          <p class="text-xs card-desc">Generate and export renewal reports.</p>
        </button>
        <button data-page="archive" class="quick-nav bg-[#23272f] rounded-lg p-5 text-left hover:bg-[#2a3040] transition-colors shadow shadow-black/10">
          <div class="flex items-center gap-3 mb-2"><div class="w-9 h-9 rounded-lg bg-[#2d1a0a] flex items-center justify-center"><svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg></div><span class="font-semibold force-light-text">Archive Data</span></div>
          <p class="text-xs card-desc">Access archived personnel and records.</p>
        </button>
      </div>
    </div>

    {{-- ===== LIST OF PERSONNEL PAGE ===== --}}
    <div id="page-personnel" class="page-section">
      <div class="new-status-banner mb-4">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
        <span>As <strong>Staff</strong>, you can register new personnel. Their status will be set to <strong>New</strong> and forwarded to the Admin for manual inspection and final approval.</span>
      </div>
      <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 mb-10">
        <div class="flex flex-wrap items-center justify-between mb-4 gap-2">
          <h2 class="font-semibold text-base force-light-text tracking-tight">List of Personnel</h2>
          <div class="flex gap-2 items-center flex-wrap">
            <label for="approvalFilter" class="text-[#b0bac7] text-xs">Status:</label>
            <select id="approvalFilter" class="bg-[#1a2025] text-white border border-[#363b48] rounded px-2 py-1 text-xs force-light-text">
              <option value="">All</option>
              <option value="new">New</option>
              <option value="pending">Pending</option>
              <option value="renewed">Renewed</option>
              <option value="within">Within Renewal</option>
              <option value="expired">Expired</option>
            </select>
            <label for="sortSelect" class="text-[#b0bac7] text-xs">Sort:</label>
            <select id="sortSelect" class="bg-[#1a2025] text-white border border-[#363b48] rounded px-2 py-1 text-xs force-light-text">
              <option value="itemNumber-desc" selected>Item # (Desc)</option>
              <option value="lastName-asc">Last Name (A-Z)</option>
              <option value="lastName-desc">Last Name (Z-A)</option>
              <option value="dateOfValidity-asc">Validity (Earliest)</option>
              <option value="dateOfValidity-desc">Validity (Latest)</option>
            </select>
            <button id="registerPersonnelBtn" class="flex items-center gap-1.5 px-3 py-1.5 rounded text-xs font-bold transition-colors" style="background:#0a1f3a;color:#3ec6ff;border:1px solid #1a4a7a;">
              <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
              Register Personnel
            </button>
            <button id="exportBtn" class="bg-[#0d3325] text-[#33b481] border border-[#1a5c3a] rounded px-3 py-1 text-xs font-semibold hover:bg-[#154d32] transition-colors">Export CSV</button>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-xs text-left force-light-text">
            <thead>
              <tr class="border-b border-[#252b32] text-[#b0bac7]">
                <th class="py-2 px-2 font-semibold">Item #</th>
                <th class="py-2 px-2 font-semibold">Date of Validity</th>
                <th class="py-2 px-2 font-semibold">Last Name</th>
                <th class="py-2 px-2 font-semibold">First Name</th>
                <th class="py-2 px-2 font-semibold">Middle Name</th>
                <th class="py-2 px-2 font-semibold">AFP Serial #</th>
                <th class="py-2 px-2 font-semibold">Date of Birth</th>
                <th class="py-2 px-2 font-semibold">Nomenclature of Pistol</th>
                <th class="py-2 px-2 font-semibold">Pistol Serial #</th>
                <th class="py-2 px-2 font-semibold">Qty Ammo</th>
                <th class="py-2 px-2 font-semibold">Status</th>
                <th class="py-2 px-2 font-semibold">Notify</th>
              </tr>
            </thead>
            <tbody id="personnelTableBody"></tbody>
          </table>
        </div>
        <div class="flex items-center justify-between mt-4 flex-wrap gap-2">
          <span id="tableInfo" class="text-xs text-[#64748b]">Showing 0 records</span>
          <div class="flex gap-1" id="pagination"></div>
        </div>
      </div>
    </div>

    {{-- ===== ICS PAGE ===== --}}
    <div id="page-ics" class="page-section">
      <div class="flex flex-wrap items-center justify-between mb-5 gap-3 no-print">
        <div>
          <h2 class="font-semibold text-base force-light-text tracking-tight">Inventory Custodian Slip</h2>
          <p class="text-xs text-[#64748b] mt-0.5">Fill in the panel on the right, then print.</p>
        </div>
        <div class="flex gap-2">
          <input id="icsPersonnelSearch" type="text" placeholder="Search personnel by name / serial…"
            class="bg-[#23272f] text-white border border-[#363b48] rounded px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-accent w-52 force-light-text" />
          <button onclick="window.print()" class="bg-[#0a1f2d] text-[#3ec6ff] border border-[#1a3a4f] rounded px-4 py-1.5 text-xs font-semibold hover:bg-[#112840] transition-colors flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
            Print ICS
          </button>
        </div>
      </div>
      <div id="ics-layout" class="flex flex-row gap-6 items-start">
        <div class="flex-1 flex justify-center">
          <div class="ics-paper ics-print-area">
            <div class="ics-paper-grid">
              <div class="ics-header-row">
                <div class="ics-doc-header">
                  <img class="ics-logo" src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.style.display='none'" />
                  <div class="small">PROPERTY ACCOUNTABILITY OFFICE, GENERAL SUPPORT (GS)</div>
                  <div class="small">ARMY PROPERTY ACCOUNTABILITY OFFICE</div>
                  <div class="tiny">PHILIPPINE ARMY</div>
                  <div class="tiny">Fort Andres Bonifacio, Taguig City</div>
                  <div class="main-title">INVENTORY CUSTODIAN SLIP</div>
                </div>
                <div class="ics-photo-2x2"><img id="previewPaperPhoto" src="{{ asset('images/logo.png') }}" alt="Personnel Photo" onerror="this.style.opacity='0.3'" /></div>
              </div>
              <table class="ics-meta">
                <tr><td class="label">ICS No:</td><td class="value" id="previewIcsNo">ICS-0001</td><td class="label">Rank:</td><td class="value" id="previewRank">CPT</td></tr>
                <tr><td class="label">ICS Validity:</td><td class="value" id="previewIcsValidity">01/Jun/2027</td><td class="label">Name:</td><td class="value" id="previewPersonnelName">Juan D. Cruz</td></tr>
                <tr><td class="label">Unit:</td><td class="value" id="previewUnit">8IB, 4ID, PA</td><td class="label">Serial No:</td><td class="value" id="previewSerial">AFP023947</td></tr>
              </table>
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
              <table class="ics-signatures">
                <tr>
                  <td><div class="ics-sign-wrap"><div style="font-size:0.74rem;font-weight:700;color:#101826;">Received by:</div><div style="display:flex;flex-direction:column;align-items:center;flex:1;justify-content:center;padding:4px 0;"><div id="previewCustodianSigWrap" style="width:100%;max-height:52px;display:none;align-items:center;justify-content:center;margin-bottom:2px;"><img id="previewCustodianSig" src="" alt="Custodian Signature" style="max-height:52px;max-width:90%;object-fit:contain;" /></div><div class="ics-sign-name" id="previewReceivedBy">JOHN DOE</div><div class="ics-sign-sub">Signature Over Printed Name</div><div class="ics-sign-sub" id="previewReceivedOffice">8IB, 4ID, PA</div></div><div class="ics-sign-date" id="previewSignDateLeft">—</div></div></td>
                  <td><div class="ics-sign-wrap"><div style="font-size:0.74rem;font-weight:700;color:#101826;">Received from:</div><div style="display:flex;flex-direction:column;align-items:center;flex:1;justify-content:center;padding:4px 0;"><div id="previewIssuingSigWrap" style="width:100%;max-height:52px;display:none;align-items:center;justify-content:center;margin-bottom:2px;"><img id="previewIssuingSig" src="" alt="Issuing Signature" style="max-height:52px;max-width:90%;object-fit:contain;" /></div><div class="ics-sign-name" id="previewIssuedBy">JUAN D. LA CRUZ</div><div class="ics-sign-sub">Signature Over Printed Name</div><div class="ics-sign-sub" id="previewIssuedOffice">Chief, PAO GS, APAO, PA</div></div><div class="ics-sign-date" id="previewSignDateRight">—</div></div></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        <aside id="ics-panel" class="w-72 min-w-[260px] flex flex-col no-print" style="max-height:calc(100vh - 140px);overflow-y:auto;scrollbar-width:thin;">
          <div class="ics-side-box">
            <div class="ics-side-title">Auto-fill from Personnel</div>
            <p class="text-xs text-[#4b5a72] mb-2">Select a personnel record to pre-fill the fields.</p>
            <select id="icsPersonnelSelect" class="ics-mini-input"><option value="">— Select Personnel —</option></select>
            <button id="icsAutoFillBtn" class="ics-btn-primary mt-2">Auto-fill Fields</button>
          </div>
          <div class="ics-side-box">
            <div class="ics-side-title">Paper Details</div>
            <label class="ics-label">ICS No. <input id="icsNoField" class="ics-mini-input" type="text" placeholder="ICS-0001" /></label>
            <label class="ics-label">ICS Validity <input id="icsValidityField" class="ics-mini-input" type="date" /></label>
            <label class="ics-label">Rank <input id="rankField" class="ics-mini-input" type="text" placeholder="CPT" /></label>
            <label class="ics-label">Personnel Name <input id="personnelNameField" class="ics-mini-input" type="text" placeholder="Juan D. Cruz" /></label>
            <label class="ics-label">Unit <input id="unitField" class="ics-mini-input" type="text" placeholder="8IB, 4ID, PA" /></label>
            <label class="ics-label">Firearm / Pistol <input id="icsFirearmField" class="ics-mini-input" type="text" placeholder="9mm Glock17" /></label>
            <label class="ics-label">AFP Serial # <input id="icsSerialField" class="ics-mini-input" type="text" placeholder="AFP023947" /></label>
            <label class="ics-label">Ammo Qty (rds) <input id="icsAmmoField" class="ics-mini-input" type="number" min="0" placeholder="68" /></label>
            <label class="ics-label">Received By <input id="receivedByField" class="ics-mini-input" type="text" placeholder="John Doe" /></label>
            <label class="ics-label">Issued By <input id="issuedByField" class="ics-mini-input" type="text" placeholder="Juan D. la Cruz" /></label>
            <button id="icsResetBtn" class="ics-btn-secondary">Reset to Defaults</button>
          </div>
          <div class="ics-side-box">
            <div class="ics-side-title">Signatures</div>
            <label class="ics-label">Custodian Signature</label>
            <div id="custodianSigPreviewWrap" class="ics-sig-box mt-2" style="min-height:64px;padding:4px;background:#0d1117;"><img id="custodianSigPreview" src="" alt="" style="max-height:56px;max-width:100%;object-fit:contain;display:none;" /><span id="custodianSigPlaceholder" class="text-xs" style="color:#4b5a72;">No signature uploaded</span></div>
            <input id="custodianSigInput" type="file" accept="image/*" class="hidden" />
            <div class="flex gap-2 mt-2"><button id="uploadCustodianSigBtn" class="ics-btn-primary" style="flex:1;">Upload</button><button id="clearCustodianSigBtn" class="ics-btn-secondary" style="flex:1;margin-top:0;">Clear</button></div>
            <label class="ics-label mt-4">Issuing Officer Signature</label>
            <div id="issuingSigPreviewWrap" class="ics-sig-box mt-2" style="min-height:64px;padding:4px;background:#0d1117;"><img id="issuingSigPreview" src="" alt="" style="max-height:56px;max-width:100%;object-fit:contain;display:none;" /><span id="issuingSigPlaceholder" class="text-xs" style="color:#4b5a72;">No signature uploaded</span></div>
            <input id="issuingSigInput" type="file" accept="image/*" class="hidden" />
            <div class="flex gap-2 mt-2"><button id="uploadIssuingSigBtn" class="ics-btn-primary" style="flex:1;">Upload</button><button id="clearIssuingSigBtn" class="ics-btn-secondary" style="flex:1;margin-top:0;">Clear</button></div>
          </div>
          <div class="ics-side-box">
            <div class="ics-side-title">Personnel Photo (2×2)</div>
            <div class="ics-photo-preview"><img id="icsPhotoSidePreview" src="{{ asset('images/logo.png') }}" alt="Photo" onerror="this.style.opacity='0.3'" /></div>
            <input id="icsPhotoInput" type="file" accept="image/*" class="hidden" />
            <button id="icsUploadPhotoBtn" class="ics-btn-primary">Upload Photo</button>
            <button id="icsResetPhotoBtn" class="ics-btn-secondary">Reset Photo</button>
          </div>
        </aside>
      </div>
    </div>

    {{-- ===== REPORT PAGE ===== --}}
    <div id="page-report" class="page-section">
      <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 mb-6">
        <h2 class="font-semibold text-base force-light-text tracking-tight mb-1">Report</h2>
        <p class="text-xs card-desc mb-6">Generate and export renewal status reports.</p>
        <div class="grid md:grid-cols-3 gap-4 mb-6">
          <div><label class="text-xs text-[#94a3b8] mb-1 block">Date From</label><input type="date" id="reportFrom" class="bg-[#1a2025] text-white border border-[#363b48] rounded px-3 py-2 text-xs w-full force-light-text"></div>
          <div><label class="text-xs text-[#94a3b8] mb-1 block">Date To</label><input type="date" id="reportTo" class="bg-[#1a2025] text-white border border-[#363b48] rounded px-3 py-2 text-xs w-full force-light-text"></div>
          <div><label class="text-xs text-[#94a3b8] mb-1 block">Status Filter</label>
            <select id="reportStatus" class="bg-[#1a2025] text-white border border-[#363b48] rounded px-3 py-2 text-xs w-full force-light-text">
              <option value="">All</option><option value="new">New</option><option value="renewed">Renewed</option><option value="within">Within Renewal</option><option value="expired">Expired</option><option value="pending">Pending</option>
            </select>
          </div>
        </div>
        <div class="flex gap-2 mb-6">
          <button id="generateReportBtn" class="bg-[#0d3325] text-[#33b481] border border-[#1a5c3a] rounded px-4 py-2 text-xs font-semibold hover:bg-[#154d32] transition-colors">Generate Report</button>
          <button id="exportReportBtn" class="bg-[#0a1f2d] text-[#3ec6ff] border border-[#1a3a4f] rounded px-4 py-2 text-xs font-semibold hover:bg-[#112840] transition-colors">Export CSV</button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-xs text-left force-light-text">
            <thead><tr class="border-b border-[#252b32] text-[#b0bac7]"><th class="py-2 px-2 font-semibold">Item #</th><th class="py-2 px-2 font-semibold">Name</th><th class="py-2 px-2 font-semibold">AFP Serial #</th><th class="py-2 px-2 font-semibold">Date of Validity</th><th class="py-2 px-2 font-semibold">Status</th></tr></thead>
            <tbody id="reportTableBody"><tr><td colspan="5" class="text-center py-8 text-[#64748b]">Set filters and click "Generate Report".</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- ===== ARCHIVE PAGE ===== --}}
    <div id="page-archive" class="page-section">
      <div class="bg-[#23272f] rounded-lg p-6 shadow shadow-black/10 mb-6">
        <h2 class="font-semibold text-base force-light-text tracking-tight mb-1">Archive Data</h2>
        <p class="text-xs card-desc mb-6">View archived personnel records.</p>
        <div class="flex gap-2 mb-4 flex-wrap">
          <div class="relative flex-1 min-w-[200px]">
            <input id="archiveSearch" type="text" placeholder="Search archive..." class="bg-[#1a2025] text-white border border-[#363b48] rounded px-4 py-2 w-full text-xs focus:outline-none focus:ring-2 focus:ring-accent pr-8 force-light-text" />
            <svg class="absolute right-2 top-1/2 -translate-y-1/2 h-4 w-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M21 21l-4.35-4.35M5 11a6 6 0 1112 0 6 6 0 01-12 0z"/></svg>
          </div>
          <button id="refreshArchiveBtn" class="bg-[#1a2025] text-[#94a3b8] border border-[#363b48] rounded px-4 py-2 text-xs font-semibold hover:bg-[#23272f] transition-colors">Refresh</button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-xs text-left force-light-text">
            <thead><tr class="border-b border-[#252b32] text-[#b0bac7]"><th class="py-2 px-2 font-semibold">Item #</th><th class="py-2 px-2 font-semibold">Name</th><th class="py-2 px-2 font-semibold">AFP Serial #</th><th class="py-2 px-2 font-semibold">Date of Validity</th><th class="py-2 px-2 font-semibold">Archived On</th></tr></thead>
            <tbody id="archiveTableBody"><tr><td colspan="5" class="text-center py-8 text-[#64748b]">No archived records.</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

  </main>
</div>

{{-- ===== REGISTER PERSONNEL MODAL ===== --}}
<div id="registerModalOverlay" class="register-modal-overlay" style="display:none;">
  <div class="register-modal-box">
    <button class="register-modal-close" id="registerModalClose">&times;</button>
    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.25rem;">
      <div style="width:38px;height:38px;background:#0a1f3a;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" fill="none" stroke="#3ec6ff" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
      </div>
      <div>
        <h3 style="color:#e5eaf2;font-size:0.95rem;font-weight:700;margin:0;">Register New Personnel</h3>
        <p style="color:#64748b;font-size:0.75rem;margin:0;margin-top:2px;">Status will be set to <span style="color:#3ec6ff;font-weight:700;">New</span> — Admin will conduct manual inspection before final approval.</p>
      </div>
    </div>

    <form id="registerPersonnelForm">

      {{-- Personal Information --}}
      <div class="reg-section">
        <div class="reg-section-title">Personal Information</div>
        <div class="reg-field-grid">
          <div>
            <label class="reg-label">Rank <span style="color:#ef4444;">*</span></label>
            <select name="rank" class="reg-input" required>
              <option value="" disabled selected>Select rank</option>
              <option>LTC</option><option>MAJ</option><option>CPT</option><option>1LT</option><option>2LT</option>
              <option>MSG</option><option>TSG</option><option>SSG</option><option>SGT</option><option>CPL</option>
              <option>PFC</option><option>PVT</option>
            </select>
          </div>
          <div>
            <label class="reg-label">Date of Birth <span style="color:#ef4444;">*</span></label>
            <input name="dateOfBirth" type="date" class="reg-input" required />
          </div>
          <div>
            <label class="reg-label">Last Name <span style="color:#ef4444;">*</span></label>
            <input name="lastName" type="text" id="regLastName" class="reg-input" placeholder="Cruz" required />
          </div>
          <div>
            <label class="reg-label">First Name <span style="color:#ef4444;">*</span></label>
            <input name="firstName" type="text" id="regFirstName" class="reg-input" placeholder="Juan" required />
          </div>
          <div class="span-2">
            <label class="reg-label">Middle Name</label>
            <input name="middleName" type="text" id="regMiddleName" class="reg-input" placeholder="Dela" />
          </div>
        </div>
      </div>

      {{-- Service Information --}}
      <div class="reg-section">
        <div class="reg-section-title">Service Information</div>
        <div class="reg-field-grid">
          <div>
            <label class="reg-label">AFP Serial # <span style="color:#ef4444;">*</span></label>
            <input name="afpSerialNumber" type="text" class="reg-input" placeholder="AFP023947" required />
          </div>
          <div>
            <label class="reg-label">AFOS/MOS</label>
            <input name="afosMos" type="text" class="reg-input" placeholder="11A" />
          </div>
          <div>
            <label class="reg-label">Branch</label>
            <input name="branch" type="text" class="reg-input" placeholder="Infantry" />
          </div>
          <div>
            <label class="reg-label">Unit <span style="color:#ef4444;">*</span></label>
            <input name="unit" type="text" class="reg-input" placeholder="8IB, 4ID, PA" required />
          </div>
          <div class="span-2">
            <label class="reg-label">Date of Validity <span style="color:#ef4444;">*</span></label>
            <input name="dateOfValidity" type="date" class="reg-input" required />
          </div>
        </div>
      </div>

      {{-- Firearm Details --}}
      <div class="reg-section">
        <div class="reg-section-title">Firearm Details</div>
        <div class="reg-field-grid">
          <div>
            <label class="reg-label">Nomenclature of Pistol <span style="color:#ef4444;">*</span></label>
            <input name="pistolNomenclature" type="text" class="reg-input" placeholder="9mm Glock17" required />
          </div>
          <div>
            <label class="reg-label">Pistol Serial # <span style="color:#ef4444;">*</span></label>
            <input name="pistolSerialNumber" type="text" class="reg-input" placeholder="GK-12345" required />
          </div>
          <div>
            <label class="reg-label">Qty Ammo (rds)</label>
            <input name="qtyAmmo" type="number" min="0" class="reg-input" placeholder="68" />
          </div>
        </div>
      </div>

      {{-- ===== EMAIL SECTION ===== --}}
      <div class="email-section">
        <div class="email-section-title">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          Email Address
        </div>

        {{-- Manual email input --}}
        <div class="email-manual-row">
          <label class="reg-label">Email Address <span style="color:#ef4444;">*</span></label>
          <input name="email" id="regEmailInput" type="email" class="reg-input"
            placeholder="e.g. juan.cruz@army.mil.ph" required />
        </div>

        {{-- Divider --}}
        <div class="email-divider">or auto-generate</div>

        {{-- Format selector --}}
        <div style="margin-bottom:0.4rem;">
          <span style="font-size:0.72rem;color:#64748b;font-weight:600;display:block;margin-bottom:0.35rem;">Format:</span>
          <div class="email-gen-controls">
            <button type="button" class="email-fmt-btn active" data-fmt="firstname.lastname">firstname.lastname</button>
            <button type="button" class="email-fmt-btn" data-fmt="f.lastname">f.lastname</button>
            <button type="button" class="email-fmt-btn" data-fmt="lastname.firstname">lastname.firstname</button>
            <button type="button" class="email-fmt-btn" data-fmt="firstnamelastname">firstnamelastname</button>
          </div>
        </div>

        {{-- Domain + Generate --}}
        <div class="email-domain-row">
          <span class="email-domain-label">Domain:</span>
          <input type="text" id="emailDomainInput" class="email-domain-input" value="army.mil.ph" placeholder="army.mil.ph" />
          <button type="button" id="generateEmailBtn" class="email-gen-btn">
            ⚡ Generate
          </button>
        </div>

        {{-- Generated preview + use button --}}
        <div class="email-preview-wrap">
          <div id="emailPreviewBox" class="email-preview empty">
            Fill in First &amp; Last Name, then click Generate
          </div>
          <button type="button" id="emailUseBtn" class="email-use-btn" title="Apply to email field">
            Use ↑
          </button>
        </div>

        {{-- Helper text --}}
        <p style="font-size:0.7rem;color:#374151;margin-top:0.4rem;">
          Clicking <strong style="color:#33b481;">⚡ Generate</strong> will also auto-fill the email field above.
        </p>
      </div>
      {{-- END EMAIL SECTION --}}

      <div id="registerFeedback" style="font-size:0.78rem;min-height:1.2rem;margin-bottom:0.5rem;"></div>

      <div style="display:flex;justify-content:flex-end;gap:0.6rem;">
        <button type="button" class="reg-cancel-btn" id="registerModalCancel">Cancel</button>
        <button type="submit" class="reg-submit-btn" id="registerSubmitBtn">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:5px;"><path d="M12 4v16m8-8H4"/></svg>
          Register Personnel
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ===== NOTIFY MODAL ===== --}}
<div id="notifyModalOverlay" class="notify-modal-overlay" style="display:none;">
  <div class="notify-modal-box">
    <button class="notify-modal-close" id="notifyModalClose">&times;</button>
    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.25rem;">
      <div style="width:38px;height:38px;background:#2d0a0a;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" fill="none" stroke="#fc8181" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
      </div>
      <div>
        <h3 style="color:#e5eaf2;font-size:0.95rem;font-weight:700;margin:0;">Send Notification Email</h3>
        <p id="notifyModalSubtitle" style="color:#64748b;font-size:0.75rem;margin:0;margin-top:2px;">Notify personnel about license status</p>
      </div>
    </div>
    <div style="background:#111827;border-radius:8px;padding:0.75rem 1rem;margin-bottom:1rem;border-left:3px solid #fc8181;">
      <p style="color:#94a3b8;font-size:0.75rem;margin:0;">Sending to: <strong id="notifyPersonnelName" style="color:#fc8181;">—</strong></p>
      <p style="color:#64748b;font-size:0.72rem;margin:0;margin-top:3px;" id="notifyStatusLine">Status: —</p>
    </div>
    <div style="margin-bottom:0.85rem;">
      <label class="notify-label">Personnel Email Address <span style="color:#ef4444;">*</span></label>
      <input id="notifyEmailInput" class="notify-input" type="email" placeholder="personnel@example.com" />
    </div>
    <div style="margin-bottom:1rem;">
      <label class="notify-label">Message <span style="color:#ef4444;">*</span></label>
      <textarea id="notifyMessageInput" class="notify-input" rows="5" style="resize:vertical;"></textarea>
    </div>
    <div id="notifyFeedback" style="font-size:0.78rem;min-height:1.2rem;margin-bottom:0.75rem;"></div>
    <div style="display:flex;justify-content:flex-end;gap:0.6rem;">
      <button class="notify-cancel-btn" id="notifyModalCancel">Cancel</button>
      <button class="notify-send-btn" id="notifyModalSend">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:4px;"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        Send Email
      </button>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const CSRF        = document.querySelector('meta[name="csrf-token"]').content;
  const STORE_URL   = "{{ route('staff.personnel.store') }}";
  const NOTIFY_URL  = (id) => `/staff/personnel/${id}/notify`;

  // ── THEME ──────────────────────────────────────────────────────────────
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

  // ── SIDEBAR ────────────────────────────────────────────────────────────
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

  // ── SPA NAV ────────────────────────────────────────────────────────────
  let currentPage = "dashboard";
  function navigateTo(page) {
    document.querySelectorAll(".page-section").forEach(s => s.classList.remove("active"));
    document.querySelectorAll(".nav-link, .nav-item").forEach(l => l.classList.remove("active"));
    const target = document.getElementById("page-" + page);
    if (!target) return;
    target.classList.add("active");
    currentPage = page;
    document.querySelectorAll(`[data-page="${page}"]`).forEach(el => el.classList.add("active"));
    window.scrollTo({ top: 0, behavior: "smooth" });
    if (page === "personnel") renderTable();
  }
  document.querySelectorAll(".nav-link, .nav-item").forEach(btn => {
    btn.addEventListener("click", function (e) { e.preventDefault(); navigateTo(this.dataset.page); });
  });
  document.querySelectorAll(".quick-nav").forEach(btn => {
    btn.addEventListener("click", function () { navigateTo(this.dataset.page); });
  });

  // ── NOTIFICATIONS ──────────────────────────────────────────────────────
  const bell        = document.getElementById("notificationBell");
  const badge       = document.getElementById("notificationBadge");
  const dropdown    = document.getElementById("notifDropdown");
  const notifList   = document.getElementById("notifList");
  const markAllRead = document.getElementById("markAllRead");
  const notifFooter = document.getElementById("notifFooter");
  const NOTIF_URL_BELL = "{{ route('staff.notifications') }}";
  const NOTIF_READ_URL = "{{ route('staff.notifications.read') }}";

  function getNotifIcon(type) {
    if (type === 'expired')        return `<svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>`;
    if (type === 'within_renewal') return `<svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
    if (type === 'renewed')        return `<svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
    return `<svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`;
  }
  function timeAgo(dateStr) {
    const diff = Math.floor((new Date() - new Date(dateStr)) / 1000);
    if (diff < 60)    return "Just now";
    if (diff < 3600)  return `${Math.floor(diff/60)}m ago`;
    if (diff < 86400) return `${Math.floor(diff/3600)}h ago`;
    return new Date(dateStr).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' });
  }
  async function loadNotifications() {
    try {
      const res  = await fetch(NOTIF_URL_BELL, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } });
      const json = await res.json();
      if (!json.success) return;
      const count = json.unreadCount || 0;
      if (count > 0) { badge.style.display = 'flex'; badge.textContent = count > 99 ? '99+' : String(count); bell.classList.add('has-unread'); }
      else           { badge.style.display = 'none'; bell.classList.remove('has-unread'); }
      if (notifFooter) notifFooter.textContent = count > 0 ? `${count} unread notification${count > 1 ? 's' : ''}` : 'All caught up!';
      if (!json.notifications || !json.notifications.length) { notifList.innerHTML = `<div class="notif-empty">No notifications yet.</div>`; return; }
      notifList.innerHTML = json.notifications.map(n => `
        <div class="notif-item ${!n.read ? 'unread' : ''}">
          <div class="notif-icon">${getNotifIcon(n.type)}</div>
          <div class="notif-content">
            <div class="notif-title ${n.type}">${n.title}</div>
            <div class="notif-message">${n.message}</div>
            <div class="notif-time">${timeAgo(n.createdAt)}</div>
          </div>
          ${!n.read ? `<div class="notif-dot ${n.type}"></div>` : ''}
        </div>`).join('');
    } catch (e) { notifList.innerHTML = `<div class="notif-empty" style="color:#fc8181;">Failed to load notifications.</div>`; }
  }
  bell.addEventListener("click", function (e) {
    e.stopPropagation();
    const isOpen = dropdown.classList.contains("open");
    dropdown.classList.toggle("open");
    if (!isOpen) loadNotifications();
  });
  document.addEventListener("click", function (e) {
    if (!document.getElementById("notifWrapper").contains(e.target)) dropdown.classList.remove("open");
  });
  markAllRead && markAllRead.addEventListener("click", async function () {
    try { await fetch(NOTIF_READ_URL, { method:'POST', headers:{ 'X-CSRF-TOKEN':CSRF, 'Accept':'application/json' } }); await loadNotifications(); dropdown.classList.remove("open"); } catch (e) {}
  });
  loadNotifications();
  setInterval(loadNotifications, 30000);

  // ── DATA ───────────────────────────────────────────────────────────────
  let personnel = [];
  let chartsInitialized = false;

  async function loadDashboard() {
    try {
      const res = await fetch("{{ route('staff.dashboard.data') }}", { headers: { "Accept":"application/json", "X-CSRF-TOKEN":CSRF } });
      if (res.status === 401 || res.status === 403) { window.location.href = "{{ route('login') }}"; return; }
      const json = await res.json();
      if (!json.success) throw new Error("Failed");
      const m = json.metrics || {};
      document.getElementById("totalNew").innerText      = m.totalNew      ?? '0';
      document.getElementById("totalRenewed").innerText  = m.totalRenewed  ?? '0';
      document.getElementById("withinRenewal").innerText = m.withinRenewal ?? '0';
      document.getElementById("expired").innerText       = m.expired       ?? '0';
      document.getElementById("pending").innerText       = m.pending       ?? '0';
      personnel = json.personnel || [];
      document.getElementById("totalPersonnel").innerText = personnel.length;
      if (!chartsInitialized) {
        initCharts(m.totalNew??0, m.totalRenewed??0, m.withinRenewal??0, m.expired??0, m.pending??0);
        chartsInitialized = true;
      }
    } catch (e) {
      ["totalPersonnel","totalNew","totalRenewed","withinRenewal","expired","pending"].forEach(id => {
        const el = document.getElementById(id); if(el) el.innerText='--';
      });
    }
  }
  loadDashboard();

  // ── CHARTS ─────────────────────────────────────────────────────────────
  const CHART_COLORS = ['#3ec6ff','#33b481','#ecc94b','#e53e3e','#64748b'];
  const CHART_LABELS = ['New','Renewed','Within Renewal','Expired','Pending'];
  const gridColor    = 'rgba(255,255,255,0.07)';
  const tickColor    = '#94a3b8';
  const tooltipOpts  = { backgroundColor:'#181c21', borderColor:'#363b48', borderWidth:1, titleColor:'#e5eaf2', bodyColor:'#94a3b8', padding:10 };

  function initCharts(newCount, renewed, within, expired, pending) {
    const data = [newCount, renewed, within, expired, pending];
    new Chart(document.getElementById("lineChart").getContext("2d"), {
      type:"bar", data:{ labels:CHART_LABELS, datasets:[{ label:"Personnel Count", data, backgroundColor:CHART_COLORS, borderRadius:6, borderSkipped:false, barPercentage:0.55 }] },
      options:{ responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false }, tooltip:tooltipOpts }, scales:{ x:{ grid:{ color:gridColor }, ticks:{ color:tickColor, font:{size:11} }, border:{color:'transparent'} }, y:{ grid:{ color:gridColor }, ticks:{ color:tickColor, stepSize:1 }, beginAtZero:true, border:{color:'transparent'} } } }
    });
    new Chart(document.getElementById("pieChart").getContext("2d"), {
      type:"bar", data:{ labels:CHART_LABELS, datasets:[{ label:"Count", data, backgroundColor:CHART_COLORS, borderRadius:6, borderSkipped:false, barPercentage:0.6 }] },
      options:{ indexAxis:'y', responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false }, tooltip:tooltipOpts }, scales:{ x:{ grid:{ color:gridColor }, ticks:{ color:tickColor, stepSize:1 }, beginAtZero:true, border:{color:'transparent'} }, y:{ grid:{ color:'transparent' }, ticks:{ color:tickColor, font:{size:11} }, border:{color:'transparent'} } } }
    });
  }

  // ── TABLE ──────────────────────────────────────────────────────────────
let currentSort = "itemNumber-desc";
  const ROWS_PER_PAGE = 15;
  let currentTablePage = 1;

  function statusBadge(status) {
    const map = {
      new:     '<span class="badge badge-new">New</span>',
      renewed: '<span class="badge badge-renewed">✓ Renewed</span>',
      within:  '<span class="badge badge-within">⏱ Within Renewal</span>',
      expired: '<span class="badge badge-expired">✕ Expired</span>',
      pending: '<span class="badge badge-pending">— Pending —</span>'
    };
    return map[status] || map['pending'];
  }

  function sortList(list) {
    const [key, dir] = currentSort.split("-");
    return list.slice().sort((a, b) => {
      let av = ["itemNumber","qtyAmmo"].includes(key) ? Number(a[key]) : (a[key]||"").toString().toLowerCase();
      let bv = ["itemNumber","qtyAmmo"].includes(key) ? Number(b[key]) : (b[key]||"").toString().toLowerCase();
      if (av < bv) return dir === "asc" ? -1 : 1;
      if (av > bv) return dir === "asc" ? 1 : -1;
      return 0;
    });
  }

  function renderTable() {
    const q       = (document.getElementById("searchInput").value || "").trim().toLowerCase();
    const statusF = document.getElementById("approvalFilter")?.value || "";
    let filtered  = personnel.filter(p => {
      const nameMatch   = [p.firstName, p.middleName, p.lastName].some(v => (v||"").toLowerCase().includes(q));
      const statusMatch = statusF ? (p.approvedStatus||'pending').toLowerCase() === statusF.toLowerCase() : true;
      return nameMatch && statusMatch;
    });
    filtered = sortList(filtered);
    const totalPages = Math.max(1, Math.ceil(filtered.length / ROWS_PER_PAGE));
    if (currentTablePage > totalPages) currentTablePage = 1;
    const start    = (currentTablePage - 1) * ROWS_PER_PAGE;
    const pageData = filtered.slice(start, start + ROWS_PER_PAGE);
    const tbody    = document.getElementById("personnelTableBody");
    const tableInfo= document.getElementById("tableInfo");

    if (!filtered.length) {
      tbody.innerHTML = `<tr><td colspan="12" class="text-center py-6 text-gray-400">No records found.</td></tr>`;
      if (tableInfo) tableInfo.textContent = "Showing 0 records";
      renderPagination(0); return;
    }

    tbody.innerHTML = pageData.map(r => {
      const approved   = r.approvedStatus || 'pending';
      const showNotify = approved === 'expired' || approved === 'within';
      const notifyColor = approved === 'expired'
        ? 'background:#7f1d1d;color:#fca5a5;border:1px solid #991b1b;'
        : 'background:#78350f;color:#fde68a;border:1px solid #92400e;';
     const notifyBtn = showNotify
  ? `<button class="notify-btn" data-id="${r.itemNumber}"
       data-name="${(r.rank||'')} ${(r.lastName||'')}, ${(r.firstName||'')} ${(r.middleName||'')}"
       data-status="${approved}"
       data-email="${r.email||''}"
       style="padding:3px 10px;border-radius:5px;font-size:0.7rem;font-weight:700;cursor:pointer;${notifyColor}transition:opacity 0.15s;">✉ Notify</button>`
  : `<span style="color:#374151;font-size:0.75rem;">—</span>`;
      return `<tr class="border-b border-[#1a2025] hover:bg-[#1a2025] transition-colors">
        <td class="py-2 px-2 force-light-text">${r.itemNumber??''}</td>
        <td class="py-2 px-2 force-light-text">${r.dateOfValidity??''}</td>
        <td class="py-2 px-2 force-light-text">${r.lastName??''}</td>
        <td class="py-2 px-2 force-light-text">${r.firstName??''}</td>
        <td class="py-2 px-2 force-light-text">${r.middleName??''}</td>
        <td class="py-2 px-2 force-light-text">${r.afpSerialNumber??''}</td>
        <td class="py-2 px-2 force-light-text">${r.dateOfBirth??''}</td>
        <td class="py-2 px-2 force-light-text">${r.pistolNomenclature??''}</td>
        <td class="py-2 px-2 force-light-text">${r.pistolSerialNumber??''}</td>
        <td class="py-2 px-2 force-light-text">${r.qtyAmmo??''}</td>
        <td class="py-2 px-2">${statusBadge(approved)}</td>
        <td class="py-2 px-2">${notifyBtn}</td>
      </tr>`;
    }).join("");

    if (tableInfo) tableInfo.textContent = `Showing ${start+1}–${Math.min(start+ROWS_PER_PAGE, filtered.length)} of ${filtered.length} records`;
    renderPagination(totalPages);

    document.querySelectorAll('.notify-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        openNotifyModal(this.dataset.id, this.dataset.name.trim(), this.dataset.status, this.dataset.email || '');
      });
    });
  }

  function renderPagination(totalPages) {
    const container = document.getElementById("pagination");
    if (!container || totalPages <= 1) { if (container) container.innerHTML = ""; return; }
    let html = "";
    for (let i = 1; i <= totalPages; i++) {
      const active = i === currentTablePage ? "bg-[#33b481] text-white" : "bg-[#1a2025] text-[#94a3b8] hover:bg-[#23272f]";
      html += `<button class="px-2 py-1 rounded text-xs font-semibold transition-colors ${active}" data-p="${i}">${i}</button>`;
    }
    container.innerHTML = html;
    container.querySelectorAll("button").forEach(btn => {
      btn.addEventListener("click", function () { currentTablePage = parseInt(this.dataset.p); renderTable(); });
    });
  }

  document.getElementById("searchInput").addEventListener("input", () => { currentTablePage = 1; if (currentPage === "personnel") renderTable(); });
  document.getElementById("sortSelect")?.addEventListener("change", e => { currentSort = e.target.value; renderTable(); });
  document.getElementById("approvalFilter")?.addEventListener("change", () => { currentTablePage = 1; renderTable(); });

  // ── REGISTER MODAL ─────────────────────────────────────────────────────
  const registerOverlay  = document.getElementById('registerModalOverlay');
  const registerForm     = document.getElementById('registerPersonnelForm');
  const registerFeedback = document.getElementById('registerFeedback');

  function resetEmailSection() {
    const preview = document.getElementById('emailPreviewBox');
    preview.textContent = 'Fill in First & Last Name, then click Generate';
    preview.classList.add('empty');
    preview.style.color = '';
    document.getElementById('emailUseBtn').style.display = 'none';
    // reset format buttons
    document.querySelectorAll('.email-fmt-btn').forEach((b,i) => b.classList.toggle('active', i === 0));
    activeEmailFmt = 'firstname.lastname';
    document.getElementById('emailDomainInput').value = 'army.mil.ph';
  }

  function openRegisterModal() {
    registerForm.reset();
    registerFeedback.textContent = '';
    registerFeedback.style.color = '';
    const btn = document.getElementById('registerSubmitBtn');
    btn.disabled = false;
    btn.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:5px;"><path d="M12 4v16m8-8H4"/></svg>Register Personnel`;
    btn.style.background = '';
    resetEmailSection();
    registerOverlay.style.display = 'flex';
  }

  function closeRegisterModal() { registerOverlay.style.display = 'none'; }

  document.getElementById('registerPersonnelBtn').addEventListener('click', openRegisterModal);
  document.getElementById('registerModalClose').addEventListener('click', closeRegisterModal);
  document.getElementById('registerModalCancel').addEventListener('click', closeRegisterModal);
  registerOverlay.addEventListener('click', function(e) { if (e.target === this) closeRegisterModal(); });

  // ── EMAIL GENERATOR ────────────────────────────────────────────────────
  let activeEmailFmt = 'firstname.lastname';

  document.querySelectorAll('.email-fmt-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.email-fmt-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      activeEmailFmt = this.dataset.fmt;
    });
  });

  function slugify(str) {
    return (str || '').toLowerCase().trim().replace(/\s+/g, '').replace(/[^a-z0-9]/g, '');
  }

  function generateEmail() {
    const firstName  = slugify(document.getElementById('regFirstName').value);
    const lastName   = slugify(document.getElementById('regLastName').value);
    const domain     = (document.getElementById('emailDomainInput').value || 'army.mil.ph').trim().replace(/^@/, '');
    const preview    = document.getElementById('emailPreviewBox');
    const useBtn     = document.getElementById('emailUseBtn');

    if (!firstName || !lastName) {
      preview.textContent = '⚠ Enter First and Last Name first.';
      preview.classList.add('empty');
      preview.style.color = '#f87171';
      useBtn.style.display = 'none';
      return null;
    }

    let local = '';
    switch (activeEmailFmt) {
      case 'firstname.lastname': local = `${firstName}.${lastName}`;   break;
      case 'f.lastname':         local = `${firstName.charAt(0)}.${lastName}`; break;
      case 'lastname.firstname': local = `${lastName}.${firstName}`;   break;
      case 'firstnamelastname':  local = `${firstName}${lastName}`;    break;
      default:                   local = `${firstName}.${lastName}`;
    }

    const email = `${local}@${domain}`;
    preview.textContent = email;
    preview.classList.remove('empty');
    preview.style.color = '';
    useBtn.style.display = 'inline-block';

    // Auto-fill the email input
    document.getElementById('regEmailInput').value = email;
    return email;
  }

  document.getElementById('generateEmailBtn').addEventListener('click', generateEmail);

  // "Use ↑" button — confirms the generated address back into the field (already done on generate, this is visual feedback)
  document.getElementById('emailUseBtn').addEventListener('click', function () {
    const val = document.getElementById('emailPreviewBox').textContent;
    if (val && !val.includes('⚠') && !val.includes('Fill in')) {
      document.getElementById('regEmailInput').value = val;
      this.textContent = '✓ Applied!';
      setTimeout(() => { this.textContent = 'Use ↑'; }, 1500);
    }
  });

  // Live-refresh preview when name fields change (only if already generated)
  ['regFirstName', 'regLastName'].forEach(id => {
    document.getElementById(id)?.addEventListener('input', function () {
      const preview = document.getElementById('emailPreviewBox');
      if (!preview.classList.contains('empty')) generateEmail();
    });
  });

  // ── REGISTER FORM SUBMIT ───────────────────────────────────────────────
 registerForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitBtn = document.getElementById('registerSubmitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = `<span class="saving-spinner"></span> Registering...`;
    registerFeedback.style.color  = '#94a3b8';
    registerFeedback.textContent  = 'Saving record, please wait...';

    // ← GRAB EMAIL FIRST BEFORE FormData
    const emailValue = document.getElementById('regEmailInput').value.trim() || 'zelle.buster12@gmail.com';

    const data = {};
    new FormData(registerForm).forEach((val, key) => { data[key] = val; });
    data.approvedStatus = 'new';
    data.email = emailValue; // ← FORCE SET EMAIL

    // ← TEMPORARY DEBUG - delete after fix confirmed
    console.log('EMAIL:', emailValue);
    console.log('DATA:', data);

    try {
        const res = await fetch(STORE_URL, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': CSRF 
            },
            body: JSON.stringify(data)
        });
        const json = await res.json();
        if (json.success) {
            registerFeedback.style.color = '#33b481';
            registerFeedback.textContent = '✓ Personnel registered successfully!';
            submitBtn.innerHTML = '✓ Registered!';
            submitBtn.style.background = '#276749';
            const newRecord = json.data || { ...data, itemNumber: personnel.length + 1 };
            newRecord.approvedStatus = 'new';
            newRecord.email = emailValue; // ← MAKE SURE LOCAL ARRAY HAS EMAIL TOO
            personnel.unshift(newRecord);
            const newEl = document.getElementById('totalNew');
            if (newEl) newEl.innerText = parseInt(newEl.innerText || 0) + 1;
            document.getElementById("totalPersonnel").innerText = personnel.length;
            setTimeout(() => { closeRegisterModal(); if (currentPage === 'personnel') renderTable(); }, 1800);
        } else {
            registerFeedback.style.color = '#fc8181';
            registerFeedback.textContent = '✗ ' + (json.error || 'Failed to register personnel.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = `+ Register Personnel`;
        }
    } catch (err) {
        registerFeedback.style.color = '#fc8181';
        registerFeedback.textContent = '✗ Network error. Please try again.';
        submitBtn.disabled = false;
        submitBtn.innerHTML = `+ Register Personnel`;
    }
});
  // ── NOTIFY MODAL ───────────────────────────────────────────────────────
  let currentNotifyId = null;
 function openNotifyModal(id, name, status, email) {
  currentNotifyId = id;
  document.getElementById('notifyPersonnelName').textContent = name;
  document.getElementById('notifyPersonnelName').style.color = status === 'expired' ? '#fc8181' : '#fde68a';
  document.getElementById('notifyStatusLine').textContent = status === 'expired'
    ? 'Status: ✕ Expired — Immediate renewal required'
    : 'Status: ⏱ Within Renewal Period — Renewal due soon';

  const emailInput = document.getElementById('notifyEmailInput');
  emailInput.value = email || '';

  // If email exists, lock it and show it clearly
  if (email) {
    emailInput.readOnly = true;
    emailInput.style.opacity = '0.7';
    emailInput.style.cursor  = 'not-allowed';
    emailInput.title = 'Email auto-filled from personnel record';
  } else {
    emailInput.readOnly = false;
    emailInput.style.opacity = '';
    emailInput.style.cursor  = '';
    emailInput.title = '';
  }

  document.getElementById('notifyFeedback').textContent = '';
  const sendBtn = document.getElementById('notifyModalSend');
  sendBtn.disabled = false;
  sendBtn.className = status === 'expired' ? 'notify-send-btn' : 'notify-within-btn';
  sendBtn.style.background = '';
  sendBtn.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:4px;"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>Send Email`;

  document.getElementById('notifyMessageInput').value = status === 'expired'
    ? `Dear ${name},\n\nThis is to inform you that your pistol license has already EXPIRED. Please coordinate immediately with the Property Accountability Office to process your renewal at the earliest possible time.\n\nFailure to renew may result in administrative action.\n\nRegards,\nAPAO Renewal System`
    : `Dear ${name},\n\nThis is a reminder that your pistol license is within the renewal period and will expire soon. Please process your renewal before the expiration date to avoid any complications.\n\nPlease coordinate with the Property Accountability Office at the soonest possible time.\n\nRegards,\nAPAO Renewal System`;

  document.getElementById('notifyModalOverlay').style.display = 'flex';

  // If no email on record, focus the email field so staff knows to fill it
  if (!email) {
    setTimeout(() => {
      emailInput.focus();
      document.getElementById('notifyFeedback').style.color = '#f6e05e';
      document.getElementById('notifyFeedback').textContent = '⚠ No email on record. Please enter the personnel email manually.';
    }, 100);
  }
}
  function closeNotifyModal() { document.getElementById('notifyModalOverlay').style.display = 'none'; currentNotifyId = null; }

  document.getElementById('notifyModalClose').addEventListener('click', closeNotifyModal);
  document.getElementById('notifyModalCancel').addEventListener('click', closeNotifyModal);
  document.getElementById('notifyModalOverlay').addEventListener('click', function(e) { if (e.target === this) closeNotifyModal(); });

  document.getElementById('notifyModalSend').addEventListener('click', async function () {
    const email    = document.getElementById('notifyEmailInput').value.trim();
    const message  = document.getElementById('notifyMessageInput').value.trim();
    const feedback = document.getElementById('notifyFeedback');
    if (!email)   { feedback.style.color = '#fc8181'; feedback.textContent = '⚠ Please enter the personnel email address.'; return; }
    if (!message) { feedback.style.color = '#fc8181'; feedback.textContent = '⚠ Please enter a message.'; return; }
    this.disabled = true;
    this.innerHTML = `Sending...`;
    feedback.style.color = '#94a3b8'; feedback.textContent = 'Sending email, please wait...';
    try {
      const res  = await fetch(NOTIFY_URL(currentNotifyId), { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF}, body:JSON.stringify({email, message}) });
      const json = await res.json();
      if (json.success) {
        feedback.style.color = '#33b481'; feedback.textContent = '✓ Email sent successfully!';
        this.innerHTML = '✓ Sent!'; this.style.background = '#276749';
        setTimeout(() => closeNotifyModal(), 1800);
      } else {
        feedback.style.color = '#fc8181'; feedback.textContent = '✗ ' + (json.error || 'Failed to send email.');
        this.disabled = false;
        this.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:4px;"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>Send Email`;
      }
    } catch (e) {
      feedback.style.color = '#fc8181'; feedback.textContent = '✗ Network error.';
      this.disabled = false;
      this.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:4px;"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>Send Email`;
    }
  });

  // ── EXPORT CSV ─────────────────────────────────────────────────────────
  function exportCSV(data, filename) {
    if (!data.length) return;
    const headers = Object.keys(data[0]);
    const rows    = data.map(r => headers.map(h => `"${(r[h]??'').toString().replace(/"/g,'""')}"`).join(","));
    const csv  = [headers.join(","), ...rows].join("\n");
    const blob = new Blob([csv], { type:"text/csv" });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement("a"); a.href = url; a.download = filename; a.click();
    URL.revokeObjectURL(url);
  }
  document.getElementById("exportBtn")?.addEventListener("click", () => exportCSV(personnel, "personnel_export.csv"));

  // ── REPORT ─────────────────────────────────────────────────────────────
  document.getElementById("generateReportBtn")?.addEventListener("click", () => {
    const from   = document.getElementById("reportFrom").value;
    const to     = document.getElementById("reportTo").value;
    const status = document.getElementById("reportStatus").value;
    let filtered = personnel.filter(p => {
      const ap = p.approvedStatus || 'pending';
      return (status ? ap === status : true) && (!from || (p.dateOfValidity && p.dateOfValidity >= from)) && (!to || (p.dateOfValidity && p.dateOfValidity <= to));
    });
    const tbody = document.getElementById("reportTableBody");
    if (!filtered.length) { tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-gray-400">No records match the filters.</td></tr>`; return; }
    const badgeMap = { new:`<span class="badge badge-new">🆕 New</span>`, renewed:`<span class="badge badge-renewed">✓ Renewed</span>`, within:`<span class="badge badge-within">⏱ Within Renewal</span>`, expired:`<span class="badge badge-expired">✕ Expired</span>`, pending:`<span class="badge badge-pending">— Pending —</span>` };
    tbody.innerHTML = filtered.map(r => {
      const s = r.approvedStatus || 'pending';
      return `<tr class="border-b border-[#1a2025] hover:bg-[#1a2025] transition-colors"><td class="py-2 px-2 force-light-text">${r.itemNumber??''}</td><td class="py-2 px-2 force-light-text">${r.lastName??''}, ${r.firstName??''} ${r.middleName??''}</td><td class="py-2 px-2 force-light-text">${r.afpSerialNumber??''}</td><td class="py-2 px-2 force-light-text">${r.dateOfValidity??''}</td><td class="py-2 px-2">${badgeMap[s]||badgeMap['pending']}</td></tr>`;
    }).join("");
  });
  document.getElementById("exportReportBtn")?.addEventListener("click", () => {
    const from=document.getElementById("reportFrom").value, to=document.getElementById("reportTo").value, status=document.getElementById("reportStatus").value;
    let filtered = personnel.filter(p => { const ap=p.approvedStatus||'pending'; return (status?ap===status:true)&&(!from||(p.dateOfValidity&&p.dateOfValidity>=from))&&(!to||(p.dateOfValidity&&p.dateOfValidity<=to)); });
    exportCSV(filtered.map(r=>({itemNumber:r.itemNumber??'',lastName:r.lastName??'',firstName:r.firstName??'',middleName:r.middleName??'',afpSerialNumber:r.afpSerialNumber??'',dateOfValidity:r.dateOfValidity??'',approvedStatus:r.approvedStatus||'pending'})),"report_export.csv");
  });
  document.getElementById("refreshArchiveBtn")?.addEventListener("click", () => {
    document.getElementById("archiveTableBody").innerHTML = `<tr><td colspan="5" class="text-center py-6 text-[#64748b]">Archive endpoint not yet connected.</td></tr>`;
  });

  // ── ICS MODULE ─────────────────────────────────────────────────────────
  (function initICS() {
    const ICS_KEY="staff_ics_details_v1", PHOTO_KEY="staff_ics_photo_v1", AMMO_COST=15.07;
    const PLACEHOLDER="{{ asset('images/logo.png') }}";
    const defaults={icsNo:"ICS-0001",icsValidity:"",rank:"CPT",personnelName:"Juan D. Cruz",unit:"8IB, 4ID, PA",firearm:"9mm Glock17",serial:"AFP023947",ammo:"68",receivedBy:"John Doe",issuedBy:"Juan D. la Cruz"};
    const fieldMap={icsNo:"icsNoField",icsValidity:"icsValidityField",rank:"rankField",personnelName:"personnelNameField",unit:"unitField",firearm:"icsFirearmField",serial:"icsSerialField",ammo:"icsAmmoField",receivedBy:"receivedByField",issuedBy:"issuedByField"};
    function fmtDate(val){if(!val)return"";const d=new Date(val);if(isNaN(d))return val;const mo=["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];return`${String(d.getDate()).padStart(2,"0")}/${mo[d.getMonth()]}/${d.getFullYear()}`;}
    function todayStr(){const d=new Date();return`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`;}
    function setText(id,v){const el=document.getElementById(id);if(el)el.textContent=v||"";}
    function renderICSPreview(d){const rank=(d.rank||"").trim().toUpperCase(),name=(d.personnelName||"").trim(),serial=(d.serial||"").trim();const ammoQty=parseInt(d.ammo)||0,ammoTotal=(ammoQty*AMMO_COST).toLocaleString("en-PH",{minimumFractionDigits:2,maximumFractionDigits:2});setText("previewIcsNo",d.icsNo||"");setText("previewIcsValidity",fmtDate(d.icsValidity));setText("previewRank",rank);setText("previewPersonnelName",name);setText("previewUnit",d.unit||"");setText("previewSerial",serial);setText("previewFirearm",d.firearm||"");setText("previewSerialDesc",serial||"—");setText("previewInventoryItem",serial||"—");setText("previewRankName",`${rank} ${name}`.trim()||"—");setText("previewAmmo",String(ammoQty));setText("previewAmmoTotal",`P ${ammoTotal}`);setText("previewReceivedBy",(d.receivedBy||"").toUpperCase()||"—");setText("previewIssuedBy",(d.issuedBy||"").toUpperCase()||"—");setText("previewReceivedOffice",d.unit||"—");setText("previewIssuedOffice","Chief, PAO GS, APAO, PA");const sd=fmtDate(todayStr());setText("previewSignDateLeft",sd);setText("previewSignDateRight",sd);}
    function fillForm(d){Object.entries(fieldMap).forEach(([key,fId])=>{const el=document.getElementById(fId);if(el)el.value=d[key]!=null?String(d[key]):"";});}
    function collectForm(){const d={};Object.entries(fieldMap).forEach(([key,fId])=>{const el=document.getElementById(fId);d[key]=el?el.value.trim():"";});return d;}
    function saveICS(d){try{localStorage.setItem(ICS_KEY,JSON.stringify(d));}catch(e){}}
    function loadICS(){try{const r=localStorage.getItem(ICS_KEY);if(r)return{...defaults,...JSON.parse(r)};}catch(e){}return{...defaults};}
    let icsData=loadICS();fillForm(icsData);renderICSPreview(icsData);
    Object.values(fieldMap).forEach(fId=>{const el=document.getElementById(fId);if(!el)return;el.addEventListener(el.type==="date"?"change":"input",()=>{icsData=collectForm();renderICSPreview(icsData);saveICS(icsData);});});
    document.getElementById("icsResetBtn")?.addEventListener("click",()=>{icsData={...defaults};fillForm(icsData);renderICSPreview(icsData);saveICS(icsData);});
    function populateICSSelect(){const sel=document.getElementById("icsPersonnelSelect");if(!sel||!personnel.length)return;sel.innerHTML='<option value="">— Select Personnel —</option>';personnel.forEach((p,i)=>{const name=`${p.lastName||""}, ${p.firstName||""} ${p.middleName||""}`.trim();const opt=document.createElement("option");opt.value=i;opt.textContent=`${name} — ${p.afpSerialNumber||""}`;sel.appendChild(opt);});}
    document.getElementById("icsPersonnelSearch")?.addEventListener("input",function(){const q=this.value.trim().toLowerCase();const sel=document.getElementById("icsPersonnelSelect");if(!sel)return;Array.from(sel.options).forEach(opt=>{opt.hidden=q?!opt.textContent.toLowerCase().includes(q):false;});});
    const icsSection=document.getElementById("page-ics");
    new MutationObserver(()=>{if(icsSection.classList.contains("active"))populateICSSelect();}).observe(icsSection,{attributes:true,attributeFilter:["class"]});
    document.getElementById("icsAutoFillBtn")?.addEventListener("click",()=>{const sel=document.getElementById("icsPersonnelSelect");if(!sel||sel.value==="")return;const p=personnel[parseInt(sel.value)];if(!p)return;icsData={...icsData,personnelName:`${p.firstName||""} ${p.middleName?p.middleName[0]+".":""} ${p.lastName||""}`.replace(/\s+/g," ").trim(),serial:p.afpSerialNumber||icsData.serial,icsValidity:p.dateOfValidity||icsData.icsValidity,ammo:p.qtyAmmo!=null?String(p.qtyAmmo):icsData.ammo,firearm:p.pistolNomenclature||icsData.firearm};fillForm(icsData);renderICSPreview(icsData);saveICS(icsData);});
    const ICS_SIG_C_KEY="staff_ics_sig_custodian_v1",ICS_SIG_I_KEY="staff_ics_sig_issuing_v1";
    function applySig(side,src){const isC=side==="custodian";const previewImg=document.getElementById(isC?"custodianSigPreview":"issuingSigPreview");const placeholder=document.getElementById(isC?"custodianSigPlaceholder":"issuingSigPlaceholder");const paperWrap=document.getElementById(isC?"previewCustodianSigWrap":"previewIssuingSigWrap");const paperImg=document.getElementById(isC?"previewCustodianSig":"previewIssuingSig");const key=isC?ICS_SIG_C_KEY:ICS_SIG_I_KEY;if(src){if(previewImg){previewImg.src=src;previewImg.style.display="block";}if(placeholder)placeholder.style.display="none";if(paperWrap)paperWrap.style.display="flex";if(paperImg)paperImg.src=src;try{localStorage.setItem(key,src);}catch(e){}}else{if(previewImg){previewImg.src="";previewImg.style.display="none";}if(placeholder)placeholder.style.display="inline";if(paperWrap)paperWrap.style.display="none";if(paperImg)paperImg.src="";try{localStorage.removeItem(key);}catch(e){}}}
    try{const s=localStorage.getItem(ICS_SIG_C_KEY);if(s)applySig("custodian",s);}catch(e){}
    try{const s=localStorage.getItem(ICS_SIG_I_KEY);if(s)applySig("issuing",s);}catch(e){}
    function wireSignature(side){const isC=side==="custodian";const inputEl=document.getElementById(isC?"custodianSigInput":"issuingSigInput");const uploadBtn=document.getElementById(isC?"uploadCustodianSigBtn":"uploadIssuingSigBtn");const clearBtn=document.getElementById(isC?"clearCustodianSigBtn":"clearIssuingSigBtn");uploadBtn?.addEventListener("click",()=>inputEl?.click());clearBtn?.addEventListener("click",()=>{applySig(side,null);if(inputEl)inputEl.value="";});inputEl?.addEventListener("change",function(){const file=this.files?.[0];if(!file||!file.type.startsWith("image/"))return;const reader=new FileReader();reader.onload=ev=>applySig(side,ev.target.result);reader.readAsDataURL(file);});}
    wireSignature("custodian");wireSignature("issuing");
    const photoInput=document.getElementById("icsPhotoInput");
    document.getElementById("icsUploadPhotoBtn")?.addEventListener("click",()=>photoInput?.click());
    function applyICSPhoto(src){const safe=src||PLACEHOLDER;const side=document.getElementById("icsPhotoSidePreview");const paper=document.getElementById("previewPaperPhoto");if(side)side.src=safe;if(paper)paper.src=safe;}
    try{const saved=localStorage.getItem(PHOTO_KEY);if(saved)applyICSPhoto(saved);}catch(e){}
    photoInput?.addEventListener("change",function(){const file=this.files?.[0];if(!file||!file.type.startsWith("image/"))return;const reader=new FileReader();reader.onload=ev=>{const src=ev.target.result;applyICSPhoto(src);try{localStorage.setItem(PHOTO_KEY,src);}catch(e){}};reader.readAsDataURL(file);});
    document.getElementById("icsResetPhotoBtn")?.addEventListener("click",()=>{applyICSPhoto(PLACEHOLDER);if(photoInput)photoInput.value="";try{localStorage.removeItem(PHOTO_KEY);}catch(e){}});
  })();

});
</script>
</body>
</html>