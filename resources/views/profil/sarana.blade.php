<x-layout>
  <!-- Hero Banner Header Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-10 -left-10 w-96 h-96 rounded-full bg-[#D4FF33]/15 blur-[100px] animate-glow pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Breadcrumb Nav -->
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Profil</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Sarana &amp; Prasarana</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4 drop-shadow-sm">
        SARANA &amp; PRASARANA
      </h1>
      <p class="reveal delay-200 text-lg sm:text-xl text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed">
        Fasilitas Pembelajaran Modern, Laboratorium Terintegrasi, dan Lingkungan Belajar Asri Berstandar Nasional di SMP Negeri 1 Blang Pegayon
      </p>
    </div>
  </section>

  <!-- Highlight Ringkasan Statistik Sarpras Section -->
  <section class="py-12 bg-white relative z-20 -mt-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 sm:gap-6 bg-white p-6 sm:p-8 rounded-3xl shadow-xl border border-gray-100">
      <div class="text-center p-2 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">12.500 m²</span>
        <span class="text-xs text-gray-500 font-medium">Luas Area Sekolah</span>
      </div>
      <div class="text-center p-2 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">18</span>
        <span class="text-xs text-gray-500 font-medium">Ruang Kelas Digital</span>
      </div>
      <div class="text-center p-2 md:border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#8ebb14]">4</span>
        <span class="text-xs text-gray-500 font-medium">Laboratorium Praktikum</span>
      </div>
      <div class="text-center p-2 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">100 Mbps</span>
        <span class="text-xs text-gray-500 font-medium">Jaringan Fiber Optik</span>
      </div>
      <div class="text-center p-2 col-span-2 md:col-span-1">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">A</span>
        <span class="text-xs text-gray-500 font-medium">Akreditasi Sarpras</span>
      </div>
    </div>
  </section>

  <!-- Navigation Quick Link Filter Fasilitas -->
  <section class="py-6 bg-gray-50 border-t border-b border-gray-200/60 sticky top-16 z-30 backdrop-blur-md bg-gray-50/90">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-wrap justify-center gap-2">
        <a href="#akademik" class="px-5 py-2.5 rounded-full bg-[#305F8E] text-white text-xs font-bold shadow-sm hover:bg-[#244a70] transition-all">
          Ruang Pembelajaran
        </a>
        <a href="#laboratorium" class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Laboratorium &amp; Perpustakaan
        </a>
        <a href="#olahraga-seni" class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Olahraga &amp; Seni
        </a>
        <a href="#penunjang" class="px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold transition-all">
          Layanan &amp; Sanitasi
        </a>
      </div>
    </div>
  </section>

  <!-- Section 1: Fasilitas Pembelajaran Utama -->
  <section id="akademik" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Kenyamanan Belajar</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">RUANG PEMBELAJARAN &amp; KELAS DIGITAL</h2>
        <div class="w-16 h-1 bg-[#D4FF33] rounded-full mt-2"></div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Card Ruang Kelas -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal">
          <div class="h-60 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=800&q=80"
                 alt="Ruang Kelas Digital"
                 class="w-full h-full object-cover">
            <span class="absolute top-4 right-4 px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-xs rounded-full shadow">
              18 Ruang
            </span>
          </div>
          <div class="p-6 space-y-3">
            <h3 class="font-bold text-[#244a70] text-xl">Ruang Kelas Interaktif</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              Setiap ruang kelas dilengkapi dengan sistem pencahayaan LED yang nyaman, ventilasi udara optimal, proyektor LCD multimedia, serta meja-kursi ergonomis untuk mendukung fokus belajar siswa.
            </p>
            <ul class="text-xs text-gray-500 space-y-2 pt-2 border-t border-gray-100">
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Proyektor &amp; Smart Screen
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Koneksi Wi-Fi Sekolah
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Kapasitas Maksimal 32 Siswa/Kelas
              </li>
            </ul>
          </div>
        </div>

        <!-- Card Ruang Multimedia -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="h-60 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80"
                 alt="Ruang Multimedia &amp; Diskusi"
                 class="w-full h-full object-cover">
            <span class="absolute top-4 right-4 px-3 py-1 bg-[#305F8E] text-white font-bold text-xs rounded-full shadow">
              Kapasitas 100 Orang
            </span>
          </div>
          <div class="p-6 space-y-3">
            <h3 class="font-bold text-[#244a70] text-xl">Ruang Multimedia &amp; Presentation</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              Fasilitas khusus untuk kegiatan seminar mini, presentasi karya siswa, workshop guru, serta pembelajaran kolaboratif berbasis proyek interaktif.
            </p>
            <ul class="text-xs text-gray-500 space-y-2 pt-2 border-t border-gray-100">
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Sound System Dolby &amp; Wireless Mic
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Papan Tulis Interaktif (Smartboard)
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Pendingin Ruangan (Full AC)
              </li>
            </ul>
          </div>
        </div>

        <!-- Card Aula Utama -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="h-60 relative bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80"
                 alt="Aula Serbaguna Sekolah"
                 class="w-full h-full object-cover">
            <span class="absolute top-4 right-4 px-3 py-1 bg-[#244a70] text-white font-bold text-xs rounded-full shadow">
              Kapasitas 500 Orang
            </span>
          </div>
          <div class="p-6 space-y-3">
            <h3 class="font-bold text-[#244a70] text-xl">Aula Serbaguna (Auditorium)</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              Gedung pertemuan utama yang digunakan untuk panggung pertunjukan seni budaya Kerawang Gayo, pelepasan kelulusan, rapat komite, dan kompetisi indoor.
            </p>
            <ul class="text-xs text-gray-500 space-y-2 pt-2 border-t border-gray-100">
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Panggung Pertunjukan &amp; Lighting System
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Ruang Ganti Rias Artis/Siswa
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base"></iconify-icon>
                Area Parkir Luas Terkoneksi
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 2: Laboratorium & Perpustakaan Digital -->
  <section id="laboratorium" class="py-16 bg-[#f0f9ff] border-t border-b border-[#305F8E]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Riset &amp; Teknologi</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">LABORATORIUM &amp; PERPUSTAKAAN DIGITAL</h2>
        <div class="w-16 h-1 bg-[#D4FF33] rounded-full mt-2"></div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Lab Komputer -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-6 items-center reveal">
          <div class="w-full md:w-1/2 h-52 rounded-2xl overflow-hidden shrink-0 bg-gray-100">
            <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80"
                 alt="Laboratorium Komputer"
                 class="w-full h-full object-cover">
          </div>
          <div class="space-y-2">
            <span class="text-[10px] font-bold px-3 py-1 bg-blue-50 text-[#305F8E] rounded-full uppercase">40 Unit PC Core i5</span>
            <h3 class="font-bold text-[#244a70] text-xl">Laboratorium Komputer &amp; TIK</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              Digunakan untuk pelaksanaan Asesmen Nasional (ANBK), pembelajaran coding dasar, eksplorasi multimedia, dan pelatihan desain grafis.
            </p>
            <div class="pt-2 text-xs font-medium text-[#305F8E] flex items-center gap-1">
              <iconify-icon icon="solar:shield-check-bold" class="text-emerald-500 text-base"></iconify-icon>
              <span>Jaringan Dedicated Line 100 Mbps</span>
            </div>
          </div>
        </div>

        <!-- Lab IPA -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-6 items-center reveal delay-100">
          <div class="w-full md:w-1/2 h-52 rounded-2xl overflow-hidden shrink-0 bg-gray-100">
            <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=800&q=80"
                 alt="Laboratorium IPA Terpadu"
                 class="w-full h-full object-cover">
          </div>
          <div class="space-y-2">
            <span class="text-[10px] font-bold px-3 py-1 bg-emerald-50 text-emerald-800 rounded-full uppercase">Lengkap Alat Praktikum</span>
            <h3 class="font-bold text-[#244a70] text-xl">Laboratorium Sains IPA Terpadu</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              Dilengkapi mikroskop binokuler digital, perangkat praktikum fisika, alat peraga biologi, dan bahan eksperimen kimia dasar yang aman.
            </p>
            <div class="pt-2 text-xs font-medium text-[#305F8E] flex items-center gap-1">
              <iconify-icon icon="solar:shield-check-bold" class="text-emerald-500 text-base"></iconify-icon>
              <span>Standar Keselamatan Laboratorium</span>
            </div>
          </div>
        </div>

        <!-- Perpustakaan Digital -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-6 items-center reveal">
          <div class="w-full md:w-1/2 h-52 rounded-2xl overflow-hidden shrink-0 bg-gray-100">
            <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=800&q=80"
                 alt="Perpustakaan Digital"
                 class="w-full h-full object-cover">
          </div>
          <div class="space-y-2">
            <span class="text-[10px] font-bold px-3 py-1 bg-amber-50 text-amber-800 rounded-full uppercase">5.000+ Koleksi Buku</span>
            <h3 class="font-bold text-[#244a70] text-xl">Perpustakaan &amp; E-Library</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              Menyediakan ruang baca lesehan yang nyaman, komputer pencarian katalog (OPAC), serta ribuan koleksi buku fisik dan e-book yang terintegrasi.
            </p>
            <div class="pt-2 text-xs font-medium text-[#305F8E] flex items-center gap-1">
              <iconify-icon icon="solar:shield-check-bold" class="text-emerald-500 text-base"></iconify-icon>
              <span>Sistem Akses Katalog Digital SLiMS</span>
            </div>
          </div>
        </div>

        <!-- Ruang Bahasa & Sanggar Seni -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-6 items-center reveal delay-100">
          <div class="w-full md:w-1/2 h-52 rounded-2xl overflow-hidden shrink-0 bg-gray-100">
            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=800&q=80"
                 alt="Sanggar Seni Budaya"
                 class="w-full h-full object-cover">
          </div>
          <div class="space-y-2">
            <span class="text-[10px] font-bold px-3 py-1 bg-[#D4FF33] text-[#305F8E] rounded-full uppercase">Pelestarian Budaya</span>
            <h3 class="font-bold text-[#244a70] text-xl">Sanggar Seni &amp; Budaya Gayo</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed">
              Ruang latihan khusus tari Saman, musik tradisional Didong, serta workshop motif Kerawang Gayo untuk mengasah kreativitas seni siswa.
            </p>
            <div class="pt-2 text-xs font-medium text-[#305F8E] flex items-center gap-1">
              <iconify-icon icon="solar:shield-check-bold" class="text-emerald-500 text-base"></iconify-icon>
              <span>Alat Musik &amp; Kostum Seni Lengkap</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 3: Olahraga & Kebugaran -->
  <section id="olahraga-seni" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Kesehatan &amp; Jasmani</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">LAPANGAN OLAHRAGA &amp; KEBUGARAN</h2>
        <div class="w-16 h-1 bg-[#D4FF33] rounded-full mt-2"></div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Lapangan Basket/Futsal -->
        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 hover-lift reveal">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E] text-white flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:basketball-bold"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-lg mb-2">Lapangan Basket &amp; Futsal Multi-Fungsi</h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
            Lapangan outdoor beralas beton standar dengan garis lapangan ganda untuk olahraga bola basket, futsal, dan voli.
          </p>
          <span class="inline-block text-[11px] font-semibold text-[#8ebb14]">Fasilitas Lampu Sorot Malam</span>
        </div>

        <!-- Lapangan Voli -->
        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 hover-lift reveal delay-100">
          <div class="w-12 h-12 rounded-xl bg-[#8ebb14] text-white flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:court-bold" class="text-white"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-lg mb-2">Lapangan Bulutangkis &amp; Voli Outdoor</h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
            Area khusus untuk kegiatan ekstrakurikuler bulutangkis dan bola voli putra-putri dengan jaring standar nasional.
          </p>
          <span class="inline-block text-[11px] font-semibold text-[#305F8E]">Tribun Penonton 200 Kursi</span>
        </div>

        <!-- Area Atletik -->
        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 hover-lift reveal delay-200">
          <div class="w-12 h-12 rounded-xl bg-[#244a70] text-white flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:ranking-bold"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-lg mb-2">Area Atletik &amp; Bintara Training</h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
            Lintasan lari 100 meter, bak lompat jauh, serta sarana chin-up/pull-up untuk persiapan fisik dan kegiatan pramuka.
          </p>
          <span class="inline-block text-[11px] font-semibold text-[#8ebb14]">Lintasan Lari &amp; Lompat Jauh</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 4: Penunjang, Sanitasi & Keamanan -->
  <section id="penunjang" class="py-16 bg-[#f0f9ff] border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Kesejahteraan &amp; Keamanan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">FASILITAS PENUNJANG &amp; LINGKUNGAN</h2>
        <div class="w-16 h-1 bg-[#D4FF33] rounded-full mt-2"></div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Musholla -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal">
          <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center text-xl mb-3">
            <iconify-icon icon="solar:stars-bold"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-1">Musholla Al-Ikhlas</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Sarana ibadah ber-AC untuk shalat berjamaah, kegiatan rohis, dan program tahfidz Al-Qur'an harian siswa.
          </p>
        </div>

        <!-- UKS -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="w-10 h-10 rounded-lg bg-red-100 text-red-700 flex items-center justify-center text-xl mb-3">
            <iconify-icon icon="solar:health-bold"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-1">Ruang UKS &amp; Pertolongan Pertama</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Dilengkapi tempat tidur medis, obat-obatan dasar, serta kerja sama rujukan dengan Puskesmas Blang Pegayon.
          </p>
        </div>

        <!-- Kantin Sehat -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center text-xl mb-3">
            <iconify-icon icon="solar:cup-bold"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-1">Kantin Sehat &amp; Higienis</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Menyediakan makanan dan minuman sehat bergizi yang dipantau kebersihannya secara berkala tanpa bahan pengawet.
          </p>
        </div>

        <!-- CCTV & Keamanan -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal delay-300">
          <div class="w-10 h-10 rounded-lg bg-blue-100 text-[#305F8E] flex items-center justify-center text-xl mb-3">
            <iconify-icon icon="solar:shield-keyhole-bold"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-1">Sistem Keamanan CCTV 24/7</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Pengawasan 16 titik kamera CCTV di seluruh sudut sekolah serta pos penjagaan satpam di gerbang utama.
          </p>
        </div>
      </div>

      <!-- Infrastruktur Sanitasi & Green School -->
      <div class="mt-8 bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center text-2xl shrink-0">
            <iconify-icon icon="solar:bath-bold"></iconify-icon>
          </div>
          <div>
            <h5 class="font-bold text-[#244a70] text-sm">Sanitasi &amp; Toilet Bersih</h5>
            <p class="text-xs text-gray-500 font-light">12 Unit toilet terpisah siswa laki-laki, perempuan, dan guru dengan air bersih melimpah.</p>
          </div>
        </div>

        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-[#8ebb14]/10 text-[#8ebb14] flex items-center justify-center text-2xl shrink-0">
            <iconify-icon icon="solar:leaf-bold"></iconify-icon>
          </div>
          <div>
            <h5 class="font-bold text-[#244a70] text-sm">Taman Green School &amp; Hutan Sekolah</h5>
            <p class="text-xs text-gray-500 font-light">Lingkungan asri dengan pepohonan pelindung dan apotek hidup karya siswa.</p>
          </div>
        </div>

        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-[#244a70]/10 text-[#244a70] flex items-center justify-center text-2xl shrink-0">
            <iconify-icon icon="solar:wheelchair-bold"></iconify-icon>
          </div>
          <div>
            <h5 class="font-bold text-[#244a70] text-sm">Akses Ramah Disabilitas</h5>
            <p class="text-xs text-gray-500 font-light">Jalur ramp ramah kursi roda menghubungkan antar gedung pembelajaran.</p>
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
        Ingin Melihat Langsung Fasilitas SMP Negeri 1 Blang Pegayon?
      </h2>
      <p class="text-blue-100 text-base sm:text-lg mb-8 font-light max-w-2xl mx-auto">
        Kami menyambut kunjungan calon siswa dan orang tua untuk melihat secara langsung lingkungan sekolah kami.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="#kontak" class="pulse-btn px-8 py-4 bg-[#D4FF33] text-[#305F8E] font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl uppercase tracking-wide text-sm sm:text-base">
          Jadwalkan Kunjungan
        </a>
        <a href="#ekstrakurikuler" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-lg border border-white/20 transition-all uppercase tracking-wide text-sm sm:text-base backdrop-blur-md">
          Lihat Kegiatan Ekstrakurikuler
        </a>
      </div>
    </div>
  </section>
</x-layout>
