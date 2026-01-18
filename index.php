<?php ?><!doctype html>
<html lang="bn" data-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover" />
  <title>গ্রাম সেবা | প্রিমিয়াম ডিজিটাল পোর্টাল</title>

  <meta name="description" content="সরিষাবাড়ী উপজেলার ১৮৩টি গ্রাম ও ৮টি ইউনিয়নের ডিজিটাল সেবার প্ল্যাটফর্ম।">
  <link rel="manifest" href="manifest.json">
  <link rel="icon" type="image/png" href="assets/img/logo.png">
  <link rel="apple-touch-icon" href="assets/img/logo.png">
  <meta name="theme-color" content="#10b981">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap');

    :root {
      --p-primary: #10b981;
      --p-primary-deep: #059669;
      --p-secondary: #6366f1;
      --p-accent: #f59e0b;
      --p-danger: #ef4444;
      --p-info: #0ea5e9;

      --p-bg: #f8fafc;
      --p-surface: #ffffff;
      --p-text: #0f172a;
      --p-text-muted: #64748b;

      --p-border: rgba(226, 232, 240, 0.86);
      --p-glass: rgba(255, 255, 255, 0.78);
      --p-glass-border: rgba(255, 255, 255, 0.55);

      --p-shadow-sm: 0 6px 14px rgba(0,0,0,.06);
      --p-shadow-md: 0 14px 28px rgba(0,0,0,.10);
      --p-shadow-lg: 0 22px 55px rgba(0,0,0,.14);
      --p-shadow-premium: 0 30px 70px rgba(16, 185, 129, 0.22);

      --p-radius-sm: 12px;
      --p-radius-md: 20px;
      --p-radius-lg: 34px;
      --p-transition: all 0.38s cubic-bezier(0.4, 0, 0.2, 1);

      --chip-green: rgba(16,185,129,.14);
      --chip-yellow: rgba(245,158,11,.16);
      --chip-red: rgba(239,68,68,.14);
      --chip-blue: rgba(14,165,233,.12);
    }

    [data-theme="dark"] {
      --p-bg: #020617;
      --p-surface: #0f172a;
      --p-text: #f8fafc;
      --p-text-muted: #94a3b8;
      --p-border: rgba(30, 41, 59, 0.6);
      --p-glass: rgba(15, 23, 42, 0.86);
      --p-glass-border: rgba(255, 255, 255, 0.06);
      --p-shadow-premium: 0 30px 70px rgba(0, 0, 0, 0.55);

      --chip-green: rgba(16,185,129,.18);
      --chip-yellow: rgba(245,158,11,.18);
      --chip-red: rgba(239,68,68,.18);
      --chip-blue: rgba(14,165,233,.16);
    }

    * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; margin: 0; padding: 0; }
    html, body { height: 100%; width: 100%; scroll-behavior: smooth; }

    body {
      font-family: 'Hind Siliguri', 'Inter', sans-serif;
      background:
        radial-gradient(circle at 10% 5%, rgba(16,185,129,.10), transparent 42%),
        radial-gradient(circle at 95% 8%, rgba(99,102,241,.08), transparent 45%),
        radial-gradient(circle at 20% 95%, rgba(245,158,11,.08), transparent 46%),
        var(--p-bg);
      color: var(--p-text);
      overflow-x: hidden;
      line-height: 1.6;
      transition: var(--p-transition);
    }

    /* ===== Animations ===== */
    @keyframes slideUpFade { from { opacity: 0; transform: translateY(26px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes spin { to { transform: rotate(360deg); } }
    @keyframes micPulse {
      0%{ box-shadow: 0 0 0 0 rgba(239,68,68,.30); }
      70%{ box-shadow: 0 0 0 14px rgba(239,68,68,0); }
      100%{ box-shadow: 0 0 0 0 rgba(239,68,68,0); }
    }
    @keyframes softGlow {
      0%{ transform: translateY(0); filter: brightness(1); }
      50%{ transform: translateY(-1px); filter: brightness(1.08); }
      100%{ transform: translateY(0); filter: brightness(1); }
    }

    /* Wrapper */
    .premium-wrapper {
      max-width: 600px;
      margin: 0 auto;
      min-height: 100vh;
      padding-bottom: 120px;
      position: relative;
    }

    /* Top Navbar */
    .top-navbar {
      position: sticky; top: 0; z-index: 1000;
      background: var(--p-glass);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--p-glass-border);
      padding: 16px 20px;
      display: flex; align-items: center; justify-content: space-between;
      transition: var(--p-transition);
    }
    .top-navbar.scrolled { padding: 10px 20px; box-shadow: var(--p-shadow-md); }

    .brand-identity { display:flex; align-items:center; gap:12px; min-width:0; }
    .logo-frame {
      width: 48px; height: 48px; border-radius: 16px;
      padding: 2px;
      background: linear-gradient(135deg, var(--p-primary), var(--p-secondary));
      box-shadow: var(--p-shadow-sm);
      transition: var(--p-transition);
      position:relative;
      overflow:hidden;
    }
    .logo-frame::after{
      content:"";
      position:absolute;
      inset:-30%;
      background: radial-gradient(circle, rgba(245,158,11,.55), transparent 55%);
      opacity:.20;
    }
    .logo-frame img {
      width: 100%; height: 100%;
      border-radius: 14px;
      object-fit: cover;
      background:#fff;
      position:relative;
      z-index:1;
    }

    .brand-text { min-width:0; }
    .brand-text h1 {
      font-size: 20px;
      font-weight: 900;
      line-height: 1.05;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
      background: linear-gradient(to right, var(--p-primary), var(--p-secondary));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }
    .brand-text p {
      font-size: 10px;
      font-weight: 900;
      text-transform: uppercase;
      color: var(--p-text-muted);
      letter-spacing: 0.55px;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
      margin-top:2px;
    }

    .fab-theme {
      width: 44px; height: 44px; border-radius: 16px;
      background: var(--p-surface);
      border: 1px solid var(--p-border);
      display:flex; align-items:center; justify-content:center;
      cursor:pointer;
      box-shadow: var(--p-shadow-sm);
      font-size: 18px;
      transition: var(--p-transition);
      user-select:none;
    }
    .fab-theme:active{ transform: scale(.98); }

    .install-pill{
      height:44px;
      padding: 0 14px;
      border-radius: 16px;
      border: 1px solid rgba(16,185,129,.28);
      background: rgba(16,185,129,.12);
      color: var(--p-primary);
      font-weight: 900;
      display:none;
      align-items:center;
      gap:8px;
      cursor:pointer;
      box-shadow: var(--p-shadow-sm);
      transition: var(--p-transition);
    }
    .install-pill:active{ transform: scale(.98); }

    /* Offline Banner */
    .offline-banner{
      margin: 12px 20px 0;
      border-radius: 18px;
      padding: 10px 12px;
      font-weight: 900;
      font-size: 13px;
      display:none;
      background: rgba(239,68,68,.10);
      border: 1px solid rgba(239,68,68,.18);
      color: #b91c1c;
      animation: slideUpFade .5s ease;
    }

    /* Hero */
    .hero-dashboard { padding: 22px 20px; }
    .welcome-card {
      border-radius: var(--p-radius-lg);
      padding: 32px 22px;
      color:#fff;
      position: relative;
      overflow:hidden;
      box-shadow: var(--p-shadow-lg);
      animation: slideUpFade 0.85s ease;
      background:
        radial-gradient(circle at 12% 12%, rgba(16,185,129,.55), transparent 42%),
        radial-gradient(circle at 88% 18%, rgba(245,158,11,.35), transparent 45%),
        radial-gradient(circle at 28% 92%, rgba(99,102,241,.35), transparent 45%),
        linear-gradient(145deg, #111827, #0b1220);
    }
    .welcome-card::before{
      content:"";
      position:absolute;
      inset:-2px;
      border-radius: var(--p-radius-lg);
      border:1px solid rgba(255,255,255,.12);
      opacity:.85;
      pointer-events:none;
    }
    .welcome-card h2 { font-size: 24px; font-weight: 900; margin-bottom: 10px; }
    .welcome-card p { font-size: 13.5px; opacity: 0.88; max-width: 95%; line-height: 1.5; }

    /* Chips */
    .quick-chips{
      margin-top: 14px;
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      position:relative;
      z-index:2;
    }
    .chip{
      padding: 10px 12px;
      border-radius: 999px;
      font-weight: 900;
      font-size: 12.5px;
      cursor:pointer;
      user-select:none;
      display:inline-flex;
      align-items:center;
      gap:8px;
      border: 1px solid rgba(255,255,255,.16);
      background: rgba(255,255,255,.10);
      box-shadow: 0 18px 40px rgba(0,0,0,.16);
      transition: var(--p-transition);
      animation: slideUpFade .65s ease backwards;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    .chip:active{ transform: scale(.98); }
    .chip.green{ color:#d1fae5; }
    .chip.yellow{ color:#fde68a; }
    .chip.red{ color:#fecaca; }
    .chip.blue{ color:#bae6fd; }

    /* Search box */
    .search-filter-engine { margin: -38px 20px 0; position:relative; z-index:100; }

    .search-container {
      background: var(--p-surface);
      border-radius: 22px;
      padding: 12px;
      border: 1px solid var(--p-border);
      box-shadow: 0 22px 55px rgba(0,0,0,0.12);
      transition: var(--p-transition);
      animation: slideUpFade 0.7s ease;
      position:relative;
      overflow:hidden;
    }
    .search-container::after{
      content:"";
      position:absolute;
      top:-60px;
      right:-60px;
      width:180px;height:180px;
      border-radius:999px;
      background: radial-gradient(circle, rgba(245,158,11,.25), transparent 60%);
      opacity:.8;
      pointer-events:none;
    }

    .main-search-input{
      display:flex; align-items:center;
      background: var(--p-bg);
      border-radius: 18px;
      padding: 6px 12px;
      border: 2px solid transparent;
      transition: var(--p-transition);
      position:relative;
      z-index:1;
    }
    .main-search-input:focus-within{
      border-color: var(--p-primary);
      background: var(--p-surface);
      box-shadow: 0 0 0 6px rgba(16,185,129,.12);
    }

    .main-search-input input{
      flex:1;
      border:none;
      background:none;
      padding: 12px;
      font-size: 16px;
      color: var(--p-text);
      font-family: inherit;
      font-weight: 900;
      outline:none;
    }

    .btn-icon{
      width: 42px;height:42px;border-radius: 14px;
      display:flex;align-items:center;justify-content:center;
      cursor:pointer;
      transition: var(--p-transition);
      border:none;
      user-select:none;
      position:relative;
      z-index:1;
    }
    .btn-icon:active{ transform: scale(.98); }

    .btn-voice{
      color: var(--p-danger);
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239,68,68,.18);
      font-size: 18px;
    }
    .btn-voice.listening{ animation: micPulse 1.15s ease-in-out infinite; }

    .btn-submit{
      background: linear-gradient(135deg, var(--p-primary), var(--p-secondary));
      color:#fff;
      margin-left: 8px;
      box-shadow: 0 12px 22px rgba(99,102,241,.22);
      border: 1px solid rgba(99,102,241,.25);
      font-size: 18px;
    }

    /* Filters */
    .advanced-filters-grid{
      display:grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      margin-top: 15px;
      max-height: 0;
      overflow:hidden;
      transition: max-height .55s ease;
      position:relative;
      z-index:1;
    }
    .advanced-filters-grid.active{ max-height: 680px; }

    .filter-group label{
      display:block;
      font-size: 11px;
      font-weight: 900;
      color: var(--p-text-muted);
      margin:0 0 6px 6px;
      text-transform: uppercase;
      letter-spacing: .4px;
    }

    .premium-select{
      width:100%;
      padding: 12px;
      border-radius: 14px;
      border: 1px solid var(--p-border);
      background: var(--p-bg);
      color: var(--p-text);
      font-size: 14px;
      font-weight: 900;
      appearance:none;
      cursor:pointer;
      outline:none;
      transition: var(--p-transition);
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
      background-repeat:no-repeat;
      background-position:right 12px center;
      background-size:14px;
    }
    .premium-select:focus{
      box-shadow: 0 0 0 6px rgba(99,102,241,.12);
      transform: translateY(-1px);
    }

    .toggle-filters{
      display:flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      margin-top: 14px;
      font-size: 13px;
      font-weight: 900;
      color: var(--p-primary);
      cursor:pointer;
      padding: 8px;
      user-select:none;
    }

    .filter-actions{
      display:flex;
      gap:10px;
      margin-top: 12px;
      flex-wrap:wrap;
      grid-column: 1 / -1;
    }
    .action-btn{
      flex:1;
      min-width: 120px;
      padding: 12px 12px;
      border-radius: 16px;
      border: 1px solid var(--p-border);
      background: var(--p-surface);
      font-weight: 900;
      cursor:pointer;
      box-shadow: var(--p-shadow-sm);
      transition: var(--p-transition);
    }
    .action-btn:active{ transform: scale(.98); }
    .action-apply{
      border-color: rgba(16,185,129,.22);
      background: rgba(16,185,129,.12);
      color: var(--p-primary);
    }
    .action-reset{
      border-color: rgba(239,68,68,.20);
      background: rgba(239,68,68,.10);
      color: var(--p-danger);
    }

    /* Section Header Unique */
    .service-grid-header{
      padding: 30px 20px 15px;
      display:flex;
      align-items:center;
      justify-content:space-between;
    }

    .title-wrap{
      display:flex;
      flex-direction:column;
      gap:2px;
    }
    .title-wrap h3{
      font-size: 18px;
      font-weight: 900;
      line-height:1.1;
    }
    .title-wrap small{
      font-size: 11px;
      font-weight: 900;
      color: var(--p-text-muted);
    }

    .live-indicator{
      display:flex;
      align-items:center;
      gap:6px;
      font-size: 11px;
      font-weight: 900;
      color: var(--p-primary);
      padding: 8px 10px;
      border-radius: 999px;
      background: rgba(16,185,129,.10);
      border: 1px solid rgba(16,185,129,.18);
      box-shadow: var(--p-shadow-sm);
    }
    .dot{
      width:8px;height:8px;border-radius:50%;
      background: var(--p-primary);
      animation: softGlow 1.2s ease-in-out infinite;
    }

    /* Cards */
    .service-grid{
      display:grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
      padding: 0 20px;
    }

    .service-card{
      background: var(--p-surface);
      border: 1px solid var(--p-border);
      border-radius: 22px;
      padding: 20px 14px;
      text-decoration:none;
      text-align:center;
      box-shadow: var(--p-shadow-sm);
      transition: var(--p-transition);
      position:relative;
      overflow:hidden;
      animation: slideUpFade .60s ease backwards;
    }
    .service-card::after{
      content:"";
      position:absolute;
      top:-50px;
      left:-50px;
      width: 140px;
      height: 140px;
      border-radius:999px;
      background: radial-gradient(circle, rgba(16,185,129,.20), transparent 62%);
      opacity:.85;
      pointer-events:none;
    }
    .service-card:hover{
      transform: translateY(-8px);
      border-color: rgba(16,185,129,.40);
      box-shadow: var(--p-shadow-premium);
    }
    .service-card:active{ transform: translateY(0) scale(.99); }

    .service-icon{
      width: 62px;
      height: 62px;
      border-radius: 20px;
      background: var(--p-bg);
      margin: 0 auto 12px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size: 30px;
      transition: var(--p-transition);
      position:relative;
      z-index:1;
    }
    .service-card:hover .service-icon{
      background: linear-gradient(135deg, var(--p-primary), var(--p-secondary));
      color:#fff;
      transform: rotate(-9deg) scale(1.1);
      box-shadow: 0 18px 45px rgba(99,102,241,.20);
    }

    .service-card strong{
      display:block;
      font-size: 15px;
      font-weight: 900;
      color: var(--p-text);
      margin-bottom: 5px;
      position:relative;
      z-index:1;
    }
    .service-card span{
      font-size: 12px;
      color: var(--p-text-muted);
      font-weight: 800;
      position:relative;
      z-index:1;
    }

    /* ✅ NEW UNIQUE ALL SERVICES BUTTON */
    .cta-wrap{
      padding: 18px 20px 0;
    }

    .cta-btn{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:14px;
      padding: 16px 16px;
      border-radius: 24px;
      text-decoration:none;
      border: 1px solid rgba(245,158,11,.22);
      background:
        radial-gradient(circle at 15% 15%, rgba(245,158,11,.22), transparent 42%),
        radial-gradient(circle at 85% 30%, rgba(16,185,129,.18), transparent 48%),
        linear-gradient(135deg, rgba(245,158,11,.16), rgba(255,255,255,.95));
      box-shadow: 0 22px 55px rgba(0,0,0,.12);
      transition: var(--p-transition);
      overflow:hidden;
      position:relative;
      animation: slideUpFade .65s ease;
    }

    [data-theme="dark"] .cta-btn{
      background:
        radial-gradient(circle at 15% 15%, rgba(245,158,11,.22), transparent 42%),
        radial-gradient(circle at 85% 30%, rgba(16,185,129,.18), transparent 48%),
        linear-gradient(135deg, rgba(245,158,11,.14), rgba(15,23,42,.92));
      border: 1px solid rgba(245,158,11,.18);
    }

    .cta-btn::after{
      content:"";
      position:absolute;
      top:-60px;
      right:-60px;
      width:200px;
      height:200px;
      border-radius:999px;
      background: radial-gradient(circle, rgba(99,102,241,.22), transparent 60%);
      opacity:.9;
      pointer-events:none;
    }

    .cta-left{
      display:flex;
      align-items:center;
      gap:12px;
      position:relative;
      z-index:1;
      min-width:0;
    }

    .cta-ico{
      width: 52px;
      height: 52px;
      border-radius: 18px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size: 22px;
      background: rgba(245,158,11,.14);
      border: 1px solid rgba(245,158,11,.22);
      box-shadow: 0 14px 35px rgba(245,158,11,.16);
      flex:0 0 auto;
    }

    .cta-text{
      min-width:0;
    }

    .cta-text strong{
      display:block;
      font-size: 15px;
      font-weight: 900;
      color: var(--p-text);
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }

    .cta-text span{
      display:block;
      font-size: 11.5px;
      font-weight: 800;
      margin-top: 2px;
      color: var(--p-text-muted);
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }

    .cta-right{
      display:flex;
      align-items:center;
      gap:10px;
      position:relative;
      z-index:1;
      flex:0 0 auto;
    }

    .cta-count{
      font-size: 12px;
      font-weight: 900;
      padding: 8px 10px;
      border-radius: 999px;
      background: rgba(16,185,129,.12);
      border: 1px solid rgba(16,185,129,.18);
      color: var(--p-primary);
      box-shadow: var(--p-shadow-sm);
    }

    .cta-arrow{
      width: 44px;
      height: 44px;
      border-radius: 16px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: linear-gradient(135deg, var(--p-primary), var(--p-secondary));
      color:#fff;
      box-shadow: 0 18px 45px rgba(99,102,241,.18);
      font-size: 18px;
      transition: var(--p-transition);
    }

    .cta-btn:hover{
      transform: translateY(-3px);
      box-shadow: 0 28px 65px rgba(0,0,0,.16);
    }
    .cta-btn:active{
      transform: translateY(0) scale(.99);
    }
    .cta-btn:hover .cta-arrow{
      transform: translateX(3px);
    }

    /* Bottom Nav */
    .bottom-nav-anchor{
      position:fixed;
      bottom: 18px;
      left:0;right:0;
      display:flex;
      justify-content:center;
      z-index: 1000;
      padding: 0 16px;
    }
    .bottom-nav-bar{
      width: min(560px, 100%);
      background: var(--p-glass);
      backdrop-filter: blur(30px);
      -webkit-backdrop-filter: blur(30px);
      border: 1px solid var(--p-glass-border);
      padding: 12px 18px;
      border-radius: 100px;
      display:flex;
      justify-content: space-around;
      box-shadow: 0 22px 60px rgba(0,0,0,0.20);
    }
    .nav-item{
      display:flex;
      flex-direction:column;
      align-items:center;
      text-decoration:none;
      color: var(--p-text-muted);
      gap:4px;
      transition: var(--p-transition);
      font-weight: 900;
      user-select:none;
      padding: 4px 8px;
      border-radius: 14px;
    }
    .nav-item:active{ transform: scale(.98); }
    .nav-item.active{
      color: var(--p-primary);
      transform: translateY(-3px);
      background: rgba(16,185,129,.10);
      border: 1px solid rgba(16,185,129,.18);
    }
    .nav-item i{ font-size:22px; font-style:normal; }
    .nav-item span{ font-size:11px; font-weight:900; }

    /* Preloader */
    #preloader{
      position: fixed;
      inset:0;
      z-index:99999;
      background: var(--p-bg);
      display:flex;
      align-items:center;
      justify-content:center;
      transition: .85s cubic-bezier(0.8, 0, 0.2, 1);
    }
    #preloader.hide{
      transform: translateY(-100%);
      opacity:0;
      visibility:hidden;
    }
    .loader-circle{
      width:70px;height:70px;
      border:5px solid var(--p-primary-deep);
      border-top-color: transparent;
      border-radius:50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 20px;
    }

    /* Toast */
    .toast{
      position: fixed;
      left: 50%;
      bottom: 100px;
      transform: translateX(-50%);
      z-index: 99999;
      display:none;
      align-items:center;
      gap:10px;
      background: rgba(255,255,255,.92);
      border: 1px solid rgba(226,232,240,.85);
      box-shadow: 0 20px 60px rgba(0,0,0,.18);
      border-radius: 999px;
      padding: 10px 14px;
      font-weight: 900;
      font-size: 13px;
      color: var(--p-text-muted);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      animation: slideUpFade .22s ease;
    }
    [data-theme="dark"] .toast{
      background: rgba(15,23,42,.90);
      border: 1px solid rgba(255,255,255,.08);
      color: rgba(148,163,184,.90);
    }
    .toastDot{
      width:10px;height:10px;border-radius:999px;
      background: linear-gradient(135deg, var(--p-primary), var(--p-accent), var(--p-danger));
      box-shadow: 0 0 0 6px rgba(245,158,11,.10);
    }

    /* Mini loading */
    .miniLoad{
      position: fixed;
      left:0;right:0;top: 12px;
      z-index: 99999;
      display:none;
      justify-content:center;
      pointer-events:none;
    }
    .miniLoad .box{
      display:flex;
      align-items:center;
      gap:10px;
      background: rgba(255,255,255,.92);
      border: 1px solid rgba(226,232,240,.85);
      border-radius: 999px;
      padding: 10px 14px;
      box-shadow: 0 20px 60px rgba(0,0,0,.18);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      font-weight: 900;
      color: var(--p-text-muted);
      animation: slideUpFade .22s ease;
    }
    [data-theme="dark"] .miniLoad .box{
      background: rgba(15,23,42,.90);
      border: 1px solid rgba(255,255,255,.08);
      color: rgba(148,163,184,.90);
    }
    .miniSpinner{
      width:16px;height:16px;border-radius:999px;
      border:3px solid rgba(148,163,184,.35);
      border-top-color: rgba(16,185,129,.95);
      animation: spin .75s linear infinite;
    }

    @media(max-width: 400px){
      .service-grid{ gap:12px; }
      .service-card{ padding:18px 10px; }
      .brand-text p{ display:none; }
    }
  </style>
</head>

<body>

  <!-- Preloader -->
  <div id="preloader">
    <div style="text-align:center;">
      <img src="assets/img/logo.png" style="width: 100px; border-radius: 28px; box-shadow: var(--p-shadow-lg);" alt="Logo">
      <div class="loader-circle" style="margin-top: 25px;"></div>
      <h2 style="font-weight: 900; color: var(--p-primary);">গ্রাম সেবা</h2>
      <p style="color: var(--p-text-muted); font-size: 13px; font-weight: 900; margin-top: 8px;">আপনার সেবায় আমরা সর্বদা...</p>
    </div>
  </div>

  <!-- Toast -->
  <div class="toast" id="toast">
    <div class="toastDot"></div>
    <div id="toastText">Ready ✅</div>
  </div>

  <!-- Mini loading -->
  <div class="miniLoad" id="miniLoad">
    <div class="box">
      <div class="miniSpinner"></div>
      <div>Searching…</div>
    </div>
  </div>

  <div class="premium-wrapper">

    <header class="top-navbar" id="navbar">
      <div class="brand-identity">
        <div class="logo-frame"><img src="assets/img/logo.png" alt="Gram Seba Logo"></div>
        <div class="brand-text">
          <h1>গ্রাম সেবা</h1>
          <p>সরিষাবাড়ী ডিজিটাল পোর্টাল</p>
        </div>
      </div>

      <div style="display:flex;gap:10px;align-items:center;">
        <button class="install-pill" id="installBtn" type="button">⬇️ Install</button>
        <div class="fab-theme" onclick="toggleTheme()" id="themeSwitcher" title="Theme">🌙</div>
        <a href="admin/login.php" class="fab-theme" style="text-decoration:none;" title="Admin">🔒</a>
      </div>
    </header>

    <div class="offline-banner" id="offlineBanner">⚠️ আপনি এখন Offline Mode এ আছেন। Cached data দেখাবে ✅</div>

    <main>
      <section class="hero-dashboard">
        <div class="welcome-card">
          <h2>স্বাগতম, ডিজিটাল সরিষাবাড়ী!</h2>
          <p>ডাক্তার, রক্ত, অ্যাম্বুলেন্স সহ ১৮৩+ গ্রাম ও ৮টি ইউনিয়নের সকল জরুরি তথ্য এখন আপনার হাতের মুঠোয়।</p>

          <div class="quick-chips">
            <div class="chip green" onclick="quickSearch('ডাক্তার')">🏥 ডাক্তার</div>
            <div class="chip red" onclick="quickSearch('A+ রক্ত লাগবে')">🩸 রক্ত</div>
            <div class="chip yellow" onclick="quickSearch('অ্যাম্বুলেন্স')">🚑 অ্যাম্বুলেন্স</div>
            <div class="chip blue" onclick="quickSearch('জরুরি কল')">🆘 জরুরি</div>
          </div>
        </div>
      </section>

      <section class="search-filter-engine">
        <div class="search-container">
          <div class="main-search-input">
            <input type="text" id="q" placeholder="কি খুঁজছেন? যেমন: ডাক্তার / A+ রক্ত..." onkeydown="handleEnter(event)">
            <button class="btn-icon btn-voice" id="voiceBtn" onclick="startVoiceSearch()" title="ভয়েস সার্চ">🎤</button>
            <button class="btn-icon btn-submit" onclick="performSearch()" title="সার্চ">🔍</button>
          </div>

          <div class="advanced-filters-grid" id="filterGrid">
            <div class="filter-group">
              <label>ক্যাটাগরি (60+ Ready)</label>
              <select id="fCategory" class="premium-select">
                <option value="">সব ক্যাটাগরি</option>
                <option>ডাক্তার</option>
                <option>ভেট ডাক্তার</option>
                <option>অ্যাম্বুলেন্স</option>
                <option>রক্ত ডোনার</option>
                <option>ফার্মেসি</option>
                <option>ডায়াগনস্টিক / টেস্ট</option>
                <option>হাসপাতাল/ক্লিনিক</option>
                <option>মিস্ত্রি সার্ভিস</option>
                <option>স্কুল/কলেজ</option>
                <option>সরকারি অফিস</option>
                <option>ব্যাংক/ATM/বিকাশ</option>
                <option>জরুরি কল</option>
                <option>হোটেল/রেস্টুরেন্ট</option>
                <option>বাস কাউন্টার</option>
                <option>ট্রাভেল/ট্যুর</option>
                <option>ঘুরাঘুরি জায়গা</option>
                <option>কুরিয়ার সার্ভিস</option>
                <option>ইন্টারনেট সার্ভিস</option>
                <option>মোবাইল সার্ভিস</option>
                <option>কম্পিউটার সার্ভিস</option>
                <option>ড্রাইভার/রেন্ট কার</option>
              </select>
            </div>

            <div class="filter-group">
              <label>ইউনিয়ন (৮টি)</label>
              <select id="fUnion" class="premium-select">
                <option value="">সব ইউনিয়ন</option>
                <option>সরিষাবাড়ী</option>
                <option>পিংনা</option>
                <option>ভাটারা</option>
                <option>ডোয়াইল</option>
                <option>মহাদান</option>
                <option>সাতপোয়া</option>
                <option>পোগলদিঘা</option>
                <option>আওনা</option>
              </select>
            </div>

            <div class="filter-group">
              <label>ব্লাড গ্রুপ</label>
              <select id="fBlood" class="premium-select">
                <option value="">সব গ্রুপ</option>
                <option>A+</option><option>A-</option>
                <option>B+</option><option>B-</option>
                <option>AB+</option><option>AB-</option>
                <option>O+</option><option>O-</option>
              </select>
            </div>

            <div class="filter-group">
              <label>গ্রাম</label>
              <select id="fVillage" class="premium-select">
                <option value="">সব গ্রাম</option>
                <option>সকল গ্রাম</option>
              </select>
            </div>

            <div class="filter-actions">
              <button class="action-btn action-apply" onclick="performSearch()">✅ Apply Filter</button>
              <button class="action-btn action-reset" onclick="resetFilters()">♻️ Reset</button>
            </div>
          </div>

          <div class="toggle-filters" onclick="toggleFilters()" id="filterToggleBtn">
            <span>অ্যাডভান্সড ফিল্টার</span> 🔽
          </div>
        </div>
      </section>

      <section class="service-grid-header">
        <div class="title-wrap">
          <h3>জনপ্রিয় সেবা</h3>
          <small>এক ট্যাপে দ্রুত সার্ভিস নিন ✅</small>
        </div>
        <div class="live-indicator">
          <div class="dot"></div>
          <span>LIVE</span>
        </div>
      </section>

      <div class="service-grid">
        <a href="pages/doctors.php" class="service-card" style="animation-delay: 0.08s;">
          <div class="service-icon">🏥</div>
          <strong>ডাক্তার</strong>
          <span>বিশেষজ্ঞ সেবা</span>
        </a>

        <a href="pages/blood.php" class="service-card" style="animation-delay: 0.16s;">
          <div class="service-icon">🩸</div>
          <strong>রক্ত ডোনার</strong>
          <span>জরুরি প্রয়োজনে</span>
        </a>

        <a href="pages/ambulance.php" class="service-card" style="animation-delay: 0.24s;">
          <div class="service-icon">🚑</div>
          <strong>অ্যাম্বুলেন্স</strong>
          <span>২৪ ঘণ্টা সার্ভিস</span>
        </a>

        <a href="pages/pharmacy.php" class="service-card" style="animation-delay: 0.32s;">
          <div class="service-icon">💊</div>
          <strong>ফার্মেসি</strong>
          <span>নিকটস্থ ঔষধ</span>
        </a>

        <a href="pages/emergency.php" class="service-card" style="animation-delay: 0.40s;">
          <div class="service-icon">🆘</div>
          <strong>জরুরি কল</strong>
          <span>পুলিশ / ফায়ার</span>
        </a>

        <a href="pages/vet.php" class="service-card" style="animation-delay: 0.48s;">
          <div class="service-icon">🐄</div>
          <strong>ভেট ডাক্তার</strong>
          <span>পশু চিকিৎসা</span>
        </a>
      </div>

      <!-- ✅ SUPER UNIQUE CTA BUTTON -->
      <div class="cta-wrap">
        <a href="pages/all-services.php" class="cta-btn">
          <div class="cta-left">
            <div class="cta-ico">📌</div>
            <div class="cta-text">
              <strong>সব সেবা দেখুন (All Services)</strong>
              <span>২০০+ সার্ভিস • ক্যাটাগরি • ফিল্টার • সার্চ ✅</span>
            </div>
          </div>
          <div class="cta-right">
            <div class="cta-count">200+</div>
            <div class="cta-arrow">➜</div>
          </div>
        </a>
      </div>

      <footer style="text-align:center; padding: 40px 20px; color: var(--p-text-muted); font-size: 13px; font-weight: 900;">
        <p>© 2026 GRAM SEBA SARISHABARI</p>
        <p style="font-size: 11px; margin-top: 5px;">স্মার্ট উপজেলা গড়ার অঙ্গীকার</p>
      </footer>
    </main>

    <div class="bottom-nav-anchor">
      <nav class="bottom-nav-bar">
        <a href="index.php" class="nav-item active">
          <i>🏠</i><span>Home</span>
        </a>
        <a href="javascript:void(0)" onclick="focusSearch()" class="nav-item">
          <i>🔍</i><span>Search</span>
        </a>
        <a href="pages/emergency.php" class="nav-item">
          <i>🆘</i><span>Alert</span>
        </a>
        <a href="pages/menu.php" class="nav-item">
          <i>☰</i><span>Menu</span>
        </a>
      </nav>
    </div>

  </div>

  <script>
    // Load
    window.addEventListener("load", () => {
      setTimeout(() => {
        document.getElementById("preloader").classList.add("hide");
        showToast("Ready ✅");
      }, 1050);

      initTheme();
      updateOnlineStatus();
    });

    // Navbar scroll
    window.addEventListener("scroll", () => {
      const navbar = document.getElementById("navbar");
      if (window.scrollY > 50) navbar.classList.add("scrolled");
      else navbar.classList.remove("scrolled");
    });

    // Offline
    const offlineBanner = document.getElementById("offlineBanner");
    function updateOnlineStatus(){
      offlineBanner.style.display = navigator.onLine ? "none" : "block";
    }
    window.addEventListener("online", updateOnlineStatus);
    window.addEventListener("offline", updateOnlineStatus);

    // Toast
    const toast = document.getElementById("toast");
    const toastText = document.getElementById("toastText");
    function showToast(msg){
      toastText.innerText = msg;
      toast.style.display = "flex";
      setTimeout(()=> toast.style.display="none", 1500);
    }

    // Mini loading
    const miniLoad = document.getElementById("miniLoad");
    function showMiniLoad(){
      miniLoad.style.display = "flex";
      setTimeout(()=> miniLoad.style.display="none", 900);
    }

    // Toggle Filters
    function toggleFilters() {
      const grid = document.getElementById("filterGrid");
      const btn = document.getElementById("filterToggleBtn");
      const isActive = grid.classList.toggle("active");
      btn.innerHTML = isActive ? "<span>ফিল্টার বন্ধ করুন</span> 🔼" : "<span>অ্যাডভান্সড ফিল্টার</span> 🔽";
      if (window.navigator.vibrate) window.navigator.vibrate(10);
    }

    // Reset
    function resetFilters(){
      document.getElementById("q").value = "";
      document.getElementById("fCategory").value = "";
      document.getElementById("fUnion").value = "";
      document.getElementById("fBlood").value = "";
      document.getElementById("fVillage").value = "";
      showToast("Reset ✅");
    }

    // Search
    function performSearch() {
      const q = document.getElementById("q").value.trim();
      const cat = document.getElementById("fCategory").value.trim();
      const uni = document.getElementById("fUnion").value.trim();
      const bld = document.getElementById("fBlood").value.trim();
      const vil = document.getElementById("fVillage").value.trim();

      if (!q && !cat && !uni && !bld && !vil) {
        document.getElementById("q").focus();
        showToast("কিছু লিখুন ✅");
        return;
      }

      let url = "api/search.php?";
      if (q) url += "q=" + encodeURIComponent(q) + "&";
      if (cat) url += "category=" + encodeURIComponent(cat) + "&";
      if (uni) url += "union=" + encodeURIComponent(uni) + "&";
      if (bld) url += "blood=" + encodeURIComponent(bld) + "&";
      if (vil) url += "village=" + encodeURIComponent(vil) + "&";

      url = url.replace(/&$/, "");

      showMiniLoad();
      showToast("Searching…");
      setTimeout(()=> window.location.href = url, 320);
    }

    function handleEnter(e){
      if(e.key === "Enter"){
        e.preventDefault();
        performSearch();
      }
    }

    function focusSearch(){
      window.scrollTo({ top: 150, behavior: "smooth" });
      setTimeout(()=> document.getElementById("q").focus(), 520);
    }

    function quickSearch(text){
      document.getElementById("q").value = text;
      showToast("Quick ✅ " + text);
      setTimeout(()=> performSearch(), 240);
    }

    // Theme
    function toggleTheme(){
      const html = document.documentElement;
      const isDark = html.getAttribute("data-theme") === "dark";
      const newTheme = isDark ? "light" : "dark";
      html.setAttribute("data-theme", newTheme);
      localStorage.setItem("gs_theme", newTheme);
      document.getElementById("themeSwitcher").innerText = isDark ? "🌙" : "☀️";
      showToast(newTheme === "dark" ? "Dark Mode ✅" : "Light Mode ✅");
    }

    function initTheme(){
      const saved = localStorage.getItem("gs_theme") || "light";
      document.documentElement.setAttribute("data-theme", saved);
      document.getElementById("themeSwitcher").innerText = saved === "dark" ? "☀️" : "🌙";
    }

    // Voice Search
    let recognition = null;
    let listening = false;

    function startVoiceSearch(){
      const Speech = window.SpeechRecognition || window.webkitSpeechRecognition;
      const voiceBtn = document.getElementById("voiceBtn");
      const input = document.getElementById("q");

      if(!Speech){
        alert("ভয়েস সার্চ সাপোর্ট করে না। Chrome ব্যবহার করুন ✅");
        return;
      }

      if(listening && recognition){
        recognition.stop();
        listening = false;
        voiceBtn.classList.remove("listening");
        showToast("Voice Off");
        return;
      }

      recognition = new Speech();
      recognition.lang = "bn-BD";
      recognition.interimResults = false;
      recognition.maxAlternatives = 1;

      recognition.onstart = () => {
        listening = true;
        voiceBtn.classList.add("listening");
        input.placeholder = "🎤 শুনছি... বলুন";
        showToast("Listening 🎤");
      };

      recognition.onend = () => {
        listening = false;
        voiceBtn.classList.remove("listening");
        input.placeholder = "কি খুঁজছেন? যেমন: ডাক্তার / A+ রক্ত...";
      };

      recognition.onresult = (event) => {
        const text = (event.results[0][0].transcript || "").trim();
        input.value = text;
        showToast("✅ " + text);
        setTimeout(()=> performSearch(), 380);
      };

      recognition.start();
    }

    // PWA Install
    let deferredPrompt = null;
    const installBtn = document.getElementById("installBtn");

    window.addEventListener("beforeinstallprompt", (e) => {
      e.preventDefault();
      deferredPrompt = e;
      installBtn.style.display = "inline-flex";
      showToast("Install Ready ✅");
    });

    installBtn.addEventListener("click", async () => {
      if(!deferredPrompt) return;
      deferredPrompt.prompt();
      await deferredPrompt.userChoice;
      deferredPrompt = null;
      installBtn.style.display = "none";
      showToast("Installed ✅");
    });

    // Service worker
    if("serviceWorker" in navigator){
      navigator.serviceWorker.register("sw.js").catch(()=>{});
    }
  </script>

</body>
</html>