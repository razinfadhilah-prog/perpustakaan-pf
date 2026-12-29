<x-app-layout>
<div class="min-h-screen bg-[#F9F6F0]"><main class="mx-auto max-w-7xl px-6 py-10 lg:px-10">
<p class="text-sm font-semibold tracking-widest text-[#A7836B]">LIBRARY TRANSACTIONS</p>
<h1 class="mt-2 text-3xl font-semibold text-[#513D32]">Pengembalian Buku</h1>
<p class="mt-2 text-[#927E70]">Catat pengembalian dan pantau denda keterlambatan.</p>
@if(session('success'))<div class="mt-6 rounded-xl bg-[#E8F0E5] p-4 text-sm text-[#496343]">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-700"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="mt-7 overflow-hidden rounded-2xl bg-white shadow-sm"><div class="overflow-x-auto"><table class="w-full text-left text-sm">
<thead class="bg-[#EDE2D5] text-[#654B3C]"><tr><th class="px-5 py-4">Anggota</th><th class="px-5 py-4">Buku</th><th class="px-5 py-4">Jumlah</th><th class="px-5 py-4">Jatuh Tempo</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Denda</th><th class="px-5 py-4">Aksi / Detail</th></tr></thead>
<tbody class="divide-y divide-[#F0E8DF] text-[#654B3C]">
@forelse($transaksi as $item)<tr class="align-top hover:bg-[#FCFAF7]">
<td class="px-5 py-4 font-semibold">{{ $item->nama_anggota }}</td><td class="px-5 py-4">{{ $item->judul_buku }}</td><td class="px-5 py-4">{{ $item->jumlah }}</td>
<td class="px-5 py-4">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}</td>
<td class="px-5 py-4">@if($item->status === 'dipinjam')<span class="rounded-full bg-[#F7EAD7] px-3 py-1 text-xs font-semibold text-[#936B3D]">Belum kembali</span>@else<span class="rounded-full bg-[#E8F0E5] px-3 py-1 text-xs font-semibold text-[#496343]">Dikembalikan</span>@endif</td>
<td class="px-5 py-4">Rp{{ number_format((int)($item->denda ?? 0),0,',','.') }}</td>
<td class="min-w-64 px-5 py-4">
@if($item->status === 'dipinjam')
<form method="POST" action="{{ route('pengembalian.store',$item->id) }}" class="space-y-2">@csrf
<label class="block text-xs text-[#927E70]">Tanggal kembali</label><input type="date" name="tanggal_kembali" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-[#E8DDD1] text-sm">
<select name="kondisi_buku" required class="w-full rounded-lg border-[#E8DDD1] text-sm"><option value="baik">Baik</option><option value="rusak">Rusak</option><option value="hilang">Hilang</option></select>
<input name="keterangan" placeholder="Keterangan (opsional)" class="w-full rounded-lg border-[#E8DDD1] text-sm">
<button class="rounded-lg bg-[#765747] px-4 py-2 text-xs font-semibold text-white hover:bg-[#513D32]">Proses Pengembalian</button></form>
@else<p class="text-xs text-[#927E70]">Tanggal kembali: {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</p><p class="mt-1 text-xs text-[#927E70]">Kondisi: {{ ucfirst($item->kondisi_buku ?? '-') }}</p>@endif
</td></tr>
@empty<tr><td colspan="7" class="px-5 py-12 text-center text-[#A7836B]">Belum ada data peminjaman.</td></tr>@endforelse
</tbody></table></div><div class="p-5">{{ $transaksi->links() }}</div></div>
<p class="mt-4 text-xs text-[#927E70]">Tarif denda bawaan: Rp1.000 per hari keterlambatan per buku. Buku berstatus hilang tidak menambah stok.</p>
</main></div></x-app-layout>
