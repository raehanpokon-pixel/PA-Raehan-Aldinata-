<x-layout-admin title="Dashboard" active="dashboard">
    <section class="relative mb-7 overflow-hidden rounded-[22px] bg-[#173653] px-6 py-7 text-white sm:px-8 sm:py-8">
        <div class="absolute -right-12 -top-24 h-72 w-72 rounded-full border-[36px] border-white/[.035]"></div>
        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
            <div><p class="mb-3 text-[10px] font-bold tracking-[.2em] text-[#d8f36a]">SISTEM INFORMASI SEKOLAH</p><h2 class="text-2xl font-extrabold sm:text-[30px]">Selamat datang, {{ auth()->user()->name }}.</h2><p class="mt-2 text-sm text-slate-300">Ringkasan aktual pengelolaan SMPN 1 Blang Pegayon.</p></div>
            <div class="rounded-2xl border border-white/10 bg-white/[.07] p-4"><p class="text-[10px] text-slate-300">Hari ini</p><p class="mt-1 text-sm font-extrabold">{{ now()->translatedFormat('l, d F Y') }}</p></div>
        </div>
    </section>
    <div class="mb-4"><p class="eyebrow">Ikhtisar</p><h3 class="mt-1 text-lg font-extrabold">Ringkasan data sekolah</h3></div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Siswa aktif',$stats['students'],'graduation-cap'],['Guru & staf aktif',$stats['teachers'],'users'],['Berita terbit',$stats['news'],'newspaper'],['Pendaftar SPMB',$stats['registrations'],'clipboard-check']] as $stat)
            <div class="panel p-5"><div class="flex items-center justify-between"><p class="text-xs font-bold text-slate-500">{{ $stat[0] }}</p><i data-lucide="{{ $stat[2] }}" class="h-5 w-5 text-[#305F8E]"></i></div><p class="mt-4 text-3xl font-extrabold">{{ number_format($stat[1]) }}</p><p class="mt-2 text-[10px] text-slate-400">Data dari database</p></div>
        @endforeach
    </div>
    <div class="mt-7 grid gap-6 xl:grid-cols-[1.4fr_.8fr]">
        <section class="panel overflow-hidden"><div class="border-b border-slate-100 px-5 py-4"><h3 class="font-extrabold">Konten terbaru</h3><p class="mt-1 text-xs text-slate-400">Berita yang baru dibuat atau diperbarui</p></div>
            <div class="divide-y divide-slate-100">
                @forelse($latestPosts as $post)
                    <div class="flex items-center gap-3 px-5 py-4"><div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="newspaper"></i></div><div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">{{ $post->title }}</p><p class="mt-1 text-xs text-slate-400">{{ $post->category }} · {{ $post->created_at->translatedFormat('d M Y') }}</p></div><span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $post->status === 'published' ? 'Terbit' : 'Draft' }}</span></div>
                @empty <p class="p-6 text-center text-sm text-slate-400">Belum ada berita. Buat berita pertama Anda.</p> @endforelse
            </div><div class="border-t border-slate-100 p-4"><a href="{{ route('admin.berita') }}" class="text-xs font-extrabold text-[#305F8E]">Kelola berita →</a></div>
        </section>
        <section class="panel p-5"><p class="eyebrow">Perlu ditindaklanjuti</p><h3 class="mt-1 font-extrabold">Pendaftaran SPMB</h3><p class="mt-5 text-4xl font-extrabold">{{ $pendingRegistrations }}</p><p class="mt-1 text-xs text-slate-400">Pendaftar menunggu verifikasi</p><a href="{{ route('admin.pendaftaran') }}" class="btn-primary mt-5">Periksa pendaftaran <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a></section>
    </div>
    <section class="panel mt-6 p-5"><h3 class="font-extrabold">Akses cepat</h3><div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([['Berita','admin.berita'],['Pengumuman','admin.pengumuman'],['Agenda','admin.agenda'],['Kotak masuk','admin.masukan']] as $link)
            <a href="{{ route($link[1]) }}" class="rounded-xl border border-slate-100 p-4 text-sm font-bold text-[#234f78] transition hover:border-blue-200 hover:bg-blue-50">{{ $link[0] }} <span class="float-right">↗</span></a>
        @endforeach
    </div></section>
</x-layout-admin>