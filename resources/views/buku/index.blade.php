
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-7xl px-6 py-10 lg:px-10">

            <div class="mb-8">
                <p class="text-sm font-semibold tracking-widest text-[#A7836B]">
                    LIBRARY COLLECTION
                </p>
                <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">
                    Koleksi Buku
                </h1>
                <p class="mt-2 text-base text-[#927E70]">
                    Kelola dan pantau seluruh koleksi buku perpustakaan.
                </p>
            </div>

            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-[#927E70]">Daftar koleksi perpustakaan</p>
                    <p class="mt-1 text-xl font-semibold text-[#513D32]">
                        {{ $bukus->total() }} Buku Terdaftar
                    </p>
                </div>

                <a href="{{ route('buku.create') }}"
                   class="rounded-xl bg-[#765747] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#513D32]">
                    + Tambah Buku
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-xl bg-[#E8F0E5] p-4 text-sm text-[#496343]">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#EDE2D5] text-[#654B3C]">
                            <tr>
                                <th class="px-5 py-4">Kode</th>
                                <th class="px-5 py-4">Judul Buku</th>
                                <th class="px-5 py-4">Penulis</th>
                                <th class="px-5 py-4">Kategori</th>
                                <th class="px-5 py-4">Stok</th>
                                <th class="px-5 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F0E8DF] text-[#654B3C]">
                            @forelse($bukus as $buku)
                                <tr class="hover:bg-[#FCFAF7]">
                                    <td class="px-5 py-4">{{ $buku->kode_buku }}</td>
                                    <td class="px-5 py-4 font-semibold">{{ $buku->judul }}</td>
                                    <td class="px-5 py-4">{{ $buku->penulis }}</td>
                                    <td class="px-5 py-4">{{ $buku->kategori ?? '-' }}</td>
                                    <td class="px-5 py-4">{{ $buku->stok }}</td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('buku.edit', $buku) }}"
                                           class="font-semibold text-[#A7836B] hover:underline">
                                            Edit
                                        </a>
                                        <form action="{{ route('buku.destroy', $buku) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ml-2 font-semibold text-red-700 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center text-[#A7836B]">
                                        Belum ada koleksi buku. Yuk, tambahkan buku pertamamu!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5">
                    {{ $bukus->links() }}
                </div>
            </div>

        </main>
    </div>
</x-app-layout>
