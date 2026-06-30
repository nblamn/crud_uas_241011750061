@extends('layouts.app')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu Dessert')
@section('page-subtitle', 'Perbarui data menu dessert')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-head d-flex align-items-center gap-2">
                <a href="{{ route('desserts.index') }}" style="width:32px;height:32px;background:#fff;border:1px solid var(--border);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--rose-deep);text-decoration:none;"><i class="bi bi-arrow-left"></i></a>
                <h6>Form Edit Menu</h6>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong><i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali:</strong>
                        <ul class="mb-0 mt-2 ps-4">@foreach ($errors->all() as $e)<li style="font-size:13px;">{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('desserts.update', $dessert->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Dessert <span style="color:var(--rose-deep);">*</span></label>
                            <input type="text" name="nama_dessert" class="form-control @error('nama_dessert') is-invalid @enderror" value="{{ old('nama_dessert', $dessert->nama_dessert) }}">
                            @error('nama_dessert')<div class="invalid-feedback fw-bold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span style="color:var(--rose-deep);">*</span></label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                                <option value="">— Pilih Kategori —</option>
                                @foreach(['Cake','Ice Cream','Pudding','Pastry','Mousse','Crepe','Brownie','Lainnya'] as $k)
                                    <option value="{{ $k }}" {{ old('kategori', $dessert->kategori) == $k ? 'selected' : '' }}>{{ $k }}</option>
                                @endforeach
                            </select>
                            @error('kategori')<div class="invalid-feedback fw-bold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga <span style="color:var(--rose-deep);">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" min="0" step="500" value="{{ old('harga', $dessert->harga) }}">
                                @error('harga')<div class="invalid-feedback fw-bold">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Komposisi / Bahan <span style="color:var(--rose-deep);">*</span></label>
                            <textarea name="komposisi" rows="3" class="form-control @error('komposisi') is-invalid @enderror">{{ old('komposisi', $dessert->komposisi) }}</textarea>
                            @error('komposisi')<div class="invalid-feedback fw-bold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Gambar Menu</label>
                            @if($dessert->gambar)
                                <div class="mb-3 p-3 text-center" style="background:var(--vanilla);border:1px dashed var(--border);border-radius:16px;">
                                    <div style="font-size:12px;color:var(--taupe);font-weight:600;margin-bottom:8px;">Gambar saat ini</div>
                                    <img src="{{ asset('storage/' . $dessert->gambar) }}" alt="{{ $dessert->nama_dessert }}" style="max-height:160px;border-radius:13px;border:1px solid var(--border);">
                                </div>
                            @endif
                            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*" onchange="previewGambar(this)">
                            <div class="form-text" style="font-weight:600;color:var(--taupe);">Kosongkan jika tidak ingin mengganti gambar · Maks 2MB</div>
                            @error('gambar')<div class="invalid-feedback fw-bold">{{ $message }}</div>@enderror
                            <div id="previewWrap" class="mt-3" style="display:none;text-align:center;">
                                <div style="font-size:12px;color:var(--taupe);font-weight:600;margin-bottom:8px;">Preview gambar baru</div>
                                <img id="previewImg" src="" alt="Preview" style="max-height:180px;border-radius:13px;border:2px solid var(--border);">
                            </div>
                        </div>
                    </div>
                    <hr style="border-color:var(--border);margin:24px 0;">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn px-4 py-2" style="background:linear-gradient(135deg,#E3AF6E,#C68A53);color:#fff;border:none;border-radius:12px;font-weight:700;"><i class="bi bi-save me-2"></i>Update</button>
                        <a href="{{ route('desserts.index') }}" class="btn px-4 py-2" style="background:#F3ECE1;border-radius:12px;font-weight:700;color:var(--taupe);">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewGambar(input){if(input.files&&input.files[0]){const r=new FileReader();r.onload=e=>{document.getElementById('previewImg').src=e.target.result;document.getElementById('previewWrap').style.display='block';};r.readAsDataURL(input.files[0]);}}
</script>
@endpush