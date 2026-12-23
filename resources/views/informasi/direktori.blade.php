<x-layout title="Direktori Guru & Staf">
<section class="relative overflow-hidden bg-[#305F8E] pb-16 pt-32 text-white">
    <div class="absolute inset-0 opacity-15" style="background-image:radial-gradient(#fff 1px,transparent 1px);background-size:24px 24px"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-[#D4FF33]">Tenaga pendidik</p>
        <h1 class="font-bebas text-5xl sm:text-6xl">DIREKTORI GURU & STAF</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-blue-100">Kenali tenaga pendidik dan staf yang mendukung kegiatan belajar di SMP Negeri 1 Blang Pegayon.</p>
        <form action="{{ route('informasi.direktori') }}" method="GET" class="mt-7 flex max-w-xl gap-2 rounded-2xl bg-white p-2">
            <input name="keyword" value="{{ request('keyword') }}" class="min-w-0 flex-1 rounded-xl px-4 py-3 text-sm text-slate-800 outline-none" placeholder="Cari nama, jabatan, atau mata pelajaran">
            <button class="rounded-xl bg-[#8ebb14] px-6 py-3 text-xs font-extrabold text-white">Cari</button>
        </form>
    </div>
</section>
<section class="bg-slate-50 py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-[.17em] text-[#8ebb14]">Personel sekolah</p>
            <h2 class="mt-2 font-bebas text-3xl text-[#244a70]">DAFTAR GURU & TENAGA KEPENDIDIKAN</h2>
            <p class="mt-1 text-xs text-slate-500">{{ $teachers->total() }} personel terdaftar</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($teachers as $teacher)
                <article class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-lg font-extrabold text-[#305F8E]">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($teacher->full_name, 0, 2)) }}</div>
                    <h3 class="mt-4 text-lg font-extrabold text-[#244a70]">{{ $teacher->full_name }}</h3>
                    <p class="mt-1 text-xs font-bold text-[#8ebb14]">{{ $teacher->position }}</p>
                    @if($teacher->subject)
                        <p class="mt-2 text-xs text-slate-500">Mata pelajaran: {{ $teacher->subject }}</p>
                    @endif
                    @if($teacher->bio)
                        <p class="mt-3 text-xs leading-6 text-slate-500">{{ $teacher->bio }}</p>
                    @endif
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <h3 class="font-extrabold text-[#244a70]">Data guru belum tersedia</h3>
                    <p class="mt-2 text-xs text-slate-500">Direktori akan terisi setelah admin menambahkan profil tenaga pendidik.</p>
                </div>
            @endforelse
        </div>
        <div class="mt-8">{{ $teachers->links() }}</div>
    </div>
</section>
</x-layout>