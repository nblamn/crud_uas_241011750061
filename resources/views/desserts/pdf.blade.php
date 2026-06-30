<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Menu Dessert</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'DejaVu Sans',sans-serif;font-size:11px;color:#5A463E;}
        .header{background:#C56F73;color:#fff;padding:20px 26px;border-radius:0 0 14px 14px;margin-bottom:22px;}
        .header-inner{display:table;width:100%;}
        .header-left{display:table-cell;vertical-align:middle;}
        .header-right{display:table-cell;vertical-align:middle;text-align:right;font-size:10px;opacity:.9;}
        .header h1{font-size:19px;font-weight:bold;}
        .header p{font-size:11px;opacity:.9;margin-top:3px;}
        table{width:100%;border-collapse:collapse;}
        thead th{background:#C56F73;color:#fff;padding:9px 10px;font-size:10px;text-align:left;font-weight:bold;}
        thead th:first-child{border-radius:6px 0 0 0;}
        thead th:last-child{border-radius:0 6px 0 0;}
        tbody td{padding:7px 10px;border-bottom:1px solid #F0E3CF;vertical-align:middle;}
        .kat-badge{background:#C56F73;color:#fff;border-radius:10px;padding:2px 8px;font-size:9px;font-weight:bold;}
        .price{font-weight:bold;color:#C56F73;}
        .img-cell{width:56px;height:56px;border-radius:8px;object-fit:cover;border:1px solid #F0E3CF;}
        .img-empty{width:56px;height:56px;border-radius:8px;background:#FBF0DC;text-align:center;line-height:56px;font-size:22px;}
        .footer{margin-top:22px;padding-top:11px;border-top:1.5px solid #F0E3CF;display:table;width:100%;font-size:9px;color:#A89080;}
        .footer-left{display:table-cell;}
        .footer-right{display:table-cell;text-align:right;}
    </style>
</head>
<body>
<div class="header">
    <div class="header-inner">
        <div class="header-left"><h1>Laporan Data Menu Dessert</h1><p>Sweet Dessert — Menu Management System</p></div>
        <div class="header-right">Tanggal Cetak<br><strong>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</strong><br><br>Dicetak oleh<br><strong>{{ auth()->user()->username ?? 'Admin' }}</strong></div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th width="28">No</th>
            <th width="64">Gambar</th>
            <th width="120">Nama Dessert</th>
            <th width="64">Kategori</th>
            <th width="90">Harga</th>
            <th>Komposisi</th>
            <th width="64">Tgl Input</th>
        </tr>
    </thead>
    <tbody>
        @forelse($desserts as $i => $d)
            @php
                $imgData = null;
                if ($d->gambar) {
                    $imgPath = storage_path('app/public/' . $d->gambar);
                    if (file_exists($imgPath)) {
                        $ext = strtolower(pathinfo($imgPath, PATHINFO_EXTENSION));
                        $mime = $ext === 'png' ? 'image/png' : ($ext === 'webp' ? 'image/webp' : 'image/jpeg');
                        $imgData = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($imgPath));
                    }
                }
            @endphp
            <tr>
                <td style="text-align:center;color:#A89080;font-weight:bold;">{{ $i + 1 }}</td>
                <td>
                    @if($imgData)
                        <img src="{{ $imgData }}" class="img-cell" alt="{{ $d->nama_dessert }}">
                    @else
                        <div class="img-empty">🍰</div>
                    @endif
                </td>
                <td><strong>{{ $d->nama_dessert }}</strong></td>
                <td><span class="kat-badge">{{ $d->kategori }}</span></td>
                <td class="price">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                <td style="color:#7A6A60;font-size:10px;">{{ $d->komposisi }}</td>
                <td style="color:#A89080;font-size:10px;">{{ $d->created_at->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align:center;color:#A89080;padding:20px;">Belum ada data menu dessert.</td></tr>
        @endforelse
    </tbody>
</table>


</body>
</html>