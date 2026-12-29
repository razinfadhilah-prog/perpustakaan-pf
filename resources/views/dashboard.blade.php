
<x-app-layout>
    @php
        $role = Auth::user()->role;

        $menus = [];

        if ($role === 'admin') {
            $menus = [
                ['01', 'Koleksi Buku', 'Atur seluruh koleksi buku.', 'buku.index'],
                ['02', 'Data Anggota', 'Kelola data anggota perpustakaan.', 'anggota.index'],
                ['03', 'Peminjaman', 'Kelola transaksi peminjaman.', 'peminjaman.index'],
                ['04', 'Pengembalian', 'Kelola pengembalian dan denda.', 'pengembalian.index'],
                ['05', 'Laporan', 'Lihat ringkasan aktivitas perpustakaan.', 'laporan.index'],
            ];
        } elseif ($role === 'pengelola') {
            $menus = [
                ['01', 'Koleksi Buku', 'Atur seluruh koleksi buku.', 'buku.index'],
                ['02', 'Data Anggota', 'Kelola data anggota perpustakaan.', 'anggota.index'],
                ['03', 'Peminjaman', 'Kelola transaksi peminjaman.', 'peminjaman.index'],
                ['04', 'Pengembalian', 'Kelola pengembalian dan denda.', 'pengembalian.index'],
                ['05', 'Laporan', 'Lihat ringkasan aktivitas perpustakaan.', 'laporan.index'],
            ];
        }
    @endphp

    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-7xl px-6 py-12 lg:px-10">

            {{-- Greeting --}}
            <div class="mb-12">
                <p class="text-sm font-semibold tracking-[0.2em] text-[#A7836B]">
                    WELCOME TO YOUR LIBRARY
                </p>

                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#513D32] md:text-4xl">
                    Hello, {{ Auth::user()->name }}!
                </h1>

                <p class="mt-3 text-base text-[#927E70]">
                    @if ($role === 'admin')
                        Selamat datang di halaman administrator perpustakaan.
                    @elseif ($role === 'pengelola')
                        Selamat datang. Mari kelola aktivitas perpustakaan hari ini.
                    @else
                        Selamat datang di Ruang Baca. Temukan pengalaman membaca yang menyenangkan.
                    @endif
                </p>
            </div>

            {{-- Banner --}}
            <section class="relative mb-12 overflow-hidden rounded-[2rem] bg-[#EDE2D5] px-8 py-10 md:px-12 md:py-14">
                <div class="relative z-10 max-w-xl">
                    <p class="text-xs font-semibold tracking-[0.25em] text-[#96745D]">
                        A LITTLE PLACE FOR BIG IDEAS
                    </p>

                    <h2 class="mt-5 text-3xl font-semibold leading-tight text-[#513D32] md:text-4xl">
                        Every book opens a new world.
                    </h2>

                    <p class="mt-4 text-base leading-7 text-[#806B5D]">
                        Temukan inspirasi, kelola koleksi, dan ciptakan pengalaman membaca yang menyenangkan.
                    </p>
                </div>

                <div class="pointer-events-none absolute -right-8 -top-12 h-64 w-64 rounded-full bg-[#D9C3AE] opacity-60"></div>
                <div class="pointer-events-none absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-[#C6AA91] opacity-40"></div>
            </section>

            {{-- Dashboard Admin dan Pengelola --}}
            @if (in_array($role, ['admin', 'pengelola']))

                <section class="mb-14">
                    <div class="mb-7">
                        <p class="text-xs font-semibold tracking-[0.2em] text-[#A7836B]">
                            YOUR OVERVIEW
                        </p>

                        <h3 class="mt-2 text-2xl font-semibold text-[#513D32]">
                            Ringkasan Perpustakaan
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            ['Total Koleksi Buku', $totalBuku, 'â™§'],
                            ['Total Anggota', $totalAnggota, 'â™¡'],
                            ['Peminjaman Aktif', $peminjamanAktif, 'âŒ'],
                            ['Pengembalian', $totalPengembalian, 'â†—'],
                        ] as $stat)
                            <div class="rounded-2xl bg-white/80 p-6 shadow-[0_4px_20px_rgba(90,65,45,0.04)]">
                                <p class="text-sm text-[#A7836B]">{{ $stat[0] }}</p>

                                <div class="mt-4 flex items-end justify-between">
                                    <h4 class="text-4xl font-semibold text-[#513D32]">
                                        {{ $stat[1] }}
                                    </h4>

                                    <span class="text-2xl text-[#B89578]">
                                        {{ $stat[2] }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Menu Admin dan Pengelola --}}
                <section class="mb-14">
                    <p class="text-xs font-semibold tracking-[0.2em] text-[#A7836B]">
                        EXPLORE
                    </p>

                    <h3 class="mt-2 text-2xl font-semibold text-[#513D32]">
                        {{ $role === 'admin' ? 'Administrasi Perpustakaan' : 'Kelola Perpustakaan' }}
                    </h3>

                    <div class="mt-6 divide-y divide-[#E8DDD1]">
                        @foreach ($menus as $menu)
                            <a href="{{ route($menu[3]) }}"
                               class="flex items-center gap-6 py-6 transition hover:pl-3">

                                <span class="text-sm font-medium text-[#B89578]">
                                    {{ $menu[0] }}
                                </span>

                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-[#513D32]">
                                        {{ $menu[1] }}
                                    </h4>

                                    <p class="mt-1 text-sm text-[#927E70]">
                                        {{ $menu[2] }}
                                    </p>
                                </div>

                                <span class="text-xl text-[#B89578]">â†—</span>
                            </a>
                        @endforeach
                    </div>

                    @if ($role === 'admin')
                        <div class="mt-6 rounded-2xl border border-[#E8DDD1] bg-white/60 p-5">
                            <h4 class="font-semibold text-[#513D32]">
                                Pengelolaan Akun Pengguna
                            </h4>

                            <p class="mt-1 text-sm text-[#927E70]">
                                Kelola akun, data pengguna, dan hak akses sistem. <a href="{{ route('admin.users.index') }}" class="mt-3 inline-block font-semibold text-[#A7836B] hover:underline">Buka Manajemen Pengguna →</a>
                            </p>
                        </div>
                    @endif
                </section>

            {{-- Dashboard Anggota --}}
            @elseif ($role === 'anggota')

                <section class="mb-14">
                    <p class="text-xs font-semibold tracking-[0.2em] text-[#A7836B]">
                        MEMBER AREA
                    </p>

                    <h3 class="mt-2 text-2xl font-semibold text-[#513D32]">
                        Ruang Membacamu
                    </h3>

                    <p class="mt-2 text-[#927E70]">
                        Temukan buku favoritmu dan pantau aktivitas peminjaman.
                    </p>

                    <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">

                        {{-- Katalog --}}
                        <a href="{{ route('anggota.portal.katalog') }}"
                           class="rounded-2xl bg-white p-7 shadow-[0_4px_20px_rgba(90,65,45,0.04)] transition hover:-translate-y-1 hover:shadow-md">

                            <span class="text-3xl text-[#A7836B]">â™§</span>

                            <h4 class="mt-5 text-xl font-semibold text-[#513D32]">
                                Katalog Buku
                            </h4>

                            <p class="mt-2 text-sm leading-6 text-[#927E70]">
                                Jelajahi koleksi buku dan periksa ketersediaan stok.
                            </p>

                            <p class="mt-5 text-sm font-semibold text-[#A7836B]">
                                Lihat Katalog â†—
                            </p>
                        </a>

                        {{-- Riwayat --}}
                        <a href="{{ route('anggota.portal.riwayat') }}"
                           class="rounded-2xl bg-white p-7 shadow-[0_4px_20px_rgba(90,65,45,0.04)] transition hover:-translate-y-1 hover:shadow-md">

                            <span class="text-3xl text-[#A7836B]">âŒ</span>

                            <h4 class="mt-5 text-xl font-semibold text-[#513D32]">
                                Riwayat Peminjaman
                            </h4>

                            <p class="mt-2 text-sm leading-6 text-[#927E70]">
                                Lihat daftar buku yang pernah dan sedang kamu pinjam.
                            </p>

                            <p class="mt-5 text-sm font-semibold text-[#A7836B]">
                                Lihat Riwayat â†—
                            </p>
                        </a>

                        {{-- Profil --}}
                        <a href="{{ route('profile.edit') }}"
                           class="rounded-2xl bg-white p-7 shadow-[0_4px_20px_rgba(90,65,45,0.04)] transition hover:-translate-y-1 hover:shadow-md">

                            <span class="text-3xl text-[#A7836B]">â™¡</span>

                            <h4 class="mt-5 text-xl font-semibold text-[#513D32]">
                                Kelola Profil
                            </h4>

                            <p class="mt-2 text-sm leading-6 text-[#927E70]">
                                Perbarui informasi dan pengaturan akun pribadi.
                            </p>

                            <p class="mt-5 text-sm font-semibold text-[#A7836B]">
                                Kelola Profil â†—
                            </p>
                        </a>

                    </div>
                </section>

            @endif

            {{-- Footer --}}
            <footer class="border-t border-[#E8DDD1] pt-7 text-center">
                <p class="text-sm text-[#927E70]">
                    RUANG BACA Â· A cozy place for every reader.
                </p>
            </footer>

        </main>
    </div>
</x-app-layout>

