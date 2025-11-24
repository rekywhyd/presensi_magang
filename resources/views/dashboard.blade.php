<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                        
                    {{-- Pesan Status (Success/Error) --}}
                    {{-- (Anda bisa tambahkan pengecekan session('status') di sini) --}}

                    {{-- =============================================== --}}
                    {{-- DASHBOARD PRESENSI HARIAN --}}
                    {{-- =============================================== --}}
                    <h3 class="pb-4 mb-4 text-lg font-semibold border-b">Catatan Presensi Harian</h3>

                    {{-- Form Filter Bulan --}}
                    <form id="filterForm" method="GET" action="{{ route('dashboard') }}" class="flex items-center mb-6 space-x-4">
                        <label for="bulan" class="font-semibold">Pilih Bulan:</label>
                        <input type="month" id="bulan" name="bulan" 
                               value="{{ $filterBulan }}" 
                               onchange="document.getElementById('filterForm').submit();"
                               class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </form>
                    
                    {{-- Tabel Presensi --}}
                    <div class="overflow-hidden border border-gray-200 rounded-lg shadow-md">
                        <table class="w-full text-sm text-left text-gray-500">
                            {{-- HEADER TABEL HANYA SATU KALI --}}
                            <thead class="text-xs text-gray-700 uppercase border-b border-gray-200 bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Tanggal</th>
                                    <th scope="col" class="px-6 py-3">Nama Lengkap</th>
                                    <th scope="col" class="px-6 py-3">MAC Address Perangkat</th>
                                    <th scope="col" class="px-6 py-3">Waktu Presensi</th>
                                    <th scope="col" class="px-6 py-3" width="20%">Status (Ubah)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($rentangTanggal as $tanggal)
                                    @php
                                        // Variabel untuk melacak apakah ini adalah baris pertama dari tanggal baru
                                        $isFirstRowForDate = true;
                                        $tglStr = $tanggal->format('Y-m-d');
                                        
                                        // Lewati Sabtu/Minggu
                                        if ($tanggal->isSaturday() || $tanggal->isSunday()) continue;

                                        // Hitung jumlah peserta aktif untuk tanggal ini
                                        $activeParticipantsCount = $dataPeserta->filter(function ($p) use ($tglStr) {
                                            return !($tglStr < $p->tanggal_mulai_magang || $tglStr > $p->tanggal_selesai_magang);
                                        })->count();
                                    @endphp

                                    @forelse ($dataPeserta as $peserta)
                                        @php
                                            // Cek apakah peserta aktif di tanggal ini
                                            if ($tglStr < $peserta->tanggal_mulai_magang || $tglStr > $peserta->tanggal_selesai_magang) {
                                                continue; 
                                            }

                                            $catatan = $catatanPresensi[$peserta->id][$tglStr] ?? null;
                                            
                                            $status = $catatan?->status ?? 'Alpha';
                                            $waktuMasuk = $catatan?->waktu_presensi_masuk ? \Carbon\Carbon::parse($catatan->waktu_presensi_masuk)->format('H:i') : '--:--';
                                            $waktuPulang = $catatan?->waktu_presensi_pulang ? \Carbon\Carbon::parse($catatan->waktu_presensi_pulang)->format('H:i') : '--:--';
                                            
                                            // Styling latar belakang baris
                                            $bgColor = [
                                                'Masuk' => 'bg-green-50/70',
                                                'Izin' => 'bg-blue-50/70',
                                                'Sakit' => 'bg-yellow-50/70',
                                                'Alpha' => 'bg-red-50/70',
                                            ][$status] ?? 'bg-white';
                                        @endphp

                                        <tr class="{{ $bgColor }} @if(!$isFirstRowForDate) border-t-0 @endif">
                                            
                                            {{-- Kolom Tanggal (Hanya tampilkan pada baris pertama dan gunakan rowspan) --}}
                                            @if($isFirstRowForDate)
                                                <td class="px-6 py-4 font-medium text-gray-900 border-t border-gray-300 whitespace-nowrap" 
                                                    rowspan="{{ $activeParticipantsCount }}" 
                                                    style="border-right: 1px solid #e5e7eb;"
                                                >
                                                    {{ $tanggal->isoFormat('ddd, D MMM') }}
                                                </td>
                                            @endif
                                            
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $peserta->nama_lengkap }}</td>
                                            <td class="px-6 py-4 font-mono text-xs whitespace-nowrap">{{ $peserta->mac_address_perangkat }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $waktuMasuk }} - {{ $waktuPulang }}</td>
                                            
                                            {{-- Kolom Status (Dropdown dan Tombol Simpan) --}}
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <form action="{{ route('presensi.updateStatus') }}" method="POST" class="flex items-center">
                                                    @csrf
                                                    <input type="hidden" name="peserta_id" value="{{ $peserta->id }}">
                                                    <input type="hidden" name="tanggal" value="{{ $tglStr }}">
                                                    
                                                    <select name="status" class="py-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 me-2">
                                                        <option value="Alpha" @if($status == 'Alpha') selected @endif>Alpha</option>
                                                        <option value="Masuk" @if($status == 'Masuk') selected @endif>Masuk</option>
                                                        <option value="Izin" @if($status == 'Izin') selected @endif>Izin</option>
                                                        <option value="Sakit" @if($status == 'Sakit') selected @endif>Sakit</option>
                                                    </select>
                                                    <x-primary-button class="px-2 py-1 text-xs">Simpan</x-primary-button>
                                                </form>
                                            </td>
                                        </tr>
                                        @php $isFirstRowForDate = false; @endphp
                                    @empty
                                        @if($isFirstRowForDate)
                                            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500 border-t border-gray-300">Tidak ada peserta magang aktif.</td></tr>
                                        @endif
                                    @endforelse
                                @empty
                                    <tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada data presensi untuk bulan ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>