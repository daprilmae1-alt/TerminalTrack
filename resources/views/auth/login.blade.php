<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login · TerminalTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{min-height:100vh;background:#eef6fb;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:#334155;display:flex;align-items:center;justify-content:center;padding:16px;-webkit-font-smoothing:antialiased}

  .shell{display:flex;width:100%;max-width:900px;background:#fff;border-radius:16px;box-shadow:0 20px 45px rgba(11,46,107,.15);overflow:hidden}
  .form-pane{flex:1;min-width:0;background:#f8fcff;border-top:14px solid #dff0fb;border-bottom:14px solid #dff0fb;padding:28px 40px}
  .art-pane{width:340px;flex-shrink:0}
  .art-pane img{display:block;width:100%;height:100%;object-fit:cover}

  .brand{display:flex;align-items:center;gap:16px;margin-bottom:22px}
  .logo{width:56px;height:56px;border-radius:12px;background:#0b4fb3;color:#fff;display:flex;align-items:center;justify-content:center;font-size:30px;flex-shrink:0}
  .brand-name{font-size:32px;font-weight:800;letter-spacing:-.02em;line-height:1.1}
  .brand-name .a{color:#0b2e6b}
  .brand-name .b{color:#0a7cff}
  .brand-sub{font-size:12px;color:#64748b;margin-top:2px}

  h1{font-size:24px;font-weight:800;color:#0b2e6b}
  .lead{font-size:12px;color:#64748b;margin:4px 0 20px;line-height:1.5}

  form{display:flex;flex-direction:column;gap:14px}
  .lbl{display:block;font-size:12px;font-weight:500;color:#0b2e6b;margin-bottom:4px}

  .field{position:relative}
  .field .ic{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px;pointer-events:none}
  .field input{width:100%;border:1px solid #dbeefa;background:#f1f9fe;border-radius:12px;padding:10px 12px 10px 40px;font:inherit;font-size:14px;color:#334155;outline:none}
  .field input::placeholder{color:#94a3b8}
  .field input:focus{border-color:#38a3f5;box-shadow:0 0 0 3px rgba(56,163,245,.25)}
  .field.err input{border-color:#fb7185}
  .field.has-eye input{padding-right:42px}
  .field .eye{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:0;color:#94a3b8;cursor:pointer;font-size:16px;padding:4px;line-height:1}
  .field .eye:hover{color:#475569}
  .error{font-size:11px;color:#f43f5e;margin-top:4px}

  /* User | Admin | Company in ONE row */
  .roles{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
  .role{position:relative;display:block;cursor:pointer}
  .role input{position:absolute;opacity:0;pointer-events:none}
  .role .box{display:flex;align-items:center;gap:8px;border:1px solid #dbeefa;background:#f1f9fe;border-radius:12px;padding:10px 34px 10px 10px;font-size:12px;font-weight:500;color:#475569;transition:.15s}
  .role .box i{font-size:16px}
  .role:hover .box{border-color:#7cc4f7}
  .role .dot{position:absolute;right:10px;top:50%;transform:translateY(-50%);width:16px;height:16px;border-radius:50%;border:1px solid #cbd5e1;background:#fff;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px}
  .role input:checked ~ .box{border-color:#2f80ed;background:#dff0fd;color:#1d5fd1}
  .role input:checked ~ .dot{background:#2f80ed;border-color:#2f80ed}
  .role input:focus-visible ~ .box{box-shadow:0 0 0 3px rgba(56,163,245,.35)}

  .opts{display:flex;justify-content:space-between;align-items:center;font-size:12px}
  .remember{display:flex;align-items:center;gap:8px;color:#64748b;cursor:pointer}
  .remember input{accent-color:#2f80ed;width:14px;height:14px}
  .link{color:#0b55a8;font-weight:600;text-decoration:none}
  .link:hover{text-decoration:underline}

  .btn{width:100%;border:0;border-radius:12px;background:#0a7cff;color:#fff;font:inherit;font-size:14px;font-weight:600;padding:11px;display:flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:background .15s}
  .btn:hover{background:#0668d9}

  .or{display:flex;align-items:center;gap:12px;font-size:11px;color:#94a3b8}
  .or::before,.or::after{content:"";flex:1;height:1px;background:#e2edf7}
  .gbtn{width:100%;display:flex;align-items:center;justify-content:center;gap:10px;border:1px solid #dbeefa;background:#fff;border-radius:12px;padding:10px;font:inherit;font-size:14px;font-weight:500;color:#334155;text-decoration:none;cursor:pointer;transition:background .15s}
  .gbtn:hover{background:#f1f9fe}

  .foot{text-align:center;font-size:11px;color:#64748b}
  .foot a{color:#0b2e6b;font-weight:700;text-decoration:none}
  .foot a:hover{text-decoration:underline}

  .alert{padding:10px 14px;border-radius:10px;font-size:12px}
  .alert-error{background:#fdecec;color:#a52a2e;border:1px solid #f5c2c4}
  .alert-ok{background:#e8f7ee;color:#1b6b3a;border:1px solid #bfe5cc}

  @media (max-width:767px){.art-pane{display:none}.form-pane{padding:22px 18px}}
  @media (max-width:480px){
    .role .box{font-size:11px;padding:10px 26px 10px 8px;gap:6px}
    .role .box i{font-size:14px}
    .role .dot{right:7px;width:14px;height:14px}
  }
</style>
</head>
<body>

@php
    $roles = [
        'user'    => ['bi-person',       'User'],
        'admin'   => ['bi-shield-check', 'Admin'],
        'company' => ['bi-building',     'Company'],
    ];
@endphp

<div class="shell">

  <div class="form-pane">

    <div class="brand">
      <span class="logo"><i class="bi bi-bus-front-fill"></i></span>
      <div>
        <div class="brand-name"><span class="a">Terminal</span><span class="b">Track</span></div>
        <div class="brand-sub">Terminal Management System</div>
      </div>
    </div>

    <h1>Welcome Back!</h1>
    <p class="lead">Please log in to your account to continue.</p>

    <form method="POST" action="{{ route('login.submit') }}" novalidate>
      @csrf

      @if(session('status'))
        <div class="alert alert-ok">{{ session('status') }}</div>
      @endif
      @if($errors->has('login'))
        <div class="alert alert-error">{{ $errors->first('login') }}</div>
      @endif

      <div>
        <span class="lbl">Login as</span>
        <div class="roles">
          @foreach($roles as $value => [$icon, $label])
            <label class="role">
              <input type="radio" name="role" value="{{ $value }}" @checked(old('role', 'user') === $value)>
              <div class="box"><i class="bi {{ $icon }}"></i><span>{{ $label }}</span></div>
              <span class="dot"><i class="bi bi-check-lg"></i></span>
            </label>
          @endforeach
        </div>
        @error('role')<p class="error">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="lbl" for="login">Email or Username</label>
        <div class="field {{ $errors->has('login') ? 'err' : '' }}">
          <i class="bi bi-envelope ic"></i>
          <input id="login" name="login" value="{{ old('login') }}" placeholder="Enter your email or username" autocomplete="username" autofocus>
        </div>
      </div>

      <div>
        <label class="lbl" for="password">Password</label>
        <div class="field has-eye {{ $errors->has('password') ? 'err' : '' }}">
          <i class="bi bi-lock ic"></i>
          <input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password">
          <button type="button" class="eye" data-toggle="password" aria-label="Show password"><i class="bi bi-eye"></i></button>
        </div>
        @error('password')<p class="error">{{ $message }}</p>@enderror
      </div>

      <div class="opts">
        <label class="remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
        <a href="{{ route('password.request') }}" class="link">Forgot password?</a>
      </div>

      <button class="btn">Login <i class="bi bi-arrow-right"></i></button>

      <div class="or">OR</div>

      <a href="{{ route('google.redirect') }}" class="gbtn">
        <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
          <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
          <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
          <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
          <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Continue with Google
      </a>

      <p class="foot">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </form>
  </div>

  <div class="art-pane">
    <img src="{{ asset('images/register-bus.png') }}" alt="TerminalTrack – Safe Travels, Better Connections">
  </div>
</div>

<script>
  document.querySelectorAll('[data-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.toggle);
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.querySelector('i').className = 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye');
    });
  });
</script>
</body>
</html>