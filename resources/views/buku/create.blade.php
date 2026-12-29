
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-4xl px-6 py-10 lg:px-10">

            <div class="mb-8">
                <a href="{{ route('buku.index') }}"
                   class="text-sm font-medium text-[#A7836B] hover:underline">
                    ← Kembali ke Koleksi Buku
                </a>

                <p class="mt-6 text-sm font-semibold tracking-widest text-[#A7836B]">
                    LIBRARY COLLECTION
                </p>

                <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">
                    Tambah Buku Baru
                </h1>

                <p class="mt-2 text-[#927E70]">
                    Lengkapi informasi buku yang ingin ditambahkan.
                </p>
            </div>

            <form action="{{ route('buku.store') }}" method="POST"
                  class="rounded-2xl bg-white p-6 shadow-sm md:p-9">
                @csrf

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    @foreach ([
                        ['kode_buku', 'Kode Buku', 'Contoh: BK001'],
                        ['judul', 'Judul Buku', 'Masukkan judul buku'],
                        ['penulis', 'Penulis', 'Nama penulis'],
                        ['penerbit', 'Penerbit', 'Nama penerbit'],
                        ['tahun_terbit', 'Tahun Terbit', 'Contoh: 2024'],
                        ['kategori', 'Kategori', 'Contoh: Novel'],
                        ['stok', 'Jumlah Stok', 'Masukkan jumlah buku'],
                        ['lokasi_rak', 'Lokasi Rak', 'Contoh: Rak A1'],
                    ] as [$field, $label, $placeholder])

                        <div>
                            <label for="{{ $field }}"
                                   class="mb-2 block text-sm font-semibold text-[#654B3C]">
                                {{ $label }}
                                @if(in_array($field, ['kode_buku', 'judul', 'penulis', 'stok']))
                                    <span class="text-red-500">*</span>
                                @endif
                            </label>

                            <input
                                type="{{ in_array($field, ['tahun_terbit', 'stok']) ? 'number' : 'text' }}"
                                id="{{ $field }}"
                                name="{{ $field }}"
                                value="{{ old($field) }}"
                                placeholder="{{ $placeholder }}"
                                @if(in_array($field, ['kode_buku', 'judul', 'penulis', 'stok'])) required @endif
                                @if($field === 'stok') min="0" @endif
                                class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm text-[#513D32] outline-none transition focus:border-[#A7836B] focus:ring-2 focus:ring-[#EDE2D5]"
                            >

                            @error($field)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    @endforeach

                </div>

                <div class="mt-9 flex flex-wrap justify-end gap-3 border-t border-[#F0E8DF] pt-6">
                    <a href="{{ route('buku.index') }}"
                       class="rounded-xl border border-[#E8DDD1] px-6 py-3 text-sm font-semibold text-[#765747] hover:bg-[#FCFAF7]">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-[#765747] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#513D32]">
                        Simpan Buku
                    </button>
                </div>
            </form>

        </main>
    </div>
</x-app-layout>
