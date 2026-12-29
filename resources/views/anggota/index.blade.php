
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-7xl px-6 py-10 lg:px-10">

            <div class="mb-8">
                <p class="text-sm font-semibold tracking-widest text-[#A7836B]">
                    LIBRARY MEMBERSHIP
                </p>

                <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">
                    Data Anggota
                </h1>

                <p class="mt-2 text-[#927E70]">
                    Kelola informasi seluruh anggota perpustakaan.
                </p>
            </div>

            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-[#927E70]">Daftar anggota perpustakaan</p>
                    <p class="mt-1 text-xl font-semibold text-[#513D32]">
                        {{ $anggotas->total() }} Anggota Terdaftar
                    </p>
                </div>

                <a href="{{ route('anggota.create') }}"
                   class="rounded-xl bg-[#765747] px-6 py-3 text-sm font-semibold text-white hover:bg-[#513D32]">
                    + Tambah Anggota
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-xl bg-[#E8F0E5] p-4 text-sm text-[#496343]">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('anggota.index') }}" method="GET"
                  class="mb-6 flex flex-wrap gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, kode, atau email anggota..."
                    class="min-w-0 flex-1 rounded-xl border border-[#E8DDD1] bg-white px-4 py-3 text-sm text-[#513D32]"
                >

                <button type="submit"
                        class="rounded-xl bg-[#765747] px-6 py-3 text-sm font-semibold text-white hover:bg-[#513D32]">
                    Cari
                </button>

                <a href="{{ route('anggota.index') }}"
                   class="rounded-xl border border-[#E8DDD1] px-6 py-3 text-sm font-semibold text-[#765747] hover:bg-white">
                    Reset
                </a>
            </form>

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#EDE2D5] text-[#654B3C]">
                            <tr>
                                <th class="px-5 py-4">Kode</th>
                                <th class="px-5 py-4">Nama Anggota</th>
                                <th class="px-5 py-4">Email</th>
                                <th class="px-5 py-4">No. HP</th>
                                <th class="px-5 py-4">Tanggal Daftar</th>
                                <th class="px-5 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F0E8DF] text-[#654B3C]">

                            @forelse($anggotas as $anggota)
                                <tr class="hover:bg-[#FCFAF7]">

                                    <td class="px-5 py-4">
                                        {{ $anggota->kode_anggota }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold">
                                        {{ $anggota->nama }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $anggota->email ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $anggota->no_hp ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $anggota->tanggal_daftar ? \Carbon\Carbon::parse($anggota->tanggal_daftar)->format('d M Y') : '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <a href="{{ route('anggota.edit', $anggota) }}"
                                           class="font-semibold text-[#A7836B] hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('anggota.destroy', $anggota) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="ml-2 font-semibold text-red-700 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="px-5 py-12 text-center text-[#A7836B]">
                                        Belum ada anggota yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="p-5">
                    {{ $anggotas->links() }}
                </div>
            </div>

        </main>
    </div>
</x-app-layout>
