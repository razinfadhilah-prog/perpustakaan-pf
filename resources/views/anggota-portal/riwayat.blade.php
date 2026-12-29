
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0] py-8">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-2xl font-bold text-[#513D32]">Riwayat Peminjaman</h1>
            <p class="text-[#806B5D] mt-1">Daftar transaksi peminjaman akun kamu.</p>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded-lg mt-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto mt-6">
                <table class="w-full text-left">
                    <thead class="bg-[#EDE2D5] text-[#513D32]">
                        <tr>
                            <th class="p-4">Buku</th>
                            <th class="p-4">Jumlah</th>
                            <th class="p-4">Tanggal Pinjam</th>
                            <th class="p-4">Jatuh Tempo</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $peminjaman)
                            <tr class="border-b">
                                <td class="p-4">{{ $peminjaman->judul ?? '-' }}</td>
                                <td class="p-4">{{ $peminjaman->jumlah ?? '-' }}</td>
                                <td class="p-4">{{ $peminjaman->tanggal_pinjam }}</td>
                                <td class="p-4">{{ $peminjaman->tanggal_jatuh_tempo }}</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-sm bg-[#EDE2D5] text-[#513D32]">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-5 text-center text-gray-500">
                                    Belum ada riwayat peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $peminjamans->links() }}</div>
        </div>
    </div>
</x-app-layout>
