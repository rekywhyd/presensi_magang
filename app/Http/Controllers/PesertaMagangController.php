<?php

namespace App\Http\Controllers;

use App\Models\PesertaMagang;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PesertaMagangController extends Controller
{
    /**
     * Menampilkan daftar semua Peserta Magang.
     * Menerapkan R dari CRUD (Read).
     */
    public function index(): View
    {
        $peserta = PesertaMagang::orderBy('nama_lengkap')->get();
        return view('peserta.index', compact('peserta'));
    }

    /**
     * Menampilkan form untuk membuat Peserta Magang baru.
     * Menerapkan C dari CRUD (Create) - View.
     */
    public function create(): View
    {
        return view('peserta.create');
    }

    /**
     * Menyimpan Peserta Magang baru ke database.
     * Menerapkan C dari CRUD (Create) - Store Logic.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            // MAC Address harus unik karena digunakan sebagai kunci identifikasi
            'mac_address_perangkat' => 'required|string|unique:peserta_magang,mac_address_perangkat|mac_address',
            'tanggal_mulai_magang' => 'required|date',
            'tanggal_selesai_magang' => 'required|date|after_or_equal:tanggal_mulai_magang',
        ]);

        PesertaMagang::create($validated);

        return redirect()->route('peserta.index')
                         ->with('success', 'Peserta Magang berhasil didaftarkan.');
    }

    /**
     * Menampilkan detail Peserta Magang.
     * Menerapkan R dari CRUD (Read) - Single Item.
     */
    public function edit(PesertaMagang $pesertum): View
{
    // Mengubah nama variabel dari $pesertum menjadi $peserta saat dikirim ke view
    $peserta = $pesertum;
    return view('peserta.edit', compact('peserta')); // <-- Sekarang mengirim $peserta
}

// Catatan: Anda juga harus melakukan hal yang sama untuk method show jika ingin menggunakannya:
public function show(PesertaMagang $pesertum): View
{
    $peserta = $pesertum;
    return view('peserta.show', compact('peserta')); // <-- Sekarang mengirim $peserta
}

    /**
     * Memperbarui data Peserta Magang di database.
     * Menerapkan U dari CRUD (Update) - Store Logic.
     */
    public function update(Request $request, PesertaMagang $pesertum): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            // Mac Address harus unik, kecuali untuk data peserta ini sendiri
            'mac_address_perangkat' => 'required|string|mac_address|unique:peserta_magang,mac_address_perangkat,' . $pesertum->id,
            'tanggal_mulai_magang' => 'required|date',
            'tanggal_selesai_magang' => 'required|date|after_or_equal:tanggal_mulai_magang',
        ]);

        $pesertum->update($validated);

        return redirect()->route('peserta.index')
                         ->with('success', 'Data Peserta Magang berhasil diperbarui.');
    }

    /**
     * Menghapus Peserta Magang dari database.
     * Menerapkan D dari CRUD (Delete).
     */
    public function destroy(PesertaMagang $pesertum): RedirectResponse
    {
        // Pastikan juga menghapus catatan presensi terkait untuk menghindari error foreign key
        $pesertum->catatanPresensi()->delete(); 
        $pesertum->delete();

        return redirect()->route('peserta.index')
                         ->with('success', 'Peserta Magang dan semua catatannya berhasil dihapus.');
    }
    
    // ===================================================================
    // FUNGSIONALITAS API TAMBAHAN (Jika diperlukan untuk validasi)
    // ===================================================================

    /**
     * API: Contoh fungsi validasi peserta untuk API (jika rute /api/validasi digunakan).
     */
    public function validasiPeserta(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'mac_address_perangkat' => 'required|string|mac_address',
        ]);
        
        $peserta = PesertaMagang::where('mac_address_perangkat', $validated['mac_address_perangkat'])->first();

        if (!$peserta) {
            return response()->json(['valid' => false, 'message' => 'MAC Address tidak terdaftar.'], 404);
        }
        
        return response()->json([
            'valid' => true, 
            'nama' => $peserta->nama_lengkap
        ], 200);
    }
}