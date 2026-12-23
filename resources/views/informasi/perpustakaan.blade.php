<x-layout title="Perpustakaan Digital">
<section class="relative overflow-hidden bg-[#305F8E] pb-16 pt-32 text-white">
    <div class="absolute inset-0 opacity-20" style="background-image:linear-gradient(to_right,#ffffff20 1px,transparent 1px),linear-gradient(to_bottom,#ffffff20 1px,transparent 1px);background-size:3rem 3rem"></div>
    <div class="absolute -right-20 -top-16 h-80 w-80 rounded-full bg-[#D4FF33]/10 blur-3xl"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs text-blue-100"><span class="h-2 w-2 rounded-full bg-[#D4FF33]"></span> Perpustakaan digital SMPN 1 Blang Pegayon</div>
        <h1 class="font-bebas text-5xl tracking-wide sm:text-6xl md:text-7xl">PERPUSTAKAAN DIGITAL</h1>
        <p class="mt-4 max-w-2xl text-sm leading-6 text-blue-100">Temukan buku pelajaran, bacaan literasi, ensiklopedia, dan modul pembelajaran. Buku yang diterbitkan dapat dibaca langsung atau diunduh dalam format PDF.</p>
        <form action="{{ route('perpustakaan') }}" method="GET" class="mt-8 grid max-w-3xl gap-2 rounded-2xl border border-white/20 bg-white/10 p-3 backdrop-blur-md sm:grid-cols-[1fr_190px_auto]">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, ISBN, atau topik..." class="min-w-0 rounded-xl bg-white px-4 py-3.5 text-sm text-slate-800 outline-none focus:ring-2 focus:ring-[#D4FF33]">
            <select name="kategori" class="rounded-xl bg-white px-4 py-3.5 text-sm text-slate-700 outline-none">
                <option value="">Semua koleksi</option>
                <option value="bse" @selected(request('kategori')==='bse')>Buku teks Kemdikbud</option>
                <option value="fiksi" @selected(request('kategori')==='fiksi')>Novel & cerpen</option>
                <option value="referensi" @selected(request('kategori')==='referensi')>Ensiklopedia & kamus</option>
                <option value="modul" @selected(request('kategori')==='modul')>Modul & LKS</option>
            </select>
            <button class="rounded-xl bg-[#8ebb14] px-6 py-3.5 text-xs font-extrabold uppercase tracking-wide text-white transition hover:bg-[#789f10]">Cari buku</button>
        </form>
    </div>
</section>
<section class="border-b border-slate-100 bg-white py-6">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-5 px-4 sm:px-6 md:grid-cols-3 lg:grid-cols-4 lg:px-8">
        <div><p class="text-3xl font-extrabold text-[#244a70]">{{ number_format($bookCount) }}</p><p class="mt-1 text-xs text-slate-500">Buku diterbitkan</p></div>
        <div><p class="text-3xl font-extrabold text-[#244a70]">{{ number_format($downloadCount) }}</p><p class="mt-1 text-xs text-slate-500">Total baca / unduh</p></div>
        <div><p class="text-3xl font-extrabold text-[#244a70]">{{ $books->total() }}</p><p class="mt-1 text-xs text-slate-500">Hasil pencarian</p></div>
        <div><p class="text-3xl font-extrabold text-[#244a70]">PDF</p><p class="mt-1 text-xs text-slate-500">Format koleksi digital</p></div>
    </div>
</section>
@if($featuredBook)
<section class="bg-white py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-[#244a70] via-[#305F8E] to-[#244a70] p-6 text-white shadow-xl sm:p-9">
            <div class="grid items-center gap-8 md:grid-cols-[220px_1fr]">
                <div class="mx-auto aspect-[3/4] w-44 overflow-hidden rounded-2xl border border-white/20 bg-white/10 shadow-xl md:w-full">
                    @if($featuredBook->cover_path)
                        <img src="{{ Storage::disk('public')->url($featuredBook->cover_path) }}" alt="{{ $featuredBook->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center p-5 text-center font-extrabold">{{ $featuredBook->title }}</div>
                    @endif
                </div>
                <div>
                    <span class="rounded-full bg-[#D4FF33] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wide text-[#244a70]">Koleksi unggulan</span>
                    <h2 class="mt-4 font-bebas text-3xl leading-tight sm:text-4xl">{{ $featuredBook->title }}</h2>
                    <p class="mt-2 text-xs text-blue-100">Penulis: {{ $featuredBook->author ?: 'Tidak dicantumkan' }} · {{ $featuredBook->pages ? $featuredBook->pages.' halaman' : 'PDF' }}</p>
                    <p class="mt-4 max-w-2xl text-sm leading-6 text-blue-100/90">{{ $featuredBook->description }}</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('perpustakaan.read',$featuredBook) }}" target="_blank" rel="noopener" class="rounded-xl bg-[#D4FF33] px-5 py-3 text-xs font-extrabold text-[#244a70]">Baca PDF</a>
                        <a href="{{ route('perpustakaan.download',$featuredBook) }}" class="rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-xs font-extrabold text-white">Unduh buku</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
<section class="bg-slate-50 py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
            <div><p class="text-xs font-extrabold uppercase tracking-[.17em] text-[#8ebb14]">Katalog koleksi</p><h2 class="mt-2 font-bebas text-3xl text-[#244a70]">JELAJAHI BUKU DIGITAL</h2></div>
            <p class="text-xs text-slate-500">{{ $books->total() }} buku ditemukan</p>
        </div>
        <div class="mb-7 flex flex-wrap gap-2">
            <a href="{{ route('perpustakaan') }}" class="rounded-xl px-4 py-2 text-xs font-bold {{ !request('kategori') ? 'bg-[#305F8E] text-white' : 'border border-slate-200 bg-white text-slate-600' }}">Semua koleksi</a>
            @foreach(['bse'=>'Buku teks','fiksi'=>'Novel & cerpen','referensi'=>'Referensi','modul'=>'Modul & LKS'] as $key=>$label)
                <a href="{{ route('perpustakaan',array_merge(request()->except('page'),['kategori'=>$key])) }}" class="rounded-xl px-4 py-2 text-xs font-bold {{ request('kategori')===$key ? 'bg-[#305F8E] text-white' : 'border border-slate-200 bg-white text-slate-600' }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse($books as $book)
                <article class="group overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#244a70] to-[#5b8db7]">
                        @if($book->cover_path)
                            <img src="{{ Storage::disk('public')->url($book->cover_path) }}" alt="{{ $book->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center p-6 text-center font-bebas text-2xl text-white">{{ $book->title }}</div>
                        @endif
                        @if($book->is_featured)<span class="absolute left-3 top-3 rounded-lg bg-[#D4FF33] px-2.5 py-1 text-[9px] font-extrabold uppercase text-[#244a70]">Unggulan</span>@endif
                    </div>
                    <div class="p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-lime-50 px-2.5 py-1 text-[9px] font-extrabold uppercase text-[#789b12]">{{ ['bse'=>'Buku teks','fiksi'=>'Fiksi','referensi'=>'Referensi','modul'=>'Modul'][$book->category] ?? $book->category }}</span>
                            @if($book->class_level)<span class="text-[10px] text-slate-400">Kelas {{ $book->class_level }}</span>@endif
                        </div>
                        <h3 class="mt-3 min-h-12 text-base font-extrabold leading-snug text-[#244a70]">{{ $book->title }}</h3>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $book->author ?: 'Penulis tidak dicantumkan' }}</p>
                        <p class="mt-3 min-h-12 text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit($book->description, 100) }}</p>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-[10px] text-slate-400"><span>{{ $book->pages ? $book->pages.' halaman' : 'PDF' }}</span><span>{{ number_format($book->downloads) }} akses</span></div>
                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <a href="{{ route('perpustakaan.read',$book) }}" target="_blank" rel="noopener" class="rounded-xl bg-[#305F8E] px-3 py-2.5 text-center text-[11px] font-extrabold text-white transition hover:bg-[#244a70]">Baca</a>
                            <a href="{{ route('perpustakaan.download',$book) }}" class="rounded-xl border border-slate-200 px-3 py-2.5 text-center text-[11px] font-extrabold text-[#305F8E] transition hover:bg-blue-50">Unduh</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <h3 class="font-extrabold text-[#244a70]">Belum ada buku yang cocok</h3>
                    <p class="mt-2 text-xs text-slate-500">Ubah kata kunci atau kategori. Buku yang diterbitkan admin akan muncul di sini.</p>
                    <a href="{{ route('perpustakaan') }}" class="mt-4 inline-flex rounded-xl bg-[#305F8E] px-4 py-3 text-xs font-bold text-white">Hapus filter</a>
                </div>
            @endforelse
        </div>
        <div class="mt-8">{{ $books->links() }}</div>
    </div>
</section>
<section class="bg-white py-14">
    <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
        <p class="text-xs font-extrabold uppercase tracking-[.17em] text-[#8ebb14]">Panduan anggota</p>
        <h2 class="mt-2 font-bebas text-3xl text-[#244a70]">CARA MENGAKSES BUKU DIGITAL</h2>
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach([['01','Cari & pilih buku','Gunakan kolom pencarian atau kategori untuk menemukan koleksi.'],['02','Buka koleksi','Pilih tombol Baca untuk membuka PDF pada tab baru.'],['03','Simpan untuk offline','Pilih Unduh untuk menyimpan PDF ke perangkat.']] as $step)
                <div class="rounded-3xl border border-slate-100 bg-slate-50 p-6"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#305F8E] font-bebas text-2xl text-[#D4FF33]">{{ $step[0] }}</div><h3 class="mt-4 font-extrabold text-[#244a70]">{{ $step[1] }}</h3><p class="mt-2 text-xs leading-5 text-slate-500">{{ $step[2] }}</p></div>
            @endforeach
        </div>
    </div>
</section>
</x-layout>