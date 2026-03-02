<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $userId = Auth::id();
        $totalAspirasi = Aspirasi::where('user_id', $userId)->count();
        $aspirasiMenunggu = Aspirasi::where('user_id', $userId)->where('status', 'Menunggu')->count();
        $aspirasiProses = Aspirasi::where('user_id', $userId)->where('status', 'Proses')->count();
        $aspirasiSelesai = Aspirasi::where('user_id', $userId)->where('status', 'Selesai')->count();

        $recentAspirasi = Aspirasi::with('kategori')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'totalAspirasi',
            'aspirasiMenunggu',
            'aspirasiProses',
            'aspirasiSelesai',
            'recentAspirasi'
        ));
    }

    public function createAspirasi()
    {
        $kategori = Kategori::all();
        return view('siswa.create-aspirasi', compact('kategori'));
    }

    public function storeAspirasi(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'lokasi' => 'required|string|max:50',
            'keterangan' => 'required|string',
        ]);

        Aspirasi::create([
            'user_id' => Auth::id(),
            'id_kategori' => $request->id_kategori,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Aspirasi berhasil diajukan');
    }

    public function listAspirasi()
    {
        $aspirasi = Aspirasi::with('kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('siswa.list-aspirasi', compact('aspirasi'));
    }

    public function detailAspirasi($id)
    {
        $aspirasi = Aspirasi::with(['kategori', 'progresPerbaikan'])
            ->where('user_id', Auth::id())
            ->where('id_aspirasi', $id)
            ->firstOrFail();

        return view('siswa.detail-aspirasi', compact('aspirasi'));
    }

    public function histori()
    {
        $aspirasi = Aspirasi::with('kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('siswa.histori', compact('aspirasi'));
    }

    public function statusPenyelesaian()
    {
        $aspirasi = Aspirasi::with('kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('siswa.status-penyelesaian', compact('aspirasi'));
    }
}
