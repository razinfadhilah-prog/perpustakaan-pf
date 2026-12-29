
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0] py-8">
        <div class="max-w-2xl mx-auto px-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h1 class="text-2xl font-bold text-[#513D32]">Form Pengajuan Peminjaman</h1>

                <div class="mt-5 bg-[#F9F6F0] p-4 rounded-lg">
                    <p><b>Nama:</b> {{ $anggota->nama }}</p>
                    <p><b>Kode Anggota:</b> {{ $anggota->kode_anggota }}</p>
                    <p><b>Buku:</b> {{ $buku->judul }}</p>
                    <p><b>Stok tersedia:</b> {{ $buku->stok }}</p>
                </div>

                <form method="POST" action="{{ route('anggota.portal.ajukan', $buku->id) }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1">Jumlah buku</label>
                        <input type="number" name="jumlah" min="1" max="{{ $buku->stok }}"
                            value="{{ old('jumlah', 1) }}" required
                            class="w-full rounded-lg border-gray-300">
                        @error('jumlah')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1">Tanggal jatuh tempo</label>
                        <input type="date" name="tanggal_jatuh_tempo"
                            min="{{ now()->addDay()->toDateString() }}"
                            value="{{ old('tanggal_jatuh_tempo') }}" required
                            class="w-full rounded-lg border-gray-300">
                        @error('tanggal_jatuh_tempo')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1">Keterangan (opsional)</label>
                        <textarea name="keterangan" class="w-full rounded-lg border-gray-300">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button class="bg-[#6F4937] text-white px-5 py-2 rounded-lg">
                            Kirim Pengajuan
                        </button>
                        <a href="{{ route('anggota.portal.katalog') }}"
                            class="border px-5 py-2 rounded-lg">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
