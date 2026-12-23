<x-layout>
  <!-- Hero Banner Header Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-10 -right-10 w-96 h-96 rounded-full bg-[#D4FF33]/15 blur-[100px] animate-glow pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Profil</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Struktur Organisasi</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4 drop-shadow-sm">
        STRUKTUR ORGANISASI SEKOLAH
      </h1>
      <p class="reveal delay-200 text-lg sm:text-xl text-blue-100/90 max-w-2xl mx-auto font-light leading-relaxed">
        Bagan Tata Kelola, Sinergi Kepemimpinan, dan Pembagian Tugas Pengelola SMP Negeri 1 Blang Pegayon
      </p>
    </div>
  </section>

  <!-- Bagan Visual Hierarchy Organisasi Interaktif -->
  <section class="py-20 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Bagan Alur Kepemimpinan</span>
        <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight">HIERARKI TATA KELOLA</h2>
        <div class="w-16 h-1.5 bg-[#D4FF33] rounded-full mx-auto mt-3"></div>
      </div>

      <!-- Card Diagram Tree Wrapper -->
      <div class="reveal max-w-6xl mx-auto bg-gray-50/60 p-6 sm:p-12 rounded-3xl border border-gray-100 shadow-sm relative">

        <!-- LEVEL 1: Komite & Kepala Sekolah -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center mb-10 relative z-10">
          <!-- Komite Sekolah -->
          <div class="bg-white p-6 rounded-2xl border-2 border-dashed border-[#305F8E]/30 shadow-sm hover-lift flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-amber-500/10 text-amber-600 flex items-center justify-center font-bold shrink-0">
              <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-3xl"></iconify-icon>
            </div>
            <div>
              <span class="inline-block px-2.5 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-full mb-1 uppercase tracking-wider">Mitra Strategis</span>
              <h4 class="font-bold text-[#244a70] text-base">Komite Sekolah</h4>
              <p class="text-xs text-gray-500 font-light">H. Muhammad Said, S.Pd.</p>
            </div>
          </div>

          <!-- Kepala Sekolah -->
          <div class="bg-[#244a70] text-white p-6 rounded-2xl shadow-xl hover-lift flex items-center gap-4 border border-white/10 relative overflow-hidden">
            <div class="absolute -right-6 -bottom-6 opacity-10 pointer-events-none">
              <iconify-icon icon="solar:user-speak-bold" class="text-[140px] text-white"></iconify-icon>
            </div>
            <div class="w-16 h-16 rounded-full bg-[#D4FF33] text-[#305F8E] flex items-center justify-center font-bold shrink-0 shadow-md">
              <iconify-icon icon="solar:user-bold" class="text-3xl"></iconify-icon>
            </div>
            <div class="relative z-10">
              <span class="inline-block px-2.5 py-0.5 bg-[#D4FF33] text-[#305F8E] text-[10px] font-bold rounded-full mb-1 uppercase tracking-wider">Pimpinan Utama</span>
              <h4 class="font-bold text-white text-lg">Kepala Sekolah</h4>
              <p class="text-xs text-blue-200 font-medium">Drs. H. Ahmad Rizal, M.Pd.</p>
            </div>
          </div>
        </div>

        <!-- Garis Penghubung Vertical 1 -->
        <div class="w-0.5 h-10 bg-[#305F8E]/30 mx-auto -mt-6 mb-4"></div>

        <!-- LEVEL 2: Kepala TU & Wakil Kepala Sekolah -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-4xl mx-auto mb-10 relative z-10">
          <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm hover-lift flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
              <iconify-icon icon="solar:document-bold" class="text-2xl"></iconify-icon>
            </div>
            <div>
              <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#305F8E] text-[10px] font-bold rounded-full mb-1 uppercase">Administrasi</span>
              <h4 class="font-bold text-[#244a70] text-sm">Kepala Urusan TU</h4>
              <p class="text-xs text-gray-500 font-light">Siti Rahmah, S.E.</p>
            </div>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm hover-lift flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#305F8E] flex items-center justify-center font-bold shrink-0">
              <iconify-icon icon="solar:user-check-bold" class="text-2xl"></iconify-icon>
            </div>
            <div>
              <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#305F8E] text-[10px] font-bold rounded-full mb-1 uppercase">Manajerial Internal</span>
              <h4 class="font-bold text-[#244a70] text-sm">Wakil Kepala Sekolah</h4>
              <p class="text-xs text-gray-500 font-light">Iskandar, S.Pd., M.Si.</p>
            </div>
          </div>
        </div>

        <!-- Garis Penghubung Vertical 2 -->
        <div class="w-0.5 h-10 bg-[#305F8E]/30 mx-auto -mt-6 mb-4"></div>

        <!-- LEVEL 3: Para Urusan / Koordinator Bidang -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-10 relative z-10">
          <!-- Urusan Kurikulum -->
          <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm hover-lift text-center">
            <div class="w-10 h-10 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mx-auto mb-3">
              <iconify-icon icon="solar:notebook-bold" class="text-xl"></iconify-icon>
            </div>
            <h5 class="font-bold text-[#244a70] text-sm mb-1">Ur. Kurikulum</h5>
            <p class="text-xs font-semibold text-[#305F8E]">Mariani, S.Pd.</p>
            <span class="text-[11px] text-gray-400 block mt-1">Akademik & Pembelajaran</span>
          </div>

          <!-- Urusan Kesiswaan -->
          <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm hover-lift text-center">
            <div class="w-10 h-10 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mx-auto mb-3">
              <iconify-icon icon="solar:medal-ribbon-star-bold" class="text-xl"></iconify-icon>
            </div>
            <h5 class="font-bold text-[#244a70] text-sm mb-1">Ur. Kesiswaan</h5>
            <p class="text-xs font-semibold text-[#305F8E]">Rahmat Hidayat, S.Pd.</p>
            <span class="text-[11px] text-gray-400 block mt-1">Karakter & Ekskul</span>
          </div>

          <!-- Urusan Sarpras -->
          <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm hover-lift text-center">
            <div class="w-10 h-10 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mx-auto mb-3">
              <iconify-icon icon="solar:buildings-bold" class="text-xl"></iconify-icon>
            </div>
            <h5 class="font-bold text-[#244a70] text-sm mb-1">Ur. Sarana Prasarana</h5>
            <p class="text-xs font-semibold text-[#305F8E]">Budi Santoso, S.T.</p>
            <span class="text-[11px] text-gray-400 block mt-1">Fasilitas & Aset</span>
          </div>

          <!-- Urusan Humas -->
          <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm hover-lift text-center">
            <div class="w-10 h-10 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mx-auto mb-3">
              <iconify-icon icon="solar:chat-round-dots-bold" class="text-xl"></iconify-icon>
            </div>
            <h5 class="font-bold text-[#244a70] text-sm mb-1">Ur. Humas</h5>
            <p class="text-xs font-semibold text-[#305F8E]">Nurfadilah, S.Ag.</p>
            <span class="text-[11px] text-gray-400 block mt-1">Kemitraan & Masyarakat</span>
          </div>
        </div>

        <!-- Garis Penghubung Vertical 3 -->
        <div class="w-0.5 h-10 bg-[#305F8E]/30 mx-auto -mt-6 mb-4"></div>

        <!-- LEVEL 4: Pelaksana Pengajaran & Pembinaan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 relative z-10">
          <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
            <h6 class="font-bold text-[#244a70] text-xs uppercase tracking-wider mb-1">Guru Mata Pelajaran</h6>
            <p class="text-xs text-gray-500 font-light">Tenaga Pendidik Profesional</p>
          </div>

          <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
            <h6 class="font-bold text-[#244a70] text-xs uppercase tracking-wider mb-1">Wali Kelas</h6>
            <p class="text-xs text-gray-500 font-light">Pembimbing Pendamping Rombel</p>
          </div>

          <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
            <h6 class="font-bold text-[#244a70] text-xs uppercase tracking-wider mb-1">Guru Bimbingan Konseling</h6>
            <p class="text-xs text-gray-500 font-light">Pendampingan Psikologis & Prestasi</p>
          </div>
        </div>

        <!-- LEVEL 5: Muara Pembentukan -->
        <div class="bg-gradient-to-r from-[#244a70] to-[#305F8E] text-white p-5 rounded-2xl text-center shadow-md">
          <span class="text-[#D4FF33] font-bold text-xs uppercase tracking-widest block mb-1">Muara Pendidikan</span>
          <h5 class="font-bebas text-2xl tracking-wide">PESERTA DIDIK / SISWA SMP NEGERI 1 BLANG PEGAYON</h5>
          <p class="text-xs text-blue-100 font-light max-w-xl mx-auto mt-1">
            Membentuk generasi penerus yang berilmu pengetahuan, bertakwa, berakhlak mulia, serta berakar pada nilai kearifan lokal Gayo Lues.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Tugas Pokok dan Fungsi Section -->
  <section class="py-20 bg-[#f0f9ff] border-t border-b border-[#305F8E]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Tugas Pokok &amp; Fungsi</span>
        <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight">PEMBAGIAN PERAN &amp; TANGGUNG JAWAB</h2>
        <div class="w-16 h-1.5 bg-[#D4FF33] rounded-full mx-auto mt-3"></div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card Tupoksi 1 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:user-speak-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Kepala Sekolah</h3>
          <ul class="text-xs text-gray-600 font-light space-y-2 list-disc list-inside leading-relaxed">
            <li>Penanggung jawab utama perencanaan program kerja sekolah.</li>
            <li>Pengarah kebijakan strategis, kurikulum, dan anggaran operasional.</li>
            <li>Supervisor evaluasi kinerja pendidik serta tenaga kependidikan.</li>
          </ul>
        </div>

        <!-- Card Tupoksi 2 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:user-check-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Wakil Kepala Sekolah</h3>
          <ul class="text-xs text-gray-600 font-light space-y-2 list-disc list-inside leading-relaxed">
            <li>Membantu Kepala Sekolah dalam pelaksanaan tugas harian sekolah.</li>
            <li>Mengkoordinasikan kinerja antar-urusan dan kelancaran program.</li>
            <li>Mewakili Kepala Sekolah dalam kegiatan kedinasan internal maupun eksternal.</li>
          </ul>
        </div>

        <!-- Card Tupoksi 3 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:notebook-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Urusan Kurikulum</h3>
          <ul class="text-xs text-gray-600 font-light space-y-2 list-disc list-inside leading-relaxed"><li>Menyusun kalender pendidikan dan pembagian jadwal mengajar guru.</li>
            <li>Mengelola asesmen pembelajaran, ujian semester, dan ANBK.</li>
            <li>Mengkoordinasikan pengembangan Kurikulum Merdeka dan P5.</li>
          </ul>
        </div>

        <!-- Card Tupoksi 4 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:medal-ribbon-star-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Urusan Kesiswaan</h3>
          <ul class="text-xs text-gray-600 font-light space-y-2 list-disc list-inside leading-relaxed">
            <li>Mengelola kegiatan ekstrakurikuler, OSIS, dan kepramukaan.</li>
            <li>Membina kedisiplinan, tata tertib, serta pembentukan karakter siswa.</li>
            <li>Mengkoordinasikan keikutsertaan lomba OSN, O2SN, dan FLS2N.</li>
          </ul>
        </div>

        <!-- Card Tupoksi 5 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:document-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Tata Usaha & Administrative</h3>
          <ul class="text-xs text-gray-600 font-light space-y-2 list-disc list-inside leading-relaxed">
            <li>Mengelola persuratan resmi, kearsipan data, dan persuratan kepegawaian.</li>
            <li>Mengelola sistem Dapodik dan integrasi data induk kependidikan.</li>
            <li>Pengelolaan administrasi keuangan operasional dan BOS.</li>
          </ul>
        </div>

        <!-- Card Tupoksi 6 -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Wali Kelas & BK</h3>
          <ul class="text-xs text-gray-600 font-light space-y-2 list-disc list-inside leading-relaxed">
            <li>Pendampingan akademik dan perkembangan karakter peserta didik harian.</li>
            <li>Penjembatan komunikasi antara sekolah dengan orang tua/wali siswa.</li>
            <li>Pemberian bimbingan konseling dan penanganan kendala belajar.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Download SK / Dokumen Resmi Section -->
  <section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
      <div class="p-8 rounded-3xl bg-gradient-to-r from-gray-50 to-[#f0f9ff] border border-gray-200 flex flex-col md:flex-row items-center justify-between gap-6 text-left">
        <div class="space-y-2">
          <span class="px-3 py-1 bg-[#305F8E]/10 text-[#305F8E] font-bold text-xs rounded-full">
            Dokumen Transparansi
          </span>
          <h3 class="font-bold text-[#244a70] text-xl">Unduh SK Struktur Organisasi Resmi</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Dapatkan salinan dokumen SK penetapan struktur pengelola sekolah beserta rincian rincian pembagian tugas format PDF resmi.
          </p>
        </div>
        @php($strukturDocument = \App\Models\SchoolDocument::where('slug', 'struktur-organisasi')->where('status', 'published')->first())
        @if($strukturDocument)
          <a href="{{ route('dokumen.download', $strukturDocument->slug) }}" class="px-6 py-3.5 bg-[#305F8E] text-white font-bold rounded-xl hover:bg-[#244a70] transition-all shadow-md flex items-center gap-2 shrink-0 text-xs uppercase tracking-wider">
            <iconify-icon icon="solar:file-download-bold" class="text-lg text-[#D4FF33]"></iconify-icon>
            <span>Unduh PDF</span>
          </a>
        @else
          <span class="inline-flex cursor-not-allowed items-center gap-2 rounded-xl bg-slate-100 px-6 py-3.5 text-xs font-bold text-slate-500">Dokumen struktur belum diunggah</span>
        @endif
      </div>
    </div>
  </section>

  <!-- CTA Banner Section -->
  <section class="py-20 bg-[#305F8E] text-center text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="reveal max-w-4xl mx-auto px-4 relative z-10">
      <h2 class="font-bebas text-4xl sm:text-5xl md:text-6xl mb-6 leading-tight tracking-wide">
        Ingin Mengenal Staf Pengajar &amp; Tenaga Pendidik Kami?
      </h2>
      <p class="text-blue-100 text-base sm:text-lg mb-8 font-light max-w-2xl mx-auto">
        Lihat daftar lengkap dewan guru beserta mata pelajaran yang diampu di SMP Negeri 1 Blang Pegayon.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="#guru" class="pulse-btn px-8 py-4 bg-[#D4FF33] text-[#305F8E] font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl uppercase tracking-wide text-sm sm:text-base">
          Daftar Dewan Guru
        </a>
        <a href="#kontak" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-lg border border-white/20 transition-all uppercase tracking-wide text-sm sm:text-base backdrop-blur-md">
          Hubungi Kami
        </a>
      </div>
    </div>
  </section>
</x-layout>
