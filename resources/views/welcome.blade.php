<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TerminalTrack · Bus Terminal Management System</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

<div class="shell">

  <div class="content">

    <div class="brand">
      <span class="logo"><i class="bi bi-bus-front-fill"></i></span>
      <div>
        <div class="brand-name"><span class="a">Terminal</span><span class="b">Track</span></div>
        <div class="brand-sub">Terminal Management System</div>
      </div>
    </div>

    <h1>Smarter Terminal.<br><span>Smoother Journeys.</span></h1>

    <p class="lead">
      TerminalTrack helps bus terminals manage operations, track vehicles, and serve passengers
      more efficiently — all in one system.
    </p>

    <div class="cta">
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to Dashboard <i class="bi bi-arrow-right"></i></a>
      @else
        <a href="{{ route('register') }}" class="btn btn-primary">Get Started <i class="bi bi-arrow-right"></i></a>
      @endauth
    </div>

    <div class="features">
      <div class="feat">
        <div class="ico"><i class="bi bi-bus-front"></i></div>
        <strong>Manage Buses</strong>
        <span>Track and schedule vehicles easily</span>
      </div>
      <div class="feat">
        <div class="ico"><i class="bi bi-people"></i></div>
        <strong>Serve Passengers</strong>
        <span>Faster and better service</span>
      </div>
      <div class="feat">
        <div class="ico"><i class="bi bi-shield-check"></i></div>
        <strong>Operate Efficiently</strong>
        <span>Keep your terminal running smoothly</span>
      </div>
    </div>
  </div>

  <div class="art">
    <img src="{{ asset('images/register-bus.png') }}" alt="TerminalTrack – Safe Travels, Better Connections">
  </div>
</div>

</body>
</html>