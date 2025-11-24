<?php

namespace App\Http\Controllers;

use App\Models\CatatanPresensi;
use App\Models\PesertaMagang;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse; // Digunakan untuk tipe pengembalian API
use Illuminate\Http\RedirectResponse; // Digunakan untuk tipe pengembalian Admin
use Illuminate\View\View;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class CatatanPresensiController extends Controller
{
    /**
     * Menampilkan dashboard utama (Tabel Presensi) untuk Admin.
     * Mengambil data berdasarkan bulan filter.
     */
    public function index(Request $request): View
    {
        // 1. Ambil semua peserta
        $peserta = PesertaMagang::orderBy('nama_lengkap')->get();

        // 2. Tentukan rentang tanggal
        $filterBulan = $request->get('bulan', now()->format('Y-m'));
        
        try {
            $tanggalMulai = Carbon::parse($filterBulan)->startOfMonth();
            $tanggalSelesai = Carbon::parse($filterBulan)->endOfMonth();
        } catch (\Exception $e) {
            // Fallback jika input bulan tidak valid
            $tanggalMulai = now()->startOfMonth();
            $tanggalSelesai = now()->endOfMonth();
            $filterBulan = now()->format('Y-m');
        }

        // Buat periode tanggal untuk header tabel
        $rentangTanggal = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);

        // 3. Ambil data presensi dalam rentang tanggal
        $catatan = CatatanPresensi::with('peserta')
            ->whereBetween('tanggal_presensi', [$tanggalMulai, $tanggalSelesai])
            ->get()
            // Kelompokkan data berdasarkan ID peserta, lalu tanggal
            ->groupBy('peserta_magang_id')
            ->map(function ($items) {
                return $items->keyBy('tanggal_presensi');
            });

        return view('dashboard', [
            'dataPeserta' => $peserta,
            'rentangTanggal' => $rentangTanggal,
            'catatanPresensi' => $catatan,
            'filterBulan' => $filterBulan,
        ]);
    }

    /**
     * Mengubah status presensi (Alpha, Masuk, Izin, Sakit) oleh Admin.
     */
    public function updateStatus(Request $request): RedirectResponse
    {
        // 1. VALIDASI
        $validated = $request->validate([
            'peserta_id' => 'required|integer|exists:peserta_magang,id',
            'tanggal' => 'required|date',
            'status' => 'required|string|in:Masuk,Alpha,Izin,Sakit',
        ]);
        
        $peserta_id = $validated['peserta_id'];
        $tanggal = $validated['tanggal'];
        $newStatus = $validated['status'];

        $catatan = CatatanPresensi::where('peserta_magang_id', $peserta_id)
                                    ->where('tanggal_presensi', $tanggal)
                                    ->first();

        // 2. LOGIKA ALPHA (Hapus Catatan)
        if ($newStatus == 'Alpha') {
            if ($catatan) {
                $catatan->delete();
                return back()->with('status', 'Status diubah menjadi Alpha dan catatan dihapus.');
            }
            return back()->with('status', 'Status sudah Alpha.');
        }

        // 3. LOGIKA MASUK/IZIN/SAKIT (Buat/Update Catatan)
        
        // Tentukan waktu default untuk 'Masuk' (jika belum ada)
        $isNewMasuk = $newStatus === 'Masuk' && (!$catatan || $catatan->waktu_presensi_masuk === null);
        
        $dataToUpdate = [
            'status' => $newStatus,
            
            // Set waktu jika Masuk dan belum ada
            'waktu_presensi_masuk' => $isNewMasuk ? Carbon::parse($tanggal . ' 07:30:00') : ($catatan->waktu_presensi_masuk ?? null),
            'waktu_presensi_pulang' => $isNewMasuk ? Carbon::parse($tanggal . ' 16:00:00') : ($catatan->waktu_presensi_pulang ?? null),
        ];

        // Khusus Izin/Sakit, set waktu masuk/pulang menjadi NULL
        if ($newStatus !== 'Masuk') {
            $dataToUpdate['waktu_presensi_masuk'] = null;
            $dataToUpdate['waktu_presensi_pulang'] = null;
        }

        // Update atau Buat catatan
        CatatanPresensi::updateOrCreate(
            [
                'peserta_magang_id' => $peserta_id,
                'tanggal_presensi' => $tanggal,
            ],
            $dataToUpdate,
        );

        return back()->with('status', "Status presensi berhasil diperbarui menjadi {$newStatus}.");
    }

    // ===================================================================
    // FUNGSIONALITAS API UNTUK KLIEN PYTHON
    // ===================================================================

    /**
     * API: Menerima data presensi (Masuk/Pulang) dari Python.
     */
    public function store(Request $request): JsonResponse
    {
        // 1. VALIDASI
        $validated = $request->validate([
            'mac_address_perangkat' => 'required|string|mac_address',
            'tipe_presensi' => 'required|string|in:Masuk,Pulang',
        ]);

        $hariIni = now();
        $tanggalHariIni = $hariIni->format('Y-m-d');
        $waktuHariIni = $hariIni->format('Y-m-d H:i:s');

        // 2. Cari peserta berdasarkan MAC Address
        $peserta = PesertaMagang::where('mac_address_perangkat', $validated['mac_address_perangkat'])->first();

        if (!$peserta) {
            return response()->json(['message' => 'MAC Address tidak terdaftar.'], 404);
        }

        // 3. LOGIKA PRESENSI MASUK
        if ($validated['tipe_presensi'] == 'Masuk') {
            $catatan = CatatanPresensi::where('peserta_magang_id', $peserta->id)
                                    ->where('tanggal_presensi', $tanggalHariIni)
                                    ->first();

            if ($catatan) {
                return response()->json(['message' => 'Anda sudah melakukan presensi Masuk hari ini.'], 409);
            }

            // Buat catatan presensi baru
            CatatanPresensi::create([
                'peserta_magang_id' => $peserta->id,
                'tanggal_presensi' => $tanggalHariIni,
                'waktu_presensi_masuk' => $waktuHariIni,
                'status' => 'Masuk',
            ]);

            return response()->json(['message' => 'Presensi Masuk berhasil dicatat.'], 201);
        }

        // 4. LOGIKA PRESENSI PULANG
        if ($validated['tipe_presensi'] == 'Pulang') {
            $catatan = CatatanPresensi::where('peserta_magang_id', $peserta->id)
                                    ->where('tanggal_presensi', $tanggalHariIni)
                                    ->first();

            if (!$catatan || $catatan->status !== 'Masuk') {
                return response()->json(['message' => 'Anda belum presensi Masuk hari ini, atau status Anda adalah Izin/Sakit.'], 412);
            }

            if ($catatan->waktu_presensi_pulang != null) {
                return response()->json(['message' => 'Anda sudah melakukan presensi Pulang hari ini.'], 409);
            }

            // Update catatan presensi
            $catatan->update([
                'waktu_presensi_pulang' => $waktuHariIni,
            ]);

            return response()->json(['message' => 'Presensi Pulang berhasil dicatat.'], 200);
        }
        
        // Fallback eksplisit (untuk LSP/Intelephense)
        return response()->json(['message' => 'Tipe presensi tidak dikenali.'], 400); 
    }

    /**
     * API: Mengirim riwayat presensi ke klien Python.
     */
    public function getRiwayat(Request $request): JsonResponse
    {
        $macAddress = $request->query('mac');
        if (!$macAddress) {
            return response()->json(['message' => 'MAC Address diperlukan.'], 400);
        }

        // 1. Cari peserta
        $peserta = PesertaMagang::where('mac_address_perangkat', $macAddress)->first();
        if (!$peserta) {
            return response()->json(['message' => 'Peserta tidak ditemukan.'], 404);
        }

        // 2. Ambil riwayat presensi
        $riwayat = CatatanPresensi::where('peserta_magang_id', $peserta->id)
            ->orderBy('tanggal_presensi', 'desc')
            ->select('tanggal_presensi', 'waktu_presensi_masuk', 'waktu_presensi_pulang', 'status')
            ->get();

        return response()->json($riwayat, 200);
    }
}