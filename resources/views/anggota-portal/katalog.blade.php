
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0] py-8">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-2xl font-bold text-[#513D32]">Katalog Buku</h1>
            <p class="text-[#806B5D] mt-1">Temukan buku yang ingin kamu baca.</p>

            <form method="GET" action="{{ route('anggota.portal.katalog') }}" class="my-6 flex gap-2">
                <input type="text" name="cari" value="{{ $cari }}"
                    placeholder="Cari judul, penulis, atau kategori..."
                    class="w-full rounded-lg border-[#D8C8B8]">
                <button class="bg-[#6F4937] text-white px-5 rounded-lg">Cari</button>
            </form>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @forelse($bukus as $buku)
                    <div class="bg-white rounded-xl shadow-sm border border-[#EDE2D5] p-5">
                        <p class="text-sm text-[#A7836B]">{{ $buku->kategori }}</p>
                        <h2 class="font-bold text-lg text-[#513D32] mt-2">{{ $buku->judul }}</h2>
                        <p class="text-sm text-gray-600 mt-1">Penulis: {{ $buku->penulis }}</p>
                        <p class="text-sm text-gray-600">Penerbit: {{ $buku->penerbit ?? '-' }}</p>
                        <p class="mt-4 font-semibold {{ $buku->stok > 0 ? 'text-green-700' : 'text-red-600' }}">
                            Stok tersedia: {{ $buku->stok }}
                        </p>

                        @if($buku->stok > 0)
                            <a href="{{ route('anggota.portal.ajukan.form', $buku->id) }}"
                                class="block text-center mt-4 bg-[#6F4937] text-white py-2 rounded-lg">
                                Ajukan Peminjaman
                            </a>
                        @else
                            <button disabled class="w-full mt-4 bg-gray-300 text-gray-600 py-2 rounded-lg">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-600">Buku tidak ditemukan.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $bukus->links() }}</div>
        </div>
    </div>
</x-app-layout>
