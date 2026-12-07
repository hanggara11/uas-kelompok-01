<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Biodata</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172f2b;
            background: #f4f6f0;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }
        * { box-sizing: border-box; }
<<<<<<< HEAD
        body {
            min-height: 100vh;
            margin: 0;
            padding: clamp(22px, 5vw, 54px) 18px 30px;
            background:
                radial-gradient(ellipse at 8% 0%, rgba(200, 219, 174, .38), transparent 32rem),
                radial-gradient(ellipse at 100% 95%, rgba(201, 224, 211, .35), transparent 28rem),
                #f4f6f0;
        }
        .page { width: min(100%, 940px); margin: 0 auto; }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
            padding: 0 2px;
        }
        .brand { display: flex; align-items: center; gap: 11px; color: #173d35; text-decoration: none; }
        .brand-mark {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 1px solid rgba(39, 83, 68, .12);
            border-radius: 15px;
            background: #dceda1;
            color: #1c493d;
            font-size: 18px;
            font-weight: 800;
        }
        .brand-copy { display: grid; gap: 3px; font-size: 15px; font-weight: 800; }
        .brand-copy small { color: #71847b; font-size: 9px; font-weight: 800; letter-spacing: .14em; }
        nav { display: flex; flex-wrap: wrap; gap: 6px; }
        nav a {
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 999px;
            color: #64746e;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .18s ease, color .18s ease, transform .18s ease;
        }
        nav a:hover { background: rgba(255, 255, 255, .8); color: #1b5445; transform: translateY(-1px); }
        nav a:focus-visible { outline: 3px solid rgba(76, 130, 102, .3); outline-offset: 2px; }
        nav a[aria-current="page"] { background: #1b493d; color: #fff; }
        .profile-card {
            overflow: hidden;
            border: 1px solid rgba(37, 73, 60, .1);
            border-radius: 30px;
            background: #fff;
            box-shadow: 0 24px 65px rgba(30, 57, 44, .1);
        }
        .profile-hero {
            position: relative;
            isolation: isolate;
            display: flex;
            min-height: 300px;
            align-items: center;
            gap: clamp(24px, 5vw, 48px);
            overflow: hidden;
            padding: clamp(32px, 7vw, 66px);
            background: linear-gradient(112deg, #153b32 0%, #1c5142 68%, #276750 100%);
        }
        .profile-hero::before {
            position: absolute;
            z-index: -1;
            top: -165px;
            right: -55px;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(227, 244, 191, .2);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(227, 244, 191, .045), 0 0 0 70px rgba(227, 244, 191, .035);
            content: "";
            pointer-events: none;
        }
        .profile-hero::after {
            position: absolute;
            z-index: -1;
            right: 12%;
            bottom: 24px;
            width: 78px;
            height: 6px;
            border-radius: 99px;
            background: #d8ee91;
            box-shadow: 0 15px 0 rgba(216, 238, 145, .35), 0 30px 0 rgba(216, 238, 145, .18);
            content: "";
            transform: rotate(-42deg);
        }
        .avatar {
            display: grid;
            flex: 0 0 auto;
            width: clamp(92px, 15vw, 126px);
            height: clamp(92px, 15vw, 126px);
            place-items: center;
            border: 7px solid rgba(255, 255, 255, .2);
            border-radius: 36px;
            background: #dceda1;
            box-shadow: 0 15px 34px rgba(9, 29, 22, .25);
            color: #1c493d;
            font-size: clamp(38px, 6vw, 54px);
            font-weight: 800;
        }
        .profile-copy { min-width: 0; }
        .eyebrow {
            display: inline-flex;
            margin: 0 0 10px;
            padding: 7px 11px;
            border: 1px solid rgba(220, 237, 161, .28);
            border-radius: 999px;
            background: rgba(220, 237, 161, .1);
            color: #e0f29d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .13em;
        }
        h1 { margin: 0; color: #fff; font-size: clamp(40px, 7vw, 62px); letter-spacing: -.055em; line-height: 1; }
        .description { max-width: 560px; margin: 14px 0 0; color: rgba(245, 249, 239, .78); font-size: 16px; line-height: 1.7; }
        .details { padding: clamp(28px, 5vw, 46px) clamp(24px, 6vw, 58px) clamp(30px, 5vw, 50px); }
        .details-heading { display: flex; align-items: end; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
        .details-heading h2 { margin: 0; color: #1d3830; font-size: 21px; letter-spacing: -.03em; }
        .details-heading p { margin: 5px 0 0; color: #77877e; font-size: 13px; }
        .details-heading::after { width: 38px; height: 3px; margin-bottom: 5px; border-radius: 99px; background: #c4df78; content: ""; }
        .details-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .detail {
            min-height: 94px;
            padding: 18px 20px;
            border: 1px solid #e6ece4;
            border-radius: 17px;
            background: #f8faf6;
            transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        .detail:hover { transform: translateY(-2px); border-color: #c9d8bd; box-shadow: 0 9px 22px rgba(30, 57, 44, .07); }
        .detail span { display: block; margin-bottom: 9px; color: #75877b; font-size: 10px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .detail strong { color: #243d33; font-size: 16px; font-weight: 750; line-height: 1.5; overflow-wrap: anywhere; }
        .detail:last-child {
            display: flex;
            grid-column: 1 / -1;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 76px;
            background: #f0f5e9;
        }
        .detail:last-child span { margin: 0; }
        .footer { margin-top: 22px; color: #7d8b81; font-size: 12px; text-align: center; }
        @media (max-width: 560px) {
            body { padding: 18px 13px 26px; }
            .topbar { align-items: flex-start; flex-direction: column; gap: 12px; margin-bottom: 18px; }
            nav { width: 100%; }
            nav a { flex: 1; padding: 9px 10px; text-align: center; }
            .profile-card { border-radius: 25px; }
            .profile-hero { min-height: 0; align-items: flex-start; flex-direction: column; gap: 23px; padding: 30px 25px 36px; }
            .profile-hero::before { top: -100px; right: -210px; }
            .profile-hero::after { right: 24px; bottom: 24px; }
            .avatar { width: 82px; height: 82px; border-width: 5px; border-radius: 25px; font-size: 35px; }
            h1 { font-size: clamp(40px, 12vw, 52px); }
            .description { font-size: 14px; }
            .details { padding: 27px 20px 24px; }
            .details-heading { align-items: flex-start; flex-direction: column; gap: 5px; margin-bottom: 15px; }
            .details-heading h2 { font-size: 19px; }
            .details-heading::after { display: none; }
            .details-grid { grid-template-columns: 1fr; gap: 9px; }
            .detail { min-height: 0; padding: 15px 16px; }
            .detail:last-child { grid-column: auto; min-height: 65px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
=======
        body { min-height: 100vh; margin: 0; padding: 32px 18px; }
        .page { width: min(100%, 760px); margin: 0 auto; }
        body.gekya-body .page { width: min(100%, 1040px); }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 28px; }
        .brand { font-size: 14px; font-weight: 800; letter-spacing: .12em; color: #34446a; }
        nav { display: flex; flex-wrap: wrap; gap: 8px; }
        nav a { padding: 9px 13px; border: 1px solid #dce3ef; border-radius: 999px; background: #fff; color: #44516a; font-size: 13px; font-weight: 700; text-decoration: none; }
        nav a:hover, nav a:focus-visible { border-color: #6879de; color: #394bb7; }
        .profile-card { padding: clamp(24px, 6vw, 48px); border: 1px solid #e6eaf2; border-radius: 24px; background: #fff; box-shadow: 0 18px 55px rgba(34, 49, 88, .08); }
        .avatar { display: grid; width: 76px; height: 76px; place-items: center; margin-bottom: 24px; border-radius: 22px; background: linear-gradient(135deg, #6678e8, #8b5dc7); color: #fff; font-size: 30px; font-weight: 800; }
        .eyebrow { margin: 0 0 8px; color: #6678d8; font-size: 12px; font-weight: 800; letter-spacing: .16em; }
        h1 { margin: 0; font-size: clamp(32px, 7vw, 46px); letter-spacing: -.04em; }
        .description { margin: 12px 0 30px; color: #69758b; line-height: 1.7; }
        .details { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .detail { min-height: 82px; padding: 16px; border: 1px solid #e9edf4; border-radius: 14px; background: #f9faff; }
        .detail span { display: block; margin-bottom: 8px; color: #7a8497; font-size: 12px; font-weight: 700; }
        .detail strong { color: #28334a; font-size: 14px; font-weight: 650; }
        .crud-panel { margin-top: 28px; padding-top: 24px; border-top: 1px solid #e9edf4; }
        .crud-panel h2 { margin: 0 0 16px; font-size: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .form-grid label { color: #69758b; font-size: 13px; font-weight: 700; }
        .form-grid input, .form-grid select, .form-grid textarea { width: 100%; margin-top: 7px; padding: 11px 12px; border: 1px solid #dce3ef; border-radius: 10px; background: #fff; color: #28334a; font: inherit; }
        .form-grid input:focus, .form-grid select:focus, .form-grid textarea:focus { border-color: #6879de; outline: 3px solid #edf0ff; }
        .full-width { grid-column: 1 / -1; }
        .actions { display: flex; gap: 8px; margin-top: 16px; }
        .button { padding: 10px 14px; border: 0; border-radius: 10px; cursor: pointer; font: inherit; font-size: 13px; font-weight: 800; }
        .button.primary { background: #6678e8; color: #fff; }
        .button.danger { background: #fff0f0; color: #b53b3b; }
        .alert { margin-bottom: 18px; padding: 12px 14px; border-radius: 10px; background: #edf8f2; color: #247246; }
        .alert-error { background: #fff0f0; color: #a83b3b; }
        .alert ul { margin: 0; padding-left: 18px; }
        .footer { margin-top: 20px; color: #8992a3; font-size: 12px; text-align: center; }
        @media (max-width: 520px) {
            .topbar { align-items: flex-start; flex-direction: column; }
            .details { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: 1; }
            .actions { flex-direction: column; }
>>>>>>> 02d07eccdb8f44ba5b5e7409321def18ecfd61ff
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('body-class')">
    <div class="page">
        <header class="topbar">
            <a class="brand" href="{{ route('profiles.home') }}">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span class="brand-copy">Biodata<small>PROFIL PERSONAL</small></span>
            </a>
            <nav aria-label="Navigasi biodata">
                <a href="{{ route('profiles.hanggara') }}" @if (request()->routeIs('profiles.hanggara')) aria-current="page" @endif>Hanggara</a>
                <a href="{{ route('profiles.gekya') }}" @if (request()->routeIs('profiles.gekya')) aria-current="page" @endif>Gekya</a>
                <a href="{{ route('profiles.anonim') }}" @if (request()->routeIs('profiles.anonim')) aria-current="page" @endif>Anonim</a>
            </nav>
        </header>

        @yield('content')

        <footer class="footer">Profil biodata · Dikelola dengan Laravel</footer>
    </div>
</body>
</html>
