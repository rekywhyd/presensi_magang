<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Manajemen Data Master Peserta Magang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Pesan Status (Success/Error) --}}
                    @if (session('status'))
                        <div class="mb-4 text-sm font-medium text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <div class="flex items-center justify-between pb-4 mb-4 border-b">
                        <h3 class="text-lg font-semibold">Daftar Peserta Magang</h3>
                        {{-- Link ke Form Pendaftaran Baru --}}
                        <a href="{{ route('peserta.create') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out bg-indigo-500 border border-transparent rounded-md hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2">
                            + Tambah Peserta Baru
                        </a>
                    </div>
                    
                    <div class="relative overflow-x-auto border border-gray-200 rounded-lg shadow-md">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase border-b border-gray-200 bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">ID</th>
                                    <th scope="col" class="px-6 py-3">Nama Lengkap</th>
                                    <th scope="col" class="px-6 py-3">MAC Address</th>
                                    <th scope="col" class="px-6 py-3">Periode Magang</th>
                                    <th scope="col" class="px-6 py-3" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($peserta as $pesertum)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $pesertum->id }}</td>
                                        <td class="px-6 py-4">{{ $pesertum->nama_lengkap }}</td>
                                        <td class="px-6 py-4 font-mono text-xs">{{ $pesertum->mac_address_perangkat }}</td>
                                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($pesertum->tanggal_mulai_magang)->format('d M y') }} - {{ \Carbon\Carbon::parse($pesertum->tanggal_selesai_magang)->format('d M y') }}</td>
                                        <td class="flex px-6 py-4 space-x-2">
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('peserta.edit', $pesertum->id) }}" class="inline-flex items-center px-4 py-2 text-xs font-medium tracking-widest text-white uppercase transition duration-150 ease-in-out bg-indigo-500 border border-transparent rounded-md hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2">Edit</a>
                                            
                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('peserta.destroy', $pesertum->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta ini? Semua catatan presensi juga akan terhapus.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-medium tracking-widest text-white uppercase transition duration-150 ease-in-out bg-red-500 border border-transparent rounded-md hover:bg-red-400 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white"><td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada peserta magang yang terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>