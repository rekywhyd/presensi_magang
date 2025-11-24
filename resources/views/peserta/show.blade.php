<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="pb-2 mb-6 text-lg font-bold text-gray-900 border-b">{{ $peserta->nama_lengkap }}</h3>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2">
                            <span class="font-medium text-gray-700">Nama Lengkap:</span>
                            <span class="text-gray-900">{{ $peserta->nama_lengkap }}</span>
                        </div>
                        
                        <div class="grid grid-cols-2">
                            <span class="font-medium text-gray-700">MAC Address Perangkat:</span>
                            <span class="font-mono text-sm text-gray-900">{{ $peserta->mac_address_perangkat }}</span>
                        </div>

                        <div class="grid grid-cols-2">
                            <span class="font-medium text-gray-700">Periode Magang:</span>
                            <span class="text-gray-900">
                                {{ \Carbon\Carbon::parse($peserta->tanggal_mulai_magang)->isoFormat('D MMMM YYYY') }} 
                                s/d 
                                {{ \Carbon\Carbon::parse($peserta->tanggal_selesai_magang)->isoFormat('D MMMM YYYY') }}
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-2">
                            <span class="font-medium text-gray-700">Terdaftar Sejak:</span>
                            <span class="text-gray-900">{{ $peserta->created_at->isoFormat('D MMMM YYYY, HH:mm') }}</span>
                        </div>

                        <div class="grid grid-cols-2">
                            <span class="font-medium text-gray-700">Terakhir Diperbarui:</span>
                            <span class="text-gray-900">{{ $peserta->updated_at->isoFormat('D MMMM YYYY, HH:mm') }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end mt-8">
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 me-4">Kembali ke Dashboard</a>
                        
                        <a href="{{ route('peserta.edit', $peserta->id) }}">
                            <x-primary-button>
                                {{ __('Edit Peserta') }}
                            </x-primary-button>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>