 
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-7xl px-6 py-10 lg:px-10">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold tracking-widest text-[#A7836B]">
                        LIBRARY OVERVIEW
                    </p>

                    <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">
                        Laporan Perpustakaan
                    </h1>

                    <p class="mt-2 text-[#927E70]">
                        Ringkasan data koleksi dan aktivitas perpustakaan.
                    </p>
                </div>

                <a href="{{ route('laporan.pdf') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#6F4937] px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-[#513D32]">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/>
                    </svg>
                    Unduh Laporan PDF
                </a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    ['Total Buku', $totalBuku],
                    ['Total Anggota', $totalAnggota],
                    ['Total Peminjaman', $totalPeminjaman],
                    ['Total Pengembalian', $totalPengembalian],
                    ['Akumulasi Denda', 'Rp ' . number_format($totalDenda, 0, ',', '.')]
                ] as $card)

                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <p class="text-sm text-[#A7836B]">
                            {{ $card[0] }}
                        </p>

                        <p class="mt-3 text-3xl font-semibold text-[#513D32]">
                            {{ $card[1] }}
                        </p>
                    </div>

                @endforeach
            </div>

            <a href="{{ route('dashboard') }}"
               class="mt-8 inline-block font-semibold text-[#A7836B] hover:underline">
                ← Kembali ke Dashboard
            </a>

        </main>
    </div>
</x-app-layout>