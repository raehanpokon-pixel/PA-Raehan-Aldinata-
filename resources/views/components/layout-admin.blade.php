@props(['title' => 'Dashboard Admin', 'active' => 'dashboard'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Admin SMPN 1 Blang Pegayon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root{--blue:#234f78;--blue-deep:#173653;--lime:#d8f36a;--ink:#182b3e;--muted:#718096;--line:#e8edf2;--canvas:#f4f7fa}
        *{box-sizing:border-box} body{font-family:'DM Sans',sans-serif;-webkit-font-smoothing:antialiased;color:var(--ink)}
        h1,h2,h3,.brand-font{font-family:'Manrope','DM Sans',sans-serif}
        .admin-link{position:relative;display:flex;align-items:center;gap:12px;padding:11px 13px;border-radius:12px;color:#758397;font-size:13px;font-weight:600;transition:background .2s,color .2s}
        .admin-link svg{width:18px;height:18px;stroke-width:1.8;flex-shrink:0}
        .admin-link:hover{background:#f3f7fa;color:var(--blue)}
        .admin-link.active{background:#edf4fa;color:var(--blue);font-weight:800}
        .admin-link.active:before{content:'';position:absolute;left:-20px;top:10px;bottom:10px;width:3px;border-radius:0 4px 4px 0;background:var(--blue)}
        .panel{background:white;border:1px solid var(--line);border-radius:18px;box-shadow:0 3px 16px rgba(27,54,78,.025)}
        .field{width:100%;border:1px solid #e0e7ee;border-radius:11px;padding:11px 13px;outline:none;font-size:13px;color:var(--ink);background:white;transition:border .2s,box-shadow .2s}
        .field:focus{border-color:#7fa1bf;box-shadow:0 0 0 3px rgba(35,79,120,.09)}
        .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 15px;background:var(--blue);color:white;border-radius:11px;font-size:12px;font-weight:800;transition:all .2s}
        .btn-primary:hover{background:var(--blue-deep);transform:translateY(-1px)}
        .btn-lime{background:var(--lime);color:var(--blue-deep)}.btn-lime:hover{background:#c9e75b}
        .eyebrow{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.16em;color:#8a98a8}
        .table-head{background:#f8fafc;color:#8a98a8;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.1em}
        .table-row:hover{background:#fbfdff}
        @media(max-width:1023px){#admin-sidebar{transform:translateX(-100%);transition:transform .25s ease}#admin-sidebar.open{transform:translateX(0)}#sidebar-overlay.open{display:block}}
    </style>
</head>
<body class="bg-[#f4f7fa]">
    <div id="sidebar-overlay" class="hidden fixed inset-0 z-40 bg-[#10243a]/45 backdrop-blur-sm lg:hidden" onclick="toggleAdminSidebar(false)"></div>
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[264px] flex-col border-r border-[#e8edf2] bg-white px-5 py-6">
        <a href="{{ route('admin.dashboard') }}" class="mb-9 flex items-center gap-3 px-1">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[14px] bg-[#edf4fa] p-1.5">
                <img src="{{ asset('image/TutwuriPNG.png') }}" alt="Logo sekolah" class="h-full w-full object-contain">
            </div>
            <div class="min-w-0">
                <div class="brand-font text-[12px] font-extrabold leading-tight tracking-tight text-[#234f78]">SMPN 1 BLANG PEGAYON</div>
                <div class="mt-1 text-[10px] font-semibold tracking-wide text-slate-400">Sistem Informasi Sekolah</div>
            </div>
        </a>
        <div class="eyebrow mb-3 px-3">Workspace</div>
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="admin-link {{ $active === 'dashboard' ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i>Dashboard</a>
            <a href="{{ route('admin.berita') }}" class="admin-link {{ $active === 'berita' ? 'active' : '' }}"><i data-lucide="newspaper"></i>Berita & Artikel</a>
            <a href="{{ route('admin.pengumuman') }}" class="admin-link {{ $active === 'pengumuman' ? 'active' : '' }}"><i data-lucide="megaphone"></i>Pengumuman</a>
            <a href="{{ route('admin.agenda') }}" class="admin-link {{ $active === 'agenda' ? 'active' : '' }}"><i data-lucide="calendar-days"></i>Agenda Kegiatan</a>
            <a href="{{ route('admin.galeri') }}" class="admin-link {{ $active === 'galeri' ? 'active' : '' }}"><i data-lucide="images"></i>Galeri Sekolah</a>
            <a href="{{ route('admin.perpustakaan') }}" class="admin-link {{ $active === 'perpustakaan' ? 'active' : '' }}"><i data-lucide="book-open"></i>Perpustakaan Digital</a>
            <a href="{{ route('admin.dokumen') }}" class="admin-link {{ $active === 'dokumen' ? 'active' : '' }}"><i data-lucide="file-down"></i>Dokumen Sekolah</a>
        </nav>
        <div class="eyebrow mb-3 mt-8 px-3">Manajemen data</div>
        <nav class="space-y-1">
            <a href="{{ route('admin.siswa') }}" class="admin-link {{ $active === 'siswa' ? 'active' : '' }}"><i data-lucide="graduation-cap"></i>Data Siswa</a>
            <a href="{{ route('admin.guru') }}" class="admin-link {{ $active === 'guru' ? 'active' : '' }}"><i data-lucide="users"></i>Guru & Staf</a>
            <a href="{{ route('admin.pendaftaran') }}" class="admin-link {{ $active === 'pendaftaran' ? 'active' : '' }}"><i data-lucide="clipboard-check"></i>Pendaftaran SPMB</a>
            <a href="{{ route('admin.masukan') }}" class="admin-link {{ $active === 'masukan' ? 'active' : '' }}"><i data-lucide="inbox"></i>Kotak Masuk</a>
        </nav>
        <div class="mt-auto pt-8">
            <div class="flex items-center gap-3 border-t border-slate-100 pt-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#dce9f4] text-sm font-extrabold text-[#234f78]">A</div>
                <div class="min-w-0 flex-1"><p class="truncate text-[12px] font-extrabold text-[#182b3e]">Administrator</p><p class="mt-0.5 text-[10px] text-slate-400">Pengelola website</p></div>
                <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" title="Keluar dari akun" class="rounded-lg p-2 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600"><i data-lucide="log-out" class="h-4 w-4"></i></button></form>
            </div>
        </div>
    </aside>
    <div class="min-h-screen lg:pl-[264px]">
        <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-[#e8edf2] bg-white/95 px-4 backdrop-blur-xl sm:px-7 lg:px-9">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleAdminSidebar()" class="rounded-xl border border-slate-200 p-2.5 text-[#234f78] lg:hidden" aria-label="Buka menu"><i data-lucide="menu"></i></button>
                <div><p class="text-[10px] font-bold uppercase tracking-[.15em] text-slate-400">Panel administrasi <span class="mx-1 text-slate-300">/</span> SMPN 1 Blang Pegayon</p><h1 class="mt-1 text-[15px] font-extrabold tracking-tight text-[#182b3e] sm:text-base">{{ $title }}</h1></div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 rounded-xl bg-[#f5f8fb] px-3 py-2 text-[11px] font-semibold text-slate-500 md:flex"><i data-lucide="calendar-days" class="h-4 w-4 text-[#234f78]"></i>{{ now()->translatedFormat('d F Y') }}</div>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#d8f36a] text-xs font-extrabold text-[#173653]">A</div>
            </div>
        </header>
        <main class="mx-auto max-w-[1600px] px-4 py-6 sm:px-7 sm:py-8 lg:px-9">
@if (session('success'))
<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">{{ session('success') }} @if(session('registration_number')) <strong class="ml-1">Nomor: {{ session('registration_number') }}</strong> @endif</div>
@endif
@if ($errors->any())
<div id="form-errors-summary" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><p class="font-extrabold">Periksa kembali data yang dikirim:</p><ul class="mt-2 list-inside list-disc space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
            {{ $slot }}
            <footer class="mt-10 flex flex-col justify-between gap-2 border-t border-[#e2e9ef] py-5 text-[10px] text-slate-400 sm:flex-row"><span>Â© {{ date('Y') }} SMP Negeri 1 Blang Pegayon</span><span>Panel Administrasi Â· Sistem Informasi Sekolah</span></footer>
        </main>
    </div>
    <div id="admin-toast" class="pointer-events-none fixed bottom-5 right-5 z-[100] flex max-w-[calc(100vw-2rem)] translate-y-4 items-center gap-3 rounded-2xl border border-white/10 bg-[#142b42] px-4 py-3.5 text-[12px] font-semibold text-white opacity-0 shadow-[0_18px_50px_rgba(15,35,55,.24)] transition-all duration-300" role="status"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#d8f36a] text-[#173653]"><i data-lucide="check" class="h-4 w-4"></i></span><span id="admin-toast-message">Berhasil</span></div>
    <dialog id="admin-dialog" class="admin-dialog w-[min(92vw,560px)] overflow-hidden rounded-[26px] border border-slate-200/80 bg-white p-0 text-[#182b3e] shadow-[0_30px_100px_rgba(12,32,52,.28)] backdrop:bg-[#10243a]/55 backdrop:backdrop-blur-sm">
        <div class="relative overflow-hidden bg-gradient-to-br from-[#173653] to-[#285a83] px-6 pb-6 pt-5 text-white"><div class="absolute -right-8 -top-12 h-36 w-36 rounded-full border-[22px] border-white/[.06]"></div><div class="relative flex items-start justify-between gap-4"><div class="flex items-center gap-3"><div id="admin-dialog-icon" class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 text-[#d8f36a]"><i data-lucide="layers" class="h-5 w-5"></i></div><div><p id="admin-dialog-eyebrow" class="text-[9px] font-extrabold uppercase tracking-[.2em] text-white/55">Panel administrasi</p><h3 id="admin-dialog-title" class="mt-1 text-lg font-extrabold tracking-tight">Detail data</h3></div></div><button type="button" data-admin-action="close-dialog" class="relative rounded-xl bg-white/10 p-2 text-white/75 transition hover:bg-white/20 hover:text-white" aria-label="Tutup"><i data-lucide="x" class="h-4 w-4"></i></button></div></div>
        <div id="admin-dialog-body" class="max-h-[60vh] overflow-y-auto px-6 py-6 text-[13px] leading-6 text-slate-600"></div>
        <div id="admin-dialog-footer" class="flex items-center justify-end gap-2 border-t border-slate-100 bg-slate-50/80 px-6 py-4"><button type="button" data-admin-action="close-dialog" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-100">Tutup</button></div>
    </dialog>
    <script>
function toggleAdminSidebar(force){const s=document.getElementById('admin-sidebar'),o=document.getElementById('sidebar-overlay'),open=typeof force==='boolean'?force:!s.classList.contains('open');s.classList.toggle('open',open);o.classList.toggle('open',open)}
function adminToast(message){const t=document.getElementById('admin-toast');if(!t)return;document.getElementById('admin-toast-message').textContent=message;t.classList.remove('translate-y-4','opacity-0');setTimeout(()=>t.classList.add('translate-y-4','opacity-0'),2800)}
document.addEventListener('click',e=>{
 const b=e.target.closest('[data-admin-export]');if(b){const table=document.querySelector(b.dataset.adminExport);if(!table)return;const rows=[...table.querySelectorAll('tr')].filter(r=>!r.classList.contains('hidden'));const csv=rows.map(r=>[...r.querySelectorAll('th,td')].map(c=>'"'+c.innerText.trim().replace(/"/g,'""')+'"').join(',')).join('\r\n');const url=URL.createObjectURL(new Blob(['\ufeff'+csv],{type:'text/csv;charset=utf-8;'}));const a=document.createElement('a');a.href=url;a.download='data-sekolah.csv';a.click();URL.revokeObjectURL(url);adminToast('File CSV berhasil disiapkan')}
 const f=e.target.closest('[data-gallery-filter]');if(f){const c=f.dataset.galleryFilter;document.querySelectorAll('[data-gallery-filter]').forEach(x=>x.classList.toggle('bg-[#305F8E]',x===f));document.querySelectorAll('[data-gallery-item]').forEach(x=>x.classList.toggle('hidden',c!=='Semua'&&x.dataset.category!==c))}
});
document.addEventListener('input',e=>{const f=e.target;if(!f.matches('[data-live-search]'))return;const q=f.value.toLowerCase();document.querySelectorAll(f.dataset.liveSearch).forEach(row=>row.classList.toggle('hidden',!row.textContent.toLowerCase().includes(q)))});
if(window.lucide)window.lucide.createIcons();
</script>
</body>
</html>


