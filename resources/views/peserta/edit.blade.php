<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="pb-2 mb-6 text-lg font-medium text-gray-900 border-b">Edit: {{ $peserta->nama_lengkap }}</h3>

                    <form method="POST" action="{{ route('peserta.update', $peserta->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Nama Lengkap --}}
                        <div class="mb-4">
                            <x-input-label for="nama_lengkap" :value="__('Nama Lengkap')" />
                            <x-text-input id="nama_lengkap" class="block w-full mt-1" type="text" name="nama_lengkap" :value="old('nama_lengkap', $peserta->nama_lengkap)" required autofocus />
                            <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
                        </div>

                        {{-- MAC Address Perangkat --}}
                        <div class="mb-4">
                            <x-input-label for="mac_address_perangkat" :value="__('MAC Address Perangkat')" />
                            {{-- Catatan: MAC Address tidak perlu diubah, tapi diizinkan jika terjadi kesalahan ketik --}}
                            <x-text-input id="mac_address_perangkat" class="block w-full mt-1" type="text" name="mac_address_perangkat" :value="old('mac_address_perangkat', $peserta->mac_address_perangkat)" required placeholder="Contoh: AA:BB:CC:DD:EE:FF" />
                            <small class="text-gray-500">MAC Address harus unik dan tidak boleh sama dengan peserta lain.</small>
                            <x-input-error :messages="$errors->get('mac_address_perangkat')" class="mt-2" />
                        </div>

                        {{-- Tanggal Mulai Magang --}}
                        <div class="mb-4">
                            <x-input-label for="tanggal_mulai_magang" :value="__('Tanggal Mulai Magang')" />
                            <x-text-input id="tanggal_mulai_magang" class="block w-full mt-1" type="date" name="tanggal_mulai_magang" :value="old('tanggal_mulai_magang', $peserta->tanggal_mulai_magang)" required />
                            <x-input-error :messages="$errors->get('tanggal_mulai_magang')" class="mt-2" />
                        </div>

                        {{-- Tanggal Selesai Magang --}}
                        <div class="mb-6">
                            <x-input-label for="tanggal_selesai_magang" :value="__('Tanggal Selesai Magang')" />
                            <x-text-input id="tanggal_selesai_magang" class="block w-full mt-1" type="date" name="tanggal_selesai_magang" :value="old('tanggal_selesai_magang', $peserta->tanggal_selesai_magang)" required />
                            <x-input-error :messages="$errors->get('tanggal_selesai_magang')" class="mt-2" />
                        </div>
                        
                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 text-xs font-medium tracking-widest text-white uppercase transition duration-150 ease-in-out bg-gray-500 border border-transparent rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 me-4">Batal</a>

                            <x-primary-button>
                                {{ __('Perbarui Data') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>