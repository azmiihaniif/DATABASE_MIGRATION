<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Encryption\DecryptException;

class UserController extends Controller
{
    protected $userModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $users = UserModel::with('kelas')->get();

        // Dekripsi nama kelas jika terenkripsi
        foreach ($users as $user) {
            if ($user->kelas && !empty($user->kelas->nama_kelas)) {
                try {
                    $user->kelas->nama_kelas = Crypt::decryptString($user->kelas->nama_kelas);
                } catch (DecryptException $e) {
                    Log::error('Gagal dekripsi nama_kelas (ID: '.$user->kelas->id.') untuk user: ' . $user->id, ['error' => $e->getMessage()]);
                    $user->kelas->nama_kelas = '[Data Kelas Rusak]';
                }
            }
        }

        $title = 'Daftar Pengguna';
        return view('list_user', compact('users', 'title'));
    }

    // Form tambah pengguna
    public function create()
    {
        $kelas = Kelas::all();

        // Dekripsi nama kelas
        foreach ($kelas as $kelasItem) {
            if (!empty($kelasItem->nama_kelas)) {
                try {
                    $kelasItem->nama_kelas = Crypt::decryptString($kelasItem->nama_kelas);
                } catch (DecryptException $e) {
                    Log::error('Gagal dekripsi nama_kelas (ID: '.$kelasItem->id.') saat memuat form create user', ['error' => $e->getMessage()]);
                    $kelasItem->nama_kelas = '[Data Kelas Rusak]';
                }
            }
        }

        return view('create_user', compact('kelas'));
    }

    // Simpan pengguna baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => 'required|string|max:50',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $this->userModel->create([
            'nama' => $request->input('nama'),
            'nim' => $request->input('npm'), // pastikan kolom database sesuai
            'kelas_id' => $request->input('kelas_id'),
        ]);

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }
}
