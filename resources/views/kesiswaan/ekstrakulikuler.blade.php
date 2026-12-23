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
        <span>Kesiswaan</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Ekstrakurikuler</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        EKSTRAKURIKULER &amp; KESISWAAN
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed mb-8">
        Wadah Pembentukan Karakter, Minat, Talent, dan Potensi Kepemimpinan Siswa SMP Negeri 1 Blang Pegayon di Luar Jam Pembelajaran Formal.
      </p>

      <!-- Quick Action CTA -->
      <div class="reveal delay-300 flex flex-wrap justify-center gap-4">
        <a href="#pendaftaran" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
          <iconify-icon icon="solar:pen-new-square-bold" class="text-lg"></iconify-icon>
          Daftar Ekskul Online
        </a>
        <a href="#jadwal" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white border border-white/30 font-bold text-xs sm:text-sm rounded-xl hover:bg-white/20 transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:calendar-bold" class="text-lg"></iconify-icon>
          Lihat Jadwal Latihan
        </a>
      </div>
    </div>
  </section>

  <!-- Highlight Summary Cards -->
  <section class="py-8 bg-white relative z-20 -mt-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 bg-white p-6 rounded-3xl shadow-xl border border-gray-100">
      <div class="flex items-center gap-4 p-2 border-r border-gray-100">
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#305F8E] flex items-center justify-center text-2xl shrink-0">
          <iconify-icon icon="solar:stars-bold"></iconify-icon>
        </div>
        <div>
          <span class="block font-bebas text-3xl text-[#244a70]">12 Pilihan</span>
          <span class="text-xs text-gray-500 font-medium">Klub &amp; Ekstrakurikuler</span>
        </div>
      </div>

      <div class="flex items-center gap-4 p-2 lg:border-r border-gray-100">
        <div class="w-12 h-12 rounded-2xl bg-lime-50 text-[#8ebb14] flex items-center justify-center text-2xl shrink-0">
          <iconify-icon icon="solar:users-group-two-rounded-bold"></iconify-icon>
        </div>
        <div>
          <span class="block font-bebas text-3xl text-[#244a70]">350+</span>
          <span class="text-xs text-gray-500 font-medium">Siswa Aktif Terdaftar</span>
        </div>
      </div>

      <div class="flex items-center gap-4 p-2 border-r border-gray-100">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shrink-0">
          <iconify-icon icon="solar:cup-first-bold"></iconify-icon>
        </div>
        <div>
          <span class="block font-bebas text-3xl text-[#244a70]">25+ Trofi</span>
          <span class="text-xs text-gray-500 font-medium">Capaian Tahun Ini</span>
        </div>
      </div>

      <div class="flex items-center gap-4 p-2">
        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl shrink-0">
          <iconify-icon icon="solar:user-speak-bold"></iconify-icon>
        </div>
        <div>
          <span class="block font-bebas text-3xl text-[#244a70]">12 Pembina</span>
          <span class="text-xs text-gray-500 font-medium">Guru &amp; Pelatih Ahli</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Filter & Galeri Ekskul -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-10 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Pilihan Kegiatan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">JELAJAHI EKSTRAKURIKULER</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Setiap siswa wajib mengikuti minimal 1 ekstrakurikuler wajib (Pramuka) dan diperbolehkan memilih maksimal 2 ekstrakurikuler pilihan.
        </p>
      </div>

      <!-- Filter Buttons -->
      <div class="flex flex-wrap justify-center gap-2 mb-12 reveal">
        <button class="px-5 py-2.5 rounded-full bg-[#305F8E] text-white text-xs font-bold shadow-sm">
          Semua Kegiatan
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Wajib &amp; Kepramukaan
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Seni &amp; Kebudayaan Gayo
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Olahraga &amp; Bela Diri
        </button>
        <button class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Sains &amp; Keagamaan
        </button>
      </div>

      <!-- Grid Cards Ekskul -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        <!-- Ekskul 1: Pramuka -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1526976668912-1a811878dd37?auto=format&fit=crop&w=800&q=80" alt="Pramuka Penggalang" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-amber-500 text-white font-bold text-[10px] rounded-full uppercase shadow">
              Wajib Sekolah
            </span>
            <div class="absolute bottom-3 right-3 px-3 py-1 bg-black/60 backdrop-blur-md text-white font-medium text-[10px] rounded-full flex items-center gap-1">
              <iconify-icon icon="solar:clock-circle-bold" class="text-xs text-[#D4FF33]"></iconify-icon>
              Jumat, 14.00 WIB
            </div>
          </div>
          <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold text-[#305F8E] uppercase tracking-wider">Gudep 01.005 - 01.006</span>
              <span class="text-xs text-gray-400 font-medium">120 Anggota</span>
            </div>
            <h3 class="font-bold text-[#244a70] text-xl">Pramuka Penggalang</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Melatih kemandirian, kedisiplinan, keterampilan kepanduan, pertolongan pertama, serta kepemimpinan lapangan.
            </p>
            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Pembina:</span>
                <span class="font-semibold text-[#244a70]">Bapak Zulkifli, S.Pd.</span>
              </div>
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Lokasi:</span>
                <span class="font-semibold text-[#244a70]">Lapangan Utama Sekolah</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Ekskul 2: Sanggar Seni Tari Saman -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=800&q=80" alt="Seni Tari Saman Gayo" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-[#8ebb14] text-white font-bold text-[10px] rounded-full uppercase shadow">
              Seni &amp; Budaya
            </span>
            <div class="absolute bottom-3 right-3 px-3 py-1 bg-black/60 backdrop-blur-md text-white font-medium text-[10px] rounded-full flex items-center gap-1">
              <iconify-icon icon="solar:clock-circle-bold" class="text-xs text-[#D4FF33]"></iconify-icon>
              Sabtu, 09.00 WIB
            </div>
          </div>
          <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold text-[#8ebb14] uppercase tracking-wider">Sanggar Pegayon</span>
              <span class="text-xs text-gray-400 font-medium">45 Anggota</span>
            </div>
            <h3 class="font-bold text-[#244a70] text-xl">Seni Tari Saman &amp; Didong</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Pelestarian seni budaya kebanggaan tanah Gayo, melatih kekompakan ritme, vokal, irama, dan performa panggung.
            </p>
            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Pembina:</span>
                <span class="font-semibold text-[#244a70]">Ibu Nuraini, S.Pd.</span>
              </div>
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Lokasi:</span>
                <span class="font-semibold text-[#244a70]">Sanggar Seni &amp; Aula</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Ekskul 3: Pencak Silat -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1517649763962-0c623266010b?auto=format&fit=crop&w=800&q=80" alt="Pencak Silat" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-red-600 text-white font-bold text-[10px] rounded-full uppercase shadow">
              Bela Diri
            </span>
            <div class="absolute bottom-3 right-3 px-3 py-1 bg-black/60 backdrop-blur-md text-white font-medium text-[10px] rounded-full flex items-center gap-1">
              <iconify-icon icon="solar:clock-circle-bold" class="text-xs text-[#D4FF33]"></iconify-icon>
              Kamis, 15.30 WIB
            </div>
          </div>
          <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold text-red-600 uppercase tracking-wider">Merpati Putih</span>
              <span class="text-xs text-gray-400 font-medium">35 Anggota</span>
            </div>
            <h3 class="font-bold text-[#244a70] text-xl">Pencak Silat Tradisional</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Olah fisik dan mental melalui seni bela diri pencak silat, persiapan kejuaraan O2SN, serta pembentukan ketahanan tubuh.
            </p>
            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Pelatih:</span>
                <span class="font-semibold text-[#244a70]">Pelatih Pengcab IPSI</span>
              </div>
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Lokasi:</span>
                <span class="font-semibold text-[#244a70]">Halaman Serbaguna</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Ekskul 4: Club Sepak Bola & Futsal -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=800&q=80" alt="Sepak Bola dan Futsal" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-[#305F8E] text-white font-bold text-[10px] rounded-full uppercase shadow">
              Olahraga
            </span>
            <div class="absolute bottom-3 right-3 px-3 py-1 bg-black/60 backdrop-blur-md text-white font-medium text-[10px] rounded-full flex items-center gap-1">
              <iconify-icon icon="solar:clock-circle-bold" class="text-xs text-[#D4FF33]"></iconify-icon>
              Selasa &amp; Sabtu, 15.30 WIB
            </div>
          </div>
          <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold text-[#305F8E] uppercase tracking-wider">Klub Pegayon FC</span>
              <span class="text-xs text-gray-400 font-medium">50 Anggota</span>
            </div>
            <h3 class="font-bold text-[#244a70] text-xl">Sepak Bola &amp; Futsal</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Pengembangan taktik permainan, stamina fisik, kerjasama tim, dan keikutsertaan turnamen tingkat kabupaten.
            </p>
            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Pembina:</span>
                <span class="font-semibold text-[#244a70]">Bapak Rahmad Hidayat, S.Pd.</span>
              </div>
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Lokasi:</span>
                <span class="font-semibold text-[#244a70]">Lapangan Olahraga</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Ekskul 5: Science Club (KSR & OSN) -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=800&q=80" alt="Science Club OSN" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-purple-600 text-white font-bold text-[10px] rounded-full uppercase shadow">
              Sains &amp; Akademik
            </span>
            <div class="absolute bottom-3 right-3 px-3 py-1 bg-black/60 backdrop-blur-md text-white font-medium text-[10px] rounded-full flex items-center gap-1">
              <iconify-icon icon="solar:clock-circle-bold" class="text-xs text-[#D4FF33]"></iconify-icon>
              Rabu, 14.30 WIB
            </div>
          </div>
          <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold text-purple-600 uppercase tracking-wider">OSN Club</span>
              <span class="text-xs text-gray-400 font-medium">25 Anggota</span>
            </div>
            <h3 class="font-bold text-[#244a70] text-xl">Klub Sains &amp; Matematika</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Bimbingan khusus eksperimen laboratorium, bedah soal kompetisi sains, serta persiapan OSN Matematika, IPA, dan IPS.
            </p>
            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Pembina:</span>
                <span class="font-semibold text-[#244a70]">Ibu Cut Nurhaliza, S.Si.</span>
              </div>
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Lokasi:</span>
                <span class="font-semibold text-[#244a70]">Laboratorium IPA</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Ekskul 6: Rohani Islam (Rohis) & Tilawah -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-56 relative bg-gray-200 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1585036156171-384164a8c675?auto=format&fit=crop&w=800&q=80" alt="Rohis dan Tilawah Quran" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 bg-emerald-600 text-white font-bold text-[10px] rounded-full uppercase shadow">
              Keagamaan
            </span>
            <div class="absolute bottom-3 right-3 px-3 py-1 bg-black/60 backdrop-blur-md text-white font-medium text-[10px] rounded-full flex items-center gap-1">
              <iconify-icon icon="solar:clock-circle-bold" class="text-xs text-[#D4FF33]"></iconify-icon>
              Jumat, 11.00 WIB
            </div>
          </div>
          <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Klub Kerohanian</span>
              <span class="text-xs text-gray-400 font-medium">40 Anggota</span>
            </div>
            <h3 class="font-bold text-[#244a70] text-xl">Rohis &amp; Seni Tilawatil Qur'an</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Pendalaman tajwid Al-Qur'an, seni seni kaligrafi, ceramah singkat (da'i remaja), dan pengelolaan peringatan hari besar Islam.
            </p>
            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Pembina:</span>
                <span class="font-semibold text-[#244a70]">Bapak Tengku Muhammad, S.Ag.</span>
              </div>
              <div class="flex items-center justify-between text-gray-600">
                <span class="text-gray-400">Lokasi:</span>
                <span class="font-semibold text-[#244a70]">Musholla Al-Ikhlas</span>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Table Jadwal Lengkap Ekstrakurikuler -->
  <section id="jadwal" class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 reveal">
        <div>
          <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Jadwal Latihan Mingguan</span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">TIMETABLE EKSTRAKURIKULER</h2>
        </div>
        <p class="text-xs text-gray-500 max-w-md mt-2 md:mt-0">
          Setiap kegiatan berlangsung seusai jam KBM reguler. Siswa diimbau mengenakan pakaian seragam/olahraga yang sesuai.
        </p>
      </div>

      <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden reveal">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-[#305F8E] text-white text-xs uppercase tracking-wider font-semibold">
                <th class="py-4 px-6">Nama Ekstrakurikuler</th>
                <th class="py-4 px-6">Kategori</th>
                <th class="py-4 px-6">Hari Latihan</th>
                <th class="py-4 px-6">Waktu</th>
                <th class="py-4 px-6">Lokasi</th>
                <th class="py-4 px-6">Pembina / Pelatih</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Pramuka Penggalang</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded-md font-medium text-[10px]">Wajib</span></td>
                <td class="py-4 px-6 font-semibold">Jumat</td>
                <td class="py-4 px-6">14.00 - 16.30 WIB</td>
                <td class="py-4 px-6">Lapangan Utama</td>
                <td class="py-4 px-6 text-gray-500">Bapak Zulkifli, S.Pd.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Seni Tari Saman &amp; Didong</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-lime-100 text-[#8ebb14] rounded-md font-medium text-[10px]">Seni Budaya</span></td>
                <td class="py-4 px-6 font-semibold">Sabtu</td>
                <td class="py-4 px-6">09.00 - 11.30 WIB</td>
                <td class="py-4 px-6">Sanggar Seni</td>
                <td class="py-4 px-6 text-gray-500">Ibu Nuraini, S.Pd.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Pencak Silat</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-md font-medium text-[10px]">Bela Diri</span></td>
                <td class="py-4 px-6 font-semibold">Kamis</td>
                <td class="py-4 px-6">15.30 - 17.00 WIB</td>
                <td class="py-4 px-6">Halaman Serbaguna</td>
                <td class="py-4 px-6 text-gray-500">Pelatih IPSI</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Sepak Bola &amp; Futsal</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md font-medium text-[10px]">Olahraga</span></td>
                <td class="py-4 px-6 font-semibold">Selasa &amp; Sabtu</td>
                <td class="py-4 px-6">15.30 - 17.00 WIB</td>
                <td class="py-4 px-6">Lapangan Olahraga</td>
                <td class="py-4 px-6 text-gray-500">Bapak Rahmad Hidayat, S.Pd.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Klub Sains &amp; OSN</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-purple-100 text-purple-700 rounded-md font-medium text-[10px]">Akademik</span></td>
                <td class="py-4 px-6 font-semibold">Rabu</td>
                <td class="py-4 px-6">14.30 - 16.00 WIB</td>
                <td class="py-4 px-6">Lab IPA</td>
                <td class="py-4 px-6 text-gray-500">Ibu Cut Nurhaliza, S.Si.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Rohis &amp; Tilawatil Qur'an</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-md font-medium text-[10px]">Keagamaan</span></td>
                <td class="py-4 px-6 font-semibold">Jumat</td>
                <td class="py-4 px-6">11.00 - 12.00 WIB</td>
                <td class="py-4 px-6">Musholla Sekolah</td>
                <td class="py-4 px-6 text-gray-500">Bapak Tengku Muhammad, S.Ag.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Volly Ball &amp; Atletik</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md font-medium text-[10px]">Olahraga</span></td>
                <td class="py-4 px-6 font-semibold">Rabu</td>
                <td class="py-4 px-6">15.30 - 17.00 WIB</td>
                <td class="py-4 px-6">Lapangan Volly</td>
                <td class="py-4 px-6 text-gray-500">Bapak Ahmad Rivaldi, M.Pd.</td>
              </tr>
              <tr class="hover:bg-blue-50/40 transition-colors">
                <td class="py-4 px-6 font-bold text-[#244a70]">Klub Jurnalistik &amp; Media Sekolah</td>
                <td class="py-4 px-6"><span class="px-2.5 py-1 bg-indigo-100 text-indigo-700 rounded-md font-medium text-[10px]">Literasi</span></td>
                <td class="py-4 px-6 font-semibold">Senin</td>
                <td class="py-4 px-6">14.30 - 16.00 WIB</td>
                <td class="py-4 px-6">Ruang Perpustakaan</td>
                <td class="py-4 px-6 text-gray-500">Ibu Siti Aminah, S.Pd.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>

  <!-- Section Form Pendaftaran Ekskul Online -->
  <section id="pendaftaran" class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="bg-white p-8 sm:p-10 rounded-3xl border border-gray-100 shadow-xl reveal">
        <div class="text-center mb-8">
          <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Formulir Pendaftaran</span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">GABUNG EKSTRAKURIKULER</h2>
          <p class="text-xs sm:text-sm text-gray-500 font-light mt-1">
            Isi formulir di bawah ini untuk mendaftarkan diri pada kegiatan ekstrakurikuler semester ini.
          </p>
        </div>

        <form action="{{ route('ekstrakulikuler.store') }}" method="POST" class="space-y-6">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Nama Lengkap -->
            <div>
              <label class="block text-xs font-bold text-[#244a70] mb-2">Nama Lengkap Siswa *</label>
              <input type="text" name="student_name" required placeholder="Masukkan nama lengkap" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#305F8E] transition-all">
            </div>

            <!-- NISN / NIS -->
            <div>
              <label class="block text-xs font-bold text-[#244a70] mb-2">NISN / Nomor Induk Siswa *</label>
              <input type="text" name="nisn" required placeholder="Contoh: 0081234567" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#305F8E] transition-all">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Kelas -->
            <div>
              <label class="block text-xs font-bold text-[#244a70] mb-2">Tingkat Kelas *</label>
              <select name="class_name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#305F8E] transition-all bg-white">
                <option value="">-- Pilih Kelas --</option>
                <option value="VII-1">Kelas VII-1</option>
                <option value="VII-2">Kelas VII-2</option>
                <option value="VIII-1">Kelas VIII-1</option>
                <option value="VIII-2">Kelas VIII-2</option>
                <option value="IX-1">Kelas IX-1</option>
                <option value="IX-2">Kelas IX-2</option>
              </select>
            </div>

            <!-- No WhatsApp Orang Tua -->
            <div>
              <label class="block text-xs font-bold text-[#244a70] mb-2">No. WhatsApp Orang Tua / Wali *</label>
              <input type="tel" name="parent_phone" required placeholder="08xxxxxxxxxx" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#305F8E] transition-all">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Pilihan Ekskul 1 -->
            <div>
              <label class="block text-xs font-bold text-[#244a70] mb-2">Pilihan Utama Ekstrakurikuler *</label>
              <select name="first_choice" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#305F8E] transition-all bg-white">
                <option value="">-- Pilih Ekskul Utama --</option>
                <option value="saman">Seni Tari Saman &amp; Didong</option>
                <option value="silat">Pencak Silat</option>
                <option value="futsal">Sepak Bola &amp; Futsal</option>
                <option value="sains">Klub Sains &amp; OSN</option>
                <option value="rohis">Rohis &amp; Tilawatil Qur'an</option>
                <option value="volly">Volly Ball &amp; Atletik</option>
                <option value="jurnalistik">Klub Jurnalistik &amp; Media</option>
              </select>
            </div>

            <!-- Pilihan Ekskul 2 -->
            <div>
              <label class="block text-xs font-bold text-[#244a70] mb-2">Pilihan Cadangan (Opsional)</label>
              <select name="second_choice" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#305F8E] transition-all bg-white">
                <option value="">-- Pilih Ekskul Cadangan --</option>
                <option value="saman">Seni Tari Saman &amp; Didong</option>
                <option value="silat">Pencak Silat</option>
                <option value="futsal">Sepak Bola &amp; Futsal</option>
                <option value="sains">Klub Sains &amp; OSN</option>
                <option value="rohis">Rohis &amp; Tilawatil Qur'an</option>
                <option value="volly">Volly Ball &amp; Atletik</option>
                <option value="jurnalistik">Klub Jurnalistik &amp; Media</option>
              </select>
            </div>
          </div>

          <!-- Alasan Memilih -->
          <div>
            <label class="block text-xs font-bold text-[#244a70] mb-2">Alasan &amp; Motivasi Memilih Kegiatan</label>
            <textarea name="motivation" rows="3" placeholder="Tuliskan pengalaman atau motivasi kamu..." class="w-full px-4 py-3 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#305F8E] transition-all"></textarea>
          </div>

          <!-- Checkbox Persetujuan -->
          <div class="flex items-start gap-3 pt-2">
            <input type="checkbox" id="persetujuan" name="agreement" value="1" required class="mt-1 rounded text-[#305F8E] focus:ring-0">
            <label for="persetujuan" class="text-xs text-gray-500 font-light leading-snug">
              Saya berjanji akan mengikuti seluruh jadwal latihan ekstrakurikuler dengan disiplin dan menjaga nama baik sekolah.
            </label>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="w-full py-4 bg-[#305F8E] hover:bg-[#244a70] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
            <iconify-icon icon="solar:plain-bold" class="text-base"></iconify-icon>
            Kirim Pendaftaran Sekarang
          </button>
        </form>
      </div>

    </div>
  </section>

  <!-- FAQ Section Accordion -->
  <section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center mb-12 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Pertanyaan Umum</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">INFORMASI &amp; FAQ EKSKUL</h2>
      </div>

      <div class="space-y-4 reveal">

        <!-- FAQ 1 -->
        <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100">
          <h3 class="font-bold text-[#244a70] text-sm flex items-center justify-between cursor-pointer">
            <span>Apakah ekstrakurikuler Pramuka wajib bagi seluruh siswa?</span>
            <iconify-icon icon="solar:alt-arrow-down-bold" class="text-xs text-gray-400"></iconify-icon>
          </h3>
          <p class="text-xs text-gray-500 font-light mt-3 leading-relaxed">
            Ya, sesuai dengan arahan kurikulum nasional, Ekstrakurikuler Pramuka merupakan ekstrakurikuler wajib bagi seluruh siswa kelas VII, VIII, dan IX SMP Negeri 1 Blang Pegayon.
          </p>
        </div>

        <!-- FAQ 2 -->
        <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100">
          <h3 class="font-bold text-[#244a70] text-sm flex items-center justify-between cursor-pointer">
            <span>Berapa maksimal ekstrakurikuler pilihan yang bisa diikuti?</span>
            <iconify-icon icon="solar:alt-arrow-down-bold" class="text-xs text-gray-400"></iconify-icon>
          </h3>
          <p class="text-xs text-gray-500 font-light mt-3 leading-relaxed">
            Siswa diperbolehkan memilih maksimal 2 ekstrakurikuler pilihan, dengan catatan jadwal latihan tidak saling berbenturan dan tidak mengganggu waktu belajar utama.
          </p>
        </div>

        <!-- FAQ 3 -->
        <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100">
          <h3 class="font-bold text-[#244a70] text-sm flex items-center justify-between cursor-pointer">
            <span>Apakah ada biaya pendaftaran atau iuran bulanan?</span>
            <iconify-icon icon="solar:alt-arrow-down-bold" class="text-xs text-gray-400"></iconify-icon>
          </h3>
          <p class="text-xs text-gray-500 font-light mt-3 leading-relaxed">
            Seluruh kegiatan ekstrakurikuler di SMP Negeri 1 Blang Pegayon tidak dipungut biaya pendaftaran (gratis) karena didukung oleh dana operasional sekolah.
          </p>
        </div>

        <!-- FAQ 4 -->
        <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100">
          <h3 class="font-bold text-[#244a70] text-sm flex items-center justify-between cursor-pointer">
            <span>Bagaimana jika jadwal latihan berbenturan dengan les atau keperluan pribadi?</span>
            <iconify-icon icon="solar:alt-arrow-down-bold" class="text-xs text-gray-400"></iconify-icon>
          </h3>
          <p class="text-xs text-gray-500 font-light mt-3 leading-relaxed">
            Siswa wajib menyampaikan surat izin tertulis yang ditandatangani oleh orang tua/wali murid kepada guru pembina ekstrakurikuler sebelum sesi latihan dimulai.
          </p>
        </div>

      </div>

    </div>
  </section>

  <!-- CTA Banner Bottom -->
  <section class="py-12 bg-[#305F8E] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center">
      <h2 class="font-bebas text-3xl sm:text-4xl tracking-wide mb-3">PUNYA PERTANYAAN LEBIH LANJUT?</h2>
      <p class="text-xs sm:text-sm text-blue-100/80 max-w-xl font-light mb-6">
        Hubungi Pembina Kesiswaan atau sekretariat OSIS SMP Negeri 1 Blang Pegayon untuk informasi pendaftaran langsung.
      </p>
      <a href="{{ route('kontak', ['kategori' => 'kesiswaan']) }}" class="px-8 py-3.5 bg-[#D4FF33] text-[#305F8E] font-bold text-xs uppercase rounded-xl hover:bg-[#ccee22] transition-all shadow-lg flex items-center gap-2">
        <iconify-icon icon="solar:chat-round-dots-bold" class="text-base"></iconify-icon>
        Hubungi Tim Kesiswaan
      </a>
    </div>
  </section>
</x-layout>


