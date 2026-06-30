@extends('layouts.app')

@section('title', 'Data Dessert')
@section('page-title', 'Data Menu Dessert')
@section('page-subtitle', 'Kelola semua menu dessert')

@section('content')
@php
    $total = $desserts->count();
    $jmlKat = $desserts->pluck('kategori')->unique()->count();
    $max = $desserts->max('harga');
    $min = $desserts->min('harga');
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card p-3 d-flex flex-row align-items-center gap-3"><div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(140deg,#FCEBCB,#F8D9C2);display:flex;align-items:center;justify-content:center;font-size:24px;">🍰</div><div><div style="font-family:'Fraunces';font-size:24px;font-weight:600;color:var(--rose-deep);line-height:1;">{{ $total }}</div><div style="font-size:12px;color:var(--taupe);font-weight:600;">Total Menu</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card p-3 d-flex flex-row align-items-center gap-3"><div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(140deg,#FCEBCB,#F8D9C2);display:flex;align-items:center;justify-content:center;font-size:24px;">🏷️</div><div><div style="font-family:'Fraunces';font-size:24px;font-weight:600;color:var(--rose-deep);line-height:1;">{{ $jmlKat }}</div><div style="font-size:12px;color:var(--taupe);font-weight:600;">Kategori</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card p-3 d-flex flex-row align-items-center gap-3"><div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(140deg,#FCEBCB,#F8D9C2);display:flex;align-items:center;justify-content:center;font-size:24px;">💰</div><div><div style="font-family:'Fraunces';font-size:16px;font-weight:600;color:var(--rose-deep);line-height:1.1;">Rp {{ $max ? number_format($max,0,',','.') : '0' }}</div><div style="font-size:12px;color:var(--taupe);font-weight:600;">Termahal</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card p-3 d-flex flex-row align-items-center gap-3"><div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(140deg,#FCEBCB,#F8D9C2);display:flex;align-items:center;justify-content:center;font-size:24px;">🪙</div><div><div style="font-family:'Fraunces';font-size:16px;font-weight:600;color:var(--rose-deep);line-height:1.1;">Rp {{ $min ? number_format($min,0,',','.') : '0' }}</div><div style="font-size:12px;color:var(--taupe);font-weight:600;">Termurah</div></div></div></div>
</div>

<div class="card">
    <div class="card-head d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h6><i class="bi bi-grid me-2" style="color:var(--rose-deep);"></i>Daftar Menu Dessert</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('desserts.pdf') }}" class="btn btn-sm btn-orose"><i class="bi bi-file-earmark-pdf me-1"></i>Export PDF</a>
            <a href="{{ route('desserts.create') }}" class="btn btn-sm btn-rose px-3"><i class="bi bi-plus-circle me-1"></i>Tambah Menu</a>
        </div>
    </div>
    <div class="card-body p-3">
        <div class="table-responsive">
            <table id="dessertTable" class="table" style="width:100%">
                <thead><tr><th>No</th><th>Gambar</th><th>Nama Dessert</th><th>Kategori</th><th>Harga</th><th>Komposisi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($desserts as $i => $d)
                        <tr>
                            <td style="color:var(--taupe);font-weight:700;font-size:13px;">{{ $i + 1 }}</td>
                            <td>
                                @if($d->gambar)
                                    <img src="{{ asset('storage/' . $d->gambar) }}" alt="{{ $d->nama_dessert }}" style="width:54px;height:54px;object-fit:cover;border-radius:13px;border:1px solid var(--border);">
                                @else
                                    <div style="width:54px;height:54px;background:linear-gradient(140deg,#FCEBCB,#F8D9C2);border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:24px;">🍰</div>
                                @endif
                            </td>
                            <td><span style="font-family:'Fraunces';font-weight:600;font-size:15px;color:var(--cocoa);">{{ $d->nama_dessert }}</span></td>
                            <td><span class="badge-kat">{{ $d->kategori }}</span></td>
                            <td><span style="font-family:'Fraunces';font-style:italic;font-weight:600;font-size:15px;color:var(--rose-deep);">Rp {{ number_format($d->harga, 0, ',', '.') }}</span></td>
                            <td><span style="font-size:12.5px;color:var(--taupe);font-weight:500;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;max-width:180px;">{{ $d->komposisi }}</span></td>
                            <td>
                                <a href="{{ route('desserts.edit', $d->id) }}" class="btn btn-sm me-1" style="background:#F5E3C8;color:var(--caramel);border-radius:10px;border:none;font-weight:700;" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('desserts.destroy', $d->id) }}" method="POST" class="d-inline" id="del-{{ $d->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm" style="background:#FAE0DC;color:var(--rose-deep);border-radius:10px;border:none;font-weight:700;" title="Hapus" onclick="confirmDelete({{ $d->id }}, '{{ addslashes($d->nama_dessert) }}')"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius:22px;overflow:hidden;">
            <div class="modal-body text-center p-5">
                <div style="font-size:54px;">🗑️</div>
                <h5 style="font-family:'Fraunces';font-weight:600;color:var(--cocoa);margin:14px 0 8px;">Hapus Menu Ini?</h5>
                <p style="color:var(--taupe);font-weight:500;" class="mb-4">Menu <strong id="namaHapus" style="color:var(--rose-deep);"></strong> akan dihapus permanen.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <button class="btn px-4 py-2" style="background:#F3ECE1;border-radius:12px;font-weight:700;color:var(--taupe);" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-rose px-4 py-2" id="btnKonfirmHapus" style="border-radius:12px;">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function(){
    $('#dessertTable').DataTable({language:{url:'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'},paging:false,info:false,columnDefs:[{orderable:false,targets:[1,6]}]});
});
let targetId=null;
function confirmDelete(id,name){targetId=id;document.getElementById('namaHapus').textContent=name;new bootstrap.Modal(document.getElementById('modalHapus')).show();}
document.getElementById('btnKonfirmHapus').addEventListener('click',function(){if(targetId)document.getElementById('del-'+targetId).submit();});
</script>
@endpush