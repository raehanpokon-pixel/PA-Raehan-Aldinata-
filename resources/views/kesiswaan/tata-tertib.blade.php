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
        <span>Profil Sekolah</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Kedisiplinan &amp; Tata Tertib</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        KEDISIPLINAN &amp; TATA TERTIB
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed mb-8">
        Mewujudkan lingkungan belajar yang kondusif, aman, dan berintegritas melalui pembiasaan kedisiplinan, tanggung jawab, serta budi pekerti luhur di SMPN 1 Blang Pegayon.
      </p>

      <!-- Quick Nav Buttons -->
      <div class="reveal delay-300 flex flex-wrap justify-center gap-4">
        <a href="#seragam" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
          <iconify-icon icon="solar:user-speak-bold" class="text-lg"></iconify-icon>
          Aturan Seragam
        </a>
        <a href="#sistem-poin" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white border border-white/30 font-bold text-xs sm:text-sm rounded-xl hover:bg-white/20 transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:shield-star-bold" class="text-lg"></iconify-icon>
          Sistem Poin &amp; Pembinaan
        </a>
        <a href="#download-panduan" class="inline-flex items-center gap-2 px-6 py-3 bg-[#8ebb14] text-white font-bold text-xs sm:text-sm rounded-xl hover:bg-[#7aa50f] transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:document-bold" class="text-lg"></iconify-icon>
          Unduh Buku Saku PDF
        </a>
      </div>
    </div>
  </section>

  <!-- Pilar Kedisiplinan -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Nilai Utamakan Kebiasaan Positif</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">PRINSIP KEDISIPLINAN SISWA</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Empat pilar utama kepribadian yang ditanamkan kepada setiap peserta didik selama menuntut ilmu di sekolah.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Pillar 1 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal">
          <div class="w-12 h-12 rounded-2xl bg-blue-100 text-[#305F8E] flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:clock-circle-bold"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Ketepatan Waktu</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Hadir di sekolah sebelum pukul 07.15 WIB. Mengikuti jam pelajaran, ibadah, dan kegiatan ekstrakurikuler secara tepat waktu.
          </p>
        </div>

        <!-- Pillar 2 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal delay-100">
          <div class="w-12 h-12 rounded-2xl bg-lime-100 text-[#8ebb14] flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:user-bold-duotone"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Kerapian &amp; Seragam</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Mengenakan seragam lengkap sesuai ketentuan hari, atribut bersih dan rapi, serta menjaga penampilan rambut dan kuku yang teratur.
          </p>
        </div>

        <!-- Pillar 3 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal delay-200">
          <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:heart-bold-duotone"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Etika &amp; Kesopanan</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Menerapkan budaya 5S (Senyum, Salam, Sapa, Sopan, Santun) kepada guru, staf, sesama teman, serta tamu sekolah.
          </p>
        </div>

        <!-- Pillar 4 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal delay-300">
          <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:shield-check-bold-duotone"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Integritas &amp; Lingkungan</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Menjaga kebersihan fasilitas sekolah, kejujuran akademik saat ujian, dan merawat sarana-prasarana bersama.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Ketentuan Seragam Sekolah -->
  <section id="seragam" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Aturan Penampilan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">JADWAL PENGGUNAAN SERAGAM</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Setiap siswa wajib memakai pakaian seragam yang rapi, bersih, dan dilengkapi atribut resmi sekolah sesuai ketentuan harian.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Monday & Tuesday -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm reveal">
          <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-bold text-[10px] rounded-full uppercase">Senin - Selasa</span>
            <iconify-icon icon="solar:calendar-bold" class="text-gray-400 text-xl"></iconify-icon>
          </div>
          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">Seragam OSIS Utama</h3>
          <ul class="space-y-2 text-xs text-gray-600 font-light">
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Putra:</strong> Kemeja putih pendek/panjang, celana biru tua, dasi OSIS, topi upacara.</span>
            </li>
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Putri:</strong> Kemeja putih, rok biru tua panjang, jilbab putih polos.</span>
            </li>
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Kelengkapan:</strong> Sabuk hitam sekolah, kaos kaki putih, sepatu hitam polos.</span>
            </li>
          </ul>
        </div>

        <!-- Wednesday -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm reveal delay-100">
          <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-[10px] rounded-full uppercase">Rabu</span>
            <iconify-icon icon="solar:calendar-bold" class="text-gray-400 text-xl"></iconify-icon>
          </div>
          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">Seragam Batik / Khas</h3>
          <ul class="space-y-2 text-xs text-gray-600 font-light">
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Atasan:</strong> Kemeja Batik Khas Daerah / Sekolah.</span>
            </li>
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Bawahan:</strong> Celana / Rok panjang warna biru tua / menyesuaikan.</span>
            </li>
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Putri:</strong> Jilbab menyesuaikan dengan seragam batik.</span>
            </li>
          </ul>
        </div>

        <!-- Thursday -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm reveal delay-200">
          <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 font-bold text-[10px] rounded-full uppercase">Kamis</span>
            <iconify-icon icon="solar:calendar-bold" class="text-gray-400 text-xl"></iconify-icon>
          </div>
          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">Seragam Pramuka Lengkap</h3>
          <ul class="space-y-2 text-xs text-gray-600 font-light">
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Atasan &amp; Bawahan:</strong> Baju Pramuka cokelat muda &amp; celana/rok cokelat tua.</span>
            </li>
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Atribut:</strong> Kacu/Khasduk Pramuka, baret/topi pramuka, tanda pengenal.</span>
            </li>
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Sepatu:</strong> Sepatu hitam polos dengan kaos kaki hitam.</span>
            </li>
          </ul>
        </div>

        <!-- Friday -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm reveal delay-300">
          <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 bg-purple-100 text-purple-700 font-bold text-[10px] rounded-full uppercase">Jumat</span>
            <iconify-icon icon="solar:calendar-bold" class="text-gray-400 text-xl"></iconify-icon>
          </div>
          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">Busana Muslim / Olahraga</h3>
          <ul class="space-y-2 text-xs text-gray-600 font-light">
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Pagi (Imtaq):</strong> Baju Koko putih / Busana Muslim Sekolah &amp; Peçi hitam (Putra), Jilbab panjang (Putri).</span>
            </li>
            <li class="flex items-start gap-2">
              <iconify-icon icon="solar:check-read-bold" class="text-[#8ebb14] text-base shrink-0 mt-0.5"></iconify-icon>
              <span><strong>Sesi Olahraga:</strong> Kaos &amp; Training Olahraga resmi sekolah pada jam Penjaskes.</span>
            </li>
          </ul>
        </div>

      </div>

    </div>
  </section>

  <!-- Sistem Poin Kredit Kedisiplinan -->
  <section id="sistem-poin" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Edukasi &amp; Pembinaan Berkelanjutan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">SISTEM POIN &amp; PENGHARGAAN</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Sekolah menerapkan sistem pembinaan edukatif berbasis poin untuk mendorong prestasi serta membimbing siswa yang memerlukan penyempurnaan sikap.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Box Poin Penghargaan / Prestasi -->
        <div class="p-8 rounded-3xl bg-gradient-to-br from-emerald-50 to-white border border-emerald-200 shadow-sm reveal">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-xl">
              <iconify-icon icon="solar:stars-bold"></iconify-icon>
            </div>
            <div>
              <h3 class="font-bebas text-2xl text-[#244a70]">Poin Penghargaan (Reward)</h3>
              <span class="text-xs text-emerald-700 font-medium">Apresiasi Kedisiplinan &amp; Prestasi</span>
            </div>
          </div>

          <div class="space-y-4 text-xs text-gray-600">
            <div class="p-3 bg-white rounded-xl border border-emerald-100 flex items-center justify-between">
              <span>Kehadiran 100% Selama 1 Semester</span>
              <span class="font-bold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-lg">+20 Poin</span>
            </div>
            <div class="p-3 bg-white rounded-xl border border-emerald-100 flex items-center justify-between">
              <span>Juara Lomba Tingkat Kabupaten / Provinsi</span>
              <span class="font-bold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-lg">+30 - 50 Poin</span>
            </div>
            <div class="p-3 bg-white rounded-xl border border-emerald-100 flex items-center justify-between">
              <span>Menjadi Petugas Upacara / Pengurus OSIS Aktif</span>
              <span class="font-bold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-lg">+15 Poin</span>
            </div>
            <div class="p-3 bg-white rounded-xl border border-emerald-100 flex items-center justify-between">
              <span>Kelakukan Baik &amp; Membantu Kegiatan Sekolah</span>
              <span class="font-bold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-lg">+10 Poin</span>
            </div>
          </div>
        </div>

        <!-- Box Poin Pelanggaran & Tindakan Pembinaan -->
        <div class="p-8 rounded-3xl bg-gradient-to-br from-rose-50 to-white border border-rose-200 shadow-sm reveal delay-100">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-rose-500 text-white flex items-center justify-center text-xl">
              <iconify-icon icon="solar:danger-triangle-bold"></iconify-icon>
            </div>
            <div>
              <h3 class="font-bebas text-2xl text-[#244a70]">Tahapan Pembinaan Pelanggaran</h3>
              <span class="text-xs text-rose-700 font-medium">Ambang Poin &amp; Tindakan Konseling</span>
            </div>
          </div>

          <div class="space-y-4 text-xs text-gray-600">
            <div class="p-3 bg-white rounded-xl border border-rose-100 flex items-start justify-between gap-2">
              <div>
                <strong class="block text-gray-800">Akumulasi 15 - 30 Poin</strong>
                <p class="text-[11px] text-gray-500">Teguran lisan oleh Wali Kelas &amp; pencatatan di buku pembinaan BK.</p>
              </div>
              <span class="font-bold text-rose-600 bg-rose-100 px-2.5 py-1 rounded-lg shrink-0">SP 1 (Lisan)</span>
            </div>

            <div class="p-3 bg-white rounded-xl border border-rose-100 flex items-start justify-between gap-2">
              <div>
                <strong class="block text-gray-800">Akumulasi 31 - 55 Poin</strong>
                <p class="text-[11px] text-gray-500">Pemanggilan Orang Tua/Wali ke sekolah &amp; pembuatan surat perjanjian tertulis.</p>
              </div>
              <span class="font-bold text-rose-600 bg-rose-100 px-2.5 py-1 rounded-lg shrink-0">SP 2 (Ortu)</span>
            </div>

            <div class="p-3 bg-white rounded-xl border border-rose-100 flex items-start justify-between gap-2">
              <div>
                <strong class="block text-gray-800">Akumulasi 56 - 99 Poin</strong>
                <p class="text-[11px] text-gray-500">Skorsing sementara dan pembinaan intensif khusus bersama Tim BK &amp; Orang Tua.</p>
              </div>
              <span class="font-bold text-rose-600 bg-rose-100 px-2.5 py-1 rounded-lg shrink-0">Skorsing</span>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Alur Pembinaan BK / Tim Kedisiplinan -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Pendekatan Persuasif &amp; Humanis</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">ALUR PROSES PEMBINAAN SISWA</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Sekolah mengedepankan pendekatan bimbingan konseling dan kolaborasi bersama orang tua untuk penyelesaian masalah siswa.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative">

        <!-- Step 1 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm relative reveal">
          <span class="w-8 h-8 rounded-full bg-[#305F8E] text-white font-bebas text-lg flex items-center justify-center mb-4">1</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Identifikasi &amp; Catatan</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Pencatatan oleh Guru Piket / Wali Kelas dalam sistem kedisiplinan harian sekolah.
          </p>
        </div>

        <!-- Step 2 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm relative reveal delay-100">
          <span class="w-8 h-8 rounded-full bg-[#305F8E] text-white font-bebas text-lg flex items-center justify-center mb-4">2</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Konseling Pribadi BK</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Guru Bimbingan Konseling (BK) melakukan wawancara pribadi untuk menggali akar masalah.
          </p>
        </div>

        <!-- Step 3 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm relative reveal delay-200">
          <span class="w-8 h-8 rounded-full bg-[#8ebb14] text-white font-bebas text-lg flex items-center justify-center mb-4">3</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Komunikasi Orang Tua</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Penyampaian informasi ke orang tua/wali murid guna menyelaraskan pembinaan di rumah.
          </p>
        </div>

        <!-- Step 4 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm relative reveal delay-300">
          <span class="w-8 h-8 rounded-full bg-amber-500 text-white font-bebas text-lg flex items-center justify-center mb-4">4</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Evaluasi Perubahan</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Pemantauan berkala hingga tercapai perubahan perilaku positif yang diharapkan.
          </p>
        </div>

      </div>

    </div>
  </section>

  <!-- Download Buku Saku / Panduan Dokumen (Tanpa Form) -->
  <section id="download-panduan" class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="bg-gradient-to-r from-[#244a70] via-[#305F8E] to-[#244a70] rounded-3xl p-8 sm:p-12 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-8 reveal">
        <div class="space-y-3 text-center md:text-left max-w-xl">
          <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-widest inline-block">
            Dokumen Resmi
          </span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-white">UNDUH BUKU SAKU TATA TERTIB LENGKAP</h2>
          <p class="text-xs sm:text-sm text-blue-100/90 font-light leading-relaxed">
            Dapatkan file PDF resmi panduan kedisiplinan, aturan seragam detail, dan poin tata tertib peserta didik SMPN 1 Blang Pegayon untuk dibaca oleh orang tua dan siswa.
          </p>
        </div>

        <div class="shrink-0">
          @php($tatibDocument = \App\Models\SchoolDocument::where('slug', 'buku-saku-tata-tertib')->where('status', 'published')->first())
          @if($tatibDocument)
            <a href="{{ route('dokumen.download', $tatibDocument->slug) }}" class="inline-flex items-center gap-3 px-8 py-4 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-2xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
              <iconify-icon icon="solar:download-square-bold" class="text-2xl"></iconify-icon>
              Download Buku Saku (PDF)
            </a>
          @else
            <span class="inline-flex cursor-not-allowed items-center gap-3 rounded-2xl bg-white/15 px-8 py-4 text-xs font-bold uppercase tracking-wide text-blue-100">Buku saku belum diunggah</span>
          @endif
        </div>
      </div>

    </div>
  </section>
</x-layout>
