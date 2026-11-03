<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — TerminalTrack</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body{
            font-family:Arial,"Liberation Sans",Helvetica,sans-serif;
            background:#e3f2fd;
            color:#0b2a6b;
            -webkit-font-smoothing:antialiased;
        }
        a{text-decoration:none}

        .page{display:flex;min-height:100vh;padding:8px 0 15px;background:#e3f2fd}
        .left{
            flex:0 0 62%;
            background:#f9fdff;
            padding:46px 0 0 0;
        }
        .right{
            flex:1;
            background:#3f9cf0 url("{{ asset('images/login-panel.png') }}") center/cover no-repeat;
        }

        .wrap{width:100%;max-width:545px;margin:0 auto 0 0;padding-left:24px}
        .form{width:501px;margin-left:2px}

        /* logo */
        .brand{display:flex;align-items:center;gap:19px;margin-left:31px}
        .brand svg{width:61px;height:74px;color:#0b4f9e;flex:none}
        .brand h1{font-size:44px;font-weight:700;letter-spacing:-.3px;line-height:1.05;color:#0b2a6b}
        .brand h1 span{color:#0a84ff}
        .brand p{font-size:15px;color:#5a6f8f;margin-top:2px}

        .title{margin-top:23px;font-size:27px;font-weight:700;color:#0b2a6b;line-height:32px}
        .sub{margin-top:4px;font-size:14px;color:#5a6f8f}

        .alert{margin-top:12px;padding:9px 12px;border-radius:8px;font-size:13px}
        .alert.err{background:#fdecec;color:#a52a2e;border:1px solid #f5c2c4}
        .alert.ok{background:#e8f7ee;color:#1b6b3a;border:1px solid #bfe5cc}

        label.lbl{display:block;font-size:14px;color:#0b2a6b}
        .lbl-role{margin-top:22px;margin-bottom:8px}

        /* role cards */
        .roles{display:flex;gap:15px}
        .role{flex:1;cursor:pointer;display:block}
        .role input{position:absolute;opacity:0;pointer-events:none}
        .box{
            height:43px;display:flex;align-items:center;gap:8px;
            padding:0 15px;
            background:#fff;border:1px solid #d3e2f1;border-radius:9px;
            font-size:13px;color:#0b2a6b;
            transition:border-color .15s,background .15s;
        }
        .box svg.i{width:20px;height:20px;color:#5a6f8f;flex:none}
        .box .t{flex:1;margin-left:0}
        .box .r{
            width:15px;height:15px;border-radius:50%;
            border:1px solid #d3e2f1;background:#fff;position:relative;flex:none;
        }
        .role input:checked + .box{
            border-color:#0a84ff;background:#eaf5ff;
            box-shadow:0 0 0 1px #0a84ff inset;
        }
        .role input:checked + .box svg.i{color:#0a84ff}
        .role input:checked + .box .r{background:#0a84ff;border-color:#0a84ff}
        .role input:checked + .box .r::after{
            content:"";position:absolute;left:4.500px;top:2px;width:3.500px;height:7px;
            border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg);
        }
        .role input:focus-visible + .box{outline:2px solid #0a84ff;outline-offset:2px}

        /* fields */
        .lbl-f{margin-top:22px;margin-bottom:8px}
        .lbl-f.first{margin-top:23px}
        .field{
            height:40px;display:flex;align-items:center;gap:10px;
            padding:0 14px;background:#fff;
            border:1px solid #d3e2f1;border-radius:9px;
            transition:border-color .15s,box-shadow .15s;
        }
        .field:focus-within{border-color:#0a84ff;box-shadow:0 0 0 3px rgba(10,132,255,.15)}
        .field.bad{border-color:#e5484d}
        .field svg{width:17px;height:17px;color:#5a6f8f;flex:none}
        .field input{
            flex:1;border:0;outline:0;background:transparent;
            font:inherit;font-size:13px;color:#0b2a6b;
        }
        .field input::placeholder{color:#9aa9bd}
        .eye{border:0;background:none;cursor:pointer;display:grid;place-items:center;padding:0}

        .row{display:flex;justify-content:space-between;align-items:center;margin-top:11px;font-size:12.5px}
        .chk{display:flex;align-items:center;gap:7px;color:#5a6f8f;cursor:pointer}
        .chk input{appearance:none;-webkit-appearance:none;width:13px;height:13px;border:1px solid #8b9bb3;border-radius:2px;background:#fff;position:relative}
        .chk input:checked{background:#0a84ff;border-color:#0a84ff}
        .chk input:checked::after{content:"";position:absolute;left:3.500px;top:.5px;width:3px;height:7px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg)}
        .forgot{font-size:11.5px;color:#0b4f9e}
        .forgot:hover,.reg:hover{text-decoration:underline}

        .btn{
            display:flex;align-items:center;justify-content:center;gap:12px;
            width:100%;height:41px;border-radius:8px;
            font:inherit;font-size:15px;cursor:pointer;
            border:1px solid transparent;transition:filter .15s,background .15s;
        }
        .btn svg.a{width:17px;height:17px}
        .login{margin-top:19px;background:#0a84ff;color:#fff}
        .login:hover{filter:brightness(.93)}
        .or{text-align:center;margin:19px 0 11px;font-size:11.5px;color:#a3b2c6}
        .google{background:#fff;border-color:#d3e2f1;color:#0b2a6b;font-size:13.5px}
        .google:hover{background:#f0f7fe}
        .google svg{width:22px;height:22px}
        .foot{margin-top:22px;text-align:center;font-size:12px;color:#5a6f8f}
        .reg{font-weight:700;color:#0b4f9e;margin-left:4px;font-size:12px}

        @media (max-width:800px){
            .page{flex-direction:column-reverse}
            .left{flex:none;padding:32px 20px}
            .right{min-height:300px}
            .wrap{padding-left:0}
            .form{width:100%;margin-left:0}
            .brand{margin-left:0}
            .brand h1{font-size:34px}
            .roles{flex-direction:column;gap:10px}
        }
    </style>
</head>
<body>
<div class="page">
<section class="left">
<div class="wrap">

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
            <h1>Terminal<span>Track</span></h1>
            <p>Bus Terminal Management System</p>
        </div>
    </div>

    <h2 class="title">Welcome Back!</h2>
    <p class="sub">Please log in to your account to continue.</p>

    <div class="form">

        @if (session('status'))
            <div class="alert ok">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" novalidate>
            @csrf
            @php $role = old('role', 'admin'); @endphp

            <label class="lbl lbl-role">Login as</label>
            <div class="roles">
                <label class="role">
                    <input type="radio" name="role" value="user" @checked($role === 'user')>
                    <span class="box">
                        <svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.700"/><path d="M5 20c.6-3.800 3.200-6 7-6s6.400 2.200 7 6"/></svg>
                        <span class="t">User</span><i class="r"></i>
                    </span>
                </label>
                <label class="role">
                    <input type="radio" name="role" value="admin" @checked($role === 'admin')>
                    <span class="box">
                        <svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5.500c0 4.200-2.800 7.600-7 9.500-4.200-1.900-7-5.300-7-9.500V6l7-3z"/><path d="M8.800 12l2.300 2.300 4.200-4.500"/></svg>
                        <span class="t">Admin</span><i class="r"></i>
                    </span>
                </label>
                <label class="role">
                    <input type="radio" name="role" value="conductor" @checked($role === 'conductor')>
                    <span class="box">
                        <svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2.500"/><circle cx="12" cy="10" r="2.500"/><path d="M7.500 17c.5-1.800 2-2.800 4.500-2.800s4 1 4.500 2.800M9 6h6"/></svg>
                        <span class="t">Conductor</span><i class="r"></i>
                    </span>
                </label>
            </div>

            <label class="lbl lbl-f first" for="login">Email or Username</label>
            <div class="field @error('login') bad @enderror">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.500"/><path d="M3.500 7l8.500 6 8.500-6"/></svg>
                <input id="login" type="text" name="login" value="{{ old('login') }}" placeholder="Enter your email or username" autocomplete="username" required>
            </div>

            <label class="lbl lbl-f" for="password">Password</label>
            <div class="field">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="10.500" width="14" height="10" rx="2.500"/><path d="M8.500 10.500V8a3.500 3.500 0 0 1 7 0v2.500"/><circle cx="12" cy="15.500" r="1"/></svg>
                <input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                <button type="button" class="eye" id="togglePassword" aria-label="Show password">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.500-6.500 10-6.500S22 12 22 12s-3.500 6.500-10 6.500S2 12 2 12z"/><circle cx="12" cy="12" r="2.500"/></svg>
                </button>
            </div>

            <div class="row">
                <label class="chk"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Remember me</span></label>
                <a class="forgot" href="{{ route('password.request') }}">Forgot password?</a>
            </div>

            <button type="submit" class="btn login">
                Login
                <svg class="a" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16M13 5l7 7-7 7"/></svg>
            </button>

            <div class="or">OR</div>

            <a class="btn google" href="{{ route('google.redirect') }}">
                <svg viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.500c3.540 0 6.710 1.220 9.210 3.600l6.850-6.850C35.900 2.380 30.470 0 24 0 14.620 0 6.510 5.380 2.560 13.220l7.980 6.190C12.430 13.720 17.740 9.500 24 9.500z"/><path fill="#4285F4" d="M46.980 24.550c0-1.570-.15-3.090-.38-4.550H24v9.020h12.940c-.58 2.960-2.260 5.480-4.780 7.180l7.730 6c4.510-4.180 7.090-10.360 7.090-17.650z"/><path fill="#FBBC05" d="M10.530 28.590c-.48-1.450-.76-2.990-.76-4.590s.27-3.140.76-4.590l-7.980-6.190C.92 16.460 0 20.120 0 24c0 3.880.92 7.540 2.560 10.780l7.970-6.190z"/><path fill="#34A853" d="M24 48c6.480 0 11.930-2.130 15.890-5.810l-7.730-6c-2.150 1.450-4.920 2.300-8.160 2.300-6.260 0-11.570-4.220-13.470-9.910l-7.980 6.190C6.510 42.620 14.620 48 24 48z"/></svg>
                Continue with Google
            </a>

            <p class="foot">Don't have an account?<a class="reg" href="{{ route('register') }}">Register</a></p>
        </form>
    </div>

</div>
</section>
<aside class="right" aria-hidden="true"></aside>
</div>

<script>
    const pw = document.getElementById('password');
    document.getElementById('togglePassword').addEventListener('click', function () {
        pw.type = pw.type === 'password' ? 'text' : 'password';
    });
</script>
</body>
</html>
