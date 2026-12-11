<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Your Account · TerminalTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{min-height:100vh;background:#eef6fb;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:#334155;display:flex;align-items:center;justify-content:center;padding:16px;-webkit-font-smoothing:antialiased}

  .shell{display:flex;width:100%;max-width:900px;background:#fff;border-radius:16px;box-shadow:0 20px 45px rgba(11,46,107,.15);overflow:hidden}
  .form-pane{flex:1;min-width:0;background:#f8fcff;border-top:14px solid #dff0fb;border-bottom:14px solid #dff0fb;padding:24px 40px}
  .art-pane{width:340px;flex-shrink:0}
  .art-pane img{display:block;width:100%;height:100%;object-fit:cover}

  .brand{display:flex;align-items:center;gap:16px;margin-bottom:20px}
  .logo{width:56px;height:56px;border-radius:12px;background:#0b4fb3;color:#fff;display:flex;align-items:center;justify-content:center;font-size:30px;flex-shrink:0}
  .brand-name{font-size:32px;font-weight:800;letter-spacing:-.02em;line-height:1.1}
  .brand-name .a{color:#0b2e6b}
  .brand-name .b{color:#0a7cff}
  .brand-sub{font-size:12px;color:#64748b;margin-top:2px}

  h1{font-size:24px;font-weight:800;color:#0b2e6b}
  .lead{font-size:12px;color:#64748b;margin:4px 0 20px;max-width:320px;line-height:1.5}

  form{display:flex;flex-direction:column;gap:14px}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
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

  .terms{display:flex;align-items:center;gap:8px;font-size:11px;color:#1d6fe0;cursor:pointer}
  .terms input{accent-color:#2f80ed;width:14px;height:14px}
  .terms a{color:inherit;text-decoration:underline}

  .btn{width:100%;border:0;border-radius:12px;background:#0a7cff;color:#fff;font:inherit;font-size:14px;font-weight:600;padding:11px;display:flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:background .15s}
  .btn:hover{background:#0668d9}
  .foot{text-align:center;font-size:11px;color:#64748b}
  .foot a{color:#0b2e6b;font-weight:700;text-decoration:none}
  .foot a:hover{text-decoration:underline}

  @media (max-width:767px){.art-pane{display:none}.form-pane{padding:20px 18px}}
  @media (max-width:480px){
    .row{grid-template-columns:1fr}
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

    <h1>Create Your Account</h1>
    <p class="lead">Join TerminalTrack for a safer and more convenient bus terminal experience.</p>

    <form method="POST" action="{{ route('register.submit') }}" novalidate>
      @csrf

      <div class="row">
        <div>
          <label class="lbl" for="first_name">First Name</label>
          <div class="field {{ $errors->has('first_name') ? 'err' : '' }}">
            <i class="bi bi-person ic"></i>
            <input id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="Enter your first name" autocomplete="given-name">
          </div>
          @error('first_name')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="lbl" for="last_name">Last Name</label>
          <div class="field {{ $errors->has('last_name') ? 'err' : '' }}">
            <i class="bi bi-person ic"></i>
            <input id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="Enter your last name" autocomplete="family-name">
          </div>
          @error('last_name')<p class="error">{{ $message }}</p>@enderror
        </div>
      </div>

      <div>
        <label class="lbl" for="email">Email Address</label>
        <div class="field {{ $errors->has('email') ? 'err' : '' }}">
          <i class="bi bi-envelope ic"></i>
          <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address" autocomplete="email">
        </div>
        @error('email')<p class="error">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="lbl" for="phone">Phone Number</label>
        <div class="field {{ $errors->has('phone') ? 'err' : '' }}">
          <i class="bi bi-telephone ic"></i>
          <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number" autocomplete="tel">
        </div>
        @error('phone')<p class="error">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="lbl" for="password">Password</label>
        <div class="field has-eye {{ $errors->has('password') ? 'err' : '' }}">
          <i class="bi bi-lock ic"></i>
          <input id="password" type="password" name="password" placeholder="Create a password" autocomplete="new-password">
          <button type="button" class="eye" data-toggle="password" aria-label="Show password"><i class="bi bi-eye"></i></button>
        </div>
        @error('password')<p class="error">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="lbl" for="password_confirmation">Confirm Password</label>
        <div class="field has-eye">
          <i class="bi bi-lock ic"></i>
          <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm your password" autocomplete="new-password">
          <button type="button" class="eye" data-toggle="password_confirmation" aria-label="Show password"><i class="bi bi-eye"></i></button>
        </div>
      </div>

      <div>
        <span class="lbl">Account Type</span>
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
        <label class="terms">
          <input type="checkbox" name="terms" value="1" @checked(old('terms'))>
          <span>I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a></span>
        </label>
        @error('terms')<p class="error">{{ $message }}</p>@enderror
      </div>

      <button class="btn">Register <i class="bi bi-arrow-right"></i></button>

      <p class="foot">Already have an account? <a href="{{ route('login') }}">Login</a></p>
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