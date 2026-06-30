<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Sweet Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,600&family=Mulish:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --vanilla:#FFFAF2; --cream:#FBF0DC; --peach:#FAE2CE; --butter:#F5D9A0; --honey:#E3AF6E;
            --caramel:#C68A53; --rose:#DD9B8A; --rose-deep:#C56F73; --cocoa:#5A463E; --taupe:#A89080; --border:#F0E3CF; --sb:250px;
        }
        *{font-family:'Mulish',sans-serif;}
        body{background:var(--vanilla);color:var(--cocoa);}
        h1,h2,h3,h4,h5,h6{font-family:'Fraunces',serif;}

        #sidebar{width:var(--sb);min-height:100vh;position:fixed;top:0;left:0;z-index:999;transition:.3s;
            background:linear-gradient(180deg,#C56F73 0%,#B86468 60%,#A9565C 100%);box-shadow:3px 0 22px rgba(150,90,60,.16);}
        .sb-brand{padding:28px 22px 20px;border-bottom:1px solid rgba(255,255,255,.2);}
        .sb-brand .ic{width:48px;height:48px;background:rgba(255,255,255,.2);border-radius:15px;display:flex;align-items:center;justify-content:center;font-size:25px;margin-bottom:12px;}
        .sb-brand h5{font-family:'Fraunces';color:#fff;font-weight:600;margin:0;font-size:18px;}
        .sb-brand h5 em{font-style:italic;}
        .sb-brand small{color:rgba(255,255,255,.8);font-size:11px;font-weight:600;}
        .sb-label{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.55);padding:20px 22px 6px;}
        .sb-link{display:flex;align-items:center;gap:12px;color:rgba(255,255,255,.9);padding:12px 16px;border-radius:13px;
            margin:3px 14px;text-decoration:none;font-size:14px;font-weight:600;transition:.2s;}
        .sb-link i{font-size:17px;}
        .sb-link:hover{background:rgba(255,255,255,.16);color:#fff;transform:translateX(3px);}
        .sb-link.active{background:rgba(255,255,255,.24);color:#fff;}
        .sb-divider{border:none;border-top:1px solid rgba(255,255,255,.18);margin:14px 22px;}

        #main{margin-left:var(--sb);min-height:100vh;}
        .topbar{background:#fff;padding:15px 30px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;}
        .topbar h6{font-family:'Fraunces';margin:0;font-weight:600;font-size:18px;color:var(--cocoa);}
        .topbar small{color:var(--taupe);font-size:12px;font-weight:600;}
        .user-pill{background:var(--cream);color:var(--rose-deep);border-radius:22px;padding:7px 18px;font-size:13px;font-weight:700;display:flex;align-items:center;gap:8px;}
        .page-wrap{padding:30px;}

        .card{border:1px solid var(--border);border-radius:20px;box-shadow:0 6px 20px rgba(198,138,83,.06);}
        .card-head{background:var(--cream);border-bottom:1px solid var(--border);border-radius:20px 20px 0 0!important;padding:18px 24px;}
        .card-head h6{font-family:'Fraunces';margin:0;font-weight:600;font-size:16px;color:var(--cocoa);}

        .badge-kat{background:var(--cream);color:var(--rose-deep);border-radius:18px;padding:5px 13px;font-size:12px;font-weight:700;}
        .btn-rose{background:linear-gradient(135deg,#E8A87C,#C56F73);color:#fff;border:none;border-radius:12px;font-weight:700;}
        .btn-rose:hover{color:#fff;filter:brightness(.96);transform:translateY(-1px);}
        .btn-orose{border:1.5px solid var(--rose);color:var(--rose-deep);border-radius:12px;font-weight:700;background:#fff;}
        .btn-orose:hover{background:var(--cream);color:var(--rose-deep);}

        .alert-success{background:#EEF5EE;border:1px solid #C6E0D0;color:#4C7A5E;border-radius:14px;font-weight:600;}
        .alert-danger{background:#FAEDE9;border:1px solid #EDCFC9;color:#9A554F;border-radius:14px;font-weight:600;}

        .table thead th{background:var(--cream);color:var(--rose-deep);font-weight:700;font-size:13px;border:none;}
        .table tbody tr:hover{background:var(--vanilla);}
        .table td{vertical-align:middle;border-color:#F5EBDB;font-size:14px;}

        .form-control,.form-select{border:1.5px solid var(--border);border-radius:12px;padding:11px 14px;font-size:14px;background:#fff;font-weight:600;color:var(--cocoa);}
        .form-control:focus,.form-select:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(221,155,138,.18);}
        .form-label{font-weight:700;font-size:13px;color:var(--cocoa);}
        .input-group-text{border:1.5px solid var(--border);border-right:none;border-radius:12px 0 0 12px;background:var(--cream);color:var(--rose-deep);font-weight:700;}
        .input-group .form-control{border-left:none;border-radius:0 12px 12px 0;}

        @media(max-width:768px){#sidebar{margin-left:calc(-1 * var(--sb));}#sidebar.open{margin-left:0;}#main{margin-left:0;}}
    </style>
    @stack('styles')
</head>
<body>
<div id="sidebar">
    <div class="sb-brand"><div class="ic">🧁</div><h5>Sweet <em>Dessert</em></h5><small>Menu Management</small></div>
    <div class="sb-label">Menu</div>
    <a href="{{ route('home') }}" class="sb-link"><i class="bi bi-house-door"></i> Halaman Publik</a>
    <a href="{{ route('desserts.index') }}" class="sb-link {{ request()->routeIs('desserts.*') ? 'active' : '' }}"><i class="bi bi-grid"></i> Data Menu Dessert</a>
    <hr class="sb-divider">
    <div class="sb-label">Akun</div>
    <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="sb-link border-0 w-100 text-start" style="background:none;cursor:pointer;"><i class="bi bi-box-arrow-left"></i> Logout</button>
    </form>
</div>
<div id="main">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-md-none" style="background:var(--cream);color:var(--rose-deep);border-radius:10px;" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="bi bi-list fs-5"></i></button>
            <div><h6>@yield('page-title', 'Dashboard')</h6><small>@yield('page-subtitle', '')</small></div>
        </div>
        <div class="user-pill"><i class="bi bi-person-circle"></i>{{ Auth::user()->username }}</div>
    </div>
    <div class="page-wrap">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span><button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4"><i class="bi bi-exclamation-circle-fill"></i><span>{{ session('error') }}</span><button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>