@props(['title' => 'Dashboard Guru', 'active' => 'dashboard'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Portal Guru SMPN 1 Blang Pegayon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root{--blue:#234f78;--deep:#173653;--lime:#d8f36a;--ink:#182b3e;--muted:#718096;--line:#e8edf2;--canvas:#f4f7fa}
        *{box-sizing:border-box}body{font-family:'DM Sans',sans-serif;color:var(--ink);-webkit-font-smoothing:antialiased}h1,h2,h3,h4{font-family:'Manrope','DM Sans',sans-serif}
        .teacher-link{display:flex;align-items:center;gap:12px;padding:11px 13px;border-radius:12px;color:#78879a;font-size:13px;font-weight:600;transition:all .2s}
        .teacher-link svg{width:18px;height:18px;flex-shrink:0}.teacher-link:hover{background:#f2f7fa;color:var(--blue)}.teacher-link.active{background:#edf4fa;color:var(--blue);font-weight:800}
        .panel{background:white;border:1px solid var(--line);border-radius:20px;box-shadow:0 4px 20px rgba(27,54,78,.025)}
        .field{width:100%;border:1px solid #e0e7ee;border-radius:12px;padding:11px 13px;outline:none;font-size:13px;background:white;transition:.2s}.field:focus{border-color:#7fa1bf;box-shadow:0 0 0 3px rgba(35,79,120,.09)}
        .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 15px;background:var(--blue);color:white;border-radius:12px;font-size:12px;font-weight:800;transition:.2s}.btn-primary:hover{background:var(--deep);transform:translateY(-1px)}
        .eyebrow{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.15em;color:#8a98a8}
        @media(max-width:1023px){#teacher-sidebar{transform:translateX(-100%);transition:transform .25s ease}#teacher-sidebar.open{transform:translateX(0)}#teacher-overlay.open{display:block}}
    </style>
</head>
<body class="bg-[#f4f7fa]">
    <div id="teacher-overlay" class="hidden fixed inset-0 z-40 bg-[#10243a]/45 backdrop-blur-sm lg:hidden" onclick="toggleTeacherSidebar(false)"></div>
    <aside id="teacher-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[264px] flex-col border-r border-[#e8edf2] bg-white px-5 py-6">
        <a href="{{ route('guru.dashboard') }}" class="mb-9 flex items-center gap-3 px-1">
            <div class="flex h-11 w-11 items-center justify-center rounded-[14px] bg-[#edf4fa] p-1.5"><img src="{{ asset('image/TutwuriPNG.png') }}" alt="Logo sekolah" class="h-full w-full object-contain"></div>
            <div><p class="text-[12px] font-extrabold leading-tight text-[#234f78]">SMPN 1 BLANG PEGAYON</p><p class="mt-1 text-[10px] font-semibold text-slate-400">Portal Tenaga Pendidik</p></div>
        </a>
        <p class="eyebrow mb-3 px-3">Ruang kerja guru</p>
        <nav class="space-y-1">
            <a href="{{ route('guru.dashboard') }}" class="teacher-link {{ $active === 'dashboard' ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i>Ringkasan</a>
            <a href="{{ route('guru.jadwal') }}" class="teacher-link {{ $active === 'jadwal' ? 'active' : '' }}"><i data-lucide="calendar-days"></i>Jadwal Mengajar</a>
            <a href="{{ route('guru.kelas') }}" class="teacher-link {{ $active === 'kelas' ? 'active' : '' }}"><i data-lucide="users-round"></i>Kelas & Siswa</a>
            <a href="{{ route('guru.tugas') }}" class="teacher-link {{ $active === 'tugas' ? 'active' : '' }}"><i data-lucide="notebook-pen"></i>Tugas & Materi</a>
            <a href="{{ route('guru.nilai') }}" class="teacher-link {{ $active === 'nilai' ? 'active' : '' }}"><i data-lucide="chart-no-axes-column-increasing"></i>Nilai Siswa</a>
            <a href="{{ route('guru.profil') }}" class="teacher-link {{ $active === 'profil' ? 'active' : '' }}"><i data-lucide="user-round"></i>Profil Saya</a>
        </nav>
        <div class="mt-auto pt-8">
            <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#dce9f4] text-sm font-extrabold text-[#234f78]">G</div>
                <div class="min-w-0 flex-1"><p class="truncate text-[12px] font-extrabold">Portal Guru</p><p class="mt-0.5 text-[10px] text-slate-400">Tenaga pendidik</p></div>
                <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" title="Keluar dari akun" class="rounded-lg p-2 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600"><i data-lucide="log-out" class="h-4 w-4"></i></button></form>
            </div>
        </div>
    </aside>
    <div class="min-h-screen lg:pl-[264px]">
        <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-[#e8edf2] bg-white/95 px-4 backdrop-blur-xl sm:px-7 lg:px-9">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleTeacherSidebar()" class="rounded-xl border border-slate-200 p-2.5 text-[#234f78] lg:hidden" aria-label="Buka menu"><i data-lucide="menu"></i></button>
                <div><p class="text-[10px] font-bold uppercase tracking-[.15em] text-slate-400">Portal guru / SMPN 1 Blang Pegayon</p><h1 class="mt-1 text-[15px] font-extrabold tracking-tight sm:text-base">{{ $title }}</h1></div>
            </div>
            <div class="flex items-center gap-3"><div class="hidden items-center gap-2 rounded-xl bg-[#f5f8fb] px-3 py-2 text-[11px] font-semibold text-slate-500 md:flex"><i data-lucide="calendar-days" class="h-4 w-4 text-[#234f78]"></i>{{ now()->translatedFormat('d F Y') }}</div><div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#d8f36a] text-xs font-extrabold text-[#173653]">G</div></div>
        </header>
        <main class="mx-auto max-w-[1600px] px-4 py-6 sm:px-7 sm:py-8 lg:px-9">
@if (session('success'))
<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">{{ session('success') }}</div>
@endif
@if ($errors->any())
<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><p class="font-extrabold">Periksa kembali data:</p><ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
            {{ $slot }}
            <footer class="mt-10 flex flex-col justify-between gap-2 border-t border-[#e2e9ef] py-5 text-[10px] text-slate-400 sm:flex-row"><span>Â© {{ date('Y') }} SMP Negeri 1 Blang Pegayon</span><span>Portal Guru Â· Sistem Informasi Sekolah</span></footer>
        </main>
    </div>
    <div id="teacher-toast" class="pointer-events-none fixed bottom-5 right-5 z-[100] translate-y-3 rounded-2xl bg-[#173653] px-4 py-3 text-[12px] font-bold text-white opacity-0 shadow-xl transition-all duration-300" role="status"></div>
    <div id="teacher-modal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-[#10243a]/50 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="teacher-modal-title">
        <div class="w-full max-w-lg overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-start justify-between border-b border-slate-100 px-6 py-5"><div><p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#66829a]">Ruang kerja guru</p><h3 id="teacher-modal-title" class="mt-1 text-lg font-extrabold text-[#182b3e]">Aksi</h3></div><button type="button" data-modal-close class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup dialog"><i data-lucide="x" class="h-5 w-5"></i></button></div>
            <form id="teacher-modal-form" class="p-6"><div id="teacher-modal-body" class="space-y-4"></div><div class="mt-6 flex justify-end gap-2"><button type="button" data-modal-close class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50">Batal</button><button id="teacher-modal-submit" type="submit" class="btn-primary">Simpan perubahan</button></div></form>
        </div>
    </div>
    <script>
function toggleTeacherSidebar(force){const s=document.getElementById('teacher-sidebar'),o=document.getElementById('teacher-overlay'),open=typeof force==='boolean'?force:!s.classList.contains('open');s.classList.toggle('open',open);o.classList.toggle('open',open)}
if(window.lucide)window.lucide.createIcons();
</script>
</body>
</html>

