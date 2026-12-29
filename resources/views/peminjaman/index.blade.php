
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-7xl px-6 py-10 lg:px-10">

            <div class="mb-8">
                <p class="text-sm font-semibold tracking-widest text-[#A7836B]">
                    LIBRARY TRANSACTIONS
                </p>
                <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">
                    Peminjaman Buku
                </h1>
                <p class="mt-2 text-[#927E70]">
                    Kelola transaksi peminjaman buku perpustakaan.
                </p>
            </div>

            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-[#927E70]">Total transaksi</p>
                    <p class="mt-1 text-xl font-semibold text-[#513D32]">
                        {{ $peminjamans->total() }} Transaksi
                    </p>
                </div>

                <a href="{{ route('peminjaman.create') }}"
                   class="rounded-xl bg-[#765747] px-6 py-3 text-sm font-semibold text-white hover:bg-[#513D32]">
                    + Tambah Peminjaman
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
                                <th class="px-5 py-4">ID</th>
                                <th class="px-5 py-4">Anggota</th>
                                <th class="px-5 py-4">Judul Buku</th>
                                <th class="px-5 py-4">Jumlah</th>
                                <th class="px-5 py-4">Tanggal Pinjam</th>
                                <th class="px-5 py-4">Jatuh Tempo</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F0E8DF] text-[#654B3C]">
                            @forelse($peminjamans as $peminjaman)
                                <tr class="hover:bg-[#FCFAF7]">
                                    <td class="px-5 py-4">#{{ $peminjaman->id }}</td>
                                    <td class="px-5 py-4 font-semibold">{{ $peminjaman->nama_anggota }}</td>
                                    <td class="px-5 py-4">{{ $peminjaman->judul_buku ?? '-' }}</td>
                                    <td class="px-5 py-4">{{ $peminjaman->jumlah ?? 0 }}</td>
                                    <td class="px-5 py-4">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</td>
                                    <td class="px-5 py-4">{{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        @if($peminjaman->status === 'dipinjam')
                                            <span class="rounded-full bg-[#F7EAD7] px-3 py-1 text-xs font-semibold text-[#936B3D]">
                                                Dipinjam
                                            </span>
                                        @else
                                            <span class="rounded-full bg-[#E8F0E5] px-3 py-1 text-xs font-semibold text-[#496343]">
                                                {{ ucfirst($peminjaman->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if($peminjaman->status === 'dipinjam')
                                            <a href="{{ route('peminjaman.edit', $peminjaman->id) }}"
                                               class="font-semibold text-[#A7836B] hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('peminjaman.destroy', $peminjaman->id) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('Hapus transaksi ini dan kembalikan stok buku?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="ml-2 font-semibold text-red-700 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[#A7836B]">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center text-[#A7836B]">
                                        Belum ada transaksi peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5">
                    {{ $peminjamans->links() }}
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
