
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
                    Edit Data Anggota
                </h1>
                <p class="mt-2 text-[#927E70]">
                    Perbarui informasi anggota perpustakaan.
                </p>
            </div>

            <form action="{{ route('anggota.update', $anggota) }}" method="POST"
                  class="rounded-2xl bg-white p-6 shadow-sm md:p-9">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    @foreach ([
                        ['kode_anggota', 'Kode Anggota'],
                        ['nama', 'Nama Lengkap'],
                        ['email', 'Email'],
                        ['no_hp', 'Nomor HP'],
                        ['tanggal_daftar', 'Tanggal Daftar'],
                    ] as [$field, $label])

                        <div>
                            <label for="{{ $field }}"
                                   class="mb-2 block text-sm font-semibold text-[#654B3C]">
                                {{ $label }}
                                @if(in_array($field, ['kode_anggota', 'nama']))
                                    <span class="text-red-500">*</span>
                                @endif
                            </label>

                            <input
                                type="{{ $field === 'tanggal_daftar' ? 'date' : ($field === 'email' ? 'email' : 'text') }}"
                                id="{{ $field }}"
                                name="{{ $field }}"
                                value="{{ old($field, $anggota->$field) }}"
                                @if(in_array($field, ['kode_anggota', 'nama'])) required @endif
                                class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm text-[#513D32]">
                            @error($field)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    @endforeach

                    <div class="md:col-span-2">
                        <label for="alamat"
                               class="mb-2 block text-sm font-semibold text-[#654B3C]">
                            Alamat
                        </label>
                        <textarea id="alamat" name="alamat" rows="3"
                                  class="w-full rounded-xl border border-[#E8DDD1] bg-[#FCFAF7] px-4 py-3 text-sm">{{ old('alamat', $anggota->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-9 flex justify-end gap-3 border-t border-[#F0E8DF] pt-6">
                    <a href="{{ route('anggota.index') }}"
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
