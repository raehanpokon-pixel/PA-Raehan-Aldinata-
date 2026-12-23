<x-layout-admin title="Perpustakaan Digital" active="perpustakaan">
    <div class="mb-6"><h2 class="text-xl font-extrabold">Perpustakaan Digital</h2><p class="mt-1 text-sm text-slate-500">Unggah, terbitkan, dan kelola koleksi PDF yang tampil untuk pengunjung website.</p></div>
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        @foreach([['Buku terbit',$publishedCount],['Draft',$draftCount],['Total akses',$downloadCount]] as $stat)
            <div class="panel p-5"><p class="text-xs text-slate-500">{{ $stat[0] }}</p><p class="mt-2 text-3xl font-extrabold">{{ number_format($stat[1]) }}</p></div>
        @endforeach
    </div>
    <section class="panel mb-6 p-5">
        <h3 class="mb-4 font-extrabold">Tambah buku digital</h3>
        <form action="{{ route('admin.perpustakaan.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
            @csrf
            <label class="text-xs font-bold">Judul buku<input name="title" value="{{ old('title') }}" required class="field mt-2"></label>
            <label class="text-xs font-bold">Penulis<input name="author" value="{{ old('author') }}" class="field mt-2"></label>
            <label class="text-xs font-bold">ISBN<input name="isbn" value="{{ old('isbn') }}" class="field mt-2"></label>
            <label class="text-xs font-bold">Kategori<select name="category" class="field mt-2"><option value="bse">Buku teks Kemdikbud</option><option value="fiksi">Novel & cerpen</option><option value="referensi">Ensiklopedia & kamus</option><option value="modul">Modul & LKS</option></select></label>
            <label class="text-xs font-bold">Jenjang kelas<select name="class_level" class="field mt-2"><option value="">Umum / semua kelas</option><option>VII</option><option>VIII</option><option>IX</option><option>Umum</option></select></label>
            <label class="text-xs font-bold">Jumlah halaman<input type="number" min="1" name="pages" class="field mt-2"></label>
            <label class="text-xs font-bold">Sampul buku (opsional)<input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="field mt-2"></label>
            <label class="text-xs font-bold">File buku PDF (maks. 50 MB)<input type="file" name="book_file" accept="application/pdf,.pdf" required class="field mt-2"></label>
            <label class="text-xs font-bold">Status<select name="status" class="field mt-2"><option value="draft">Draft</option><option value="published">Terbitkan</option></select></label>
            <label class="flex items-center gap-2 pt-6 text-xs font-bold"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" class="rounded"> Jadikan koleksi unggulan</label>
            <label class="text-xs font-bold md:col-span-2">Deskripsi<textarea name="description" rows="3" class="field mt-2"></textarea></label>
            <div><button class="btn-primary">Simpan buku</button></div>
        </form>
    </section>
    <section class="panel overflow-hidden">
        <div class="border-b border-slate-100 p-5"><h3 class="font-extrabold">Koleksi tersimpan</h3><p class="mt-1 text-xs text-slate-400">{{ $books->total() }} buku terdaftar</p></div>
        <div class="divide-y divide-slate-100">
            @forelse($books as $book)
                <article class="p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                        <div class="h-24 w-20 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                            @if($book->cover_path)<img src="{{ Storage::disk('public')->url($book->cover_path) }}" alt="" class="h-full w-full object-cover">@else<div class="flex h-full items-center justify-center p-2 text-center text-xs font-bold text-[#305F8E]">PDF</div>@endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">{{ ['bse'=>'Buku teks','fiksi'=>'Fiksi','referensi'=>'Referensi','modul'=>'Modul'][$book->category] ?? $book->category }}</span><span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $book->status==='published'?'bg-emerald-50 text-emerald-700':'bg-amber-50 text-amber-700' }}">{{ $book->status==='published'?'Terbit':'Draft' }}</span>@if($book->is_featured)<span class="rounded-full bg-lime-50 px-2.5 py-1 text-[10px] font-bold text-lime-700">Unggulan</span>@endif</div>
                            <h4 class="mt-2 text-sm font-extrabold">{{ $book->title }}</h4><p class="mt-1 text-xs text-slate-500">{{ $book->author ?: 'Penulis tidak dicantumkan' }} · {{ number_format($book->downloads) }} akses</p>
                        </div>
                    </div>
                    <details class="mt-4 rounded-xl border border-slate-100">
                        <summary class="cursor-pointer px-4 py-3 text-xs font-bold text-[#305F8E]">Edit koleksi</summary>
                        <form action="{{ route('admin.perpustakaan.update',$book) }}" method="POST" enctype="multipart/form-data" class="grid gap-3 border-t border-slate-100 p-4 md:grid-cols-2">
                            @csrf @method('PUT')
                            <label class="text-xs font-bold">Judul<input name="title" value="{{ $book->title }}" required class="field mt-1"></label>
                            <label class="text-xs font-bold">Penulis<input name="author" value="{{ $book->author }}" class="field mt-1"></label>
                            <label class="text-xs font-bold">ISBN<input name="isbn" value="{{ $book->isbn }}" class="field mt-1"></label>
                            <label class="text-xs font-bold">Kategori<select name="category" class="field mt-1">@foreach(['bse'=>'Buku teks','fiksi'=>'Fiksi','referensi'=>'Referensi','modul'=>'Modul'] as $key=>$label)<option value="{{ $key }}" @selected($book->category===$key)>{{ $label }}</option>@endforeach</select></label>
                            <label class="text-xs font-bold">Kelas<select name="class_level" class="field mt-1"><option value="">Umum</option>@foreach(['VII','VIII','IX','Umum'] as $level)<option @selected($book->class_level===$level)>{{ $level }}</option>@endforeach</select></label>
                            <label class="text-xs font-bold">Halaman<input type="number" min="1" name="pages" value="{{ $book->pages }}" class="field mt-1"></label>
                            <label class="text-xs font-bold">Ganti sampul<input type="file" name="cover" accept="image/*" class="field mt-1"></label>
                            <label class="text-xs font-bold">Ganti PDF (opsional)<input type="file" name="book_file" accept="application/pdf,.pdf" class="field mt-1"></label>
                            <label class="text-xs font-bold">Status<select name="status" class="field mt-1"><option value="draft" @selected($book->status==='draft')>Draft</option><option value="published" @selected($book->status==='published')>Terbit</option></select></label>
                            <label class="flex items-center gap-2 pt-6 text-xs font-bold"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" @checked($book->is_featured) class="rounded"> Koleksi unggulan</label>
                            <label class="text-xs font-bold md:col-span-2">Deskripsi<textarea name="description" rows="3" class="field mt-1">{{ $book->description }}</textarea></label>
                            <div class="md:col-span-2"><button class="btn-primary">Simpan perubahan</button></div>
                        </form>
                    </details>
                    <form action="{{ route('admin.perpustakaan.destroy',$book) }}" method="POST" class="mt-3" onsubmit="return confirm('Hapus buku dan berkasnya?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-100 px-3 py-2 text-[11px] font-bold text-rose-600">Hapus buku</button></form>
                </article>
            @empty
                <p class="p-8 text-center text-sm text-slate-400">Belum ada buku. Unggah PDF pada formulir di atas.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 p-4">{{ $books->links() }}</div>
    </section>
</x-layout-admin>