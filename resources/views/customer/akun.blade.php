@extends('v_layouts.app')

@section('judul', 'Akun Saya')

@section('content')
@php
$adaFoto = $user->foto && file_exists(public_path('storage/img-customer/' . $user->foto));
@endphp

<style>
.akun-wrapper {
    max-width: 1100px;
    margin: 0 auto;
}

.akun-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 6px 22px rgba(31, 45, 61, .08);
    padding: 28px;
    max-width: 720px;
    margin: 10px auto 30px;
    border: 1px solid #e8eaf0;
}

.akun-card h3 {
    font-weight: 700;
    margin: 0 0 22px;
    color: #1e2a3a;
}

.akun-foto {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto 16px;
}

.akun-foto-kosong {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: #1976d2;
    color: #fff;
    font-size: 44px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.akun-card label {
    font-weight: 600;
}

.akun-card .form-control {
    border-radius: 10px;
    height: 44px;
}

.akun-card textarea.form-control {
    height: auto;
}

.akun-card .btn-simpan {
    background: #1976d2;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 10px 28px;
    font-weight: 600;
}

.akun-card .btn-simpan:hover {
    background: #1565c0;
}

.akun-hapus-foto {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    margin-top: 8px;
}

.akun-hapus-foto input {
    margin: 0;
}

@media (max-width: 768px) {
    .akun-wrapper {
        padding: 0 12px;
        box-sizing: border-box;
    }

    .akun-card {
        padding: 20px;
    }
}
</style>

<div class="akun-wrapper">
    <div class="akun-card">
        <h3>Edit Akun</h3>

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('customer.akun.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <img id="akunFotoImg" class="akun-foto" alt="Foto"
                src="{{ $adaFoto ? asset('storage/img-customer/' . $user->foto) : '' }}"
                style="{{ $adaFoto ? '' : 'display:none;' }}">
            <div id="akunFotoKosong" class="akun-foto-kosong" style="{{ $adaFoto ? 'display:none;' : '' }}">
                {{ strtoupper(mb_substr($user->nama, 0, 1)) }}
            </div>

            <div class="form-group">
                <label>Foto</label>
                <input type="file" name="foto" id="akunFotoInput" class="form-control" accept="image/*"
                    style="height:auto;">
                <small class="text-muted">Maksimal 2 MB.</small>

                @if ($adaFoto)
                <label class="akun-hapus-foto">
                    <input type="checkbox" name="hapus_foto" value="1">
                    Hapus foto saat ini
                </label>
                @endif
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="hp" class="form-control" value="{{ old('hp', $user->hp) }}" maxlength="20">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $edit->alamat) }}</textarea>
            </div>

            <div class="form-group">
                <label>Kode Pos</label>
                <input type="text" name="pos" class="form-control" value="{{ old('pos', $edit->pos) }}" maxlength="10">
            </div>

            <button type="submit" class="btn-simpan">Simpan</button>
        </form>
    </div>
</div>

<script>
document.getElementById('akunFotoInput').addEventListener('change', function() {
    var f = this.files[0];
    if (!f) return;
    var img = document.getElementById('akunFotoImg');
    img.src = URL.createObjectURL(f);
    img.style.display = 'block';
    document.getElementById('akunFotoKosong').style.display = 'none';
});
</script>
@endsection