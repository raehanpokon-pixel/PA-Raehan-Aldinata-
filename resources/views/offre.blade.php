<x-layout>
  <!-- Hero Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-12 -right-12 w-96 h-96 rounded-full bg-[#8ebb14]/20 blur-[120px] animate-pulse pointer-events-none"></div>
    <div class="absolute bottom-0 left-10 w-72 h-72 rounded-full bg-[#D4FF33]/20 blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Breadcrumb Nav -->
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">PPDB 2026</span>
      </div>

      <div class="reveal inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#D4FF33] text-[#244a70] font-extrabold text-[11px] uppercase tracking-wider mb-4 mx-auto block w-fit">
        <iconify-icon icon="solar:stars-bold-duotone" class="text-sm"></iconify-icon>
        Tahun Ajaran 2026 / 2027
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        INFORMASI PPDB ONLINE 2026
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed mb-10">
        Selamat datang di Pusat Informasi Penerimaan Peserta Didik Baru SMP Negeri 1 Blang Pegayon. Temukan informasi jalur pendaftaran, persyaratan, alur, dan jadwal seleksi resmi di sini.
      </p>

      <!-- Action Buttons (Ke Portal Form Pendaftaran) -->
      <div class="reveal delay-300 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="#jalur-pendaftaran" class="w-full sm:w-auto px-7 py-4 bg-white/10 hover:bg-white/20 text-white font-bold text-xs rounded-2xl border border-white/30 backdrop-blur-md transition-all uppercase tracking-wider flex items-center justify-center gap-2">
          <iconify-icon icon="solar:document-text-bold" class="text-lg"></iconify-icon>
          Lihat Syarat &amp; Jalur
        </a>

        <!-- Link mengarah ke menu pendaftaran tersendiri -->
        <a href="/ppdb/pendaftaran" class="w-full sm:w-auto px-8 py-4 bg-[#8ebb14] hover:bg-[#7aa50f] text-white font-bold text-xs rounded-2xl shadow-xl transition-all uppercase tracking-wider flex items-center justify-center gap-2 group">
          <iconify-icon icon="solar:pen-new-square-bold" class="text-xl group-hover:scale-110 transition-transform"></iconify-icon>
          Buka Form Pendaftaran Online
          <iconify-icon icon="solar:alt-arrow-right-bold" class="text-xs"></iconify-icon>
        </a>
      </div>
    </div>
  </section>

  <!-- Key Statistics / PPDB Overview -->
  <section class="bg-white border-b border-gray-100 py-6 relative z-20 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

        <div class="flex items-center justify-center gap-3 border-r border-gray-100 last:border-0">
          <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#305F8E] flex items-center justify-center text-2xl shrink-0">
            <iconify-icon icon="solar:users-group-two-rounded-bold-duotone"></iconify-icon>
          </div>
          <div class="text-left">
            <span class="font-bebas text-2xl sm:text-3xl text-[#244a70] leading-none block">160 Siswa</span>
            <span class="text-[11px] text-gray-500 font-medium">Total Daya Tampung</span>
          </div>
        </div>

        <div class="flex items-center justify-center gap-3 border-r border-gray-100 last:border-0">
          <div class="w-12 h-12 rounded-2xl bg-lime-50 text-[#8ebb14] flex items-center justify-center text-2xl shrink-0">
            <iconify-icon icon="solar:case-bold-duotone"></iconify-icon>
          </div>
          <div class="text-left">
            <span class="font-bebas text-2xl sm:text-3xl text-[#244a70] leading-none block">5 Rombel</span>
            <span class="text-[11px] text-gray-500 font-medium">Rencana Rombongan Belajar</span>
          </div>
        </div>

        <div class="flex items-center justify-center gap-3 border-r border-gray-100 last:border-0">
          <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shrink-0">
            <iconify-icon icon="solar:routing-2-bold-duotone"></iconify-icon>
          </div>
          <div class="text-left">
            <span class="font-bebas text-2xl sm:text-3xl text-[#244a70] leading-none block">4 Jalur</span>
            <span class="text-[11px] text-gray-500 font-medium">Pilihan Pendaftaran</span>
          </div>
        </div>

        <div class="flex items-center justify-center gap-3">
          <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
            <iconify-icon icon="solar:wallet-money-bold-duotone"></iconify-icon>
          </div>
          <div class="text-left">
            <span class="font-bebas text-2xl sm:text-3xl text-[#244a70] leading-none block">100% GRATIS</span>
            <span class="text-[11px] text-gray-500 font-medium">Bebas Biaya Pendaftaran</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Jalur Pendaftaran Section -->
  <section id="jalur-pendaftaran" class="py-16 bg-gray-50/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-extrabold text-[10px] rounded-full uppercase tracking-wider inline-block mb-3">
          Skema Penerimaan
        </span>
        <h2 class="font-bebas text-4xl text-[#244a70]">4 JALUR PENDAFTARAN PPDB 2026</h2>
        <p class="text-xs sm:text-sm text-gray-600 font-light">
          Calon peserta didik dapat memilih salah satu jalur pendaftaran yang sesuai dengan kriteria berikut:
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Jalur 1: Zonasi -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover-lift reveal transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#305F8E] flex items-center justify-center text-2xl">
                <iconify-icon icon="solar:map-point-wave-bold-duotone"></iconify-icon>
              </div>
              <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-black text-xs rounded-full">Kuota 50%</span>
            </div>
            <h3 class="font-bebas text-2xl text-[#244a70] mb-2">JALUR ZONASI</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
              Diperuntukkan bagi calon peserta didik yang berdomisili di dalam wilayah zonasi yang telah ditetapkan berdasarkan jarak domisili ke sekolah.
            </p>
          </div>
          <div class="pt-4 border-t border-gray-100 text-[11px] text-gray-500">
            <span class="font-semibold text-gray-700 block mb-1">Bukti Utama:</span>
            Kartu Keluarga (KK) minimal diterbitkan 1 tahun sebelum pendaftaran.
          </div>
        </div>

        <!-- Jalur 2: Afirmasi -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover-lift reveal delay-100 transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">
                <iconify-icon icon="solar:heart-angle-bold-duotone"></iconify-icon>
              </div>
              <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-black text-xs rounded-full">Kuota 15%</span>
            </div>
            <h3 class="font-bebas text-2xl text-[#244a70] mb-2">JALUR AFIRMASI</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
              Diperuntukkan bagi peserta didik dari keluarga ekonomi tidak mampu dan penyandang disabilitas di wilayah domisili sekolah.
            </p>
          </div>
          <div class="pt-4 border-t border-gray-100 text-[11px] text-gray-500">
            <span class="font-semibold text-gray-700 block mb-1">Bukti Utama:</span>
            Kartu KIP, PKH, KKS, atau bukti keikutsertaan program penanganan keluarga tidak mampu.
          </div>
        </div>

        <!-- Jalur 3: Prestasi -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover-lift reveal delay-200 transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
                <iconify-icon icon="solar:cup-star-bold-duotone"></iconify-icon>
              </div>
              <span class="px-3 py-1 bg-amber-100 text-amber-800 font-black text-xs rounded-full">Kuota 30%</span>
            </div>
            <h3 class="font-bebas text-2xl text-[#244a70] mb-2">JALUR PRESTASI</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
              Diperuntukkan bagi pendaftar di luar zonasi yang memiliki prestasi akademik maupun non-akademik (Olahraga, Seni, Keagamaan).
            </p>
          </div>
          <div class="pt-4 border-t border-gray-100 text-[11px] text-gray-500">
            <span class="font-semibold text-gray-700 block mb-1">Bukti Utama:</span>
            Nilai Rapor SD/MI / Sertifikat Kejuaraan resmi minimal tingkat Kabupaten.
          </div>
        </div>

        <!-- Jalur 4: Perpindahan Orang Tua -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover-lift reveal delay-300 transition-all flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl">
                <iconify-icon icon="solar:diploma-verified-bold-duotone"></iconify-icon>
              </div>
              <span class="px-3 py-1 bg-purple-100 text-purple-800 font-black text-xs rounded-full">Kuota 5%</span>
            </div>
            <h3 class="font-bebas text-2xl text-[#244a70] mb-2">PERPINDAHAN ORANG TUA</h3>
            <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
              Diperuntukkan bagi calon siswa yang orang tua/walinya mengalami perpindahan tugas dinas/instansi kerja ke wilayah Blang Pegayon.
            </p>
          </div>
          <div class="pt-4 border-t border-gray-100 text-[11px] text-gray-500">
            <span class="font-semibold text-gray-700 block mb-1">Bukti Utama:</span>
            Surat Penugasan Resmi dari instansi, lembaga, kantor, atau perusahaan penanggung.
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Syarat & Ketentuan Dokumen -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <div class="lg:col-span-5 space-y-4">
          <span class="px-3 py-1 bg-[#D4FF33] text-[#244a70] font-bold text-[10px] rounded-full uppercase tracking-widest inline-block">
            Persyaratan Administrasi
          </span>
          <h2 class="font-bebas text-4xl text-[#244a70] leading-tight">SYARAT BERKAS KELENGKAPAN PPDB 2026</h2>
          <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
            Pastikan seluruh berkas persyaratan telah disiapkan dalam bentuk fisik (fotokopi) dan file digital (JPG/PDF) sebelum mengakses formulir pendaftaran online.
          </p>

          <div class="bg-blue-50/70 p-4 rounded-2xl border border-blue-100 flex items-start gap-3">
            <iconify-icon icon="solar:info-square-bold" class="text-2xl text-[#305F8E] shrink-0 mt-0.5"></iconify-icon>
            <p class="text-xs text-gray-700 leading-relaxed">
              Berkas asli wajib dibawa pada saat proses <strong>Verifikasi Fisik &amp; Daftar Ulang</strong> di sekretariat PPDB SMPN 1 Blang Pegayon.
            </p>
          </div>
        </div>

        <div class="lg:col-span-7">
          <div class="bg-gray-50 rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4">

            <h4 class="font-bebas text-xl text-[#244a70] border-b border-gray-200 pb-2 flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14]"></iconify-icon>
              Syarat Umun (Wajib Semua Jalur)
            </h4>

            <ul class="space-y-3 text-xs sm:text-sm text-gray-700 font-light">
              <li class="flex items-start gap-3">
                <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Usia maksimal 15 tahun pada tanggal 1 Juli 2026.</span>
              </li>
              <li class="flex items-start gap-3">
                <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Ijazah SD/MI atau Surat Keterangan Lulus (SKL) asli dari sekolah asal.</span>
              </li>
              <li class="flex items-start gap-3">
                <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Fotokopi Kartu Keluarga (KK) &amp; Akta Kelahiran calon peserta didik.</span>
              </li>
              <li class="flex items-start gap-3">
                <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Fotokopi KTP Orang Tua / Wali murid.</span>
              </li>
              <li class="flex items-start gap-3">
                <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Pasfoto terbaru ukuran 3x4 cm (3 lembar, latar merah/biru).</span>
              </li>
              <li class="flex items-start gap-3">
                <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Cetak Lembar NISN (Nomor Induk Siswa Nasional) terverifikasi Kemendikbud.</span>
              </li>
            </ul>

          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Alur Pendaftaran (Flow Steps) -->
  <section class="py-16 bg-gray-50/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-extrabold text-[10px] rounded-full uppercase tracking-wider inline-block mb-3">
          Tahapan Pendaftaran
        </span>
        <h2 class="font-bebas text-4xl text-[#244a70]">ALUR PROSES PPDB ONLINE 2026</h2>
        <p class="text-xs sm:text-sm text-gray-600 font-light">
          Berikut langkah-langkah mudah mendaftar sebagai calon siswa baru SMPN 1 Blang Pegayon:
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

        <!-- Step 1 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative text-center flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 mx-auto rounded-full bg-[#305F8E] text-white font-bebas text-xl flex items-center justify-center mb-3">
              01
            </div>
            <h4 class="font-bebas text-lg text-[#244a70] mb-1">Persiapkan Berkas</h4>
            <p class="text-[11px] text-gray-500 font-light">
              Lengkapi seluruh syarat dokumen fisik &amp; berkas digital.
            </p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative text-center flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 mx-auto rounded-full bg-[#8ebb14] text-white font-bebas text-xl flex items-center justify-center mb-3">
              02
            </div>
            <h4 class="font-bebas text-lg text-[#244a70] mb-1">Isi Form Online</h4>
            <p class="text-[11px] text-gray-500 font-light">
              Akses menu Form Pendaftaran &amp; isi biodata dengan benar.
            </p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative text-center flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 mx-auto rounded-full bg-[#305F8E] text-white font-bebas text-xl flex items-center justify-center mb-3">
              03
            </div>
            <h4 class="font-bebas text-lg text-[#244a70] mb-1">Verifikasi Berkas</h4>
            <p class="text-[11px] text-gray-500 font-light">
              Panitia menguji keabsahan berkas yang diunggah/diserahkan.
            </p>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative text-center flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 mx-auto rounded-full bg-[#305F8E] text-white font-bebas text-xl flex items-center justify-center mb-3">
              04
            </div>
            <h4 class="font-bebas text-lg text-[#244a70] mb-1">Pengumuman</h4>
            <p class="text-[11px] text-gray-500 font-light">
              Cek hasil kelulusan seleksi melalui situs resmi atau papan pengumuman.
            </p>
          </div>
        </div>

        <!-- Step 5 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative text-center flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 mx-auto rounded-full bg-emerald-600 text-white font-bebas text-xl flex items-center justify-center mb-3">
              05
            </div>
            <h4 class="font-bebas text-lg text-[#244a70] mb-1">Daftar Ulang</h4>
            <p class="text-[11px] text-gray-500 font-light">
              Konfirmasi kedatangan &amp; penyerahan berkas fisik di sekolah.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Jadwal Penting PPDB 2026 Timeline -->
  <section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="px-3 py-1 bg-amber-100 text-amber-800 font-extrabold text-[10px] rounded-full uppercase tracking-wider inline-block mb-3">
          Agenda Kegiatan
        </span>
        <h2 class="font-bebas text-4xl text-[#244a70]">JADWAL RESMI PPDB 2026</h2>
        <p class="text-xs sm:text-sm text-gray-600 font-light">
          Catat tanggal penting agar tidak terlewatkan dalam setiap tahapan seleksi PPDB:
        </p>
      </div>

      <div class="relative border-l-2 border-[#305F8E]/20 pl-6 sm:pl-8 ml-4 sm:ml-32 space-y-8">

        <!-- Item 1 -->
        <div class="relative group">
          <div class="absolute -left-[31px] sm:-left-[39px] top-1.5 w-5 h-5 rounded-full bg-[#305F8E] border-4 border-white shadow"></div>
          <div class="sm:absolute sm:-left-36 sm:top-1 text-xs font-bold text-[#305F8E] mb-1 sm:mb-0">
            02 - 15 Mei 2026
          </div>
          <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 shadow-sm">
            <h4 class="font-bebas text-xl text-[#244a70]">SOSIALISASI &amp; PUBLIKASI PPDB 2026</h4>
            <p class="text-xs text-gray-600 font-light">Penyebaran informasi alur, syarat, dan jadwal ke SD/MI sederajat di sekitar Kecamatan Blang Pegayon.</p>
          </div>
        </div>

        <!-- Item 2 -->
        <div class="relative group">
          <div class="absolute -left-[31px] sm:-left-[39px] top-1.5 w-5 h-5 rounded-full bg-[#8ebb14] border-4 border-white shadow"></div>
          <div class="sm:absolute sm:-left-36 sm:top-1 text-xs font-bold text-[#8ebb14] mb-1 sm:mb-0">
            18 - 30 Mei 2026
          </div>
          <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 shadow-sm">
            <h4 class="font-bebas text-xl text-[#244a70]">PENDAFTARAN ONLINE (SEMUA JALUR)</h4>
            <p class="text-xs text-gray-600 font-light">Pengisian formulir pendaftaran online melalui menu Portal PPDB dan pengunggahan berkas persyaratan.</p>
          </div>
        </div>

        <!-- Item 3 -->
        <div class="relative group">
          <div class="absolute -left-[31px] sm:-left-[39px] top-1.5 w-5 h-5 rounded-full bg-[#305F8E] border-4 border-white shadow"></div>
          <div class="sm:absolute sm:-left-36 sm:top-1 text-xs font-bold text-[#305F8E] mb-1 sm:mb-0">
            02 - 06 Juni 2026
          </div>
          <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 shadow-sm">
            <h4 class="font-bebas text-xl text-[#244a70]">VERIFIKASI &amp; VALIDASI BERKAS</h4>
            <p class="text-xs text-gray-600 font-light">Verifikasi data oleh panitia PPDB dan pemetaan skor zonasi / uji prestasi (bila diperlukan).</p>
          </div>
        </div>

        <!-- Item 4 -->
        <div class="relative group">
          <div class="absolute -left-[31px] sm:-left-[39px] top-1.5 w-5 h-5 rounded-full bg-amber-500 border-4 border-white shadow"></div>
          <div class="sm:absolute sm:-left-36 sm:top-1 text-xs font-bold text-amber-600 mb-1 sm:mb-0">
            10 Juni 2026
          </div>
          <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 shadow-sm">
            <h4 class="font-bebas text-xl text-[#244a70]">PENGUMUMAN HASIL SELEKSI</h4>
            <p class="text-xs text-gray-600 font-light">Pengumuman penetapan siswa baru yang diterima dapat diakses melalui portal web resmi atau papan pengumuman sekolah pukul 09.00 WIB.</p>
          </div>
        </div>

        <!-- Item 5 -->
        <div class="relative group">
          <div class="absolute -left-[31px] sm:-left-[39px] top-1.5 w-5 h-5 rounded-full bg-emerald-600 border-4 border-white shadow"></div>
          <div class="sm:absolute sm:-left-36 sm:top-1 text-xs font-bold text-emerald-600 mb-1 sm:mb-0">
            12 - 16 Juni 2026
          </div>
          <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 shadow-sm">
            <h4 class="font-bebas text-xl text-[#244a70]">DAFTAR ULANG SISWA BARU</h4>
            <p class="text-xs text-gray-600 font-light">Penyerahan fisik berkas asli dan konfirmasi pendaftaran ulang bagi calon peserta didik yang dinyatakan lulus.</p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- FAQ Section -->
  <section class="py-16 bg-gray-50/60">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center mb-10">
        <span class="px-3 py-1 bg-purple-100 text-purple-800 font-extrabold text-[10px] rounded-full uppercase tracking-wider inline-block mb-3">
          Tanya Jawab
        </span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">PERTANYAAN SERING DIAJUKAN (FAQ)</h2>
      </div>

      <div class="space-y-4">

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
          <h4 class="font-extrabold text-sm text-[#244a70] mb-2 flex items-center gap-2">
            <iconify-icon icon="solar:question-square-bold" class="text-[#8ebb14] text-lg shrink-0"></iconify-icon>
            Apakah pendaftaran PPDB di SMPN 1 Blang Pegayon dipungut biaya?
          </h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed pl-7">
            Tidak. Seluruh proses pendaftaran PPDB 2026 di SMPN 1 Blang Pegayon 100% Bebas Biaya (Gratis).
          </p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
          <h4 class="font-extrabold text-sm text-[#244a70] mb-2 flex items-center gap-2">
            <iconify-icon icon="solar:question-square-bold" class="text-[#8ebb14] text-lg shrink-0"></iconify-icon>
            Dimana saya bisa mengisi formulir pendaftaran online?
          </h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed pl-7">
            Formulir pendaftaran tidak tersedia di halaman informasi ini. Anda dapat menekan tombol <strong>"Buka Form Pendaftaran Online"</strong> di bagian bawah atau melalui menu khusus <strong>PPDB &gt; Form Pendaftaran</strong> pada navigasi atas.
          </p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
          <h4 class="font-extrabold text-sm text-[#244a70] mb-2 flex items-center gap-2">
            <iconify-icon icon="solar:question-square-bold" class="text-[#8ebb14] text-lg shrink-0"></iconify-icon>
            Bisakah memilih lebih dari satu jalur pendaftaran?
          </h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed pl-7">
            Setiap calon peserta didik hanya diperbolehkan memilih 1 (satu) jalur pendaftaran utama pada saat melakukan pengisian formulir.
          </p>
        </div>

      </div>

    </div>
  </section>

  <!-- Big Call To Action to Separate Registration Menu -->
  <section class="py-16 bg-[#244a70] text-white relative overflow-hidden">
    <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-[#8ebb14]/20 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <span class="px-3.5 py-1.5 bg-[#D4FF33] text-[#244a70] font-black text-xs rounded-full uppercase tracking-widest inline-block mb-4">
        Siap Mendaftar?
      </span>
      <h2 class="font-bebas text-4xl sm:text-5xl text-white mb-4">SEGERA DAFTARKAN DIRI ANDA DI PPDB 2026</h2>
      <p class="text-xs sm:text-sm text-blue-100/90 font-light leading-relaxed max-w-2xl mx-auto mb-8">
        Formulir pendaftaran berada di halaman/menu tersendiri. Klik tombol di bawah ini untuk menuju Portal Pengisian Formulir Pendaftaran PPDB Online.
      </p>

      <a href="/ppdb/pendaftaran" class="px-10 py-5 bg-[#8ebb14] hover:bg-[#7aa50f] text-white font-extrabold text-xs sm:text-sm rounded-2xl shadow-2xl transition-all uppercase tracking-wider inline-flex items-center gap-3 group">
        <iconify-icon icon="solar:pen-new-square-bold" class="text-2xl group-hover:scale-110 transition-transform"></iconify-icon>
        Menuju Formulir Pendaftaran PPDB Online
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-sm"></iconify-icon>
      </a>
    </div>
  </section>
</x-layout>
