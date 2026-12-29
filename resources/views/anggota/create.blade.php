
<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0]">
        <main class="mx-auto max-w-4xl px-6 py-10 lg:px-10">

            <a href="{{ route('anggota.index') }}"
               class="text-sm font-medium text-[#A7836B] hover:underline">
                ← Kembali ke Data Anggota
            </a>

            <div class="mb-8 mt-6">
                <p class="text-sm font-semibold tracking-widest text-[#A7836B]">
                    LIBRARY MEMBERSHIP
                </p>
                <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">
                    Tambah Anggota
                </h1>
                <p class="mt-2 text-[#927E70]">
                    Masukkan informasi anggota baru.
                </p>
            </div>

            <form action="{{ route('anggota.store') }}" method="POST"
                  class="rounded-2xl bg-white p-6 shadow-sm md:p-9">
                @csrf

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Kode Anggota *
                        </label>
                        <input type="text" name="kode_anggota"
                               value="{{ old('kode_anggota') }}"
                               placeholder="Contoh: AG001" required
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('kode_anggota') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Nama Lengkap *
                        </label>
                        <input type="text" name="nama"
                               value="{{ old('nama') }}"
                               placeholder="Nama anggota" required
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Email
                        </label>
                        <input type="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Nomor HP
                        </label>
                        <input type="text" name="no_hp"
                               value="{{ old('no_hp') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('no_hp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Tanggal Daftar
                        </label>
                        <input type="date" name="tanggal_daftar"
                               value="{{ old('tanggal_daftar', date('Y-m-d')) }}"
                               class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">
                        @error('tanggal_daftar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Alamat
                        </label>
                        <textarea name="alamat" rows="3"
                                  placeholder="Alamat lengkap anggota"
                                  class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">{{ old('alamat') }}</textarea>
                        @error('alamat') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                </div>

                <div class="mt-9 flex justify-end gap-3 border-t border-[#F0E8DF] pt-6">
                    <a href="{{ route('anggota.index') }}"
                       class="rounded-xl border border-[#E8DDD1] px-6 py-3 text-sm font-semibold text-[#765747]">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-[#765747] px-6 py-3 text-sm font-semibold text-white hover:bg-[#513D32]">
                        Simpan Anggota
                    </button>
                </div>
            </form>

        </main>
    </div>
</x-app-layout>
