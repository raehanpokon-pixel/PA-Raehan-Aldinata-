<x-layout>
  <!-- Hero Banner Header Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-10 -left-10 w-96 h-96 rounded-full bg-[#D4FF33]/15 blur-[100px] animate-glow pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Profil</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Guru &amp; Tenaga Kependidikan</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4 drop-shadow-sm">
        GURU &amp; TENAGA KEPENDIDIKAN
      </h1>
      <p class="reveal delay-200 text-lg sm:text-xl text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed">
        Profil Dedikasi 36 Pendidik Profesional dan Tenaga Kependidikan Berpengalaman SMP Negeri 1 Blang Pegayon
      </p>
    </div>
  </section>

  <!-- Highlight Ringkasan Statistik Section -->
  <section class="py-12 bg-white relative z-20 -mt-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 sm:gap-6 bg-white p-6 sm:p-8 rounded-3xl shadow-xl border border-gray-100">
      <div class="text-center p-2 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">36</span>
        <span class="text-xs text-gray-500 font-medium">Total SDM Sekolah</span>
      </div>
      <div class="text-center p-2 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">28</span>
        <span class="text-xs text-gray-500 font-medium">Guru Mata Pelajaran</span>
      </div>
      <div class="text-center p-2 md:border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#8ebb14]">8</span>
        <span class="text-xs text-gray-500 font-medium">Tenaga Kependidikan</span>
      </div>
      <div class="text-center p-2 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">88%</span>
        <span class="text-xs text-gray-500 font-medium">Tersertifikasi Pendidik</span>
      </div>
      <div class="text-center p-2 col-span-2 md:col-span-1">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">1:14</span>
        <span class="text-xs text-gray-500 font-medium">Rasio Guru &amp; Siswa</span>
      </div>
    </div>
  </section>

  <!-- Kualifikasi Akademik & Kompetensi Section -->
  <section class="py-12 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center bg-[#f0f9ff] p-8 rounded-3xl border border-[#305F8E]/10">
        <div>
          <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Kualitas Sumber Daya Manusia</span>
          <h3 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight mb-3">SEBARAN KUALIFIKASI AKADEMIK</h3>
          <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-6">
            Seluruh tenaga pendidik di SMP Negeri 1 Blang Pegayon memiliki latar belakang pendidikan linier sesuai bidang keahlian dari perguruan tinggi terakreditasi, serta aktif mengikuti pelatihan peningkatan kompetensi berkelanjutan.
          </p>
          <div class="grid grid-cols-2 gap-4 text-xs font-semibold text-[#244a70]">
            <div class="flex items-center gap-2 bg-white p-3 rounded-xl border border-gray-100">
              <iconify-icon icon="solar:academic-cap-bold" class="text-xl text-[#305F8E]"></iconify-icon>
              <span>Magister (S2): 6 Guru (21%)</span>
            </div>
            <div class="flex items-center gap-2 bg-white p-3 rounded-xl border border-gray-100">
              <iconify-icon icon="solar:medal-ribbon-star-bold" class="text-xl text-[#8ebb14]"></iconify-icon>
              <span>Sarjana (S1): 22 Guru (79%)</span>
            </div>
          </div>
        </div>

        <!-- Progress Bars Competency -->
        <div class="space-y-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
          <div>
            <div class="flex justify-between text-xs font-bold text-[#244a70] mb-1">
              <span>Guru MIPA &amp; Teknologi</span>
              <span>8 Guru</span>
            </div>
            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full bg-[#305F8E] rounded-full" style="width: 85%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between text-xs font-bold text-[#244a70] mb-1">
              <span>Guru IPS, Bahasa &amp; Seni Budaya</span>
              <span>10 Guru</span>
            </div>
            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full bg-[#8ebb14] rounded-full" style="width: 90%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between text-xs font-bold text-[#244a70] mb-1">
              <span>Guru PAI, PPKn &amp; Bimbingan Konseling</span>
              <span>6 Guru</span>
            </div>
            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full bg-[#305F8E] rounded-full" style="width: 75%"></div>
            </div>
          </div>

          <div>
            <div class="flex justify-between text-xs font-bold text-[#244a70] mb-1">
              <span>Guru PJOK &amp; Prakarya</span>
              <span>4 Guru</span>
            </div>
            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full bg-[#8ebb14] rounded-full" style="width: 65%"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pimpinan Sekolah Utama Section -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-12 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Unsur Pimpinan</span>
        <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight">PIMPINAN SEKOLAH</h2>
        <div class="w-16 h-1.5 bg-[#D4FF33] rounded-full mx-auto mt-3"></div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Kepala Sekolah Card -->
        <div class="bg-white rounded-3xl overflow-hidden border-2 border-[#305F8E]/20 shadow-lg hover-lift reveal md:col-span-1">
          <div class="h-72 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80"
                 alt="Drs. H. Ahmad Rizal, M.Pd."
                 class="w-full h-full object-cover object-top">
            <div class="absolute inset-0 bg-gradient-to-t from-[#244a70] via-transparent to-transparent"></div>
            <span class="absolute bottom-4 left-4 px-3.5 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-xs rounded-full shadow">
              Kepala Sekolah
            </span>
          </div>
          <div class="p-6 space-y-3">
            <div>
              <span class="text-[11px] text-[#8ebb14] font-bold uppercase tracking-wider block">Pendidikan Agama Islam</span>
              <h3 class="font-bold text-[#244a70] text-xl">Drs. H. Ahmad Rizal, M.Pd.</h3>
              <p class="text-xs text-gray-400 font-light">NIP. 19680512 199403 1 004</p>
            </div>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              S2 Manajemen Pendidikan (Universitas Syiah Kuala). Berpengalaman lebih dari 25 tahun memimpin pengembangan mutu pendidikan di Gayo Lues.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
              <span class="inline-flex items-center gap-1 font-semibold text-emerald-600">
                <iconify-icon icon="solar:check-circle-bold" class="text-base"></iconify-icon>
                Pendidik Tersertifikasi
              </span>
              <span class="font-bold text-[#305F8E]">Pembina Utama Muda (IV/c)</span>
            </div>
          </div>
        </div>

        <!-- Wakasek 1 Card -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-72 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80"
                 alt="Iskandar, S.Pd., M.Si."
                 class="w-full h-full object-cover object-top">
            <div class="absolute inset-0 bg-gradient-to-t from-[#244a70] via-transparent to-transparent"></div>
            <span class="absolute bottom-4 left-4 px-3.5 py-1 bg-[#305F8E] text-white font-bold text-xs rounded-full shadow">
              Wakil Kepala Sekolah
            </span>
          </div>
          <div class="p-6 space-y-3">
            <div>
              <span class="text-[11px] text-[#8ebb14] font-bold uppercase tracking-wider block">Matematika &amp; Sains</span>
              <h3 class="font-bold text-[#244a70] text-xl">Iskandar, S.Pd., M.Si.</h3>
              <p class="text-xs text-gray-400 font-light">NIP. 19740815 200112 1 002</p>
            </div>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              S2 Magister Sains. Bertanggung jawab atas koordinasi program akademik harian, supervisi guru, dan inovasi kurikulum digital.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
              <span class="inline-flex items-center gap-1 font-semibold text-emerald-600">
                <iconify-icon icon="solar:check-circle-bold" class="text-base"></iconify-icon>
                Pendidik Tersertifikasi
              </span>
              <span class="font-bold text-[#305F8E]">Penata Tk. I (III/d)</span>
            </div>
          </div>
        </div>

        <!-- Kepala TU Card -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-72 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=800&q=80"
                 alt="Siti Rahmah, S.E."
                 class="w-full h-full object-cover object-top">
            <div class="absolute inset-0 bg-gradient-to-t from-[#244a70] via-transparent to-transparent"></div>
            <span class="absolute bottom-4 left-4 px-3.5 py-1 bg-[#305F8E] text-white font-bold text-xs rounded-full shadow">
              Kepala Tata Usaha
            </span>
          </div>
          <div class="p-6 space-y-3">
            <div>
              <span class="text-[11px] text-[#8ebb14] font-bold uppercase tracking-wider block">Ekonomi &amp; Administrasi</span>
              <h3 class="font-bold text-[#244a70] text-xl">Siti Rahmah, S.E.</h3>
              <p class="text-xs text-gray-400 font-light">NIP. 19810320 200801 2 015</p>
            </div>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              S1 Ekonomi Akuntansi. Mengkoordinasikan layanan administrasi kepegawaian, keuangan BOS, serta pengelolaan sarpras sekolah.
            </p>
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
              <span class="inline-flex items-center gap-1 font-semibold text-blue-600">
                <iconify-icon icon="solar:shield-check-bold" class="text-base"></iconify-icon>
                Tenaga Kependidikan
              </span>
              <span class="font-bold text-[#305F8E]">Penata (III/c)</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Filter & Search Interactive Section -->
  <section class="py-6 bg-gray-50 border-t border-b border-gray-200/60 sticky top-16 z-30 backdrop-blur-md bg-gray-50/90">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Filter Tabs -->
        <div class="flex flex-wrap justify-center gap-2 w-full md:w-auto">
          <button class="px-4 py-2 rounded-full bg-[#305F8E] text-white text-xs font-bold shadow-sm transition-all">
            Semua SDM (36)
          </button>
          <button class="px-4 py-2 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
            Guru MIPA
          </button>
          <button class="px-4 py-2 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
            Guru IPS &amp; Bahasa
          </button>
          <button class="px-4 py-2 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
            Agama &amp; Karakter
          </button>
          <button class="px-4 py-2 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
            Tenaga Kependidikan
          </button>
        </div>

        <!-- Search Input -->
        <div class="relative w-full md:w-80">
          <input type="text" placeholder="Cari nama guru, NIP, atau mata pelajaran..."
                 class="w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-full text-xs focus:outline-none focus:border-[#305F8E] focus:ring-2 focus:ring-[#305F8E]/20 transition-all">
          <iconify-icon icon="solar:magnifer-linear" class="absolute left-3.5 top-2.5 text-gray-400 text-base"></iconify-icon>
        </div>
      </div>
    </div>
  </section>

  <!-- Grid Dewan Guru Mata Pelajaran (8 Cards Detailed) -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-10 reveal flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
          <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Tenaga Pendidik</span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">DEWAN GURU MATA PELAJARAN</h2>
        </div>
        <span class="text-xs text-gray-500 font-light">Menampilkan 8 dari 28 Guru</span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Guru 1 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1580894732444-8ecded7900cd?auto=format&fit=crop&w=800&q=80"
                 alt="Mariani, S.Pd."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-amber-100 text-amber-800 font-bold text-[10px] rounded-full border border-amber-200">
              Wali Kelas IX-1
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">Bahasa Indonesia</span>
            <h3 class="font-bold text-[#244a70] text-base">Mariani, S.Pd.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19800210 200604 2 011</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S1 Pendidikan Bahasa &amp; Sastra Indonesia (Unsyiah). Koordinator Urusan Kurikulum.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PNS Gol. III/c</span>
            </div>
          </div>
        </div>

        <!-- Guru 2 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80"
                 alt="Rahmat Hidayat, S.Pd."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-blue-50 text-[#305F8E] font-bold text-[10px] rounded-full border border-blue-100">
              Wali Kelas VIII-1
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">IPA Terpadu &amp; Fisika</span>
            <h3 class="font-bold text-[#244a70] text-base">Rahmat Hidayat, S.Pd.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19850618 201001 1 018</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S1 Pendidikan Fisika (UIN Ar-Raniry). Koordinator Kesiswaan &amp; Pembimbing OSN IPA.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PNS Gol. III/b</span>
            </div>
          </div>
        </div>

        <!-- Guru 3 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=80"
                 alt="Budi Santoso, S.T., S.Pd."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-amber-100 text-amber-800 font-bold text-[10px] rounded-full border border-amber-200">
              Wali Kelas VII-1
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">Informatika / TIK</span>
            <h3 class="font-bold text-[#244a70] text-base">Budi Santoso, S.T.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19880412 201502 1 003</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S1 Teknik Informatika. Penanggung Jawab Laboratorium Komputer &amp; Koordinator Sarpras.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PPPK XI</span>
            </div>
          </div>
        </div>

        <!-- Guru 4 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-300">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=80"
                 alt="Nurfadilah, S.Ag."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-blue-50 text-[#305F8E] font-bold text-[10px] rounded-full border border-blue-100">
              Wali Kelas IX-2
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">Pendidikan Agama Islam</span>
            <h3 class="font-bold text-[#244a70] text-base">Nurfadilah, S.Ag.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19791105 200701 2 021</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S1 Pendidikan Agama Islam. Koordinator Humas &amp; Pembina Tahfidz Al-Qur'an.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PNS Gol. III/c</span>
            </div>
          </div>
        </div>

        <!-- Guru 5 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=80"
                 alt="M. Irfan, S.Pd."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-gray-100 text-gray-700 font-bold text-[10px] rounded-full border border-gray-200">
              Guru Penggerak
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">Bahasa Inggris</span>
            <h3 class="font-bold text-[#244a70] text-base">M. Irfan, S.Pd., M.Ed.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19900315 201903 1 009</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S2 Master of Education. Pembina English Club &amp; Pendamping Program Digital School.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PNS Gol. III/b</span>
            </div>
          </div>
        </div>

        <!-- Guru 6 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=800&q=80"
                 alt="Cut Nurul, S.Pd."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-amber-100 text-amber-800 font-bold text-[10px] rounded-full border border-amber-200">
              Wali Kelas VIII-2
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">IPS Terpadu</span>
            <h3 class="font-bold text-[#244a70] text-base">Cut Nurul Husna, S.Pd.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19910822 202012 2 014</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S1 Pendidikan Geografi. Pembimbing Lomba Sanggar Seni Kerawang Gayo &amp; Tari Saman.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PPPK IX</span>
            </div>
          </div>
        </div>

        <!-- Guru 7 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=800&q=80"
                 alt="Hasanuddin, S.Pd."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-blue-50 text-[#305F8E] font-bold text-[10px] rounded-full border border-blue-100">
              Pembina O2SN
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">PJOK / Olahraga</span>
            <h3 class="font-bold text-[#244a70] text-base">Hasanuddin, S.Pd.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19860211 201101 1 007</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S1 Penjaskesrek. Pelatih Ekstrakurikuler Bola Voli, Futsal, dan Atletik Sekolah.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PNS Gol. III/c</span>
            </div>
          </div>
        </div>

        <!-- Guru 8 -->
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-300">
          <div class="h-56 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?auto=format&fit=crop&w=800&q=80"
                 alt="Siti Aisyah, S.Psi."
                 class="w-full h-full object-cover object-top">
            <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full">
              Konselor Sekolah
            </span>
          </div>
          <div class="p-5 space-y-2">
            <span class="text-[10px] text-[#8ebb14] font-bold uppercase tracking-wider block">Bimbingan Konseling (BK)</span>
            <h3 class="font-bold text-[#244a70] text-base">Siti Aisyah, S.Psi.</h3>
            <p class="text-[11px] text-gray-400 font-light">NIP. 19930510 202203 2 008</p>
            <p class="text-xs text-gray-500 font-light leading-relaxed pt-1 border-t border-gray-50">
              S1 Psikologi Pendidikan. Pendamping Karakter Siswa, Bimbingan Minat Bakat, &amp; Konseling Orang Tua.
            </p>
            <div class="pt-2 flex items-center justify-between text-[11px] text-emerald-700 font-medium">
              <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                Sertifikasi Guru
              </span>
              <span class="text-gray-400">PPPK IX</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination / Load More Button -->
      <div class="mt-12 text-center">
        <button class="px-8 py-3 bg-[#305F8E] hover:bg-[#244a70] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md inline-flex items-center gap-2">
          <span>Tampilkan Seluruh 28 Guru</span>
          <iconify-icon icon="solar:alt-arrow-down-bold"></iconify-icon>
        </button>
      </div>
    </div>
  </section>

  <!-- Section Tenaga Kependidikan / Staf TU Detail Grid -->
  <section class="py-16 bg-[#f0f9ff] border-t border-b border-[#305F8E]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-10 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Pendukung Operasional &amp; Layanan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">STAF TENAGA KEPENDIDIKAN</h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Staf 1 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift flex items-start gap-4 reveal">
          <div class="w-14 h-14 rounded-2xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
            <iconify-icon icon="solar:laptop-bold" class="text-3xl"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold px-2.5 py-0.5 bg-blue-50 text-[#305F8E] rounded-full uppercase">Operator Dapodik &amp; ANBK</span>
            <h4 class="font-bold text-[#244a70] text-base mt-1.5">Muhammad Fahmi, A.Md.</h4>
            <p class="text-xs text-gray-500 font-light mt-0.5">Pengelola Data Pokok Pendidikan &amp; Evaluasi Digital</p>
            <span class="inline-block mt-2 text-[11px] text-gray-400">Kontak: dapodik@smpn1blangpegayon.sch.id</span>
          </div>
        </div>

        <!-- Staf 2 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift flex items-start gap-4 reveal delay-100">
          <div class="w-14 h-14 rounded-2xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
            <iconify-icon icon="solar:library-bold" class="text-3xl"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold px-2.5 py-0.5 bg-blue-50 text-[#305F8E] rounded-full uppercase">Kepala Perpustakaan</span>
            <h4 class="font-bold text-[#244a70] text-base mt-1.5">Nurkhadijah, S.IP.</h4>
            <p class="text-xs text-gray-500 font-light mt-0.5">S1 Ilmu Perpustakaan. Pengelola Literasi &amp; E-Library</p>
            <span class="inline-block mt-2 text-[11px] text-gray-400">Kontak: perpus@smpn1blangpegayon.sch.id</span>
          </div>
        </div>

        <!-- Staf 3 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift flex items-start gap-4 reveal delay-200">
          <div class="w-14 h-14 rounded-2xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
            <iconify-icon icon="solar:test-tube-bold" class="text-3xl"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold px-2.5 py-0.5 bg-blue-50 text-[#305F8E] rounded-full uppercase">Laboran IPA &amp; Komputer</span>
            <h4 class="font-bold text-[#244a70] text-base mt-1.5">Rizal Afandi, S.Si.</h4>
            <p class="text-xs text-gray-500 font-light mt-0.5">S1 Biologi. Penanggung Jawab Alat Praktikum &amp; Perangkat TIK</p>
            <span class="inline-block mt-2 text-[11px] text-gray-400">Pengelola Lab Sains &amp; Komputer</span>
          </div>
        </div>

        <!-- Staf 4 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift flex items-start gap-4 reveal">
          <div class="w-14 h-14 rounded-2xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
            <iconify-icon icon="solar:card-send-bold" class="text-3xl"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold px-2.5 py-0.5 bg-blue-50 text-[#305F8E] rounded-full uppercase">Administrasi Keuangan</span>
            <h4 class="font-bold text-[#244a70] text-base mt-1.5">Marlina, A.Md.Ak.</h4>
            <p class="text-xs text-gray-500 font-light mt-0.5">Pengelola Pelaporan Keuangan BOS &amp; Administrasi Siswa</p>
            <span class="inline-block mt-2 text-[11px] text-gray-400">Layanan Keuangan Sekolah</span>
          </div>
        </div>

        <!-- Staf 5 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift flex items-start gap-4 reveal delay-100">
          <div class="w-14 h-14 rounded-2xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
            <iconify-icon icon="solar:shield-keyhole-bold" class="text-3xl"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold px-2.5 py-0.5 bg-blue-50 text-[#305F8E] rounded-full uppercase">Keamanan &amp; Ketertiban</span>
            <h4 class="font-bold text-[#244a70] text-base mt-1.5">Aman Firdaus</h4>
            <p class="text-xs text-gray-500 font-light mt-0.5">Petugas Keamanan Lingkungan Sekolah &amp; Akses Gerbang</p>
            <span class="inline-block mt-2 text-[11px] text-gray-400">Petugas Keamanan (Satpam)</span>
          </div>
        </div>

        <!-- Staf 6 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift flex items-start gap-4 reveal delay-200">
          <div class="w-14 h-14 rounded-2xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
            <iconify-icon icon="solar:leaf-bold" class="text-3xl"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold px-2.5 py-0.5 bg-blue-50 text-[#305F8E] rounded-full uppercase">Kebersihan &amp; Lingkungan</span>
            <h4 class="font-bold text-[#244a70] text-base mt-1.5">Suryadi &amp; Tim</h4>
            <p class="text-xs text-gray-500 font-light mt-0.5">Tim Kebersihan, Sanitas Taman, &amp; Perawatan Fasilitas</p>
            <span class="inline-block mt-2 text-[11px] text-gray-400">Petugas Kebersihan Lingkungan</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Schedule / Layanan Konsultasi Orang Tua Section -->
  <section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-gradient-to-br from-[#244a70] to-[#305F8E] text-white rounded-3xl p-8 sm:p-10 shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
          <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-[260px] text-white"></iconify-icon>
        </div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div class="lg:col-span-7 space-y-4">
            <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-xs rounded-full uppercase tracking-wider inline-block">
              Layanan Komunikasi Orang Tua
            </span>
            <h3 class="font-bebas text-3xl sm:text-4xl text-white tracking-wide">
              JADWAL KONSULTASI WALI KELAS &amp; GURU BK
            </h3>
            <p class="text-xs sm:text-sm text-blue-100 font-light leading-relaxed">
              Kami menyediakan waktu khusus bagi orang tua/wali murid untuk berkonsultasi mengenai perkembangan akademik, kedisiplinan, serta bakat minat putra-putri Anda.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 text-xs">
              <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-md">
                <span class="font-bold text-[#D4FF33] block mb-1">Hari Konsultasi Rutin:</span>
                <p class="text-blue-100">Jumat &amp; Sabtu (Pukul 09.00 - 11.30 WIB)</p>
              </div>
              <div class="p-4 rounded-xl bg-white/10 border border-white/10 backdrop-blur-md">
                <span class="font-bold text-[#D4FF33] block mb-1">Lokasi Pertemuan:</span>
                <p class="text-blue-100">Ruang BK / Ruang Tamu Sekretariat Sekolah</p>
              </div>
            </div>
          </div>

          <div class="lg:col-span-5 text-center lg:text-right">
            <a href="#kontak" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-[#D4FF33] text-[#305F8E] font-bold rounded-xl hover:bg-[#ccee22] transition-all shadow-xl uppercase tracking-wider text-xs sm:text-sm">
              <iconify-icon icon="solar:calendar-add-bold" class="text-xl"></iconify-icon>
              <span>Buat Janji Temu Konsultasi</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner Section -->
  <section class="py-20 bg-[#305F8E] text-center text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="reveal max-w-4xl mx-auto px-4 relative z-10">
      <h2 class="font-bebas text-4xl sm:text-5xl md:text-6xl mb-6 leading-tight tracking-wide">
        Ingin Bergabung Atau Menghubungi Layanan Sekolah Kami?
      </h2>
      <p class="text-blue-100 text-base sm:text-lg mb-8 font-light max-w-2xl mx-auto">
        Kunjungi lokasi sekolah kami atau tanyakan info penerimaan peserta didik baru langsung kepada staf panitia PPDB.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="#kontak" class="pulse-btn px-8 py-4 bg-[#D4FF33] text-[#305F8E] font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl uppercase tracking-wide text-sm sm:text-base">
          Hubungi Sekretariat
        </a>
        <a href="#struktur" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-lg border border-white/20 transition-all uppercase tracking-wide text-sm sm:text-base backdrop-blur-md">
          Lihat Struktur Organisasi
        </a>
      </div>
    </div>
  </section>
</x-layout>
