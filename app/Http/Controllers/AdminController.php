<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;
use App\Models\ProgresPerbaikan;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $totalAspirasi = Aspirasi::count();
        $aspirasiMenunggu = Aspirasi::where('status', 'Menunggu')->count();
        $aspirasiProses = Aspirasi::where('status', 'Proses')->count();
        $aspirasiSelesai = Aspirasi::where('status', 'Selesai')->count();

        return view('admin.dashboard', compact(
            'totalAspirasi',
            'aspirasiMenunggu',
            'aspirasiProses',
            'aspirasiSelesai'
        ));
    }

    public function listAspirasi(Request $request)
    {
        $query = Aspirasi::with(['user', 'kategori']);

        // Filter berdasarkan parameter
        if ($request->has('tanggal') && $request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->has('bulan') && $request->bulan) {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->has('siswa') && $request->siswa) {
            $query->where('user_id', $request->siswa);
        }

        if ($request->has('kategori') && $request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $aspirasi = $query->latest()->paginate(15);
        $kategoriList = Kategori::all();
        $siswaList = User::where('role', 'siswa')->get();

        return view('admin.list-aspirasi', compact('aspirasi', 'kategoriList', 'siswaList'));
    }

    public function detailAspirasi($id)
    {
        $aspirasi = Aspirasi::with(['user', 'kategori', 'progresPerbaikan'])->findOrFail($id);
        return view('admin.detail-aspirasi', compact('aspirasi'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->status = $request->status;
        $aspirasi->save();

        return redirect()->back()->with('success', 'Status aspirasi berhasil diupdate');
    }

    public function updateFeedback(Request $request, $id)
    {
        $request->validate([
            'feedback' => 'required|string',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->feedback = $request->feedback;
        $aspirasi->save();

        return redirect()->back()->with('success', 'Feedback berhasil ditambahkan');
    }

    public function addProgres(Request $request, $id)
    {
        $request->validate([
            'keterangan_progres' => 'required|string',
            'persentase' => 'required|integer|min:0|max:100',
        ]);

        ProgresPerbaikan::create([
            'id_aspirasi' => $id,
            'keterangan_progres' => $request->keterangan_progres,
            'persentase' => $request->persentase,
        ]);

        return redirect()->back()->with('success', 'Progres perbaikan berhasil ditambahkan');
    }

    public function histori()
    {
        $aspirasi = Aspirasi::with(['user', 'kategori'])
            ->latest()
            ->paginate(20);

        return view('admin.histori', compact('aspirasi'));
    }

    // Kategori Management
    public function kategoriIndex()
    {
        $kategori = Kategori::all();
        return view('admin.kategori.index', compact('kategori'));
    }

    public function kategoriStore(Request $request)
    {
        $request->validate([
            'ket_kategori' => 'required|string|max:30',
        ]);

        Kategori::create($request->all());
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $request->validate([
            'ket_kategori' => 'required|string|max:30',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->all());
        return redirect()->back()->with('success', 'Kategori berhasil diupdate');
    }

    public function kategoriDestroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus');
    }

    // ========================================
    // SISWA MANAGEMENT (CRUD)
    // ========================================

    /**
     * Tampilkan daftar semua siswa
     */
    public function siswaIndex(Request $request)
    {
        $query = User::where('role', 'siswa');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        $siswa = $query->latest()->paginate(10);
        $totalSiswa = User::where('role', 'siswa')->count();

        return view('admin.siswa.index', compact('siswa', 'totalSiswa'));
    }

    /**
     * Simpan siswa baru
     */
    public function siswaStore(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
            'nis' => 'required|string|max:10|unique:users,nis',
            'kelas' => 'required|string|max:10',
        ], [
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah terdaftar',
            'kelas.required' => 'Kelas harus diisi',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'nis' => $request->nis,
            'kelas' => $request->kelas,
        ]);

        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan');
    }

    /**
     * Update data siswa
     */
    public function siswaUpdate(Request $request, $id)
    {
        $siswa = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'nis' => 'required|string|max:10|unique:users,nis,' . $id,
            'kelas' => 'required|string|max:10',
        ], [
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan',
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah terdaftar',
            'kelas.required' => 'Kelas harus diisi',
        ]);

        $siswa->username = $request->username;
        $siswa->nis = $request->nis;
        $siswa->kelas = $request->kelas;

        // Update password jika diisi
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6',
            ], [
                'password.min' => 'Password minimal 6 karakter',
            ]);
            $siswa->password = Hash::make($request->password);
        }

        $siswa->save();

        return redirect()->back()->with('success', 'Data siswa berhasil diupdate');
    }

    /**
     * Reset password siswa
     */
    public function siswaResetPassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|string|min:6',
        ], [
            'new_password.required' => 'Password baru harus diisi',
            'new_password.min' => 'Password minimal 6 karakter',
        ]);

        $siswa = User::findOrFail($id);
        $siswa->password = Hash::make($request->new_password);
        $siswa->save();

        return redirect()->back()->with('success', 'Password siswa berhasil direset');
    }

    /**
     * Hapus siswa
     */
    public function siswaDestroy($id)
    {
        $siswa = User::findOrFail($id);

        // Cek apakah siswa punya aspirasi
        $aspirasiCount = $siswa->aspirasi()->count();

        if ($aspirasiCount > 0) {
            return redirect()->back()->with('error', "Tidak dapat menghapus siswa yang memiliki {$aspirasiCount} aspirasi. Hapus aspirasi terlebih dahulu.");
        }

        $siswa->delete();

        return redirect()->back()->with('success', 'Siswa berhasil dihapus');
    }
}
