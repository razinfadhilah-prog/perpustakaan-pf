<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0] px-6 py-10">
        <div class="mx-auto max-w-7xl">

            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-[#A7836B]">ADMINISTRATION</p>
                    <h1 class="mt-2 text-3xl font-semibold text-[#513D32]">Manajemen Pengguna</h1>
                    <p class="mt-2 text-sm text-[#927E70]">Kelola akun dan hak akses pengguna perpustakaan.</p>
                </div>

                <a href="{{ route('admin.users.create') }}"
                   class="rounded-xl bg-[#6F4937] px-5 py-3 text-sm font-semibold text-white hover:bg-[#513D32]">
                    + Tambah Pengguna
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-800">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-800">{{ session('error') }}</div>
            @endif

            <div class="overflow-x-auto rounded-2xl bg-white p-6 shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E8DDD1] text-[#927E70]">
                        <tr>
                            <th class="p-4">No.</th>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Role</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-[#513D32]">
                        @forelse($users as $user)
                            <tr class="border-b border-[#F0E9E1]">
                                <td class="p-4">{{ $users->firstItem() + $loop->index }}</td>
                                <td class="p-4 font-medium">{{ $user->name }}</td>
                                <td class="p-4">{{ $user->email }}</td>
                                <td class="p-4">
                                    <span class="rounded-full bg-[#F3EAE1] px-3 py-1 text-xs font-semibold">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-3">
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                           class="font-semibold text-[#A7836B] hover:underline">Edit</a>

                                        @if($user->id != auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6 text-center">Belum ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-6">{{ $users->links() }}</div>
            </div>

            <a href="{{ route('dashboard') }}" class="mt-6 inline-block text-sm text-[#A7836B] hover:underline">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>
</x-app-layout>
