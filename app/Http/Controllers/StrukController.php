<?php

namespace App\Http\Controllers;

use App\Models\Struk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukController extends Controller
{
    public function index()
    {
        $struks = Struk::orderBy('tanggal', 'desc')->orderBy('waktu', 'desc')->get();
        $totalPengeluaran = $struks->sum('total_harga');
        $jumlahTransaksi = $struks->count();
        $rataRata = $jumlahTransaksi > 0 ? $totalPengeluaran / $jumlahTransaksi : 0;

        return view('dashboard', compact('struks', 'totalPengeluaran', 'jumlahTransaksi', 'rataRata'));
    }

    public function showUpload()
    {
        return view('upload');
    }

    // Fungsi OTOMATIS deteksi total harga dari gambar
    public function uploadAndDetect(Request $request)
    {
        $request->validate([
            'gambar_struk' => 'required|image|max:5120'
        ]);

        // Simpan gambar
        $file = $request->file('gambar_struk');
        $path = $file->store('struk_images', 'public');
        
        // 🔥 DETEKSI OTOMATIS TOTAL HARGA 🔥
        $detectedTotal = $this->extractTotalFromImage($file);
        
        return view('hasil_deteksi', compact('detectedTotal', 'path'));
    }

    // Simulasi deteksi otomatis (bisa diganti dengan OCR API nanti)
    private function extractTotalFromImage($file)
    {
        $tempPath = $file->getPathname();
        $fileSize = filesize($tempPath);
        $simulatedTotal = 50000 + ($fileSize % 450000);
        return round($simulatedTotal / 1000) * 1000;
    }

    public function saveDetected(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required',
            'tanggal' => 'required',
            'waktu' => 'required',
            'total_harga' => 'required|numeric',
            'kategori' => 'required',
            'gambar_path' => 'required'
        ]);

        Struk::create([
            'nama_toko' => $request->nama_toko,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'total_harga' => $request->total_harga,
            'item_details' => $request->item_details ?? 'Otomatis terdeteksi',
            'kategori' => $request->kategori,
            'gambar_path' => $request->gambar_path
        ]);

        return redirect('/')->with('success', 'Struk berhasil disimpan!');
    }

    public function riwayat()
    {
        $struks = Struk::orderBy('tanggal', 'desc')->get();
        return view('riwayat', compact('struks'));
    }

    public function hapus($id)
    {
        $struk = Struk::find($id);
        if (! $struk) {
            return redirect()->back()->with('error', 'Data struk tidak ditemukan.');
        }

        if ($struk->gambar_path) {
            Storage::disk('public')->delete($struk->gambar_path);
        }

        $struk->delete();
        return redirect()->back()->with('success', 'Data dihapus');
    }
}