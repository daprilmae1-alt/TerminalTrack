<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TerminalTrack â€” Bus Terminal Management System</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body{
            font-family:Arial,"Liberation Sans",Helvetica,sans-serif;
            background:#e3f2fd;
            -webkit-font-smoothing:antialiased;
        }

        .page{
            display:flex;
            min-height:100vh;
            padding:5px 0 19px;
            background:#e3f2fd;
        }
        .left{
            flex:0 0 63.8%;
            background:#f9fdff;
            padding:52px 0 0 38px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }
        .right{
            flex:1;
            background:url("{{ asset('images/bus-panel.png') }}") center/cover no-repeat;
            background-color:#3f9cf0;
        }

        /* logo */
        .brand{display:flex;align-items:center;gap:22px;margin-left:4px}
        .brand svg{width:81px;height:99px;color:#0b4f9e;flex:none}
        .brand h1{font-size:52px;font-weight:700;color:#0b2a6b;letter-spacing:-.3px;line-height:1.05}
        .brand p{font-size:20px;color:#0b55a8;margin-top:3px}

        .headline{
            margin-top:52px;
            font-size:40px;
            line-height:45px;
            font-weight:700;
            color:#0b2a6b;
        }
        .lead{
            margin-top:18px;
            max-width:450px;
            font-size:18px;
            line-height:25px;
            color:#5a6f8f;
        }

        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:18px;
            width:248px;
            height:52px;
            margin-top:24px;
            border-radius:26px;
            background:#0a84ff;
            color:#fff;
            font-size:20px;
            text-decoration:none;
            transition:filter .15s;
        }
        .btn:hover{filter:brightness(.93)}
        .btn svg{width:18px;height:18px}

        .features{
            display:flex;
            list-style:none;
            width:567px;
            margin:34px 0 0 -34px;
        }
        .features li{
            flex:1;
            display:flex;
            flex-direction:column;
            align-items:center;
            text-align:center;
        }
        .ico{
            width:50px;height:50px;border-radius:50%;
            background:#e3f2fd;color:#1c8cff;
            display:grid;place-items:center;
        }
        .ico svg{width:24px;height:24px}
        .features b{margin-top:13px;font-size:13.5px;color:#0b2a6b}
        .features span{margin-top:6px;font-size:12.5px;line-height:1.45;color:#5a6f8f}

        @media (max-width:800px){
            .page{flex-direction:column-reverse}
            .left{flex:none;padding:32px 22px}
            .right{min-height:320px}
            .brand h1{font-size:36px}
            .headline{font-size:30px;line-height:36px}
            .features{width:100%;margin-left:0}
        }
    </style>
</head>
<body>
<div class="page">

    <section class="left">

        <div class="brand">
            <svg viewBox="0 0 80 100" fill="currentColor" aria-hidden="true">
                <rect x="0" y="0" width="80" height="88" rx="14"/>
                <rect x="10" y="12" width="60" height="36" rx="3" fill="#fff"/>
                <rect x="28" y="3" width="24" height="4" rx="2" fill="#fff"/>
                <circle cx="19" cy="62" r="6" fill="#fff"/>
                <circle cx="61" cy="62" r="6" fill="#fff"/>
                <rect x="28" y="60" width="24" height="4" rx="2" fill="#fff"/>
                <rect x="8" y="82" width="20" height="18" rx="4"/>
                <rect x="52" y="82" width="20" height="18" rx="4"/>
            </svg>
            <div>
                <h1>TerminalTrack</h1>
                <p>Bus Terminal Management System</p>
            </div>
        </div>

        <h2 class="headline">Smarter Terminal.<br>Smoother Journeys.</h2>

        <p class="lead">
            TerminalTrack helps bus terminals manage operations, track vehicles,
            and serve passengers more efficiently - all in one system.
        </p>

        <a class="btn" href="{{ route('login') }}">
            Get Started
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16M13 5l7 7-7 7"/></svg>
        </a>

        <ul class="features">
            <li>
                <div class="ico">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3.500" width="14" height="14" rx="3"/><path d="M5 11h14M9 6.500h6"/><circle cx="8.500" cy="14.200" r=".7"/><circle cx="15.500" cy="14.200" r=".7"/><path d="M8 17.500v2M16 17.500v2"/></svg>
                </div>
                <b>Manage Buses</b>
                <span>Track and schedule<br>vehicles easily</span>
            </li>
            <li>
                <div class="ico">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="8" r="3.200"/><path d="M4 19.500c.5-3.300 2.800-5 6-5s5.500 1.700 6 5"/><path d="M15.500 5.200a3 3 0 0 1 0 5.600M17.500 14.600c1.700.6 2.700 2 3 4.600"/></svg>
                </div>
                <b>Serve Passengers</b>
                <span>Faster and better<br>service</span>
            </li>
            <li>
                <div class="ico">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5.500c0 4.200-2.800 7.600-7 9.500-4.200-1.900-7-5.300-7-9.500V6l7-3z"/><path d="M8.800 12l2.300 2.300 4.200-4.500"/></svg>
                </div>
                <b>Operate Efficiently</b>
                <span>Keep your terminal<br>running smoothly</span>
            </li>
        </ul>

    </section>

    <aside class="right" aria-hidden="true"></aside>

</div>
</body>
</html>

