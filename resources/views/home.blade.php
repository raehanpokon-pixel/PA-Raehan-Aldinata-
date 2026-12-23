<x-layout>
<style>
  @keyframes heroBgFade {
    0% { opacity: 0; transform: scale(1); }
    8% { opacity: 1; }
    33% { opacity: 1; }
    41% { opacity: 0; transform: scale(1.08); }
    100% { opacity: 0; transform: scale(1); }
  }

  .hero-bg-slide-1 { animation: heroBgFade 15s infinite 0s; }
  .hero-bg-slide-2 { animation: heroBgFade 15s infinite 5s; }
  .hero-bg-slide-3 { animation: heroBgFade 15s infinite 10s; }
</style>

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-white pt-24 pb-12">

  <!-- Latar Belakang Foto Transisi -->
  <div class="absolute inset-0 z-0 pointer-events-none">
    <div class="hero-bg-slide-1 absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80');"></div>
    <div class="hero-bg-slide-2 absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0" style="background-image: url('https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1600&q=80');"></div>
    <div class="hero-bg-slide-3 absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0" style="background-image: url('https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80');"></div>

    <!-- Overlay Putih Tipis (Tanpa blur agar foto tajam, teks tetap terbaca) -->
    <div class="absolute inset-0 bg-white/60"></div>
  </div>

  <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

    <div class="reveal inline-flex items-center gap-3 px-5 py-2 rounded-full bg-[#f0f9ff]/90 border border-[#305F8E]/20 mb-8 shadow-sm backdrop-blur-sm">
      <span class="relative flex h-3 w-3">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#305F8E] opacity-75"></span>
        <span class="relative inline-flex rounded-full h-3 w-3 bg-[#305F8E]"></span>
      </span>
      <span class="text-xs sm:text-sm font-semibold uppercase tracking-widest text-[#305F8E]">
        🎓 Penerimaan Peserta Didik Baru (PPDB) T.A. 2026/2027 Dibuka
      </span>
    </div>

    <h1 class="reveal delay-100 font-bebas text-6xl sm:text-7xl md:text-9xl text-[#244a70] leading-[0.85] tracking-tight mb-8 drop-shadow-sm">
      SMP NEGERI 1
      <br>
      <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#8ebb14] to-[#305F8E]">
        BLANG PEGAYON
      </span>
      <br>
      GAYO LUES
    </h1>

    <p class="reveal delay-200 text-lg md:text-2xl text-gray-700 max-w-3xl mx-auto mb-8 font-medium leading-relaxed drop-shadow-sm">
      Mewujudkan Generasi Cerdas, Berkarakter Religius, Berbudaya, dan Berprestasi Unggul di Kabupaten Gayo Lues. Tempat Terbaik Menempa Masa Depan Ilmu &amp; Akhlak Mulia.
    </p>

    <div class="reveal delay-300 flex flex-wrap justify-center gap-x-6 gap-y-3 mb-10 text-sm md:text-base font-semibold text-[#244a70]">
        <span class="flex items-center gap-2 transition-transform hover:scale-105"><iconify-icon icon="solar:check-circle-linear" class="text-[#8ebb14] text-xl"></iconify-icon> Akreditasi Unggul</span>
        <span class="flex items-center gap-2 transition-transform hover:scale-105"><iconify-icon icon="solar:check-circle-linear" class="text-[#8ebb14] text-xl"></iconify-icon> Kurikulum Merdeka</span>
        <span class="flex items-center gap-2 transition-transform hover:scale-105"><iconify-icon icon="solar:check-circle-linear" class="text-[#8ebb14] text-xl"></iconify-icon> Ekstrakurikuler Lengkap</span>
        <span class="flex items-center gap-2 transition-transform hover:scale-105"><iconify-icon icon="solar:check-circle-linear" class="text-[#8ebb14] text-xl"></iconify-icon> Beasiswa Prestasi</span>
    </div>

    <div class="reveal delay-400 flex flex-col items-center justify-center gap-4">
      <a href="#offre" class="pulse-btn w-full sm:w-auto px-10 py-5 bg-[#D4FF33] text-[#305F8E] text-xl font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl shadow-lime-400/30 uppercase tracking-wide">
        Daftar PPDB Sekarang
      </a>
      <div class="flex flex-col items-center text-xs text-gray-600 font-medium gap-1">
         <span class="flex items-center gap-1"><iconify-icon icon="solar:shield-check-linear"></iconify-icon> Bebas Biaya Pendaftaran • Pelayanan Ramah &amp; Terpadu</span>
      </div>

      <div class="h-[20px] w-full block"></div>
    </div>
  </div>
