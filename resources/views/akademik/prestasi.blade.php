<x-layout>
  <!-- Hero Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-12 -right-12 w-96 h-96 rounded-full bg-[#D4FF33]/20 blur-[120px] animate-pulse pointer-events-none"></div>
    <div class="absolute bottom-0 left-10 w-72 h-72 rounded-full bg-[#8ebb14]/20 blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Breadcrumb Nav -->
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Profil</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Prestasi Siswa &amp; Guru</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        PRESTASI SISWA &amp; GURU
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed mb-8">
        Rekam Jejak Kebanggaan, Dedikasi, dan Penghargaan Akademik Maupun Non-Akademik SMP Negeri 1 Blang Pegayon dalam Mewujudkan Generasi Unggul dan Berkarakter.
      </p>

      <!-- Quick Action CTA -->
      <div class="reveal delay-300 flex flex-wrap justify-center gap-4">
        <a href="#galeri" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
          <iconify-icon icon="solar:cup-bold" class="text-lg"></iconify-icon>
          Jelajahi Galeri Prestasi
        </a>
        <a href="#lapor-prestasi" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white border border-white/30 font-bold text-xs sm:text-sm rounded-xl hover:bg-white/20 transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:document-add-bold" class="text-lg"></iconify-icon>
          Laporkan Prestasi Mandiri
        </a>
      </div>
    </div>
  </section>

  <!-- Statistik Capaian Prestasi -->
  <section class="py-8 bg-white relative z-20 -mt-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 bg-white p-6 rounded-3xl shadow-xl border border-gray-100 text-center">
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">52+</span>
        <span class="text-xs text-gray-500 font-medium">Juara Kabupaten</span>
      </div>
      <div class="p-3 lg:border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">24</span>
        <span class="text-xs text-gray-500 font-medium">Juara Provinsi</span>
      </div>
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#8ebb14]">8</span>
        <span class="text-xs text-gray-500 font-medium">Tingkat Nasional</span>
      </div>
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-amber-500">15</span>
        <span class="text-xs text-gray-500 font-medium">Guru Berprestasi</span>
      </div>
      <div class="p-3 col-span-2 lg:col-span-1">
        <span class="block font-bebas text-4xl sm:text-5xl text-purple-600">98%</span>
        <span class="text-xs text-gray-500 font-medium">Tingkat Kelulusan OSN/O2SN</span>
      </div>
    </div>
  </section>

  <!-- Program Pembinaan Prestasi -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6 reveal">
          <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block">Sistem Pembinaan Terpadu</span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] leading-tight">
            MENGASAH POTENSI DARI RUANG CLASSSROOM HINGGA PANGGUNG JUARA
          </h2>
          <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
            SMP Negeri 1 Blang Pegayon menerapkan pilar pendampingan bakat secara komprehensif. Melalui pemetaan minat sejak kelas VII, klinik olimpiade intensif, serta pembinaan rutin bersama mentor profesional, sekolah mendukung penuh setiap bakat siswa di bidang sains, olahraga, seni budaya, hingga pengembangan kompetensi pendidik.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex items-start gap-3">
              <div class="w-8 h-8 rounded-xl bg-blue-100 text-[#305F8E] flex items-center justify-center text-lg shrink-0 mt-0.5">
                <iconify-icon icon="solar:medal-ribbon-star-bold"></iconify-icon>
              </div>
              <div>
                <h3 class="font-bold text-[#244a70] text-xs">Klinik OSN &amp; O2SN</h3>
                <p class="text-[11px] text-gray-500 font-light mt-1">Bimbingan terstruktur intensif menjelang kompetisi resmi.</p>
              </div>
            </div>
            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex items-start gap-3">
              <div class="w-8 h-8 rounded-xl bg-lime-100 text-[#8ebb14] flex items-center justify-center text-lg shrink-0 mt-0.5">
                <iconify-icon icon="solar:palette-bold"></iconify-icon>
              </div>
              <div>
                <h3 class="font-bold text-[#244a70] text-xs">Sanggar Seni Budaya</h3>
                <p class="text-[11px] text-gray-500 font-light mt-1">Wadah pelestarian seni Saman, Didong, dan kearifan Gayo.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="relative reveal delay-200">
          <div class="relative rounded-3xl overflow-hidden border border-gray-100 shadow-2xl">
            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1000&q=80" alt="Pembinaan Prestasi" class="w-full h-[400px] object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-8 text-white">
              <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full uppercase w-max mb-2">
                Sorotan Utama
              </span>
              <h3 class="font-bebas text-2xl tracking-wide">Tim Sanggar Tari Saman SMPN 1 Blang Pegayon</h3>
              <p class="text-xs text-gray-300 font-light">Peraih Penghargaan Utama FLS2N Tingkat Provinsi Aceh Tahun 2025.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Filter & Galeri Prestasi -->
  <section id="galeri" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-10 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Galeri Kehormatan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">ETALASE PRESTASI TERBARU</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Daftar raihan medali, trofi, dan penghargaan akademis maupun non-akademis oleh civitas akademika SMP Negeri 1 Blang Pegayon.
        </p>
      </div>

      <!-- Filter Buttons -->
      <div class="flex flex-wrap justify-center gap-2 mb-12 reveal">
        <button class="px-5 py-2.5 rounded-full bg-[#305F8E] text-white text-xs font-bold shadow-sm">
          Semua Prestasi
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Sains &amp; Akademik
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Seni &amp; Kebudayaan Gayo
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Olahraga &amp; Kepramukaan
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Guru &amp; Tendik
        </button>
      </div>

      <!-- Grid Cards Prestasi -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        <!-- Card 1 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=800&q=80" alt="Tari Saman FLS2N" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full uppercase shadow">
              Tingkat Provinsi
            </span>
            <span class="absolute top-4 right-4 px-2.5 py-1 bg-black/60 backdrop-blur-md text-white font-semibold text-[10px] rounded-full">
              2025
            </span>
          </div>
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-[#8ebb14] uppercase tracking-wider block">FLS2N - Seni Tradisi</span>
            <h3 class="font-bold text-[#244a70] text-lg leading-snug">Juara 1 Festival Seni Tari Saman &amp; Kerawang Gayo</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Tim Sanggar Seni SMPN 1 Blang Pegayon berhasil meraih trofi utama dalam ajang Festival dan Lomba Seni Siswa Nasional tingkat provinsi.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
              <span class="font-semibold text-[#305F8E]">Tim Sanggar Seni</span>
              <span class="text-gray-400">Gayo Lues</span>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=800&q=80" alt="OSN IPA" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-[#305F8E] text-white font-bold text-[10px] rounded-full uppercase shadow">
              Tingkat Kabupaten
            </span>
            <span class="absolute top-4 right-4 px-2.5 py-1 bg-black/60 backdrop-blur-md text-white font-semibold text-[10px] rounded-full">
              2025
            </span>
          </div>
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-[#305F8E] uppercase tracking-wider block">OSN - Sains Akademik</span>
            <h3 class="font-bold text-[#244a70] text-lg leading-snug">Juara 1 Olimpiade Sains Nasional (OSN) Bidang IPA</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Mewakili Kabupaten Gayo Lues ke tingkat Provinsi Aceh setelah meraih skor tertinggi dalam kompetisi sains terpadu.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
              <span class="font-semibold text-[#305F8E]">Muhammad Farhan (Kelas VIII)</span>
              <span class="text-gray-400">Gayo Lues</span>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80" alt="Guru Berprestasi" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-amber-500 text-white font-bold text-[10px] rounded-full uppercase shadow">
              Prestasi Guru
            </span>
            <span class="absolute top-4 right-4 px-2.5 py-1 bg-black/60 backdrop-blur-md text-white font-semibold text-[10px] rounded-full">
              2025
            </span>
          </div>
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block">Penghargaan Pendidik</span>
            <h3 class="font-bold text-[#244a70] text-lg leading-snug">Guru Inovatif Pembelajaran Digital Kurikulum Merdeka</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Penghargaan dari Dinas Pendidikan Provinsi Aceh atas inovasi media pembelajaran berbasis e-learning interaktif.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
              <span class="font-semibold text-[#305F8E]">Siti Aminah, S.Pd.</span>
              <span class="text-gray-400">Provinsi Aceh</span>
            </div>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1517649763962-0c623266010b?auto=format&fit=crop&w=800&q=80" alt="O2SN Silat" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-[#305F8E] text-white font-bold text-[10px] rounded-full uppercase shadow">
              Tingkat Kabupaten
            </span>
            <span class="absolute top-4 right-4 px-2.5 py-1 bg-black/60 backdrop-blur-md text-white font-semibold text-[10px] rounded-full">
              2024
            </span>
          </div>
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-[#8ebb14] uppercase tracking-wider block">O2SN - Olahraga</span>
            <h3 class="font-bold text-[#244a70] text-lg leading-snug">Medali Emas O2SN Cabang Pencak Silat Putra</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Keberhasilan mempertahankan gelar juara bertahan tanding putra kategori SMP sederajat se-Kabupaten Gayo Lues.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
              <span class="font-semibold text-[#305F8E]">Rahmat Hidayat (Kelas IX)</span>
              <span class="text-gray-400">Gayo Lues</span>
            </div>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1526976668912-1a811878dd37?auto=format&fit=crop&w=800&q=80" alt="Pramuka Garuda" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-emerald-600 text-white font-bold text-[10px] rounded-full uppercase shadow">
              Tingkat Cabang
            </span>
            <span class="absolute top-4 right-4 px-2.5 py-1 bg-black/60 backdrop-blur-md text-white font-semibold text-[10px] rounded-full">
              2024
            </span>
          </div>
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Kepramukaan</span>
            <h3 class="font-bold text-[#244a70] text-lg leading-snug">Penyematkan Predikat Pramuka Penggalang Garuda</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Penghargaan tertinggi tingkatan Penggalang atas kecakapan khusus, kedisiplinan, dan kontribusi sosial kemasyarakatan.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
              <span class="font-semibold text-[#305F8E]">Regu Penggalang Inti</span>
              <span class="text-gray-400">Kwarcab Gayo Lues</span>
            </div>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80" alt="Kepala Sekolah Berprestasi" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-amber-500 text-white font-bold text-[10px] rounded-full uppercase shadow">
              Prestasi Tendik
            </span>
            <span class="absolute top-4 right-4 px-2.5 py-1 bg-black/60 backdrop-blur-md text-white font-semibold text-[10px] rounded-full">
              2024
            </span>
          </div>
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block">Manajerial Sekolah</span>
            <h3 class="font-bold text-[#244a70] text-lg leading-snug">Anugerah Kepemimpinan Sekolah Tangguh &amp; Asri</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Penghargaan tatakelola lingkungan sekolah hijau (Green School) dan efektivitas implementasi Kurikulum Merdeka.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
              <span class="font-semibold text-[#305F8E]">Kepala SMPN 1 Blang Pegayon</span>
              <span class="text-gray-400">Dinas Pendidikan</span>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Tabel Rekapitulasi Prestasi 3 Tahun Terakhir -->
  <section class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 reveal">
        <div>
          <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Rekapitulasi Resmi</span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">DAFTAR CAPAIAN PRESTASI 2024 - 2026</h2>
        </div>
        <p class="text-xs text-gray-500 max-w-md mt-2 md:mt-0">
          Data inventarisasi kejuaraan resmi yang diikuti oleh delegasi siswa maupun guru SMP Negeri 1 Blang Pegayon.
        </p>
      </div>

      <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden reveal">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-[#305F8E] text-white text-xs uppercase tracking-wider font-semibold">
                <th class="py-4 px-6">Tahun</th>
                <th class="py-4 px-6">Nama Peraih</th>
                <th class="py-4 px-6">Cabang / Ajangan Lomba</th>
                <th class="py-4 px-6">Tingkat</th>
                <th class="py-4 px-6">Capaian Juara</th>
                <th class="py-4 px-6">Guru Pembina</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#305F8E]">2026</td>
                <td class="py-4 px-6 font-semibold text-[#244a70]">Muhammad Farhan</td>
                <td class="py-4 px-6">OSN Matematika Terpadu</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md font-medium text-[10px]">Kabupaten</span></td>
                <td class="py-4 px-6 font-bold text-amber-600">Juara I</td>
                <td class="py-4 px-6 text-gray-500">Ahmad Rivaldi, M.Pd.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#305F8E]">2025</td>
                <td class="py-4 px-6 font-semibold text-[#244a70]">Tim Sanggar Tari</td>
                <td class="py-4 px-6">FLS2N - Tari Kreasi Saman Gayo</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-lime-100 text-[#8ebb14] rounded-md font-medium text-[10px]">Provinsi</span></td>
                <td class="py-4 px-6 font-bold text-amber-600">Juara I (Utama)</td>
                <td class="py-4 px-6 text-gray-500">Nuraini, S.Pd.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#305F8E]">2025</td>
                <td class="py-4 px-6 font-semibold text-[#244a70]">Cut Sarah Kirana</td>
                <td class="py-4 px-6">Lomba Pidato Bahasa Inggris</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md font-medium text-[10px]">Kabupaten</span></td>
                <td class="py-4 px-6 font-bold text-gray-600">Juara II</td>
                <td class="py-4 px-6 text-gray-500">Rahmad Hidayat, S.Pd.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#305F8E]">2025</td>
                <td class="py-4 px-6 font-semibold text-[#244a70]">Siti Aminah, S.Pd.</td>
                <td class="py-4 px-6">Anugerah Guru Inovatif Pembelajaran</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-lime-100 text-[#8ebb14] rounded-md font-medium text-[10px]">Provinsi</span></td>
                <td class="py-4 px-6 font-bold text-amber-600">Penghargaan Khusus</td>
                <td class="py-4 px-6 text-gray-500">Dinas Pendidikan Aceh</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#305F8E]">2024</td>
                <td class="py-4 px-6 font-semibold text-[#244a70]">Rahmat Hidayat</td>
                <td class="py-4 px-6">O2SN - Pencak Silat Tanding Putra</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md font-medium text-[10px]">Kabupaten</span></td>
                <td class="py-4 px-6 font-bold text-amber-600">Medali Emas</td>
                <td class="py-4 px-6 text-gray-500">Zulkifli, S.Pd. Kor</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#305F8E]">2024</td>
                <td class="py-4 px-6 font-semibold text-[#244a70]">Tim Regu Penggalang</td>
                <td class="py-4 px-6">Lomba Tingkat III Kepramukaan (LT-III)</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-purple-100 text-purple-700 rounded-md font-medium text-[10px]">Cabang</span></td>
                <td class="py-4 px-6 font-bold text-amber-600">Juara Umum II</td>
                <td class="py-4 px-6 text-gray-500">Tim Pembina Pramuka</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#305F8E]">2024</td>
                <td class="py-4 px-6 font-semibold text-[#244a70]">Tengku Muhammad, S.Ag.</td>
                <td class="py-4 px-6">Lomba Musabaqah Tilawatil Qur'an Guru</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md font-medium text-[10px]">Kabupaten</span></td>
                <td class="py-4 px-6 font-bold text-amber-600">Juara I</td>
                <td class="py-4 px-6 text-gray-500">Kemenag Gayo Lues</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>

  <!-- Hall of Fame / Tokoh Inspiratif -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Hall of Fame</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">FIGUR INSPIRATIF PEGAYON</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Spotlight Siswa -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between reveal">
          <div class="space-y-4">
            <div class="flex items-center gap-4">
              <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80" alt="Siswa Bintang" class="w-16 h-16 rounded-full object-cover border-2 border-[#305F8E]">
              <div>
                <h3 class="font-bold text-[#244a70] text-lg">Cut Nurhaliza</h3>
                <span class="text-xs text-[#8ebb14] font-semibold">Alumni &amp; Peraih Beasiswa Siswa Berprestasi</span>
              </div>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed italic">
              "Kedisiplinan serta bimbingan intensif dari guru-guru di SMPN 1 Blang Pegayon menjadi fondasi utama saya dalam meraih gelar juara olimpiade sains hingga melanjutkan studi jenjang unggulan."
            </p>
          </div>
          <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
            <span>Juara 1 OSN IPA Provinsi</span>
            <span class="font-bold text-[#305F8E]">Angkatan 2024</span>
          </div>
        </div>

        <!-- Spotlight Guru -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between reveal delay-100">
          <div class="space-y-4">
            <div class="flex items-center gap-4">
              <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=200&q=80" alt="Guru Bintang" class="w-16 h-16 rounded-full object-cover border-2 border-[#8ebb14]">
              <div>
                <h3 class="font-bold text-[#244a70] text-lg">Ibu Nuraini, S.Pd.</h3>
                <span class="text-xs text-[#305F8E] font-semibold">Guru Seni Budaya &amp; Pembina Sanggar</span>
              </div>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed italic">
              "Seni dan budaya Gayo adalah identitas kita. Melihat anak-anak tampil percaya diri di panggung besar nasional adalah kebanggaan terbesar seorang pendidik."
            </p>
          </div>
          <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
            <span>Pelatih Tari Saman Terbaik</span>
            <span class="font-bold text-[#8ebb14]">Masa Bakti 12 Tahun</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-10 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Apresiasi Sekolah</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">PERTANYAAN SEPUTAR PRESTASI</h2>
      </div>

      <div class="space-y-4 reveal">
        <div class="p-5 rounded-2xl bg-white border border-gray-100 shadow-sm">
          <h3 class="font-bold text-[#244a70] text-sm">Apakah sekolah memberikan beasiswa bagi siswa berprestasi?</h3>
          <p class="text-xs text-gray-500 font-light mt-2 leading-relaxed">
            Ya, sekolah menyediakan keringanan perlengkapan sekolah serta insentif apresiasi khusus bagi siswa yang berhasil meraih peringkat 3 besar tingkat kabupaten dan provinsi.
          </p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-gray-100 shadow-sm">
          <h3 class="font-bold text-[#244a70] text-sm">Bagaimana cara mengikuti seleksi tim olimpiade OSN sekolah?</h3>
          <p class="text-xs text-gray-500 font-light mt-2 leading-relaxed">
            Seleksi dibuka setiap awal semester ganjil melalui tes diagnostik minat bakat sains yang dikoordinasikan oleh Tim Pembina OSN sekolah.
          </p>
        </div>
      </div>
    </div>
  </section>
</x-layout>
