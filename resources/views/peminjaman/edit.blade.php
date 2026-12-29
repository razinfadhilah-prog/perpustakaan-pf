
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-4xl px-6 py-10 lg:px-10">

            <a href="{{ route('peminjaman.index') }}"
               class="text-sm font-medium text-[#A7836B] hover:underline">
                ← Kembali ke Peminjaman
            </a>

            <div class="mb-8 mt-6">
                <p class="text-sm font-semibold tracking-widest text-[#A7836B]">
                    LIBRARY TRANSACTIONS
                </p>
                <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">
                    Edit Peminjaman
                </h1>
                <p class="mt-2 text-[#927E70]">
                    Perbarui informasi transaksi peminjaman.
                </p>
            </div>

            <form action="{{ route('peminjaman.update', $peminjaman->id) }}"
                  method="POST"
                  class="rounded-2xl bg-white p-6 shadow-sm md:p-9">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Anggota *
                        </label>
                        <select name="anggota_id" required
                                class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                            @foreach($anggotas as $anggota)
                                <option value="{{ $anggota->id }}"
                                    {{ old('anggota_id', $peminjaman->anggota_id) == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->kode_anggota }} - {{ $anggota->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Buku *
                        </label>
                        <select name="buku_id" required
                                class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                            @foreach($bukus as $buku)
                                <option value="{{ $buku->id }}"
                                    {{ old('buku_id', $peminjaman->buku_id) == $buku->id ? 'selected' : '' }}>
                                    {{ $buku->kode_buku }} - {{ $buku->judul }} (Stok: {{ $buku->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('buku_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Jumlah *
                        </label>
                        <input type="number" name="jumlah" min="1" required
                               value="{{ old('jumlah', $peminjaman->jumlah) }}"
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('jumlah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Tanggal Pinjam *
                        </label>
                        <input type="date" name="tanggal_pinjam" required
                               value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}"
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('tanggal_pinjam') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Jatuh Tempo *
                        </label>
                        <input type="date" name="tanggal_jatuh_tempo" required
                               value="{{ old('tanggal_jatuh_tempo', $peminjaman->tanggal_jatuh_tempo) }}"
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('tanggal_jatuh_tempo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Keterangan
                        </label>
                        <textarea name="keterangan" rows="3"
                                  class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">{{ old('keterangan', $peminjaman->keterangan) }}</textarea>
                        @error('keterangan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                </div>

                <div class="mt-9 flex justify-end gap-3 border-t border-[#F0E8DF] pt-6">
                    <a href="{{ route('peminjaman.index') }}"
                       class="rounded-xl border border-[#E8DDD1] px-6 py-3 text-sm font-semibold text-[#765747]">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-[#765747] px-6 py-3 text-sm font-semibold text-white hover:bg-[#513D32]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </main>
    </div>
</x-app-layout>
