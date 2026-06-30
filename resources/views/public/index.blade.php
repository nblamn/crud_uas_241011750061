<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Dessert — Patisserie Manis Pilihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,500;1,9..144,600&family=Mulish:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --vanilla:#FFFAF2;   /* base bg */
            --cream:#FBF0DC;     /* cream surface */
            --peach:#FAE2CE;     /* peach cream */
            --butter:#F5D9A0;    /* butter yellow */
            --honey:#E3AF6E;     /* honey */
            --caramel:#C68A53;   /* caramel accent */
            --rose:#DD9B8A;      /* peach-rose */
            --rose-deep:#C56F73; /* terracotta rose */
            --cocoa:#5A463E;     /* text */
            --taupe:#A89080;     /* soft text */
            --border:#F0E3CF;    /* warm border */
        }
        *{font-family:'Mulish',sans-serif;}
        body{background:var(--vanilla);color:var(--cocoa);overflow-x:hidden;}
        h1,h2,h3,h4,h5,h6,.fr{font-family:'Fraunces',serif;}

        /* NAVBAR */
        .navbar{background:rgba(255,250,242,.85);backdrop-filter:blur(10px);
            box-shadow:0 1px 0 var(--border);padding:16px 0;}
        .navbar-brand{font-family:'Fraunces';font-weight:600;color:var(--cocoa)!important;font-size:23px;letter-spacing:.2px;}
        .navbar-brand .accent{color:var(--rose-deep);font-style:italic;}
        .nav-link{color:var(--taupe)!important;font-weight:600;font-size:14px;margin:0 10px;}
        .nav-link:hover{color:var(--rose-deep)!important;}

        /* HERO */
        .hero{position:relative;padding:96px 0 88px;overflow:hidden;
            background:linear-gradient(165deg,#FFFAF2 0%,#FDF0D8 42%,#FAE1CC 78%,#F7D8C8 100%);}
        .hero::before{content:'';position:absolute;width:440px;height:440px;border-radius:50%;
            background:radial-gradient(circle,rgba(245,217,160,.55),transparent 65%);top:-120px;right:6%;filter:blur(8px);}
        .hero::after{content:'';position:absolute;width:340px;height:340px;border-radius:50%;
            background:radial-gradient(circle,rgba(221,155,138,.4),transparent 65%);bottom:-120px;left:-60px;}
        .hero .container{position:relative;z-index:2;}
        .eyebrow{display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.7);
            border:1px solid rgba(198,138,83,.25);color:var(--caramel);border-radius:24px;padding:7px 16px;
            font-size:12px;font-weight:700;letter-spacing:.5px;margin-bottom:22px;}
        .hero h1{font-weight:500;font-size:58px;line-height:1.08;color:var(--cocoa);margin:0 0 20px;letter-spacing:-.5px;}
        .hero h1 em{font-style:italic;font-weight:600;color:var(--rose-deep);}
        .hero p{color:#7d6a5f;font-size:17px;font-weight:500;max-width:430px;line-height:1.7;}
        .btn-hero{background:linear-gradient(135deg,#E8A87C,#C56F73);color:#fff;border-radius:30px;
            padding:14px 32px;font-weight:700;font-size:15px;text-decoration:none;display:inline-flex;align-items:center;
            gap:9px;transition:.3s;margin-top:14px;box-shadow:0 10px 24px rgba(197,111,115,.28);}
        .btn-hero:hover{color:#fff;transform:translateY(-3px);box-shadow:0 14px 30px rgba(197,111,115,.36);}
        .hero-visual{position:relative;display:flex;align-items:center;justify-content:center;}
        .hero-disc{width:300px;height:300px;border-radius:50%;
            background:linear-gradient(145deg,#FCEBCB,#F6D6B0);display:flex;align-items:center;justify-content:center;
            box-shadow:0 30px 60px rgba(198,138,83,.25),inset 0 4px 14px rgba(255,255,255,.6);}
        .hero-disc .cake{font-size:150px;filter:drop-shadow(0 14px 18px rgba(150,90,60,.2));}
        .hero-chip{position:absolute;background:#fff;border-radius:16px;padding:10px 14px;
            box-shadow:0 10px 24px rgba(150,90,60,.14);font-size:13px;font-weight:700;display:flex;align-items:center;gap:7px;}
        .hero-chip.c1{top:14px;left:0;color:var(--rose-deep);}
        .hero-chip.c2{bottom:24px;right:0;color:var(--caramel);}

        /* STATS STRIP */
        .stats-strip{background:#fff;border:1px solid var(--border);border-radius:22px;
            box-shadow:0 14px 40px rgba(198,138,83,.08);margin-top:-46px;position:relative;z-index:5;padding:8px 0;}
        .stat-cell{text-align:center;padding:18px 12px;position:relative;}
        .stat-cell:not(:last-child)::after{content:'';position:absolute;right:0;top:24%;height:52%;width:1px;background:var(--border);}
        .stat-cell .num{font-family:'Fraunces';font-size:30px;font-weight:600;color:var(--rose-deep);line-height:1;}
        .stat-cell .lbl{font-size:12px;color:var(--taupe);font-weight:600;margin-top:6px;}

        /* SECTION TITLE */
        .sec-title{text-align:center;margin-bottom:40px;}
        .sec-title .eb{font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--caramel);}
        .sec-title h2{font-weight:500;font-size:40px;color:var(--cocoa);margin:8px 0 6px;}
        .sec-title h2 em{font-style:italic;color:var(--rose-deep);}
        .sec-title p{color:var(--taupe);font-size:15px;font-weight:500;}

        /* FILTER */
        .filter-wrap{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-bottom:38px;}
        .filter-chip{border:1.5px solid var(--border);background:#fff;color:var(--taupe);border-radius:24px;
            padding:8px 22px;font-size:13px;font-weight:700;cursor:pointer;transition:.25s;}
        .filter-chip:hover{border-color:var(--rose);color:var(--rose-deep);}
        .filter-chip.active{background:linear-gradient(135deg,#E8A87C,#C56F73);border-color:transparent;color:#fff;
            box-shadow:0 6px 16px rgba(197,111,115,.25);}

        /* CARDS */
        .d-card{background:#fff;border:1px solid var(--border);border-radius:22px;overflow:hidden;
            box-shadow:0 8px 24px rgba(198,138,83,.08);transition:.35s;height:100%;}
        .d-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(198,138,83,.16);}
        .d-card-imgwrap{position:relative;height:230px;overflow:hidden;}
        .d-card-img{height:100%;width:100%;object-fit:cover;transition:.5s;}
        .d-card:hover .d-card-img{transform:scale(1.05);}
        .d-card-noimg{height:230px;background:linear-gradient(140deg,#FCEBCB,#FAE0CC,#F6D2C4);
            display:flex;align-items:center;justify-content:center;font-size:68px;}
        .d-card-kat{position:absolute;top:14px;left:14px;background:rgba(255,255,255,.92);backdrop-filter:blur(4px);
            color:var(--rose-deep);border-radius:14px;padding:5px 13px;font-size:11px;font-weight:800;letter-spacing:.3px;}
        .d-card-body{padding:18px 20px 22px;}
        .d-card-name{font-family:'Fraunces';font-weight:600;font-size:19px;color:var(--cocoa);margin:0 0 7px;line-height:1.25;}
        .d-card-komposisi{font-size:13px;color:var(--taupe);font-weight:500;line-height:1.5;
            display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin:0 0 14px;}
        .d-card-price{font-family:'Fraunces';font-style:italic;color:var(--rose-deep);font-size:21px;font-weight:600;}

        /* EMPTY */
        .empty-box{text-align:center;padding:80px 20px;}
        .empty-box .emo{font-size:70px;opacity:.45;}
        .empty-box h5{font-family:'Fraunces';color:var(--taupe);margin-top:16px;font-weight:500;font-size:22px;}
        .empty-box p{color:var(--taupe);font-weight:500;opacity:.8;}

        /* ABOUT */
        .about-sec{background:linear-gradient(180deg,#FFFAF2,#FBF0DC);}
        .about-card{text-align:center;padding:32px 22px;background:#fff;border:1px solid var(--border);
            border-radius:22px;box-shadow:0 8px 22px rgba(198,138,83,.06);height:100%;transition:.3s;}
        .about-card:hover{transform:translateY(-5px);box-shadow:0 16px 34px rgba(198,138,83,.13);}
        .about-icon{width:62px;height:62px;border-radius:18px;margin:0 auto 16px;display:flex;align-items:center;
            justify-content:center;font-size:30px;background:linear-gradient(140deg,#FCEBCB,#F8D9C2);}
        .about-card h6{font-family:'Fraunces';font-weight:600;color:var(--cocoa);margin:0 0 8px;font-size:17px;}
        .about-card p{font-size:13px;color:var(--taupe);font-weight:500;margin:0;line-height:1.55;}

        /* FOOTER */
        footer{background:var(--cocoa);color:rgba(255,255,255,.75);padding:44px 0 26px;text-align:center;margin-top:70px;}
        footer .brand{font-family:'Fraunces';font-weight:500;font-size:24px;color:#fff;}
        footer .brand em{font-style:italic;color:var(--rose);}
        footer p{font-size:13px;color:rgba(255,255,255,.6);font-weight:500;margin:8px 0 0;}

        @media(max-width:991px){.hero h1{font-size:44px;}.hero-visual{margin-top:40px;}}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Sweet <span class="accent">Dessert</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list" style="font-size:24px;color:var(--rose-deep);"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="eyebrow"><i class="bi bi-stars"></i> Patisserie Pilihan</div>
                <h1>Manisnya yang<br><em>bikin nagih.</em></h1>
                <p>Koleksi dessert spesial yang dibuat dari bahan pilihan dan disajikan dengan penuh perhatian.</p>
                <a href="#menu" class="btn-hero">Lihat Menu <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual">
                    <div class="hero-disc"><div class="cake">🍰</div></div>
                    <div class="hero-chip c1"><i class="bi bi-heart-fill"></i> Fresh tiap hari</div>
                    <div class="hero-chip c2"><i class="bi bi-award-fill"></i> Bahan premium</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="stats-strip">
        <div class="row g-0">
            <div class="col-3"><div class="stat-cell"><div class="num">{{ $desserts->count() }}</div><div class="lbl">Menu Tersedia</div></div></div>
            <div class="col-3"><div class="stat-cell"><div class="num">{{ $kategoris->count() }}</div><div class="lbl">Kategori</div></div></div>
            <div class="col-3"><div class="stat-cell"><div class="num">100%</div><div class="lbl">Bahan Pilihan</div></div></div>
            <div class="col-3"><div class="stat-cell"><div class="num fr" style="font-style:italic;">Fresh</div><div class="lbl">Setiap Hari</div></div></div>
        </div>
    </div>
</div>

<section id="menu" class="py-5 mt-5">
    <div class="container">
        <div class="sec-title">
            <div class="eb">Daftar Menu</div>
            <h2>Menu <em>Dessert</em> Kami</h2>
            <p>Pilihan manis untuk setiap momen spesial.</p>
        </div>
        <div class="filter-wrap">
            <button class="filter-chip active" data-filter="all">Semua</button>
            @foreach($kategoris as $kat)
                <button class="filter-chip" data-filter="{{ $kat }}">{{ $kat }}</button>
            @endforeach
        </div>
        @if($desserts->isEmpty())
            <div class="empty-box"><div class="emo">🧁</div><h5>Menu belum tersedia</h5><p>Menu akan tampil setelah admin menambahkan data.</p></div>
        @else
            <div class="row g-4">
                @foreach($desserts as $d)
                    <div class="col-sm-6 col-lg-4 dessert-item" data-kat="{{ $d->kategori }}">
                        <div class="d-card">
                            <div class="d-card-imgwrap">
                                @if($d->gambar)
                                    <img src="{{ asset('storage/' . $d->gambar) }}" class="d-card-img" alt="{{ $d->nama_dessert }}">
                                @else
                                    <div class="d-card-noimg">🍰</div>
                                @endif
                                <span class="d-card-kat">{{ $d->kategori }}</span>
                            </div>
                            <div class="d-card-body">
                                <div class="d-card-name">{{ $d->nama_dessert }}</div>
                                <div class="d-card-komposisi">{{ $d->komposisi }}</div>
                                <div class="d-card-price">Rp {{ number_format($d->harga, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section id="tentang" class="py-5 about-sec">
    <div class="container">
        <div class="sec-title">
            <div class="eb">Kenapa Kami</div>
            <h2>Tentang <em>Sweet Dessert</em></h2>
            <p>Hal kecil yang membuat setiap sajian terasa istimewa.</p>
        </div>
        <div class="row g-4">
            @foreach([['bi-flower1','Bahan Pilihan','Dibuat dari bahan segar berkualitas tanpa pengawet berbahaya.'],['bi-droplet','Higienis','Disiapkan dengan standar kebersihan yang terjaga.'],['bi-heart','Penuh Perhatian','Setiap sajian dibuat dengan ketelitian dan rasa yang konsisten.'],['bi-gem','Rasa Konsisten','Cita rasa yang sama lezatnya di setiap pesanan.']] as $item)
                <div class="col-sm-6 col-lg-3">
                    <div class="about-card">
                        <div class="about-icon"><i class="bi {{ $item[0] }}" style="color:var(--caramel);"></i></div>
                        <h6>{{ $item[1] }}</h6>
                        <p>{{ $item[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<footer>
    <div class="brand">Sweet <em>Dessert</em></div>
    <p>Nabila Amanda Putri Johan · 241011750061 &copy; {{ date('Y') }}</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.filter-chip').forEach(btn=>{
    btn.addEventListener('click',function(){
        document.querySelectorAll('.filter-chip').forEach(b=>b.classList.remove('active'));
        this.classList.add('active');
        const f=this.dataset.filter;
        document.querySelectorAll('.dessert-item').forEach(item=>{item.style.display=(f==='all'||item.dataset.kat===f)?'':'none';});
    });
});
</script>
</body>
</html>