</section>

    <!-- Partner / Mitra & Kolaborasi Banner -->
    <section class="py-12 bg-gray-50 border-t border-b border-gray-100 overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-center text-[#305F8E] font-medium text-xs uppercase tracking-widest mb-8">Kemitraan &amp; Syiar Pendidikan Gayo Lues</h3>
        <div class="relative w-full overflow-hidden mask-linear">
          <div class="flex items-center gap-12 w-max animate-marquee">
            <div class="flex items-center gap-2 text-[#305F8E] font-bold text-lg grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300 cursor-pointer">
              <iconify-icon icon="solar:bookmark-square-bold" class="text-2xl text-[#8ebb14]"></iconify-icon> KEMENDIKBUDRISTEK
            </div>
            <div class="flex items-center gap-2 text-[#305F8E] font-bold text-lg grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300 cursor-pointer">
              <iconify-icon icon="solar:map-point-wave-bold" class="text-2xl text-[#8ebb14]"></iconify-icon> DINAS PENDIDIKAN GAYO LUES
            </div>
            <div class="flex items-center gap-2 text-[#305F8E] font-bold text-lg grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300 cursor-pointer">
              <iconify-icon icon="solar:medal-star-bold" class="text-2xl text-[#8ebb14]"></iconify-icon> PRAMUKA GUDI 01.025
            </div>
            <div class="flex items-center gap-2 text-[#305F8E] font-bold text-lg grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300 cursor-pointer">
              <iconify-icon icon="solar:heart-pulse-bold" class="text-2xl text-[#8ebb14]"></iconify-icon> PMR WIRA PEGAYON
            </div>
            <div class="flex items-center gap-2 text-[#305F8E] font-bold text-lg grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300 cursor-pointer">
              <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-2xl text-[#8ebb14]"></iconify-icon> OSIS SMPN 1 BLANG PEGAYON
            </div>
            <div class="flex items-center gap-2 text-[#305F8E] font-bold text-lg grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-300 cursor-pointer">
              <iconify-icon icon="solar:cup-star-bold" class="text-2xl text-[#8ebb14]"></iconify-icon> OLIMPIADE SAINS DAERAH
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Profil & Sambutan Kepala Sekolah -->
    <section id="profil" class="py-24 md:py-32 bg-[#305F8E] text-white overflow-hidden relative">
      <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
          <div class="reveal-left">
            <span class="text-[#D4FF33] font-medium text-xs uppercase tracking-widest mb-3 block">
              Sambutan Kepala Sekolah
            </span>
            <h2 class="font-bebas text-5xl sm:text-6xl text-white mb-6 tracking-tight">
              Membangun Generasi Cerdas &amp; Berkarakter
            </h2>
            <p class="text-blue-100/80 text-xl mb-6 font-light leading-relaxed">
              Selamat datang di website resmi SMP Negeri 1 Blang Pegayon. Kami berkomitmen memberikan layanan pendidikan terbaik yang mengintegrasikan nilai-nilai keislaman, kearifan lokal Gayo, serta kemajuan ilmu pengetahuan dan teknologi modern.
            </p>

            <div class="grid grid-cols-2 gap-6 mt-8">
              <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-[#D4FF33]/40 transition-colors">
                <div class="text-4xl font-bold text-[#D4FF33] mb-1 stat-number" data-target="30" data-suffix="+">0</div>
                <div class="text-sm text-blue-100">Guru &amp; Staf Profesional</div>
              </div>
              <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-[#D4FF33]/40 transition-colors">
                <div class="text-4xl font-bold text-[#D4FF33] mb-1 stat-number" data-target="500" data-suffix="+">0</div>
                <div class="text-sm text-blue-100">Siswa &amp; Siswi Aktif</div>
              </div>
              <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-[#D4FF33]/40 transition-colors">
                <div class="text-4xl font-bold text-[#D4FF33] mb-1 stat-number" data-target="100" data-suffix="%">0</div>
                <div class="text-sm text-blue-100">Lulusan Lanjut Sekolah Favorit</div>
              </div>
              <div class="p-4 rounded-lg bg-white/5 border border-white/10 hover:border-[#D4FF33]/40 transition-colors">
                <div class="text-4xl font-bold text-[#D4FF33] mb-1 stat-number" data-target="25" data-suffix="+">0</div>
                <div class="text-sm text-blue-100">Prestasi Tingkat Daerah</div>
              </div>
            </div>
          </div>

          <div class="reveal-right">
             <div class="relative rounded-2xl shadow-2xl overflow-hidden h-[400px] lg:h-[500px] bg-blue-900/40 border border-white/20 flex flex-col justify-end p-8 group">
                 <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80" alt="Kepala Sekolah SMPN 1 Blang Pegayon" class="absolute inset-0 w-full h-full object-cover object-center opacity-80 mix-blend-overlay group-hover:scale-105 transition-transform duration-700">
                 <div class="relative z-10 bg-black/60 backdrop-blur-md p-6 rounded-xl border border-white/10">
                    <h3 class="font-bebas text-3xl text-[#D4FF33]">Drs. H. Ahmad Rizal, M.Pd.</h3>
                    <p class="text-sm text-gray-300">Kepala Sekolah SMP Negeri 1 Blang Pegayon</p>
                    <p class="text-xs text-gray-400 mt-2 font-light">"Pendidikan bukan sekadar mengisi wadah, melainkan menyalakan api karakter dan impian anak bangsa."</p>
                 </div>
             </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Keunggulan Section -->
    <section id="keunggulan" class="py-24 md:py-32 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="reveal font-bebas text-5xl md:text-6xl text-[#305F8E] mb-6 tracking-tight">
          Mengapa SMP Negeri 1 Blang Pegayon Pilihan Tepat?
        </h2>

        <p class="reveal delay-100 text-xl md:text-2xl text-gray-600 font-light mb-12">
          Mencari sekolah menengah pertama terbaik di Gayo Lues? <strong class="font-semibold text-[#244a70]">Tantangan yang sering dihadapi:</strong>
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left max-w-4xl mx-auto mb-16">
          <div class="reveal delay-100 hover-lift flex items-start gap-4 p-6 rounded-xl border border-red-100 bg-red-50/50">
            <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-2xl shrink-0 mt-0.5"></iconify-icon>
            <p class="text-gray-700 font-light text-lg">Khawatir akan <strong class="text-[#244a70]">pergaulan dan pergeseran nilai moral anak</strong>.</p>
          </div>
          <div class="reveal delay-200 hover-lift flex items-start gap-4 p-6 rounded-xl border border-red-100 bg-red-50/50">
            <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-2xl shrink-0 mt-0.5"></iconify-icon>
            <p class="text-gray-700 font-light text-lg">Kurangnya fasilitas <strong class="text-[#244a70]">laboratorium dan teknologi belajar modern</strong>.</p>
          </div>
          <div class="reveal delay-300 hover-lift flex items-start gap-4 p-6 rounded-xl border border-red-100 bg-red-50/50">
            <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-2xl shrink-0 mt-0.5"></iconify-icon>
            <p class="text-gray-700 font-light text-lg">Potensi bakat non-akademik <strong class="text-[#244a70]">yang kurang tersalurkan dengan baik</strong>.</p>
          </div>
          <div class="reveal delay-400 hover-lift flex items-start gap-4 p-6 rounded-xl border border-red-100 bg-red-50/50">
            <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-2xl shrink-0 mt-0.5"></iconify-icon>
            <p class="text-gray-700 font-light text-lg">Kesulitan dalam <strong class="text-[#244a70]">menyiapkan anak masuk ke SMA favorit</strong>.</p>
          </div>
        </div>

        <div class="reveal-zoom p-8 md:p-10 rounded-2xl bg-[#f0f9ff] border border-[#305F8E]/20 inline-block text-left max-w-3xl w-full shadow-lg shadow-[#305F8E]/5 relative">
          <div class="absolute -top-4 -left-4 w-8 h-8 rounded-full bg-[#D4FF33] flex items-center justify-center text-[#305F8E] shadow-sm animate-bounce">
            <iconify-icon icon="solar:info-circle-bold" class="text-lg"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-xl mb-3 uppercase tracking-wide">Solusi Kami:</h4>
          <p class="text-gray-600 text-lg font-light mb-6">
            SMP Negeri 1 Blang Pegayon hadir dengan lingkungan pendidikan yang kondusif, memadukan Kurikulum Merdeka, bimbingan akhlak harian, serta fasilitas ekstrakurikuler komprehensif.
          </p>
          <div class="flex items-center gap-3 text-[#305F8E] font-semibold text-lg pt-6 border-t border-[#305F8E]/10">
            <iconify-icon icon="solar:magic-stick-3-bold" class="text-[#8ebb14] text-2xl"></iconify-icon>
            Inilah tempat terbaik untuk membentuk masa depan emas putra-putri Anda.
          </div>
        </div>
      </div>
    </section>

    <!-- Before / After Section (Transformasi Siswa) -->
    <section id="avant-apres" class="py-24 md:py-32 bg-gray-50 border-t border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <span class="reveal text-[#305F8E] font-medium text-xs uppercase tracking-widest mb-3 block">
            Transformasi Peserta Didik
          </span>
          <h2 class="reveal delay-100 font-bebas text-5xl md:text-6xl text-[#305F8E] mb-6 tracking-tight">
            Perkembangan Siswa Bersama Kami
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
          <!-- Sebelum -->
          <div class="reveal-left bg-white p-8 md:p-10 rounded-2xl border border-red-100 shadow-sm relative overflow-hidden hover-lift">
            <div class="absolute top-0 right-0 w-24 h-24 bg-red-50 rounded-bl-full -mr-4 -mt-4 z-0"></div>
            <h3 class="font-bebas text-3xl text-gray-800 mb-6 relative z-10 border-b border-gray-100 pb-4">Awal Masuk Sekolah</h3>
            <ul class="space-y-5 relative z-10">
              <li class="flex items-start gap-3 text-gray-600">
                <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Kurang percaya diri saat tampil berbicara di depan umum</span>
              </li>
              <li class="flex items-start gap-3 text-gray-600">
                <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Belum menemukan bakat dan minat khusus</span>
              </li>
              <li class="flex items-start gap-3 text-gray-600">
                <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Pola belajar mandiri yang belum teratur</span>
              </li>
              <li class="flex items-start gap-3 text-gray-600">
                <iconify-icon icon="solar:close-circle-linear" class="text-red-400 text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Penguasaan teknologi informasi dan komputasi masih terbatas</span>
              </li>
            </ul>
          </div>

          <!-- Sesudah -->
          <div class="reveal-right bg-[#f0f9ff] p-8 md:p-10 rounded-2xl border border-[#305F8E]/20 shadow-lg shadow-[#305F8E]/5 relative overflow-hidden hover-lift">
             <div class="absolute top-0 right-0 w-24 h-24 bg-[#D4FF33]/20 rounded-bl-full -mr-4 -mt-4 z-0"></div>
             <h3 class="font-bebas text-3xl text-[#244a70] mb-2 relative z-10">Setelah Menjadi Siswa SMPN 1 Blang Pegayon</h3>
             <p class="text-sm text-[#305F8E] font-medium mb-4 relative z-10 uppercase tracking-widest">Siswa Akan Mampu :</p>
             <ul class="space-y-5 relative z-10">
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Tampil percaya diri, santun, dan berprestasi di tingkat kabupaten/provinsi</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Mengembangkan minat di seni budaya Gayo, sains, olahraga, atau kepramukaan</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Memiliki kedisiplinan tinggi, gemar beribadah, dan berakhlaq mulia</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Menguasai dasar teknologi informasi dan siap bersaing di era digital</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Siap melanjutkan ke sekolah menengah atas (SMA/SMK/MA) unggulan</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Program Unggulan Section -->
    <section id="transformation" class="py-24 bg-white border-b border-gray-100 relative overflow-hidden">
      <div class="absolute top-0 left-0 w-64 h-64 bg-[#D4FF33]/5 rounded-full blur-3xl -ml-20 -mt-20"></div>

      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="reveal font-bebas text-5xl md:text-6xl text-[#305F8E] mb-12">Program Unggulan Sekolah :</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left mb-12">
          <div class="reveal delay-100 hover-lift flex items-center gap-4 p-6 rounded-xl bg-gray-50 border border-gray-100 hover:border-[#D4FF33]">
            <iconify-icon icon="solar:star-fall-bold-duotone" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
            <span class="text-gray-700 text-lg font-medium">Program Tahfiz &amp; Bimbingan Al-Qur'an Pagi</span>
          </div>
          <div class="reveal delay-200 hover-lift flex items-center gap-4 p-6 rounded-xl bg-gray-50 border border-gray-100 hover:border-[#D4FF33]">
            <iconify-icon icon="solar:laptop-bold-duotone" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
            <span class="text-gray-700 text-lg font-medium">Kelas Komputer &amp; Literasi Digital</span>
          </div>
          <div class="reveal delay-300 hover-lift flex items-center gap-4 p-6 rounded-xl bg-gray-50 border border-gray-100 hover:border-[#D4FF33]">
            <iconify-icon icon="solar:palette-bold-duotone" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
            <span class="text-gray-700 text-lg font-medium">Sanggar Seni Budaya Gayo (Saman &amp; Bines)</span>
          </div>
          <div class="reveal delay-400 hover-lift flex items-center gap-4 p-6 rounded-xl bg-gray-50 border border-gray-100 hover:border-[#D4FF33]">
            <iconify-icon icon="solar:cup-bold-duotone" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
            <span class="text-gray-700 text-lg font-medium">Klub Olimpiade Sains &amp; Matematika (OSN)</span>
          </div>
        </div>

        <div class="reveal-zoom inline-flex items-center gap-3 px-6 py-4 rounded-full bg-[#f0f9ff] border border-[#305F8E]/20 text-[#244a70] font-medium text-lg shadow-sm">
          <iconify-icon icon="solar:info-circle-bold" class="text-[#305F8E] text-2xl"></iconify-icon>
          Sistem pendidikan holistik yang menyeimbangkan intelektualitas, spiritualitas, dan budaya.
        </div>
      </div>
    </section>

    <!-- Kurikulum & Ekstrakurikuler -->
    <section id="programme" class="py-24 md:py-32 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <span class="reveal text-[#305F8E] font-medium text-xs uppercase tracking-widest mb-3 block">
            Struktur Pendidikan
          </span>
          <h2 class="reveal delay-100 font-bebas text-5xl md:text-6xl text-[#305F8E] mb-6 tracking-tight">
            Kurikulum &amp; Ekstrakurikuler
          </h2>
        </div>

        <!-- Bagian Akademik -->
        <div class="mb-20">
          <div class="reveal bg-[#305F8E] text-white p-8 md:p-10 rounded-2xl mb-10 shadow-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 opacity-10 text-[150px] leading-none -mt-4 -mr-4"><iconify-icon icon="solar:notebook-bold"></iconify-icon></div>
            <h3 class="font-bebas text-4xl mb-3 relative z-10">Bagian 1 : Kurikulum Akademik &amp; Karakter</h3>
            <p class="text-blue-100 text-lg font-light max-w-3xl relative z-10">
              Mengacu pada Kurikulum Merdeka Kemendikbudristek dengan pendalaman materi berbasis proyek dan pengembangan karakter Profil Pelajar Pancasila.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="reveal delay-100 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">01</span>
              <h4 class="font-bold text-[#244a70] text-xl mb-3 pr-8 relative z-10">Pendidikan Agama &amp; Budi Pekerti</h4>
              <p class="text-gray-600 font-light relative z-10">Pembentukan karakter religius, pembiasaan shalat berjamaah, dan baca tulis Al-Qur'an.</p>
            </div>
            <div class="reveal delay-200 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">02</span>
              <h4 class="font-bold text-[#244a70] text-xl mb-3 pr-8 relative z-10">Matematika &amp; Ilmu Pengetahuan Alam</h4>
              <p class="text-gray-600 font-light relative z-10">Pembelajaran bernalar kritis melalui praktikum laboratorium IPA dan problem solving.</p>
            </div>
            <div class="reveal delay-300 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">03</span>
              <h4 class="font-bold text-[#244a70] text-xl mb-3 pr-8 relative z-10">Bahasa Indonesia &amp; Inggris</h4>
              <p class="text-gray-600 font-light relative z-10">Pengembangan literasi, kemampuan komunikasi, dan dasar berbahasa asing.</p>
            </div>
            <div class="reveal delay-100 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">04</span>
              <h4 class="font-bold text-[#244a70] text-xl mb-3 pr-8 relative z-10">Informatika &amp; Teknologi</h4>
              <p class="text-gray-600 font-light relative z-10">Keterampilan komputer dasar, pengelolaan data, dan etika penggunaan media digital.</p>
            </div>
            <div class="reveal delay-200 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">05</span>
              <h4 class="font-bold text-[#244a70] text-xl mb-3 pr-8 relative z-10">Ilmu Pengetahuan Sosial &amp; PPKn</h4>
              <p class="text-gray-600 font-light relative z-10">Pemahaman wawasan kebangsaan, sejarah nusantara, dan nilai demokrasi bersosialisasi.</p>
            </div>
            <div class="reveal delay-300 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">06</span>
              <h4 class="font-bold text-[#244a70] text-xl mb-3 pr-8 relative z-10">Seni Budaya &amp; Kearifan Lokal Gayo</h4>
              <p class="text-gray-600 font-light relative z-10">Melestarikan warisan budaya Gayo seperti Tari Saman, Bines, dan kerajinan Kerawang.</p>
            </div>
          </div>
        </div>

        <!-- Bagian Ekstrakurikuler -->
        <div>
          <div class="reveal bg-[#305F8E] text-white p-8 md:p-10 rounded-2xl mb-10 shadow-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 opacity-10 text-[150px] leading-none -mt-4 -mr-4"><iconify-icon icon="solar:users-group-two-rounded-bold"></iconify-icon></div>
            <h3 class="font-bebas text-4xl mb-3 relative z-10">Bagian 2 : Pengembangan Bakat &amp; Ekstrakurikuler</h3>
            <p class="text-white text-lg font-light max-w-3xl relative z-10">
              Wadah eksplorasi potensi kepemimpinan, olahraga, seni, dan ketangkasan bagi seluruh siswa.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="reveal delay-100 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">01</span>
              <h4 class="font-bold text-[#244a70] text-lg mb-3 pr-8 relative z-10">Pramuka Wajib</h4>
              <p class="text-gray-600 font-light text-sm relative z-10">Membentuk jiwa mandiri, tangguh, dan cinta alam Indonesia.</p>
            </div>
            <div class="reveal delay-200 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">02</span>
              <h4 class="font-bold text-[#244a70] text-lg mb-3 pr-8 relative z-10">Olahraga &amp; Atletik</h4>
              <p class="text-gray-600 font-light text-sm relative z-10">Klub Sepak Bola, Voli, Bulu Tangkis, dan Atletik.</p>
            </div>
            <div class="reveal delay-300 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">03</span>
              <h4 class="font-bold text-[#244a70] text-lg mb-3 pr-8 relative z-10">PMR &amp; UKS Sekolah</h4>
              <p class="text-gray-600 font-light text-sm relative z-10">Pelatihan pertolongan pertama, kesehatan, dan kepedulian sosial.</p>
            </div>
            <div class="reveal delay-400 hover-lift bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative">
              <span class="absolute top-4 right-4 text-4xl font-bebas text-gray-100">04</span>
              <h4 class="font-bold text-[#244a70] text-lg mb-3 pr-8 relative z-10">OSIS &amp; Rohis</h4>
              <p class="text-gray-600 font-light text-sm relative z-10">Organisasi kepemimpinan siswa dan kegiatan keagamaan Islam.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Fasilitas & Beasiswa -->
    <section id="bonus" class="py-24 bg-white border-t border-b border-gray-100 relative overflow-hidden">
      <div class="absolute top-1/2 left-0 w-64 h-64 bg-[#D4FF33]/10 rounded-full blur-3xl transform -translate-y-1/2 -translate-x-1/2"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
          <div class="reveal-left order-2 lg:order-1 relative flex justify-center">
             <div class="absolute inset-0 bg-[#D4FF33]/20 rounded-3xl blur-2xl transform rotate-3"></div>
             <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=80" alt="Fasilitas Belajar SMPN 1 Blang Pegayon" class="relative z-10 w-full max-w-lg lg:max-w-xl mx-auto shadow-2xl rounded-2xl border border-gray-100 hover:scale-[1.02] transition-transform duration-500">
          </div>
          <div class="reveal-right order-1 lg:order-2">
            <span class="text-[#305F8E] font-medium text-xs uppercase tracking-widest mb-3 block">
              Dukungan Pendidikan Total
            </span>
            <h2 class="font-bebas text-5xl md:text-6xl text-[#305F8E] mb-6 tracking-tight">
              Fasilitas Lengkap &amp; Program Beasiswa Siswa
            </h2>
            <p class="text-xl text-gray-600 font-light mb-8">
              Setiap siswa SMP Negeri 1 Blang Pegayon mendapatkan hak pelayanan pendidikan yang adil, berkualitas, dan didukung sarana representatif.
            </p>

            <h4 class="font-semibold text-[#244a70] text-lg mb-4 uppercase tracking-wide">Fasilitas Utama Sekolah:</h4>
            <ul class="space-y-4 mb-8">
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Ruang Kelas Nyaman, Terang, dan Dilengkapi Sarana Multimedia</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Laboratorium IPA Praktikum &amp; Laboratorium Komputer Komplit</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Perpustakaan Sekolah Lengkap (Koleksi Buku Cetak &amp; Digital)</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700 font-medium">
                <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0 mt-0.5"></iconify-icon>
                <span>Bantuan Beasiswa Program Indonesia Pintar (PIP) &amp; Beasiswa Daerah</span>
              </li>
            </ul>

            <div class="inline-flex items-center gap-3 px-6 py-4 rounded-xl bg-gray-50 border border-[#305F8E]/20 text-[#244a70] font-medium text-lg shadow-sm">
              <iconify-icon icon="solar:info-circle-bold" class="text-[#305F8E] text-2xl shrink-0"></iconify-icon>
              Lingkungan asri, bebas perundungan, dan ramah anak.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Ringkasan Keunggulan -->
    <section id="recapitulatif" class="py-24 bg-gray-50 border-b border-gray-100">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <span class="reveal text-[#305F8E] font-medium text-xs uppercase tracking-widest mb-3 block">
            Layanan Terpadu
          </span>
          <h2 class="reveal delay-100 font-bebas text-5xl md:text-6xl text-[#305F8E] mb-4 tracking-tight">
            APA YANG DIDAPATKAN SISWA DI SMPN 1 BLANG PEGAYON :
          </h2>
        </div>

        <div class="reveal-zoom bg-white rounded-3xl p-8 md:p-12 shadow-xl border border-gray-100 relative overflow-hidden">
           <div class="absolute top-0 right-0 w-32 h-32 bg-[#D4FF33]/20 rounded-bl-full -mr-8 -mt-8 z-0"></div>
           <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10 max-w-2xl mx-auto">
              <div class="hover-lift flex items-center gap-4 bg-gray-50 border border-gray-100 p-5 rounded-xl">
                 <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
                 <span class="font-semibold text-[#244a70] text-lg">Pendidikan Gratis Bebas SPP</span>
              </div>
              <div class="hover-lift flex items-center gap-4 bg-gray-50 border border-gray-100 p-5 rounded-xl">
                 <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
                 <span class="font-semibold text-[#244a70] text-lg">Buku Pelajaran Bebas Pinjam</span>
              </div>
              <div class="hover-lift flex items-center gap-4 bg-gray-50 border border-gray-100 p-5 rounded-xl">
                 <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
                 <span class="font-semibold text-[#244a70] text-lg">Bimbingan Ekstra Akademik</span>
              </div>
              <div class="hover-lift flex items-center gap-4 bg-gray-50 border border-gray-100 p-5 rounded-xl">
                 <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-3xl shrink-0"></iconify-icon>
                 <span class="font-semibold text-[#244a70] text-lg">Sertifikat Kelulusan Resmi</span>
              </div>
              <div class="hover-lift flex items-center gap-4 bg-[#f0f9ff] border border-[#305F8E]/20 p-5 rounded-xl md:col-span-2 shadow-sm">
                 <iconify-icon icon="solar:star-fall-bold-duotone" class="text-[#305F8E] text-3xl shrink-0"></iconify-icon>
                 <span class="font-bold text-[#305F8E] text-lg">Akses Penuh Seluruh Klub &amp; Sanggar Seni Sekolah</span>
              </div>
           </div>
        </div>
      </div>
    </section>

    <!-- Testimoni Siswa & Wali Murid -->
    <section id="reviews" class="py-16 md:py-24 bg-white border-b border-gray-100">
      <div class="w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-12">
          <span class="reveal text-[#305F8E] font-medium text-xs uppercase tracking-widest mb-3 block">
            Kesan Orang Tua &amp; Alumni
          </span>
          <h2 class="reveal delay-100 font-bebas text-5xl md:text-6xl text-[#305F8E] tracking-tight">
            Suara Masyarakat Blang Pegayon &amp; Gayo Lues
          </h2>
        </div>

        <div class="relative w-full overflow-hidden mask-linear">
          <div id="marquee-track" class="flex gap-6 w-max animate-marquee px-4" style="animation-duration: 80s;">
          </div>
        </div>
      </div>
    </section>

    <!-- Target Peserta Didik -->
    <section id="pour-qui" class="py-24 bg-gray-50 border-b border-gray-100">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="reveal font-bebas text-5xl md:text-6xl text-[#305F8E] mb-12 tracking-tight">
          SMP Negeri 1 Blang Pegayon Sangat Cocok Bagi Putra-Putri Anda Yang :
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left max-w-2xl mx-auto">
          <div class="reveal delay-100 hover-lift flex items-center gap-4 p-5 rounded-xl bg-white border border-gray-100 shadow-sm">
             <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-2xl shrink-0"></iconify-icon>
             <span class="text-gray-700 text-lg">Ingin berkembang di lingkungan islami &amp; bersahabat</span>
          </div>
          <div class="reveal delay-200 hover-lift flex items-center gap-4 p-5 rounded-xl bg-white border border-gray-100 shadow-sm">
             <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-2xl shrink-0"></iconify-icon>
             <span class="text-gray-700 text-lg">Bercita-cita meraih prestasi di bidang sains/olahraga</span>
          </div>
          <div class="reveal delay-300 hover-lift flex items-center gap-4 p-5 rounded-xl bg-white border border-gray-100 shadow-sm">
             <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-2xl shrink-0"></iconify-icon>
             <span class="text-gray-700 text-lg">Ingin mahir seni budaya Gayo seperti Tari Saman</span>
          </div>
          <div class="reveal delay-400 hover-lift flex items-center gap-4 p-5 rounded-xl bg-white border border-gray-100 shadow-sm">
             <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-2xl shrink-0"></iconify-icon>
             <span class="text-gray-700 text-lg">Membutuhkan bimbingan akademik yang sabar &amp; terarah</span>
          </div>
          <div class="reveal delay-500 hover-lift flex items-center gap-4 p-5 rounded-xl bg-white border border-gray-100 md:col-span-2 shadow-md">
             <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-2xl shrink-0"></iconify-icon>
             <span class="text-gray-700 text-lg font-medium">Ingin siap melangkah percaya diri ke jenjang SMA/SMK Unggulan</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Informasi PPDB -->
    <section id="offre" class="py-24 md:py-32 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="reveal font-bebas text-6xl text-[#305F8E] mb-6 tracking-tight">
            Penerimaan Peserta Didik Baru (PPDB) T.A. 2026/2027
          </h2>
        </div>

        <div class="reveal-zoom relative rounded-2xl p-8 md:p-12 border border-[#305F8E]/20 bg-gray-50 shadow-2xl shadow-[#305F8E]/10 overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-[#D4FF33]/20 rounded-bl-full -mr-8 -mt-8 z-0"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 relative z-10">
                <div>
                    <h3 class="text-3xl font-semibold mb-4 text-[#244a70] tracking-tight">
                        Pendaftaran Sekolah
                    </h3>
                    <div class="flex flex-col gap-1 mb-8">
                         <div class="text-gray-500 font-medium text-lg">Biaya Pendaftaran : <span class="line-through text-gray-400 font-bold">Rp 150.000</span></div>
                         <div class="text-2xl text-[#244a70] font-bold flex items-baseline gap-2">Status Biaya : <span class="font-bebas text-6xl text-[#305F8E] tracking-tight">GRATIS</span></div>
                    </div>

                    <p class="text-gray-600 mb-8">
                        Layanan pendaftaran terbuka bagi lulusan SD/MI sederajat di Kabupaten Gayo Lues dan sekitarnya. Pendaftaran dapat dilakukan secara online maupun langsung di Sekretariat PPDB Sekolah.
                    </p>
                    <p class="text-center text-sm font-medium text-blue-700 mt-3 bg-blue-50 py-2.5 px-4 rounded-lg border border-blue-100">
                        Kuota Terbatas untuk 4 Rombongan Belajar (Rombel).
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold text-[#305F8E] mb-4 uppercase text-sm tracking-widest">Persyaratan Pendaftaran :</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3 text-gray-700">
                            <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0"></iconify-icon>
                            <span><strong class="text-[#244a70]">Dokumen Kelulusan:</strong> FC Ijazah / Surat Keterangan Lulus (SKL) SD/MI.</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-700">
                            <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0"></iconify-icon>
                            <span><strong class="text-[#244a70]">Identitas Diri:</strong> FC Kartu Keluarga (KK) &amp; Akta Kelahiran.</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-700">
                            <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0"></iconify-icon>
                            <span><strong class="text-[#244a70]">Pasfoto:</strong> Ukuran 3x4 cm sebanyak 4 lembar.</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-700">
                            <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-xl shrink-0"></iconify-icon>
                            <span><strong class="text-[#244a70]">Kartu Bantuan (Jika Ada):</strong> FC Kartu KIP/PKH untuk Beasiswa.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
      </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="py-16 bg-white text-center border-b border-gray-100">
      <div class="reveal max-w-3xl mx-auto px-4">
         <h2 class="font-bebas text-4xl md:text-5xl text-[#305F8E] mb-4 tracking-tight">Segera Daftarkan Putra-Putri Anda Hari Ini</h2>
         <p class="text-gray-600 mb-8 text-lg font-light">Klik tombol di bawah untuk mengisi formulir pendaftaran atau berkonsultasi dengan Panitia PPDB.</p>
         <a href="#offre" class="pulse-btn inline-block px-12 py-5 bg-[#D4FF33] text-[#305F8E] text-xl font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl shadow-lime-400/30 uppercase tracking-wide">
            Isi Formulir Pendaftaran
         </a>
      </div>
    </section>

    <!-- FAQ Section -->
    <section id="guarantee" class="py-24 md:py-32 bg-gray-50 border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
          <div class="reveal-left">
            <span class="text-[#305F8E] font-medium text-xs uppercase tracking-widest mb-3 block">
              Informasi Umum &amp; Pertanyaan
            </span>
            <h2 class="font-bebas text-6xl text-[#305F8E] mb-6 tracking-tight">
              F.A.Q
            </h2>

            <div class="space-y-4">
                <div class="faq-item border border-gray-200 bg-white rounded-xl p-5 cursor-pointer shadow-sm hover:border-[#305F8E]/30 transition-all">
                    <div class="faq-header flex justify-between items-center gap-4">
                      <h4 class="font-semibold text-[#244a70] text-lg">Kapan gelombang pendaftaran PPDB dibuka?</h4>
                      <iconify-icon icon="solar:alt-arrow-down-bold" class="faq-icon text-[#305F8E] text-xl shrink-0"></iconify-icon>
                    </div>
                    <div class="faq-answer">
                      <p class="text-gray-600 font-light text-base border-t border-gray-100 pt-3">Pendaftaran PPDB T.A. 2026/2027 dibuka mulai bulan Mei hingga Juli 2026 secara online dan offline di kampus sekolah.</p>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 bg-white rounded-xl p-5 cursor-pointer shadow-sm hover:border-[#305F8E]/30 transition-all">
                    <div class="faq-header flex justify-between items-center gap-4">
                      <h4 class="font-semibold text-[#244a70] text-lg">Apakah ada biaya pendaftaran atau SPP bulanan?</h4>
                      <iconify-icon icon="solar:alt-arrow-down-bold" class="faq-icon text-[#305F8E] text-xl shrink-0"></iconify-icon>
                    </div>
                    <div class="faq-answer">
                      <p class="text-gray-600 font-light text-base border-t border-gray-100 pt-3">Sesuai kebijakan pemerintah, pendidikan di SMP Negeri 1 Blang Pegayon tidak dipungut biaya SPP bulanan (Gratis Pendidikan Dasar).</p>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 bg-white rounded-xl p-5 cursor-pointer shadow-sm hover:border-[#305F8E]/30 transition-all">
                    <div class="faq-header flex justify-between items-center gap-4">
                      <h4 class="font-semibold text-[#244a70] text-lg">Bagaimana jalur seleksi penerimaan siswa?</h4>
                      <iconify-icon icon="solar:alt-arrow-down-bold" class="faq-icon text-[#305F8E] text-xl shrink-0"></iconify-icon>
                    </div>
                    <div class="faq-answer">
                      <p class="text-gray-600 font-light text-base border-t border-gray-100 pt-3">Seleksi dilaksanakan melalui jalur Zonasi, Afirmasi (KIP/PKH), Perpindahan Tugas Orang Tua, serta Jalur Prestasi Akademik/Non-Akademik.</p>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 bg-white rounded-xl p-5 cursor-pointer shadow-sm hover:border-[#305F8E]/30 transition-all">
                    <div class="faq-header flex justify-between items-center gap-4">
                      <h4 class="font-semibold text-[#244a70] text-lg">Apakah siswa mendapatkan buku pelajaran sekolah?</h4>
                      <iconify-icon icon="solar:alt-arrow-down-bold" class="faq-icon text-[#305F8E] text-xl shrink-0"></iconify-icon>
                    </div>
                    <div class="faq-answer">
                      <p class="text-gray-600 font-light text-base border-t border-gray-100 pt-3">Ya, seluruh siswa dipinjamkan buku paket pelajaran Kurikulum Merdeka secara lengkap melalui perpustakaan sekolah.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 p-6 bg-white rounded-xl border border-[#305F8E]/20 flex gap-4 items-start shadow-sm hover-lift">
                 <iconify-icon icon="solar:shield-check-bold" class="text-[#305F8E] text-4xl shrink-0"></iconify-icon>
                 <div>
                     <h4 class="font-bold text-[#244a70] text-lg">Layanan Informasi Ramah &amp; Transparan</h4>
                     <p class="text-sm text-gray-600 mt-1">Panitia PPDB siap melayani proses pendaftaran dan konsultasi pendidikan orang tua calon siswa.</p>
                 </div>
            </div>
          </div>

          <!-- Card Informasi Pendaftaran -->
          <div class="reveal-right bg-[#305F8E] p-8 md:p-12 rounded-xl border border-[#305F8E] shadow-2xl text-white flex flex-col justify-center text-center relative overflow-hidden group">
             <div class="absolute top-[-50%] left-[-50%] w-[200%] h-[200%] bg-[linear-gradient(45deg,transparent_25%,rgba(255,255,255,0.05)_50%,transparent_75%,transparent_100%)] animate-[spin_60s_linear_infinite]"></div>

             <span class="relative z-10 inline-block mx-auto px-3 py-1 bg-[#D4FF33] text-[#305F8E] text-xs font-bold rounded-full uppercase mb-6 animate-pulse">PPDB T.A. 2026/2027</span>

             <h3 class="relative z-10 font-bebas text-5xl md:text-6xl mb-4">
                Bergabunglah Bersama Kami
             </h3>
             <p class="relative z-10 text-blue-100 text-lg mb-8 font-light">
                Percayakan pendidikan jenjang SMP putra-putri Anda pada SMP Negeri 1 Blang Pegayon. Bersama kita wujudkan generasi Gayo Lues yang cerdas, santun, dan berprestasi.
             </p>

             <a href="#offre" class="relative z-10 w-full py-5 bg-[#D4FF33] text-[#305F8E] font-bold rounded-lg hover:bg-[#ccee22] transition-transform hover:scale-[1.02] shadow-xl shadow-black/20 text-xl uppercase tracking-wide">
                Hubungi Panitia PPDB
             </a>
             <p class="relative z-10 mt-4 text-xs text-blue-200/60">
                Pendaftaran Resmi &amp; Tanpa Biaya Tersembunyi
             </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Quote Banner -->
    <section class="py-24 bg-[#305F8E] text-center text-white relative overflow-hidden">
       <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>
       <div class="reveal max-w-4xl mx-auto px-4 relative z-10">
          <p class="text-2xl font-light text-blue-100 mb-6">Pendidikan Berkualitas Adalah Hak Setiap Anak Bangsa.</p>
          <h2 class="font-bebas text-5xl md:text-6xl mb-10 leading-tight tracking-wide">
            Mari Bersama Membangun Masa Depan Gemilang Putra-Putri Blang Pegayon Gayo Lues.
          </h2>
          <a href="#offre" class="pulse-btn inline-block px-12 py-5 bg-[#D4FF33] text-[#305F8E] text-xl font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl shadow-black/20 uppercase tracking-wide">
             Daftar Siswa Baru
          </a>
       </div>
    </section>
</x-layout>
