<x-layout-admin title="Dokumen Sekolah" active="dokumen">
    <div class="mb-6"><h2 class="text-xl font-extrabold">Dokumen Sekolah</h2><p class="mt-1 text-sm text-slate-500">Kelola file PDF resmi yang dapat diunduh dari halaman jadwal, kalender, beasiswa, tata tertib, dan profil sekolah.</p></div>
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        @foreach([['Dokumen terbit',$publishedCount],['Total dokumen',$documents->total()],['Total unduhan',$downloadCount]] as $stat)
            <div class="panel p-5"><p class="text-xs text-slate-500">{{ $stat[0] }}</p><p class="mt-2 text-3xl font-extrabold">{{ number_format($stat[1]) }}</p></div>
        @endforeach
    </div>
    <section class="panel mb-6 p-5">
        <h3 class="mb-4 font-extrabold">Unggah PDF resmi</h3>
        <form action="{{ route('admin.dokumen.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
            @csrf
            <label class="text-xs font-bold">Nama dokumen<input name="title" required class="field mt-2" placeholder="Jadwal Pelajaran Semester Ganjil"></label>
            <label class="text-xs font-bold">Kode / slug (harus unik)<input name="slug" required pattern="[A-Za-z0-9_-]+" class="field mt-2" placeholder="jadwal-pelajaran"></label>
            <label class="text-xs font-bold">Kategori<select name="category" class="field mt-2"><option>Akademik</option><option>Kesiswaan</option><option>Profil Sekolah</option><option>Administrasi</option><option>Umum</option></select></label>
            <label class="text-xs font-bold">Status<select name="status" class="field mt-2"><option value="draft">Draft</option><option value="published">Terbitkan</option></select></label>
            <label class="text-xs font-bold md:col-span-2">File PDF (maks. 50 MB)<input type="file" name="file" accept="application/pdf,.pdf" required class="field mt-2"></label>
            <label class="text-xs font-bold md:col-span-2">Deskripsi<textarea name="description" rows="2" class="field mt-2"></textarea></label>
            <div><button class="btn-primary">Simpan dokumen</button></div>
        </form>
        <div class="mt-5 rounded-xl bg-blue-50 p-4 text-xs leading-6 text-blue-900">
            <p class="font-extrabold">Kode yang dipakai tombol di halaman website:</p>
            <p>Jadwal: <code>jadwal-pelajaran</code> · Kalender: <code>kalender-akademik</code> · Beasiswa: <code>juknis-beasiswa</code> · Tata tertib: <code>buku-saku-tata-tertib</code> · Struktur: <code>struktur-organisasi</code></p>
        </div>
    </section>
    <section class="panel overflow-hidden">
        <div class="border-b border-slate-100 p-5"><h3 class="font-extrabold">Dokumen tersimpan</h3><p class="mt-1 text-xs text-slate-400">{{ $documents->total() }} dokumen</p></div>
        <div class="divide-y divide-slate-100">
            @forelse($documents as $document)
                <article class="p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><i data-lucide="file-pdf"></i></span>
                        <div class="min-w-0 flex-1"><h4 class="text-sm font-extrabold">{{ $document->title }}</h4><p class="mt-1 text-xs text-slate-500">/{{ $document->slug }} · {{ $document->category }} · {{ number_format($document->downloads) }} unduhan</p></div>
                        <span class="rounded-full px-3 py-1 text-[10px] font-bold {{ $document->status==='published'?'bg-emerald-50 text-emerald-700':'bg-amber-50 text-amber-700' }}">{{ $document->status==='published'?'Terbit':'Draft' }}</span>
                    </div>
                    <details class="mt-4 rounded-xl border border-slate-100">
                        <summary class="cursor-pointer px-4 py-3 text-xs font-bold text-[#305F8E]">Edit dokumen</summary>
                        <form action="{{ route('admin.dokumen.update',$document) }}" method="POST" enctype="multipart/form-data" class="grid gap-3 border-t border-slate-100 p-4 md:grid-cols-2">
                            @csrf @method('PUT')
                            <label class="text-xs font-bold">Nama<input name="title" value="{{ $document->title }}" required class="field mt-1"></label>
                            <label class="text-xs font-bold">Slug<input name="slug" value="{{ $document->slug }}" required class="field mt-1"></label>
                            <label class="text-xs font-bold">Kategori<input name="category" value="{{ $document->category }}" required class="field mt-1"></label>
                            <label class="text-xs font-bold">Status<select name="status" class="field mt-1"><option value="draft" @selected($document->status==='draft')>Draft</option><option value="published" @selected($document->status==='published')>Terbit</option></select></label>
                            <label class="text-xs font-bold md:col-span-2">Ganti PDF (kosongkan untuk mempertahankan file lama)<input type="file" name="file" accept="application/pdf,.pdf" class="field mt-1"></label>
                            <label class="text-xs font-bold md:col-span-2">Deskripsi<textarea name="description" rows="2" class="field mt-1">{{ $document->description }}</textarea></label>
                            <div><button class="btn-primary">Simpan perubahan</button></div>
                        </form>
                    </details>
                    <form action="{{ route('admin.dokumen.destroy',$document) }}" method="POST" class="mt-3" onsubmit="return confirm('Hapus dokumen beserta file PDF?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-100 px-3 py-2 text-[11px] font-bold text-rose-600">Hapus dokumen</button></form>
                </article>
            @empty
                <p class="p-8 text-center text-sm text-slate-400">Belum ada dokumen. Upload PDF melalui formulir di atas.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 p-4">{{ $documents->links() }}</div>
    </section>
</x-layout-admin>