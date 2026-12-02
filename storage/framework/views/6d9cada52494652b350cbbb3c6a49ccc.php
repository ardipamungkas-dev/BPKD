<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>


<style>
    .skpd-card-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }

    @media (min-width: 1024px) {
        .skpd-card-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        }
    }

    @media (min-width: 1280px) {
        .skpd-card-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
        }
    }

    @media (max-width: 640px) {
        .skpd-card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
    }

    .ts-control {
        min-height: 40px !important;
        padding-left: 12px !important;
        vertical-align: middle !important;
        font-size: 14px !important;
        margin: 0 auto !important;
        line-height: inherit !important;
    }
   
 @keyframes syncPop {
        0% {
            opacity: 0;
            transform: scale(0.7) translateY(10px);
            filter: blur(10px);
        }
        100% {
            opacity: 1;
            transform: scale(1) translateY(0);
            filter: blur(0);
        }
    }

    /* 2. Animasi untuk Sisi Kiri (Slide & Fade) - Perbaikan */
    @keyframes syncSlide {
        0% {
            opacity: 0;
            transform: translateX(-30px); /* Geser lebih jauh agar lebih terlihat */
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Class yang sudah diseragamkan timenya - Perbaikan */
    .animate-logo-sync {
        /* Durasi sama: 1.2s, Tanpa Delay, Kurva yang sama */
        animation: syncPop 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        will-change: transform, opacity;
    }

    .animate-side-sync {
        /* Tambahkan properti di bawah untuk memastikan animasi berjalan lancar */
        display: block; /* Pastikan element adalah block-level */
        position: relative; /* Atur posisi agar transform bekerja dengan baik */
        animation: syncSlide 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        will-change: transform, opacity;
    }
    
    .modal, .modal-backdrop, [x-show="isOpen"], .modal-container {
    z-index: 99999 !important;
}

    .dashboard-reveal {
        opacity: 0;
        transform: translateY(16px);
        animation: dashboardReveal 520ms cubic-bezier(.22, 1, .36, 1) var(--reveal-delay, 0ms) forwards;
        transition: transform 220ms ease, box-shadow 220ms ease;
        cursor: pointer;
    }

    .dashboard-reveal.dashboard-pop-in {
        animation: dashboardPopIn 520ms cubic-bezier(.22, 1, .36, 1) var(--reveal-delay, 0ms) forwards;
    }

    @keyframes dashboardPopIn {
        0% { opacity: 0; transform: translateY(24px) scale(.94); }
        65% { opacity: 1; transform: translateY(-5px) scale(1.015); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    .dashboard-welcome {
        position: relative;
        overflow: hidden;
        display: flex;
        min-height: 138px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        padding: 1.75rem 2rem;
        border: 2px solid #facc15;
        border-radius: 6px;
        background: #172554;
        color: #fef3c7;
        box-shadow: 8px 8px 0 #facc15, inset 0 0 0 2px rgba(255,255,255,.08);
        animation: welcomeDrop 700ms cubic-bezier(.16, 1, .3, 1) both;
    }


    .welcome-copy { position: relative; z-index: 2; }
    .welcome-kicker { color: #facc15; font-family: ui-monospace, monospace; font-size: .7rem; font-weight: 900; letter-spacing: .2em; }
    .welcome-copy h2 { margin: .5rem 0 .25rem; color: #fff; font-size: clamp(1.25rem, 3vw, 2rem); font-weight: 900; letter-spacing: -.03em; }
    .welcome-copy p { margin: 0; color: #fff; font-size: .85rem; }
    .welcome-filter-wrap { position: relative; z-index: 3; display: grid; gap: .35rem; min-width: 150px; }
    .welcome-filter-label { color: #facc15; font-family: ui-monospace, monospace; font-size: .58rem; font-weight: 900; letter-spacing: .16em; }
    .welcome-chip { width: 100%; min-height: 42px; border: 2px solid #facc15; border-radius: 0; padding: .55rem .75rem; background: #172554; color: #facc15; font-family: ui-monospace, monospace; font-size: .72rem; font-weight: 900; box-shadow: 4px 4px 0 #facc15; cursor: pointer; color-scheme: dark; }
    .welcome-chip option { background: #172554; color: #facc15; font-weight: 700; }
    .welcome-chip:focus,
    .welcome-chip:focus-visible { outline: none !important; box-shadow: 4px 4px 0 #facc15, 0 0 0 2px #172554 !important; }
    .welcome-scanline { position: absolute; inset: 0; background: repeating-linear-gradient(0deg, transparent 0 5px, rgba(255,255,255,.035) 6px); pointer-events: none; }
    .welcome-orbit { position: absolute; border: 1px solid rgba(250,204,21,.3); border-radius: 50%; transform: rotate(-20deg); animation: orbitSpin 12s linear infinite; }
    .welcome-orbit-one { right: 8%; width: 220px; height: 90px; }
    .welcome-orbit-two { right: 13%; width: 160px; height: 160px; animation-direction: reverse; }
    @keyframes welcomeDrop { from { opacity: 0; transform: translateY(-18px) skewX(-2deg); } to { opacity: 1; transform: translateY(0) skewX(0); } }
    @keyframes orbitSpin { to { transform: rotate(340deg); } }
    @keyframes cursorBlink { 50% { opacity: 0; } }
    @media (max-width: 640px) { .dashboard-welcome { padding: 1.25rem; box-shadow: 5px 5px 0 #facc15; } .welcome-filter-wrap { min-width: 112px; } .welcome-filter-label { font-size: .52rem; } .welcome-chip { font-size: .65rem; padding: .45rem; } }

    .dashboard-reveal:hover {
        opacity: 1;
        animation: none;
        transform: translate3d(0, -4px, 0) scale(1);
        box-shadow: 0 14px 28px rgba(15, 23, 42, .12) !important;
        will-change: transform, box-shadow;
    }

    .dashboard-reveal:not(:hover) {
        animation: none;
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
        transition: transform 220ms ease, box-shadow 220ms ease;
    }

    .dashboard-summary-card:hover {
        transform: translate3d(0, -8px, 0) scale(1.01);
        box-shadow: 0 18px 32px rgba(15, 23, 42, .15) !important;
    }

    .dashboard-summary-card {
        transition: transform 420ms cubic-bezier(.16, 1, .3, 1), box-shadow 420ms cubic-bezier(.16, 1, .3, 1), background-color 220ms ease;
        will-change: transform, box-shadow;
    }

    .dashboard-retro {
        --retro-ink: #16213e;
        --retro-blue: #203a73;
        --retro-gold: #f4c542;
        --retro-paper: #fff9e9;
        --retro-muted: #64748b;
        padding: 1.5rem !important;
        background-color: #f3f0e7;
        background-image: linear-gradient(rgba(32, 58, 115, .045) 1px, transparent 1px), linear-gradient(90deg, rgba(32, 58, 115, .045) 1px, transparent 1px);
        background-size: 24px 24px;
    }

    .dashboard-retro .dashboard-welcome {
        border: 2px solid var(--retro-gold);
        border-radius: 5px;
        background: var(--retro-ink);
        box-shadow: 8px 8px 0 var(--retro-gold), inset 0 0 0 1px rgba(255,255,255,.1);
    }

    .dashboard-retro .dashboard-header { margin-top: 1rem; }

    .dashboard-retro > div[style*="grid-template-columns"] {
        gap: 1.25rem !important;
    }

    .dashboard-retro .dashboard-stat {
        min-height: 112px;
        border: 1px solid rgba(22, 33, 62, .2);
        border-left: 5px solid var(--retro-gold) !important;
        border-radius: 5px !important;
        background: var(--retro-paper) !important;
        box-shadow: 5px 5px 0 rgba(22, 33, 62, .17) !important;
    }

    .dashboard-retro .dashboard-stat:nth-child(2) { border-left-color: #35b779 !important; }
    .dashboard-retro .dashboard-stat:nth-child(3) { border-left-color: #24a6b8 !important; }
    .dashboard-retro .dashboard-stat:nth-child(4) { border-left-color: #e5a82e !important; }

    .dashboard-retro .dashboard-stat div:first-child {
        color: var(--retro-blue) !important;
        font-family: ui-monospace, monospace;
        letter-spacing: .04em;
    }

    .dashboard-retro .dashboard-stat div:nth-child(2) {
        color: var(--retro-blue) !important;
        font-size: 1.2rem !important;
        font-weight: 900 !important;
    }

    .dashboard-retro .dashboard-stat div:last-child { color: var(--retro-muted) !important; }

    .dashboard-retro h2:not(.welcome-copy h2) {
        color: var(--retro-ink);
        font-family: ui-monospace, monospace;
        font-size: .9rem !important;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .dashboard-retro .dashboard-summary-card {
        min-height: 104px;
        border-top: 4px solid var(--retro-gold) !important;
    }

    .dashboard-retro .dashboard-summary-card:nth-child(2) { border-top-color: #35b779 !important; }
    .dashboard-retro .dashboard-summary-card:nth-child(3) { border-top-color: #24a6b8 !important; }
    .dashboard-retro .dashboard-summary-card:nth-child(4) { border-top-color: #e5a82e !important; }

    .dashboard-retro .dashboard-chart { padding: 1.35rem !important; }

    .dashboard-retro .welcome-kicker { color: var(--retro-gold); }

    .dashboard-retro .welcome-copy h2,
    .dashboard-retro .welcome-copy p { color: #fff !important; }
    .dashboard-retro .welcome-chip { border-color: var(--retro-gold); background: var(--retro-ink); color: var(--retro-gold); box-shadow: 4px 4px 0 var(--retro-gold); color-scheme: dark; }
    .dashboard-retro .welcome-chip option { background: var(--retro-ink); color: var(--retro-gold); }

    .dashboard-retro .dashboard-header select {
        border: 2px solid var(--retro-blue) !important;
        border-radius: 4px !important;
        background: var(--retro-paper) !important;
        box-shadow: 3px 3px 0 var(--retro-blue);
        color: var(--retro-ink) !important;
        font-family: ui-monospace, monospace;
        font-weight: 700;
    }

    .dashboard-retro .dashboard-stat,
    .dashboard-retro .dashboard-summary-card,
    .dashboard-retro .dashboard-chart {
        border: 1px solid rgba(22, 33, 62, .2);
        border-radius: 5px !important;
        background: var(--retro-paper) !important;
        box-shadow: 5px 5px 0 rgba(22, 33, 62, .17) !important;
        color: var(--retro-ink);
    }

    .dashboard-retro .dashboard-summary-card:hover {
        box-shadow: 8px 12px 0 rgba(22, 33, 62, .19) !important;
    }

    .dashboard-retro .dashboard-stat div,
    .dashboard-retro .dashboard-summary-card div,
    .dashboard-retro .dashboard-chart h6,
    .dashboard-retro .dashboard-chart p {
        color: var(--retro-ink) !important;
    }

    .dashboard-retro .dashboard-stat div:first-child,
    .dashboard-retro .retro-card-label {
        color: var(--retro-blue) !important;
        font-family: ui-monospace, monospace;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .06em;
    }

    .dashboard-retro .dashboard-stat div:nth-child(2),
    .dashboard-retro .retro-card-value {
        color: var(--retro-ink) !important;
        font-size: 1.15rem;
        font-weight: 900;
    }
    .dashboard-retro .retro-card-note { color: var(--retro-muted) !important; font-size: .72rem; }

    .dashboard-retro .dashboard-chart h6 {
        padding-bottom: .65rem;
        border-bottom: 1px dashed rgba(32, 58, 115, .35);
        font-family: ui-monospace, monospace;
        font-size: .78rem;
        font-weight: 900;
        letter-spacing: .025em;
        text-transform: uppercase;
    }

    .dashboard-retro .dashboard-chart canvas {
        filter: none;
    }

    .dashboard-retro .dashboard-chart {
        border-top: 3px solid var(--retro-blue);
    }

    .dashboard-retro #importChart { accent-color: var(--retro-gold); }

    .retro-sidebar {
        border-right: 2px solid #f4c542;
        background: #111827 !important;
        color: #fff9e9 !important;
    }

    /* Retro navigation palette: navy surfaces, cream text, gold accents. */
    .retro-sidebar,
    .retro-navbar { background: #16213e !important; color: #fff9e9 !important; }
    .retro-sidebar { border-right-color: #f4c542 !important; }
    .retro-sidebar-brand { border-color: rgba(244, 197, 66, .55) !important; color: #fff9e9 !important; }
    .retro-sidebar-brand h1,
    .retro-sidebar-brand h2,
    .retro-menu,
    .retro-menu li > a,
    .retro-menu li > details > summary { color: #fff9e9 !important; }
    .retro-logo { border-color: #f4c542 !important; box-shadow: 3px 3px 0 #f4c542 !important; }
    .retro-menu li > a:hover,
    .retro-menu li > details > summary:hover { border-color: #f4c542 !important; background: #203a73 !important; color: #fff9e9 !important; }
    .retro-menu li > a.menu-active,
    .retro-menu li > details[open] > summary { border-color: #f4c542 !important; background: #f4c542 !important; color: #16213e !important; box-shadow: 3px 3px 0 rgba(244, 197, 66, .35) !important; }
    .retro-menu li ul { border-left-color: rgba(244, 197, 66, .55) !important; }
    .retro-navbar { border-bottom: 2px solid #f4c542 !important; box-shadow: 0 4px 0 rgba(22, 33, 62, .28) !important; }
    .retro-navbar h1,
    .retro-navbar h5,
    .retro-nav-control { color: #fff9e9 !important; }
    .retro-nav-control { border-color: rgba(244, 197, 66, .45) !important; }
    .retro-nav-control:hover { border-color: #f4c542 !important; background: #203a73 !important; color: #fff9e9 !important; }
    .retro-navbar .wib-clock,
    .retro-navbar .wib-calendar { border-color: rgba(244, 197, 66, .7) !important; box-shadow: 2px 2px 0 rgba(3, 10, 28, .35) !important; }
    .retro-navbar .wib-clock { background: #203a73 !important; color: #fff9e9 !important; border-radius: 4px !important; padding: .45rem .7rem !important; }
    .retro-navbar .wib-emblem { color: #f4c542 !important; }
    .retro-navbar .wib-kicker,
    .retro-navbar .wib-date { color: #bfdbfe !important; font-family: ui-monospace, monospace; letter-spacing: .08em; }
    .retro-navbar .wib-time { color: #f4c542 !important; font-family: ui-monospace, monospace; font-weight: 900; letter-spacing: .08em; }
    .retro-navbar .wib-status { background: #35b779 !important; box-shadow: 0 0 0 3px rgba(53, 183, 121, .18); }
    .retro-navbar .wib-calendar { background: #f4c542 !important; color: #16213e !important; border-radius: 3px !important; padding: .3rem .45rem !important; }
    .retro-navbar .wib-calendar-day,
    .retro-navbar .wib-calendar-month,
    .retro-navbar .wib-calendar-year { color: #16213e !important; font-family: ui-monospace, monospace; font-weight: 900; }
    .retro-sidebar .btn-neutral {
        width: 100%;
        border: 1px solid #f4c542 !important;
        border-radius: 4px !important;
        background: #f4c542 !important;
        color: #16213e !important;
        font-weight: 900;
        box-shadow: 3px 3px 0 rgba(244, 197, 66, .35) !important;
    }
    .retro-sidebar .btn-neutral:hover {
        background: #fff1b8 !important;
        border-color: #f4c542 !important;
        color: #16213e !important;
    }
    .retro-login {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background: #0b1530 !important;
        background-image: radial-gradient(circle at 50% 45%, #203a73 0, #0b1530 58%, #050b1c 100%) !important;
    }
    .retro-login-stars,
    .retro-login-scanline,
    .retro-login-orbit { position: absolute; pointer-events: none; z-index: 0; }
    .retro-login-stars { inset: 0; opacity: .95; background-repeat: repeat; }
    .retro-login-stars-one { background-image: radial-gradient(circle, rgba(244, 197, 66, .95) 0 1px, transparent 1.5px), radial-gradient(circle, rgba(255, 249, 233, .75) 0 1px, transparent 1.5px); background-size: 97px 83px, 151px 127px; background-position: 12px 19px, 64px 42px; animation: retroStarsDrift 12s linear infinite; }
    .retro-login-stars-two { opacity: .45; background-image: radial-gradient(circle, rgba(147, 197, 253, .8) 0 1.2px, transparent 1.8px); background-size: 211px 173px; background-position: 35px 70px; animation: retroStarsDriftReverse 18s linear infinite; }
    .retro-login-stars-three { opacity: .3; background-image: radial-gradient(circle, rgba(244, 197, 66, .9) 0 1.4px, transparent 2px); background-size: 307px 239px; background-position: 120px 30px; animation: retroStarsTwinkle 3.2s ease-in-out infinite alternate; }
    .retro-login-stars-one::after { content: ''; position: absolute; top: 50%; left: 50%; width: 7px; height: 7px; border-radius: 50%; background: #fff9e9; box-shadow: 0 0 5px 2px rgba(255, 249, 233, .8), -16px 0 8px rgba(255, 249, 233, .28); transform-origin: -145px 0; animation: retroStarOrbit 9s linear infinite; }
    .retro-login-stars-two::after { content: ''; position: absolute; top: 50%; left: 50%; width: 5px; height: 5px; border-radius: 50%; background: #f4c542; box-shadow: 0 0 6px 2px rgba(244, 197, 66, .7), -12px 0 7px rgba(244, 197, 66, .25); transform-origin: -95px 0; animation: retroStarOrbitReverse 13s linear infinite; }
    .retro-login-scanline { inset: 0; opacity: .18; background: repeating-linear-gradient(0deg, transparent 0 7px, rgba(244, 197, 66, .08) 8px); animation: retroScanMove 8s linear infinite; }
    .retro-login-orbit { z-index: 1; top: 18%; right: 10%; border: 1px solid rgba(183, 121, 8, .45); border-radius: 50%; transform: rotate(-22deg); animation: retroLoginOrbit 14s linear infinite; }
    .retro-planet { position: absolute; display: block; border-radius: 50%; overflow: hidden; }
    .retro-planet::before { content: ''; position: absolute; inset: 10% 16% 14% 8%; border-radius: 50%; background: rgba(255, 255, 255, .2); transform: rotate(-25deg); }
    .retro-planet::after { content: ''; position: absolute; inset: 52% -12% 18% -12%; border-radius: 50%; border: 2px solid rgba(255, 249, 233, .65); transform: rotate(-18deg); }
    .retro-planet-gold { width: 42px; height: 42px; top: 15%; left: 12%; background: radial-gradient(circle at 32% 25%, #fff9e9 0 5%, #f4c542 18%, #c17d0a 58%, #16213e 100%); box-shadow: 0 0 18px rgba(244, 197, 66, .8), inset -7px -6px 0 rgba(11, 21, 48, .25); animation: retroPlanetFloat 4s ease-in-out infinite; }
    .retro-planet-earth { top: 24%; left: 13%; width: 42px; height: 42px; border-radius: 50%; object-fit: cover; object-position: center; box-shadow: 0 0 18px rgba(96, 165, 250, .85), inset -7px -6px 0 rgba(5, 11, 28, .3); animation: retroPlanetFloat 4s ease-in-out infinite; }
    .retro-planet-blue { width: 30px; height: 30px; right: 7%; bottom: 12%; background: radial-gradient(circle at 30% 22%, #eff6ff 0 6%, #60a5fa 22%, #2563a5 58%, #0b1530 100%); box-shadow: 0 0 15px rgba(96, 165, 250, .75), inset -6px -5px 0 rgba(5, 11, 28, .3); animation: retroPlanetFloat 5s 1s ease-in-out infinite reverse; }
    .retro-login-orbit-one::after,
    .retro-login-orbit-two::after,
    .retro-form-orbit-one::after,
    .retro-form-orbit-two::after { display: none; }
    .retro-login-orbit-one::after { top: 25%; left: 14%; }
    .retro-login-orbit-two::after { right: 8%; bottom: 14%; }
    .retro-login-orbit-two::after { border-color: #2563a5; background: #203a73; }
    @keyframes retroPlanetFloat { 50% { margin-top: -5px; } }
    .retro-login > .max-w-sm { position: relative; z-index: 3; }
    @keyframes retroStarsDrift { from { transform: translate3d(0, 0, 0); } to { transform: translate3d(24px, 18px, 0); } }
    @keyframes retroStarsDriftReverse { from { transform: translate3d(0, 0, 0); } to { transform: translate3d(-30px, -20px, 0); } }
    @keyframes retroStarsTwinkle { from { opacity: .18; transform: scale(1); } to { opacity: .48; transform: scale(1.015); } }
    @keyframes retroStarOrbit { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    @keyframes retroStarOrbitReverse { from { transform: rotate(360deg); } to { transform: rotate(0deg); } }
    @keyframes retroShootingStar { 0%, 70%, 100% { opacity: 0; transform: translate3d(0, 0, 0) rotate(-25deg); } 76% { opacity: 1; } 88% { opacity: 0; transform: translate3d(110vw, 55vh, 0) rotate(-25deg); } }
    @keyframes retroScanMove { from { transform: translateY(-14px); } to { transform: translateY(14px); } }
    @keyframes retroLoginOrbit { to { transform: rotate(338deg); } }
    .retro-login-orbit-one::after { animation: retroPlanetOrbit 14s linear infinite; }
    .retro-login-orbit-two::after { animation: retroPlanetOrbitReverse 19s linear infinite; }
    @keyframes retroPlanetOrbit { from { transform: rotate(0deg) translateX(0); } to { transform: rotate(360deg) translateX(0); } }
    @keyframes retroPlanetOrbitReverse { from { transform: rotate(360deg); } to { transform: rotate(0deg); } }
    .retro-login-card {
        border: 2px solid #f4c542 !important;
        border-radius: 5px !important;
        background: #16213e !important;
        color: #fff9e9 !important;
        box-shadow: 8px 8px 0 rgba(22, 33, 62, .2) !important;
    }
    .retro-login-panel { position: relative; overflow: hidden; background: #16213e !important; }
    .retro-form-content { position: relative; z-index: 3; }
    .retro-form-grid,
    .retro-form-scanline,
    .retro-form-orbit { position: absolute; pointer-events: none; }
    .retro-form-grid { inset: 0; opacity: .28; background-image: linear-gradient(rgba(147, 197, 253, .16) 1px, transparent 1px), linear-gradient(90deg, rgba(147, 197, 253, .16) 1px, transparent 1px); background-size: 22px 22px; animation: retroFormGrid 14s linear infinite; }
    .retro-form-scanline { inset: 0; opacity: .2; background: repeating-linear-gradient(0deg, transparent 0 7px, rgba(244, 197, 66, .1) 8px); animation: retroFormScan 7s linear infinite; }
    .retro-form-orbit { z-index: 2; border: 1px solid rgba(244, 197, 66, .42); border-radius: 50%; animation: retroFormOrbit 16s linear infinite; }
    .retro-form-orbit::after { content: 'S'; position: absolute; z-index: 3; display: grid; place-items: center; width: 34px; height: 22px; border: 2px solid #b77908; border-radius: 45%; background: linear-gradient(135deg, #fff1b8 0 12%, #f4c542 25% 68%, #b77908 100%); color: #16213e; font-family: Georgia, serif; font-size: 13px; font-weight: 900; box-shadow: 0 0 13px rgba(244, 197, 66, .65), inset 0 0 0 2px rgba(255, 249, 233, .35); }
    .retro-form-orbit-one { top: 8%; right: -12%; width: 260px; height: 100px; transform: rotate(-20deg); }
    .retro-form-orbit-one::after { top: 18%; left: 18%; }
    .retro-form-orbit-two { bottom: 8%; left: -18%; width: 220px; height: 80px; transform: rotate(20deg); animation-direction: reverse; animation-duration: 20s; }
    .retro-form-orbit-two::after { content: '★'; right: 14%; bottom: 12%; width: 26px; height: 18px; border-color: #2563a5; background: linear-gradient(135deg, #dbeafe 0 12%, #60a5fa 30% 68%, #203a73 100%); color: #0b1530; font-size: 9px; box-shadow: 0 0 10px rgba(96, 165, 250, .6), inset 0 0 0 2px rgba(219, 234, 254, .35); }
    @keyframes retroFormGrid { to { background-position: 22px 22px; } }
    @keyframes retroFormScan { from { transform: translateY(-12px); } to { transform: translateY(12px); } }
    @keyframes retroFormOrbit { to { transform: rotate(340deg); } }
    .retro-form-orbit-one::after { animation: retroFormPlanetSpin 16s linear infinite; }
    .retro-form-orbit-two::after { animation: retroFormPlanetSpinReverse 20s linear infinite; }
    @keyframes retroFormPlanetSpin { from { transform: rotate(0deg) translateX(0); } to { transform: rotate(360deg) translateX(0); } }
    @keyframes retroFormPlanetSpinReverse { from { transform: rotate(360deg) translateX(0); } to { transform: rotate(0deg) translateX(0); } }
    .retro-login-card h1,
    .retro-login-card label { color: #fff9e9 !important; }
    .retro-login-status { display: flex; align-items: center; justify-content: space-between; margin-bottom: .85rem; padding: .45rem .6rem; border: 1px solid rgba(244, 197, 66, .35); background: rgba(32, 58, 115, .7); color: #f4c542; font-family: ui-monospace, monospace; font-size: .58rem; font-weight: 900; letter-spacing: .12em; }
    .retro-status-dot { width: .42rem; height: .42rem; margin-right: .4rem; border-radius: 999px; background: #35b779; box-shadow: 0 0 0 3px rgba(53, 183, 121, .18); animation: retroStatusPulse 1.8s ease-in-out infinite; }
    .retro-status-code { color: #bfdbfe; font-size: .52rem; }
    .retro-login-kicker { display: block; color: #f4c542; font-family: ui-monospace, monospace; font-size: .65rem; font-weight: 900; letter-spacing: .16em; }
    .retro-login-title { margin: .45rem 0 .25rem; color: #fff9e9 !important; font-family: ui-monospace, monospace; font-size: clamp(1.35rem, 3vw, 2rem); font-weight: 900; letter-spacing: -.04em; text-transform: uppercase; }
    .retro-login-subtitle { margin: 0; color: #bfdbfe !important; font-size: .8rem; }
    .retro-login-label { color: #bfdbfe !important; font-family: ui-monospace, monospace; font-size: .68rem; font-weight: 900; letter-spacing: .08em; }
    .retro-login-form { position: relative; z-index: 4; padding: .75rem; border: 1px solid rgba(147, 197, 253, .22); background: rgba(11, 21, 48, .38); }
    .retro-form-heading { display: flex; justify-content: space-between; gap: .75rem; margin-bottom: .25rem; color: #f4c542; font-family: ui-monospace, monospace; font-size: .56rem; font-weight: 900; letter-spacing: .1em; }
    .retro-form-heading span { color: #93c5fd; font-size: .5rem; }
    .retro-login-input { box-shadow: inset 3px 0 0 rgba(244, 197, 66, .5); }
    .retro-form-divider { border-color: rgba(147, 197, 253, .25) !important; }
    .retro-login-form button,
    .retro-login-form input,
    .retro-login-form button:hover,
    .retro-login-form button:focus,
    .retro-login-form button:focus-visible,
    .retro-login-form button:active,
    .retro-login-form input:focus,
    .retro-login-form input:focus-visible,
    .retro-login-card.dashboard-reveal:active,
    .retro-login-card.dashboard-reveal.dashboard-popped {
        transform: none !important;
        transition: none !important;
        animation: none !important;
        box-shadow: 8px 8px 0 rgba(22, 33, 62, .2) !important;
    }
    @keyframes retroStatusPulse { 50% { opacity: .45; transform: scale(.78); } }
    .retro-login-panel hr { border-color: rgba(32, 58, 115, .25) !important; }
    .retro-login-panel .text-red-600 { color: #b42318 !important; }
    .retro-login-banner { background: #fff9e9; overflow: hidden; }
    /* Blend the white photo background into the panel while retaining the logo. */
    .retro-login-banner img { filter: saturate(.85) contrast(1.08); mix-blend-mode: multiply; }
    .retro-login-banner-overlay { display: none; }
    .retro-login-banner-label { position: absolute; left: 1.25rem; bottom: 1.25rem; z-index: 2; padding: .55rem .75rem; border: 2px solid #f4c542; background: #16213e; color: #f4c542; font-family: ui-monospace, monospace; font-size: .7rem; font-weight: 900; letter-spacing: .12em; box-shadow: 4px 4px 0 #f4c542; }
    .retro-login-card p { color: #64748b !important; }
    .retro-login-card input { border: 1px solid rgba(147, 197, 253, .35) !important; border-radius: 4px !important; background: #203a73 !important; color: #eff6ff !important; }
    .retro-login-submit { border: 1px solid #f4c542 !important; border-radius: 3px !important; background: #f4c542 !important; color: #16213e !important; font-family: ui-monospace, monospace; font-weight: 900; letter-spacing: .08em; box-shadow: 4px 4px 0 rgba(244, 197, 66, .35); transition: background 180ms ease, color 180ms ease; }
    .retro-login-submit:hover { background: #fff1b8 !important; color: #16213e !important; }
    .retro-login-submit:active { transform: none !important; box-shadow: 4px 4px 0 rgba(244, 197, 66, .35); }
    .retro-login-footnote { display: flex; justify-content: space-between; gap: .75rem; margin-top: .7rem; color: rgba(191, 219, 254, .72); font-family: ui-monospace, monospace; font-size: .52rem; font-weight: 800; letter-spacing: .08em; }
    .retro-login-card input { min-height: 2.9rem; transition: border-color 180ms ease, box-shadow 180ms ease; }
    .retro-login-card input:focus { border-color: #f4c542 !important; outline: none !important; box-shadow: 3px 3px 0 rgba(244, 197, 66, .35) !important; transform: none !important; }
    .retro-login-banner::after { content: ''; position: absolute; inset: 1rem; border: 1px solid rgba(22, 33, 62, .28); pointer-events: none; }
    @media (max-width: 767px) {
        .retro-login { padding: 1rem !important; }
        .retro-login-card { box-shadow: 5px 5px 0 rgba(22, 33, 62, .2) !important; }
        .retro-login-panel { min-height: auto !important; padding: 1.5rem 0 !important; }
        .retro-login-title { font-size: 1.5rem; }
        .retro-login-status { font-size: .5rem; }
    }
    [data-theme="dark"] .retro-login { background: #050b1c !important; background-image: radial-gradient(circle at 50% 45%, #203a73 0, #050b1c 58%, #02040c 100%) !important; }
    [data-theme="dark"] .retro-login-stars-one { opacity: 1; }
    [data-theme="dark"] .retro-login-stars-two { opacity: .55; }
    [data-theme="dark"] .retro-login-stars-three { opacity: .4; }
    [data-theme="dark"] .retro-login-scanline { background: repeating-linear-gradient(0deg, transparent 0 7px, rgba(147, 197, 253, .06) 8px); }
    [data-theme="dark"] .retro-login-orbit { border-color: rgba(244, 197, 66, .45); }
    [data-theme="dark"] .retro-login-card { background: #16213e !important; color: #eff6ff !important; border-color: rgba(147, 197, 253, .35) !important; box-shadow: 8px 8px 0 rgba(3, 10, 28, .42) !important; }
    [data-theme="dark"] .retro-login-card h1,
    [data-theme="dark"] .retro-login-card label { color: #eff6ff !important; }
    [data-theme="dark"] .retro-login-panel { background: #16213e !important; }
    [data-theme="dark"] .retro-login-kicker { color: #f4c542 !important; }
    [data-theme="dark"] .retro-login-title,
    [data-theme="dark"] .retro-login-label { color: #eff6ff !important; }
    [data-theme="dark"] .retro-login-subtitle { color: #bfdbfe !important; }
    [data-theme="dark"] .retro-login-panel hr { border-color: rgba(147, 197, 253, .3) !important; }
    [data-theme="dark"] .retro-login-banner { background: #fff9e9; }
    [data-theme="dark"] .retro-login-card p { color: #bfdbfe !important; }
    [data-theme="dark"] .retro-login-card input { background: #203a73 !important; color: #eff6ff !important; border-color: rgba(147, 197, 253, .35) !important; }

    .retro-sidebar-brand {
        border-color: rgba(244, 197, 66, .55) !important;
        color: #fff9e9;
    }

    .retro-sidebar-brand h1,
    .retro-sidebar-brand h2 { color: #fff9e9; }
    .retro-logo { border: 2px solid #f4c542 !important; border-radius: 4px !important; box-shadow: 3px 3px 0 #f4c542; }
    .retro-menu { color: #fff9e9 !important; }
    .retro-menu li > a,
    .retro-menu li > details > summary { border: 1px solid transparent; border-radius: 3px !important; color: #fff9e9 !important; transition: background-color 180ms ease, border-color 180ms ease, transform 180ms ease; }
    .retro-menu li > a:hover,
    .retro-menu li > details > summary:hover { border-color: #f4c542; background: #203a73 !important; color: #fff9e9 !important; transform: translateX(3px); }
    .retro-menu li > a.menu-active,
    .retro-menu li > details[open] > summary { border-color: #f4c542; background: #f4c542 !important; color: #16213e !important; font-weight: 900; box-shadow: 3px 3px 0 rgba(244, 197, 66, .35); }
    .retro-menu li ul { border-left: 1px dashed rgba(244, 197, 66, .55); }

    .retro-navbar {
        min-height: 4rem;
        border-bottom: 2px solid #f4c542;
        background: #16213e !important;
        color: #fff9e9 !important;
        box-shadow: 0 4px 0 rgba(22, 33, 62, .28);
    }

    .retro-navbar h1,
    .retro-navbar h5 { color: #fff9e9 !important; }
    .retro-nav-control { border: 1px solid rgba(244, 197, 66, .45) !important; border-radius: 4px !important; color: #fff9e9 !important; }
    .retro-nav-control:hover { border-color: #f4c542 !important; background: #203a73 !important; }
    .retro-notification-trigger { border-color: #f4c542 !important; background: #203a73 !important; color: #fff9e9 !important; box-shadow: 3px 3px 0 rgba(244, 197, 66, .35); }
    .retro-notification-trigger:hover { background: #f4c542 !important; color: #16213e !important; }
    .retro-navbar .wib-clock { border-color: rgba(244, 197, 66, .7); border-radius: 4px; box-shadow: 2px 2px 0 rgba(3, 10, 28, .35); }
    .retro-navbar .wib-calendar { border-color: rgba(244, 197, 66, .7); border-radius: 3px; box-shadow: 2px 2px 0 rgba(3, 10, 28, .35); }
    .retro-notification { border: 2px solid #f4c542 !important; border-radius: 5px !important; background: #16213e !important; color: #fff9e9 !important; box-shadow: 6px 6px 0 rgba(244, 197, 66, .35) !important; }
    .retro-nav-heading { font-family: ui-monospace, monospace; text-transform: uppercase; }
    .retro-notification .card-body,
    .retro-notification h2,
    .retro-notification p { color: #fff9e9 !important; }
    .retro-notification .border-base-300 { border-color: rgba(244, 197, 66, .35) !important; }
    .retro-notification-item { border: 1px solid rgba(244, 197, 66, .25); border-radius: 4px !important; }
    .retro-notification-item:hover { border-color: #f4c542; background: #203a73 !important; }
    .retro-notification .text-base-content\/60 { color: #bfdbfe !important; }
    .retro-notification > .card-body > div:last-child a { background: #f4c542 !important; color: #16213e !important; border-radius: 4px !important; box-shadow: 3px 3px 0 rgba(244, 197, 66, .35); }
    .retro-notification > .card-body > div:last-child a:hover { background: #fff1b8 !important; }

    [data-theme="light"] .retro-navbar,
    [data-theme="dark"] .retro-navbar { background: #16213e !important; color: #fff9e9 !important; }
    [data-theme="dark"] .retro-navbar h1,
    [data-theme="dark"] .retro-navbar h5,
    [data-theme="dark"] .retro-nav-control { color: #fff9e9 !important; }
    [data-theme="dark"] .retro-notification { background: #16213e !important; color: #fff9e9 !important; }

    [data-theme="dark"] .dashboard-retro { background-color: #101a31; }
    [data-theme="dark"] .dashboard-retro .dashboard-stat,
    [data-theme="dark"] .dashboard-retro .dashboard-summary-card,
    [data-theme="dark"] .dashboard-retro .dashboard-chart {
        background: #142b52 !important;
        border-color: rgba(147, 197, 253, .25) !important;
        color: #eff6ff !important;
        box-shadow: 5px 5px 0 rgba(3, 10, 28, .42) !important;
    }
    [data-theme="dark"] .dashboard-retro .dashboard-stat,
    [data-theme="dark"] .dashboard-retro .dashboard-summary-card {
        background: #142b52 !important;
        border-color: rgba(147, 197, 253, .25) !important;
        color: #eff6ff !important;
        box-shadow: 5px 5px 0 rgba(3, 10, 28, .42) !important;
    }
    [data-theme="dark"] .dashboard-retro .dashboard-stat div,
    [data-theme="dark"] .dashboard-retro .dashboard-summary-card div,
    [data-theme="dark"] .dashboard-retro .dashboard-chart h6,
    [data-theme="dark"] .dashboard-retro .dashboard-chart p { color: #eff6ff !important; }
    [data-theme="dark"] .dashboard-retro .retro-card-value { color: #eff6ff !important; }
    [data-theme="dark"] .dashboard-retro .dashboard-chart h6 { color: #fcd34d !important; }
    [data-theme="dark"] .dashboard-retro .dashboard-chart canvas { color: #fff !important; }
    [data-theme="dark"] .dashboard-retro .dashboard-stat div:first-child,
    [data-theme="dark"] .dashboard-retro .retro-card-label,
    [data-theme="dark"] .dashboard-retro h2:not(.welcome-copy h2) { color: #f4c542 !important; }
    [data-theme="dark"] .dashboard-retro .retro-card-note { color: #bfdbfe !important; }
    [data-theme="dark"] .dashboard-retro .dashboard-chart h6 { border-bottom-color: rgba(147, 197, 253, .3); }
    [data-theme="dark"] .dashboard-retro .dashboard-header select {
        border-color: #93c5fd !important;
        background: #142b52 !important;
        color: #eff6ff !important;
        box-shadow: 3px 3px 0 #07152f;
    }
    [data-theme="dark"] .dashboard-retro .welcome-filter-label { color: #fcd34d !important; }
    [data-theme="dark"] .dashboard-retro .welcome-chip,
    [data-theme="dark"] .dashboard-retro .welcome-chip option { background: #16213e !important; color: #f4c542 !important; }
    [data-theme="dark"] .dashboard-retro .welcome-chip:focus,
    [data-theme="dark"] .dashboard-retro .welcome-chip:focus-visible { outline: none !important; box-shadow: 4px 4px 0 #f4c542, 0 0 0 2px #16213e !important; }
    [data-theme="dark"] .dashboard-retro .dashboard-summary-card:hover {
        box-shadow: 8px 12px 0 rgba(3, 10, 28, .55) !important;
    }

    [data-theme="dark"] .dashboard-retro .dashboard-stat div:first-child,
    [data-theme="dark"] .dashboard-retro .retro-card-label { color: #bfdbfe !important; }
    [data-theme="dark"] .dashboard-retro .retro-card-note { color: #dbeafe !important; }
    [data-theme="dark"] .dashboard-retro .dashboard-chart h6 { color: #fcd34d !important; }

    [data-theme="light"] .dashboard-retro { background-color: #fff; }
    [data-theme="light"] .dashboard-retro .dashboard-stat,
    [data-theme="light"] .dashboard-retro .dashboard-summary-card,
    [data-theme="light"] .dashboard-retro .dashboard-chart {
        background: #fff !important;
        color: #16213e !important;
    }
    [data-theme="light"] .dashboard-retro .dashboard-header select { background: #fff !important; color: #16213e !important; }
    [data-theme="light"] .dashboard-retro .welcome-chip,
    [data-theme="light"] .dashboard-retro .welcome-chip option { background: #172554 !important; color: #f4c542 !important; }
    [data-theme="light"] .dashboard-retro .welcome-chip:focus,
    [data-theme="light"] .dashboard-retro .welcome-chip:focus-visible { outline: none !important; box-shadow: 4px 4px 0 #f4c542, 0 0 0 2px #172554 !important; }
    [data-theme="light"] .dashboard-retro .dashboard-stat div:first-child,
    [data-theme="light"] .dashboard-retro .retro-card-label { color: #203a73 !important; }
    [data-theme="light"] .dashboard-retro .retro-card-note { color: #475569 !important; }
    [data-theme="light"] .dashboard-retro .dashboard-chart h6 { color: #16213e !important; }
    [data-theme="light"] .dashboard-retro .dashboard-chart,
    [data-theme="light"] .dashboard-retro .dashboard-chart * { color: #16213e !important; }
    [data-theme="light"] .dashboard-retro .dashboard-chart canvas { color: #16213e !important; }


    @media (max-width: 640px) {
        .dashboard-retro { padding: 1rem !important; }
        .dashboard-retro .dashboard-welcome { padding: 1.25rem; box-shadow: 5px 5px 0 var(--retro-gold); }
    }

    .dashboard-reveal:active,
    .dashboard-reveal.dashboard-popped {
        animation: dashboardPop 420ms cubic-bezier(.16, 1.25, .35, 1) both;
        box-shadow: 0 0 0 4px hsl(var(--p) / .18), 0 18px 34px rgba(15, 23, 42, .2) !important;
    }

    @keyframes dashboardPop {
        0% { transform: translateY(-4px) scale(1); filter: brightness(1); }
        35% { transform: translateY(-7px) scale(1.035); filter: brightness(1.08); }
        65% { transform: translateY(-2px) scale(.985); }
        100% { transform: translateY(0) scale(1); filter: brightness(1); }
    }

    @keyframes dashboardReveal {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-reveal { opacity: 1; transform: none; animation: none; }
    }

    .swal2-popup.app-toast-popup {
        animation: toastEnter 360ms cubic-bezier(0.22, 1, 0.36, 1) both;
        will-change: opacity, transform;
    }

    .swal2-popup.app-toast-popup.swal2-hide {
        animation: toastExit 260ms ease-in both;
    }

    @keyframes toastEnter {
        from {
            opacity: 0;
            transform: translate3d(32px, -10px, 0) scale(0.94);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes toastExit {
        from {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
        to {
            opacity: 0;
            transform: translate3d(24px, -6px, 0) scale(0.96);
        }
    }

    @keyframes uiClick {
        0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.35); }
        100% { box-shadow: 0 0 0 7px rgba(59, 130, 246, 0); }
    }
</style>

<style>
    /* Normalize legacy utility colors when the night theme is active. */
    [data-theme="dark"] .bg-white,
    [data-theme="dark"] .bg-slate-50,
    [data-theme="dark"] .bg-slate-100,
    [data-theme="dark"] .bg-slate-200,
    [data-theme="dark"] .bg-base-100 {
        background-color: hsl(var(--b1)) !important;
    }

    [data-theme="dark"] .bg-slate-300 {
        background-color: hsl(var(--b2)) !important;
    }

    [data-theme="dark"] .text-slate-900,
    [data-theme="dark"] .text-slate-800,
    [data-theme="dark"] .text-slate-700,
    [data-theme="dark"] .text-gray-900 {
        color: hsl(var(--bc)) !important;
    }

    [data-theme="dark"] .text-slate-600,
    [data-theme="dark"] .text-slate-500,
    [data-theme="dark"] .text-gray-600 {
        color: hsl(var(--bc) / 0.72) !important;
    }

    [data-theme="dark"] .border-slate-100,
    [data-theme="dark"] .border-slate-200,
    [data-theme="dark"] .border-slate-300,
    [data-theme="dark"] .border-gray-300 {
        border-color: hsl(var(--bc) / 0.18) !important;
    }

    [data-theme="dark"] .hover\:bg-slate-50:hover,
    [data-theme="dark"] .hover\:bg-slate-100:hover,
    [data-theme="dark"] .hover\:bg-slate-200:hover {
        background-color: hsl(var(--b2)) !important;
    }

    [data-theme="dark"] input.bg-white,
    [data-theme="dark"] select.bg-white,
    [data-theme="dark"] textarea.bg-white,
    [data-theme="dark"] .input,
    [data-theme="dark"] .select,
    [data-theme="dark"] .textarea {
        background-color: hsl(var(--b1)) !important;
        color: hsl(var(--bc)) !important;
        border-color: hsl(var(--bc) / 0.22) !important;
    }

    [data-theme="dark"] .table thead,
    [data-theme="dark"] .table th,
    [data-theme="dark"] .table td {
        color: hsl(var(--bc)) !important;
    }
</style>

<?php echo $__env->yieldContent('css'); ?>
<?php echo $__env->yieldPushContent('css'); ?>

<style>
#page-loading-bar { position: fixed; top: 0; left: 0; z-index: 100000; width: 0; height: 3px; opacity: 0; pointer-events: none; background: linear-gradient(90deg, hsl(var(--p)), hsl(var(--s)), hsl(var(--a))); transition: width .25s ease, opacity .2s ease; }
#page-loading-bar.is-loading { width: 82%; opacity: 1; animation: pageLoadingPulse 1.1s ease-in-out infinite alternate; }
#page-loading-bar.is-complete { width: 100%; opacity: 0; }
@keyframes pageLoadingPulse { from { filter: brightness(.95); } to { filter: brightness(1.35); } }
</style>
<?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/layouts/css.blade.php ENDPATH**/ ?>