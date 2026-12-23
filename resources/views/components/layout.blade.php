<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SMP Negeri 1 Blang Pegayon - Sekolah Penggerak & Unggul Gayo Lues' }}</title>
    <meta name="description" content="Website Resmi SMP Negeri 1 Blang Pegayon, Kabupaten Gayo Lues. Informasi SPMB, Program Unggulan, Prestasi, Fasilitas, dan Kegiatan Ekstrakurikuler.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&amp;family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.js"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

    <style>
    :root {
      --brand-blue: #305F8E;
      --brand-blue-dark: #244a70;
      --accent-lime: #D4FF33;
      --accent-lime-hover: #bfff00;
    }
    body {
      font-family: 'Inter', sans-serif;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    .font-bebas {
      font-family: 'Bebas Neue', sans-serif;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f5f9;
    }
    ::-webkit-scrollbar-thumb {
      background: #305F8E;
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #244a70;
    }

    /* Marquee Animation */
    @keyframes marquee {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee {
      animation: marquee 35s linear infinite;
    }
    .animate-marquee:hover {
      animation-play-state: paused;
    }
    .mask-linear {
      mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
      -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
    }

    /* Floating & Glow Animations */
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-12px); }
    }
    @keyframes pulseGlow {
      0%, 100% { opacity: 0.4; transform: scale(1); }
      50% { opacity: 0.8; transform: scale(1.08); }
    }
    .animate-float {
      animation: float 6s ease-in-out infinite;
    }
    .animate-glow {
      animation: pulseGlow 5s ease-in-out infinite;
    }

    /* Selection Color */
    ::selection {
      background: #D4FF33;
      color: #305F8E;
    }

    /* Pulse Button Animation */
    .pulse-btn {
      box-shadow: 0 0 0 0 rgba(212, 255, 51, 0.7);
      animation: pulse-green 2s infinite;
    }
    @keyframes pulse-green {
      0% {
        transform: scale(0.98);
        box-shadow: 0 0 0 0 rgba(212, 255, 51, 0.7);
      }
      70% {
        transform: scale(1);
        box-shadow: 0 0 0 12px rgba(212, 255, 51, 0);
      }
      100% {
        transform: scale(0.98);
        box-shadow: 0 0 0 0 rgba(212, 255, 51, 0);
      }
    }

    /* Navigation Link Underline Hover Effect */
    .nav-link {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      padding-bottom: 2px;
    }
    .nav-link::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -2px;
      left: 0;
      background-color: #305F8E;
      transition: width 0.3s ease;
    }
    .nav-link:hover::after {
      width: 100%;
    }

    /* Scroll Reveal Classes */
    .reveal {
      opacity: 0;
      transform: translateY(35px);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal-left {
      opacity: 0;
      transform: translateX(-40px);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal-right {
      opacity: 0;
      transform: translateX(40px);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal-zoom {
      opacity: 0;
      transform: scale(0.92);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal.active, .reveal-left.active, .reveal-right.active, .reveal-zoom.active {
      opacity: 1;
      transform: translateY(0) translateX(0) scale(1);
    }

    /* Staggered Delay Utilities */
    .delay-100 { transition-delay: 100ms; }
    .delay-200 { transition-delay: 200ms; }
    .delay-300 { transition-delay: 300ms; }
    .delay-400 { transition-delay: 400ms; }
    .delay-500 { transition-delay: 500ms; }

    /* Interactive Hover Cards */
    .hover-lift {
      transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease, border-color 0.35s ease;
    }
    .hover-lift:hover {
      transform: translateY(-8px);
      box-shadow: 0 16px 30px -10px rgba(48, 95, 142, 0.12);
    }

    /* FAQ Accordion Transitions */
    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s cubic-bezier(0, 1, 0, 1), opacity 0.3s ease, padding 0.3s ease;
      opacity: 0;
    }
    .faq-item.active .faq-answer {
      max-height: 300px;
      opacity: 1;
      padding-top: 0.75rem;
      transition: max-height 0.4s cubic-bezier(1, 0, 1, 0), opacity 0.3s ease, padding 0.3s ease;
    }
    .faq-icon {
      transition: transform 0.3s ease;
    }
    .faq-item.active .faq-icon {
      transform: rotate(180deg);
    }

    /* Mobile Menu Transitions */
    #mobile-menu {
      transition: all 0.3s ease-in-out;
      max-height: 0;
      overflow: hidden;
      opacity: 0;
    }
    #mobile-menu.open {
      max-height: 80vh;
      overflow-y: auto;
      opacity: 1;
    }
    </style>
</head>
<body class="bg-white text-[#244a70] antialiased selection:bg-[#D4FF33] selection:text-[#305F8E]">
    <!-- Background Grid & Glowing Ambient Orbs -->
    <div class="fixed inset-0 -z-10 h-full w-full bg-white pointer-events-none overflow-hidden">
      <div class="absolute inset-0 bg-[linear-gradient(to_right,#305F8E05_1px,transparent_1px),linear-gradient(to_bottom,#305F8E05_1px,transparent_1px)] bg-[size:6rem_4rem]"></div>
      <div class="absolute top-[15%] right-[-10%] h-[700px] w-[700px] rounded-full bg-[#D4FF33]/15 blur-[130px] animate-glow"></div>
      <div class="absolute bottom-[20%] left-[-10%] h-[600px] w-[600px] rounded-full bg-[#305F8E]/8 blur-[110px] animate-float"></div>
    </div>

    <!-- Header / Navbar -->
    <header id="header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 py-3 bg-white/90 backdrop-blur-md border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center justify-between h-14">
          <a href="{{ route('landing') }}" id="header-logo" class="flex items-center gap-3 transition-transform hover:scale-105 duration-300">
            <img src="image/TutwuriPNG.png" alt="Logo SMPN 1 Blang Pegayon" class="w-10 h-10 object-contain" />
            <div class="flex flex-col">
              <span class="font-bebas text-2xl tracking-wider text-[#305F8E] leading-none">SMPN 1 BLANG PEGAYON</span>
              <span class="text-[10px] font-semibold text-gray-500 uppercase tracking-widest">Kabupaten Gayo Lues</span>
            </div>
          </a>

          <!-- Navigation Links Desktop -->
          <div class="hidden lg:flex items-center gap-6">
            <a href="/home" class="nav-link text-xs font-semibold uppercase tracking-wider text-gray-700 hover:text-[#305F8E] transition-colors duration-300">
              Beranda
            </a>

            <!-- Dropdown Profil -->
            <div class="relative group py-2">
              <button class="nav-link text-xs font-semibold uppercase tracking-wider text-gray-700 hover:text-[#305F8E] transition-colors duration-300 flex items-center gap-1">
                Profil
                <iconify-icon icon="solar:alt-arrow-down-bold" class="text-[10px] transition-transform duration-300 group-hover:rotate-180"></iconify-icon>
              </button>
              <div class="absolute left-0 top-full pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 min-w-[220px]">
                <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2 overflow-hidden">
                  <a href="/sambutan" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Sambutan Kepala Sekolah</a>
                  <a href="/visi-misi" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Visi &amp; Misi</a>
                  <a href="/sejarah" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Sejarah &amp; Identitas</a>
                  <a href="/struktur" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Struktur Organisasi</a>
                  <a href="/guru-staff" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Guru &amp; Tenaga Kependidikan</a>
                  <a href="/sarana" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Sarana &amp; Prasarana</a>
                </div>
              </div>
            </div>

            <!-- Dropdown Akademik -->
            <div class="relative group py-2">
              <button class="nav-link text-xs font-semibold uppercase tracking-wider text-gray-700 hover:text-[#305F8E] transition-colors duration-300 flex items-center gap-1">
                Akademik
                <iconify-icon icon="solar:alt-arrow-down-bold" class="text-[10px] transition-transform duration-300 group-hover:rotate-180"></iconify-icon>
              </button>
              <div class="absolute left-0 top-full pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 min-w-[210px]">
                <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2 overflow-hidden">
                  <a href="/kurikulum" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Kurikulum Merdeka</a>
                  <a href="/kalender" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Kalender Akademik</a>
                  <a href="/jadwal" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Jadwal Pelajaran</a>
                  <a href="/prestasi" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Prestasi Siswa &amp; Guru</a>
                </div>
              </div>
            </div>

            <!-- Dropdown Kesiswaan -->
            <div class="relative group py-2">
              <button class="nav-link text-xs font-semibold uppercase tracking-wider text-gray-700 hover:text-[#305F8E] transition-colors duration-300 flex items-center gap-1">
                Kesiswaan
                <iconify-icon icon="solar:alt-arrow-down-bold" class="text-[10px] transition-transform duration-300 group-hover:rotate-180"></iconify-icon>
              </button>
              <div class="absolute left-0 top-full pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 min-w-[220px]">
                <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2 overflow-hidden">
                  <a href="/ekstrakulikuler" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Ekstrakurikuler &amp; Klub</a>
                  <a href="/osis" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">OSIS &amp; MPK</a>
                  <a href="/tahfiz" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Program Tahfiz &amp; Keagamaan</a>
                  <a href="/tata-tertib" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Kedisiplinan &amp; Tata Tertib</a>
                  <a href="/beasiswa" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Info Beasiswa Siswa</a>
                </div>
              </div>
            </div>

            <!-- Dropdown Informasi -->
            <div class="relative group py-2">
              <button class="nav-link text-xs font-semibold uppercase tracking-wider text-gray-700 hover:text-[#305F8E] transition-colors duration-300 flex items-center gap-1">
                Informasi
                <iconify-icon icon="solar:alt-arrow-down-bold" class="text-[10px] transition-transform duration-300 group-hover:rotate-180"></iconify-icon>
              </button>
              <div class="absolute left-0 top-full pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 min-w-[200px]">
                <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2 overflow-hidden">
                  <a href="/berita" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Berita &amp; Artikel</a>
                  <a href="/pengumuman" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Pengumuman Sekolah</a>
                  <a href="/agenda" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Agenda &amp; Kegiatan</a>
                  <a href="/galeri" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Galeri Foto &amp; Video</a>
                  <a href="/perpustakaan" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Perpustakaan Digital</a>
                  <a href="/direktori" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-[#305F8E] transition-colors">Direktori Siswa</a>
                </div>
              </div>
            </div>

            <a href="/offre" class="nav-link text-xs font-semibold uppercase tracking-wider text-gray-700 hover:text-[#305F8E] transition-colors duration-300">
              SPMB 2026
            </a>

            <a href="/kontak" class="nav-link text-xs font-semibold uppercase tracking-wider text-gray-700 hover:text-[#305F8E] transition-colors duration-300">
              Kontak
            </a>
          </div>

          <div class="flex items-center gap-3">
            @auth
              <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-rose-200 bg-white px-4 py-2.5 text-xs font-bold text-rose-600 transition hover:-translate-y-0.5 hover:border-rose-300 hover:bg-rose-50" title="Keluar dari akun">
                  <iconify-icon icon="solar:logout-2-bold" class="text-base"></iconify-icon>
                  Logout
                </button>
              </form>
            @else
              <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-2 rounded-lg border border-[#305F8E]/20 px-4 py-2.5 text-xs font-bold text-[#305F8E] transition hover:bg-blue-50">
                <iconify-icon icon="solar:login-2-bold" class="text-base"></iconify-icon>
                Login
              </a>
            @endauth

            <a href="/daftar" class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 text-xs font-bold text-[#305F8E] bg-[#D4FF33] rounded-lg hover:bg-[#ccee22] transition-all hover:-translate-y-0.5 active:translate-y-0 shadow-lg shadow-lime-400/20 uppercase tracking-wider">
              Daftar SPMB
            </a>

            <button class="lg:hidden p-2 text-[#305F8E] focus:outline-none" id="mobile-menu-btn" aria-label="Toggle menu">
              <svg id="menu-icon-open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-300">
                <line x1="4" x2="20" y1="12" y2="12"></line>
                <line x1="4" x2="20" y1="6" y2="6"></line>
                <line x1="4" x2="20" y1="18" y2="18"></line>
              </svg>
            </button>
          </div>
        </nav>
      </div>

      <!-- Mobile Menu -->
      <div class="lg:hidden bg-white/98 backdrop-blur-md border-b border-gray-100 shadow-xl" id="mobile-menu">
        <div class="flex flex-col p-5 space-y-4 text-sm font-medium">
          <a href="{{ route('landing') }}" class="text-gray-800 hover:text-[#305F8E] transition-colors">Beranda</a>

          <!-- Mobile Menu Section: Profil -->
          <div class="border-t border-gray-100 pt-3">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block mb-2">Profil Sekolah</span>
            <div class="pl-3 space-y-2 border-l-2 border-[#305F8E]/20 text-xs">
              <a href="#profil" class="block text-gray-700 hover:text-[#305F8E]">Sambutan Kepala Sekolah</a>
              <a href="#visi-misi" class="block text-gray-700 hover:text-[#305F8E]">Visi &amp; Misi</a>
              <a href="#sejarah" class="block text-gray-700 hover:text-[#305F8E]">Sejarah &amp; Identitas</a>
              <a href="#guru-staff" class="block text-gray-700 hover:text-[#305F8E]">Guru &amp; Tenaga Kependidikan</a>
              <a href="#fasilitas" class="block text-gray-700 hover:text-[#305F8E]">Sarana &amp; Prasarana</a>
            </div>
          </div>

          <!-- Mobile Menu Section: Akademik -->
          <div class="border-t border-gray-100 pt-3">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block mb-2">Akademik</span>
            <div class="pl-3 space-y-2 border-l-2 border-[#305F8E]/20 text-xs">
              <a href="#kurikulum" class="block text-gray-700 hover:text-[#305F8E]">Kurikulum Merdeka</a>
              <a href="#kalender" class="block text-gray-700 hover:text-[#305F8E]">Kalender Akademik</a>
              <a href="#jadwal" class="block text-gray-700 hover:text-[#305F8E]">Jadwal Pelajaran</a>
              <a href="#prestasi" class="block text-gray-700 hover:text-[#305F8E]">Prestasi Siswa</a>
            </div>
          </div>

          <!-- Mobile Menu Section: Kesiswaan -->
          <div class="border-t border-gray-100 pt-3">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block mb-2">Kesiswaan</span>
            <div class="pl-3 space-y-2 border-l-2 border-[#305F8E]/20 text-xs">
              <a href="#programme" class="block text-gray-700 hover:text-[#305F8E]">Ekstrakurikuler &amp; Klub</a>
              <a href="#osis" class="block text-gray-700 hover:text-[#305F8E]">OSIS &amp; MPK</a>
              <a href="#tahfiz" class="block text-gray-700 hover:text-[#305F8E]">Program Tahfiz &amp; Keagamaan</a>
              <a href="#tata-tertib" class="block text-gray-700 hover:text-[#305F8E]">Tata Tertib &amp; Beasiswa</a>
            </div>
          </div>

          <!-- Mobile Menu Section: Informasi -->
          <div class="border-t border-gray-100 pt-3">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-400 block mb-2">Informasi</span>
            <div class="pl-3 space-y-2 border-l-2 border-[#305F8E]/20 text-xs">
              <a href="#berita" class="block text-gray-700 hover:text-[#305F8E]">Berita &amp; Pengumuman</a>
              <a href="#agenda" class="block text-gray-700 hover:text-[#305F8E]">Agenda Sekolah</a>
              <a href="#galeri" class="block text-gray-700 hover:text-[#305F8E]">Galeri Foto &amp; Video</a>
            </div>
          </div>

          <div class="border-t border-gray-100 pt-3 space-y-3">
            <a href="#offre" class="block font-semibold text-gray-800 hover:text-[#305F8E]">SPMB 2026</a>
            <a href="#kontak" class="block font-semibold text-gray-800 hover:text-[#305F8E]">Kontak</a>
            <a href="#offre" class="block text-center py-2.5 text-xs font-bold text-[#305F8E] bg-[#D4FF33] rounded-lg shadow-md uppercase tracking-wider">
              Daftar SPMB Online
            </a>
            @auth
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-rose-200 bg-rose-50 py-2.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100">
                  <iconify-icon icon="solar:logout-2-bold" class="text-base"></iconify-icon>
                  Logout dari akun
                </button>
              </form>
            @else
              <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 rounded-lg border border-[#305F8E]/20 py-2.5 text-xs font-bold text-[#305F8E] transition hover:bg-blue-50">
                <iconify-icon icon="solar:login-2-bold" class="text-base"></iconify-icon>
                Login
              </a>
            @endauth
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content Dynamic Slot -->
    <main>
@if (session('success'))
<div class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8"><div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800" role="status">{{ session('success') }} @if(session('registration_number'))<strong class="ml-1">Nomor pendaftaran: {{ session('registration_number') }}</strong>@endif</div></div>
@endif
@if ($errors->any())
<div class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8"><div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800"><p class="font-extrabold">Periksa kembali data Anda:</p><ul class="mt-2 list-inside list-disc space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
@endif
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer id="kontak" class="bg-white border-t border-gray-100 text-gray-600">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

          <div class="col-span-1">
            <!-- Logo Footer disamakan persis dengan Logo Navbar -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 mb-6 transition-transform hover:scale-105 duration-300">
              <img src="image/TutwuriPNG.png" alt="Logo SMPN 1 Blang Pegayon" class="w-10 h-10 object-contain" />
              <div class="flex flex-col">
                <span class="font-bebas text-2xl tracking-wider text-[#305F8E] leading-none">SMPN 1 BLANG PEGAYON</span>
                <span class="text-[10px] font-semibold text-gray-500 uppercase tracking-widest">Kabupaten Gayo Lues</span>
              </div>
            </a>
            <p class="max-w-sm mb-6 text-base font-light">
              Sekolah Menengah Pertama Negeri 1 Blang Pegayon berkomitmen mencetak generasi terpelajar, berakhlak mulia, serta berwawasan budaya di Kabupaten Gayo Lues.
            </p>
          </div>

          <div>
            <h4 class="text-[#305F8E] uppercase tracking-widest text-lg font-semibold mb-6">Tautan Penting</h4>
            <ul class="space-y-3 text-base font-light">
                <li><a href="/sejarah" class="hover:text-[#305F8E] transition-colors duration-300">Profil Sekolah</a></li>
                <li><a href="/visi-misi" class="hover:text-[#305F8E] transition-colors duration-300">Visi &amp; Misi</a></li>
                <li><a href="/kurikulum" class="hover:text-[#305F8E] transition-colors duration-300">Kurikulum Merdeka</a></li>
                <li><a href="/ekstrakulikuler" class="hover:text-[#305F8E] transition-colors duration-300">Ekstrakurikuler</a></li>
                <li><a href="/offre" class="hover:text-[#305F8E] transition-colors duration-300">Informasi SPMB 2026</a></li>
                <li><a href="/faq" class="hover:text-[#305F8E] transition-colors duration-300">Pertanyaan Sering Diajukan (FAQ)</a></li>
            </ul>
          </div>

          <div>
            <h4 class="text-[#305F8E] uppercase tracking-widest text-lg font-semibold mb-6">Alamat &amp; Kontak</h4>
            <div class="p-5 bg-gray-50 rounded-xl border border-gray-100 inline-block shadow-sm hover-lift">
                <p class="font-bold text-[#244a70] text-base mb-1">SMP Negeri 1 Blang Pegayon</p>
                <p class="text-sm text-gray-500 mb-2">Kecamatan Blang Pegayon, Kabupaten Gayo Lues, Provinsi Aceh, Indonesia</p>
                <p class="text-sm text-gray-600 mb-3"><strong class="text-[#244a70]">Email:</strong> info@smpn1blangpegayon.sch.id</p>
                <a href="#offre" class="text-sm font-medium text-[#305F8E] hover:text-[#8ebb14] transition-colors inline-flex items-center gap-1.5">
                    <iconify-icon icon="solar:phone-calling-bold" class="text-[#8ebb14] text-lg"></iconify-icon>
                    Hubungi Pendaftaran
                </a>
            </div>
          </div>
        </div>

        <div class="border-t border-gray-100 mt-16 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
          <p class="text-sm text-gray-400">
            Â© 2026 SMP Negeri 1 Blang Pegayon, Kabupaten Gayo Lues. Hak Cipta Dilindungi.
          </p>
        </div>
      </div>
    </footer>

    <!-- Interactive Scripts Engine -->
    <script>
      // Data Testimoni Orang Tua Murid & Alumni
      const reviews = [
          {
            title: "Peningkatan Akhlak & Akademik Luar Biasa",
            text: "Alhamdulillah putra kami mengalami peningkatan pesat baik dalam bidang sains maupun kedisiplinan shalat harian. Guru-guru di SMPN 1 Blang Pegayon sangat perhatian.",
            image: "https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=650&q=80"
          },
          {
            title: "Pembinaan Bakat Seni Gayo Maksimal",
            text: "Anak saya aktif di tim Tari Saman dan Pramuka SMPN 1 Blang Pegayon. Pembinaan bakat dan rasa percaya dirinya sungguh berkembang pesat!",
            image: "https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=650&q=80"
          },
          {
            title: "Bangga Jadi Alumni SMPN 1 Blang Pegayon",
            text: "Dasar kedisiplinan dan fondasi ilmu dari sekolah ini membuat saya berhasil masuk ke SMA favorit dan melanjutkan pendidikan tinggi dengan lancar.",
            image: "https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=650&q=80"
          },
          {
            title: "Fasilitas Belajar Nyaman & Asri",
            text: "Laboratorium komputer dan IPA sangat memadai untuk praktikum siswa. Lingkungan sekolah juga sangat asri, bersih, dan aman.",
            image: "https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=650&q=80"
          },
          {
            title: "Program Tahfiz Sangat Bermanfaat",
            text: "Program bimbingan Al-Qur'an dan doa pagi sangat membimbing anak-anak memiliki kebiasaan hidup yang positif dan berakhlak mulia.",
            image: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=650&q=80"
          }
      ];

      // Marquee Loop Generator
      function initMarquee() {
          const track = document.getElementById('marquee-track');
          if (!track) return;
          const allReviews = [...reviews, ...reviews];

          allReviews.forEach(review => {
              const card = document.createElement('div');
              card.className = "w-[330px] md:w-[420px] flex-shrink-0 bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col h-auto hover:shadow-xl transition-all duration-500 select-none overflow-hidden group hover-lift";

              card.innerHTML = `
                  <div class="mb-4 overflow-hidden rounded-xl border border-gray-100 bg-gray-50 flex justify-center items-center h-[200px] md:h-[240px]">
                      <img src="${review.image}" alt="${review.title}" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700">
                  </div>
                  <div class="flex text-[#8ebb14] gap-0.5 mb-2">
                      ${Array(5).fill('<iconify-icon icon="solar:star-bold" class="text-[#8ebb14]"></iconify-icon>').join('')}
                  </div>
                  <h4 class="font-bold text-[#244a70] text-lg mb-2 leading-tight">${review.title}</h4>
                  <p class="text-gray-600 text-sm leading-relaxed">"${review.text}"</p>
              `;
              track.appendChild(card);
          });
      }

      // Animated Stat Counters
      function animateCounters() {
          const counterElements = document.querySelectorAll('.stat-number');

          const observer = new IntersectionObserver((entries, obs) => {
              entries.forEach(entry => {
                  if (entry.isIntersecting) {
                      const el = entry.target;
                      const target = parseInt(el.getAttribute('data-target'), 10);
                      const suffix = el.getAttribute('data-suffix') || '';
                      let start = 0;
                      const duration = 1800;
                      const stepTime = Math.abs(Math.floor(duration / target));

                      const timer = setInterval(() => {
                          start += 1;
                          el.textContent = start + suffix;
                          if (start >= target) {
                              el.textContent = target + suffix;
                              clearInterval(timer);
                          }
                      }, Math.max(stepTime, 20));

                      obs.unobserve(el);
                  }
              });
          }, { threshold: 0.5 });

          counterElements.forEach(el => observer.observe(el));
      }

      // Scroll Reveal Observer
      function initScrollReveal() {
          const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-zoom');

          const observer = new IntersectionObserver((entries) => {
              entries.forEach(entry => {
                  if (entry.isIntersecting) {
                      entry.target.classList.add('active');
                  }
              });
          }, { threshold: 0.15 });

          revealElements.forEach(el => observer.observe(el));
      }

      // Interactive FAQ Accordion Logic
      function initFAQ() {
          const faqItems = document.querySelectorAll('.faq-item');

          faqItems.forEach(item => {
              item.addEventListener('click', () => {
                  const isActive = item.classList.contains('active');

                  // Close all active items
                  faqItems.forEach(otherItem => {
                      otherItem.classList.remove('active');
                  });

                  // Toggle current item
                  if (!isActive) {
                      item.classList.add('active');
                  }
              });
          });
      }

      // Initialization on DOM Ready
      document.addEventListener('DOMContentLoaded', () => {
          initMarquee();
          initScrollReveal();
          animateCounters();
          initFAQ();

          // Header Scroll Effect
          const header = document.getElementById('header');
          window.addEventListener('scroll', () => {
              if (window.scrollY > 20) {
                  header.classList.add('shadow-md');
              } else {
                  header.classList.remove('shadow-md');
              }
          });

          // Mobile Menu Toggle Smooth Animation
          const mobileBtn = document.getElementById('mobile-menu-btn');
          const mobileMenu = document.getElementById('mobile-menu');

          if (mobileBtn && mobileMenu) {
              mobileBtn.addEventListener('click', () => {
                  mobileMenu.classList.toggle('open');
              });

              // Close mobile menu on clicking a link
              mobileMenu.querySelectorAll('a').forEach(link => {
                  link.addEventListener('click', () => {
                      mobileMenu.classList.remove('open');
                  });
              });
          }
      });
    </script>
</body>
</html>

