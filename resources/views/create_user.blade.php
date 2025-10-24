@extends('layouts.app')

@section('content')
<div class="row justify-content-center w-100">
    <div class="col-md-8">
        <div class="card-custom">
            <!-- Judul Form -->
            <h1 class="text-center mb-3 title-gradient">🚀 Form Pendaftaran Web Praktikum</h1>
            <p class="text-center mb-3 text-subtitle">Tambahkan data Mahasiswa ✨</p>

            <!-- Form -->
            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control rounded-pill text-dark" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label for="npm" class="form-label">NPM</label>
                    <input type="text" class="form-control rounded-pill text-dark" id="npm" name="npm" placeholder="Masukkan NPM" required>
                </div>

                <div class="mb-4">
                    <label for="kelas_id" class="form-label">Kelas</label>
                    <select id="kelas_id" name="kelas_id" class="form-select rounded-pill text-dark" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $kelasItem)
                            <option value="{{ $kelasItem->id }}">{{ $kelasItem->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol -->
                <button type="submit" class="btn btn-gradient w-100 py-2">🚀 Simpan Pengguna</button>
            </form>
        </div>
    </div>
</div>

<!-- CSS Khusus -->
<style>
/* Navbar brand (atas kiri) */
.navbar-brand,
.navbar-brand span,
.navbar-brand strong {
    color: white !important;
}

/* Judul utama */
.title-gradient {
    color: black !important;
    font-weight: bold;
    text-shadow: 1px 1px 3px rgba(31, 135, 205, 0.3);
}

/* Subjudul */
.text-subtitle {
    color: #000000ff !important;
}

/* Tombol gradient */
.btn-gradient {
    background: #5bc0de;
    border: none;
    color: white;
    font-weight: 500;
    transition: 0.3s;
    border-radius: 50px;
}

.btn-gradient:hover {
    background: #31b0d5;
}

/* Warna tulisan form menjadi hitam */
.form-label,
.form-control,
.form-select {
    color: black !important;
}
</style>
@endsection
