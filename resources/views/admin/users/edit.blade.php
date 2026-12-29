<x-app-layout>
    <div class="min-h-screen bg-[#F9F6F0] px-6 py-10">
        <div class="mx-auto max-w-2xl rounded-2xl bg-white p-8 shadow-sm">
            <h1 class="mb-2 text-2xl font-semibold text-[#513D32]">Edit Pengguna</h1>
            <p class="mb-7 text-sm text-[#927E70]">Perbarui informasi dan hak akses akun.</p>

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-red-100 p-4 text-sm text-red-700">
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="mb-2 block text-sm font-medium text-[#513D32]">Nama Lengkap</label>
                    <input name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border-[#E8DDD1]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-[#513D32]">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border-[#E8DDD1]">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-[#513D32]">Password Baru</label>
                    <input type="password" name="password" minlength="8"
                           class="w-full rounded-xl border-[#E8DDD1]">
                    <p class="mt-1 text-xs text-[#927E70]">Kosongkan jika tidak ingin mengganti password.</p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-[#513D32]">Role Pengguna</label>
                    <select name="role" required class="w-full rounded-xl border-[#E8DDD1]">
                        <option value="anggota" @selected($user->role === 'anggota')>Anggota</option>
                        <option value="pengelola" @selected($user->role === 'pengelola')>Pengelola</option>
                        <option value="admin" @selected($user->role === 'admin')>Admin</option>
                    </select>
                </div>

                <div class="flex gap-3 pt-3">
                    <button class="rounded-xl bg-[#6F4937] px-6 py-3 text-sm font-semibold text-white">Simpan Perubahan</button>
                    <a href="{{ route('admin.users.index') }}" class="rounded-xl bg-[#F3EAE1] px-6 py-3 text-sm">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
