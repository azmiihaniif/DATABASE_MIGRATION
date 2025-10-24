@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <style>
        .card-mk {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            border-top: 6px solid #c084fc;
        }

        h1 {
            color: #7e22ce;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .btn-tambah {
            display: inline-block;
            background-color: #c084fc;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
            font-weight: 600;
        }

        .btn-tambah:hover {
            background-color: #e879f9;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 16px;
        }

        th {
            background-color: #c084fc;
            color: white;
            padding: 12px;
            text-transform: uppercase;
            border: none;
        }

        td {
            background-color: #f9f5ff;
            padding: 10px;
            border-bottom: 2px solid #f0abfc;
        }

        tr:hover td {
            background-color: #fdf2f8;
        }

        .btn-edit, .btn-hapus {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin: 2px;
        }

        .btn-edit {
            background-color: #a855f7;
            color: white;
        }

        .btn-edit:hover {
            background-color: #c084fc;
        }

        .btn-hapus {
            background-color: #4463efff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-hapus:hover {
            background-color: #5686daff;
        }

        /* 🌸 Toast Notification Container */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* 🌸 Toast Notification Box */
        .toast {
            background-color: #fbcfe8; /* pink pastel */
            color: #6c3148ff;
            padding: 14px 24px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            font-weight: 600;
            font-size: 15px;
            opacity: 1;
            transition: opacity 0.6s ease, transform 0.4s ease;
            animation: slideIn 0.4s ease;
        }

        .toast.error {
            background-color: #fda4af;
            color: #ae7575ff;
        }

        .toast.fade-out {
            opacity: 0;
            transform: translateY(-10px);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>

    {{-- 🌸 Toast Notification --}}
    <div class="toast-container">
        @if (session('success'))
            <div class="toast" id="toast-msg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="toast error" id="toast-msg">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <div class="card-mk">
        <h1>📚 Daftar Mata Kuliah</h1>
        <a href="{{ route('matakuliah.create') }}" class="btn-tambah">➕ Tambah Mata Kuliah Baru</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mks as $mk)
                <tr>
                    <td>{{ $mk->id }}</td>
                    <td>{{ $mk->nama_mk }}</td>
                    <td>{{ $mk->sks }}</td>
                    <td>
                        <a href="{{ route('matakuliah.edit', $mk->id) }}" class="btn-edit">Edit</a>
                        <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ✨ Script untuk hilangkan toast otomatis --}}
<script>
    setTimeout(() => {
        const toast = document.getElementById('toast-msg');
        if (toast) {
            toast.classList.add('fade-out');
            setTimeout(() => toast.remove(), 600);
        }
    }, 2000); // hilang setelah 2 detik
</script>
@endsection
