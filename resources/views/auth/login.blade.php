<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sweet Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500;1,9..144,600&family=Mulish:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --vanilla:#FFFAF2; --cream:#FBF0DC; --peach:#FAE2CE; --butter:#F5D9A0; --honey:#E3AF6E;
            --caramel:#C68A53; --rose:#DD9B8A; --rose-deep:#C56F73; --cocoa:#5A463E; --taupe:#A89080; --border:#F0E3CF;
        }
        *{font-family:'Mulish',sans-serif;}
        body{min-height:100vh;display:flex;align-items:center;justify-content:center;
            background:linear-gradient(160deg,#FFFAF2,#FDF0D8 45%,#F8DCCB);padding:20px;}
        h2,h3{font-family:'Fraunces',serif;}
        .login-card{display:flex;width:860px;max-width:100%;border-radius:28px;overflow:hidden;background:#fff;
            border:1px solid var(--border);box-shadow:0 26px 60px rgba(198,138,83,.18);}
        .login-left{width:330px;padding:52px 38px;text-align:center;position:relative;overflow:hidden;
            background:linear-gradient(160deg,#E8A87C,#C56F73);
            display:flex;flex-direction:column;align-items:center;justify-content:center;}
        .login-left::before{content:'';position:absolute;width:240px;height:240px;border-radius:50%;
            background:rgba(255,255,255,.12);top:-80px;right:-70px;}
        .login-left::after{content:'';position:absolute;width:180px;height:180px;border-radius:50%;
            background:rgba(255,255,255,.1);bottom:-60px;left:-50px;}
        .login-left .disc{width:108px;height:108px;border-radius:50%;background:rgba(255,255,255,.2);
            display:flex;align-items:center;justify-content:center;font-size:54px;margin-bottom:20px;position:relative;z-index:2;
            box-shadow:inset 0 3px 10px rgba(255,255,255,.3);}
        .login-left h2{color:#fff;font-weight:600;font-size:26px;margin:0 0 10px;position:relative;z-index:2;}
        .login-left p{color:rgba(255,255,255,.92);font-size:13.5px;font-weight:500;line-height:1.6;margin:0;position:relative;z-index:2;}
        .login-left .deco{font-size:22px;margin-top:26px;letter-spacing:5px;opacity:.9;position:relative;z-index:2;}
        .login-right{flex:1;padding:52px 44px;}
        .login-right h3{font-weight:600;font-size:26px;color:var(--cocoa);margin:0 0 4px;}
        .login-right h3 em{font-style:italic;color:var(--rose-deep);}
        .login-right .sub{color:var(--taupe);font-size:13.5px;font-weight:500;margin-bottom:28px;}
        .lbl{font-weight:700;font-size:13px;color:var(--cocoa);margin-bottom:7px;display:block;}
        .iwrap{position:relative;}
        .iwrap .ic{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:var(--rose);font-size:16px;}
        .fld{width:100%;border:1.5px solid var(--border);border-radius:13px;padding:13px 14px 13px 44px;
            font-size:14px;font-weight:600;font-family:'Mulish';background:var(--vanilla);transition:.2s;color:var(--cocoa);}
        .fld:focus{outline:none;border-color:var(--rose);box-shadow:0 0 0 3px rgba(221,155,138,.2);background:#fff;}
        .tpwd{position:absolute;right:13px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--taupe);cursor:pointer;font-size:16px;}
        .tpwd:hover{color:var(--rose-deep);}
        .btn-masuk{width:100%;background:linear-gradient(135deg,#E8A87C,#C56F73);color:#fff;border:none;border-radius:13px;
            padding:14px;font-family:'Fraunces';font-size:16px;font-weight:600;transition:.3s;box-shadow:0 10px 22px rgba(197,111,115,.25);}
        .btn-masuk:hover{transform:translateY(-2px);box-shadow:0 14px 28px rgba(197,111,115,.34);}
        .hint{background:var(--cream);border:1px dashed var(--honey);border-radius:12px;padding:11px 15px;
            font-size:12.5px;color:var(--caramel);font-weight:600;margin-bottom:24px;}
        .errbox{background:#FAEDE9;border-left:3px solid var(--rose-deep);border-radius:0 11px 11px 0;padding:11px 15px;font-size:13px;color:#9A554F;font-weight:600;margin-bottom:16px;}
        .okbox{background:#EEF5EE;border-left:3px solid #9BC2A8;border-radius:0 11px 11px 0;padding:11px 15px;font-size:13px;color:#4C7A5E;font-weight:600;margin-bottom:16px;}
        .foot{text-align:center;font-size:11.5px;color:var(--taupe);font-weight:500;margin-top:24px;line-height:1.7;}
        .back-link{color:var(--taupe);font-size:12.5px;font-weight:600;text-decoration:none;}
        .back-link:hover{color:var(--rose-deep);}
        @media(max-width:640px){.login-left{display:none;}}
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-left">
        <div class="disc">🧁</div>
        <h2>Sweet Dessert</h2>
        <p>Sistem pengelolaan menu dessert yang manis dan sederhana.</p>
        <div class="deco">🍰 🍮 🍓</div>
    </div>
    <div class="login-right">
        <a href="{{ route('home') }}" class="back-link"><i class="bi bi-arrow-left me-1"></i>Kembali ke beranda</a>
        <h3 class="mt-3">Masuk ke <em>Admin</em></h3>
        <div class="sub">Login untuk mengelola data menu dessert.</div>
        <div class="hint"><i class="bi bi-info-circle me-1"></i>Default — username: <strong>admin</strong> · password: <strong>admin123</strong></div>
        @if ($errors->any())
            <div class="errbox"><i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}</div>
        @endif
        @if (session('success'))
            <div class="okbox"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
        @endif
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="lbl">Username</label>
                <div class="iwrap"><i class="bi bi-person ic"></i>
                    <input type="text" name="username" class="fld" placeholder="Masukkan username" value="{{ old('username') }}" autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="lbl">Password</label>
                <div class="iwrap"><i class="bi bi-lock ic"></i>
                    <input type="password" name="password" id="pwd" class="fld" placeholder="Masukkan password">
                    <button type="button" class="tpwd" onclick="tp()"><i class="bi bi-eye" id="pi"></i></button>
                </div>
            </div>
            <div class="mb-4 d-flex align-items-center gap-2">
                <input type="checkbox" name="remember" id="rm" style="width:15px;height:15px;accent-color:var(--rose-deep);">
                <label for="rm" style="font-size:13px;color:var(--taupe);cursor:pointer;font-weight:600;">Ingat saya</label>
            </div>
            <button type="submit" class="btn-masuk">Masuk</button>
        </form>
        <div class="foot">Rekayasa Web · Sistem Informasi UNPAM &copy; {{ date('Y') }}<br>Nabila Amanda Putri Johan — 241011750061</div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function tp(){const i=document.getElementById('pwd'),c=document.getElementById('pi'),s=i.type==='password';i.type=s?'text':'password';c.className=s?'bi bi-eye-slash':'bi bi-eye';}
</script>
</body>
</html>