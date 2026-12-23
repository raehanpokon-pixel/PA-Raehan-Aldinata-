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
        <span>Kesiswaan</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Info Beasiswa</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        INFORMASI BEASISWA SISWA
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed mb-8">
        Mewujudkan akses pendidikan yang merata, berkeadilan, dan memotivasi pencapaian prestasi peserta didik di SMPN 1 Blang Pegayon melalui berbagai jalur program beasiswa.
      </p>

      <!-- Quick Nav Buttons -->
      <div class="reveal delay-300 flex flex-wrap justify-center gap-4">
        <a href="#jenis-beasiswa" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
          <iconify-icon icon="solar:case-round-minimalistic-bold" class="text-lg"></iconify-icon>
          Program Beasiswa
        </a>
        <a href="#persyaratan" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white border border-white/30 font-bold text-xs sm:text-sm rounded-xl hover:bg-white/20 transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:checklist-minimalistic-bold" class="text-lg"></iconify-icon>
          Persyaratan Berkas
        </a>
        <a href="#alur-pengajuan" class="inline-flex items-center gap-2 px-6 py-3 bg-[#8ebb14] text-white font-bold text-xs sm:text-sm rounded-xl hover:bg-[#7aa50f] transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:route-bold" class="text-lg"></iconify-icon>
          Alur &amp; Jadwal
        </a>
      </div>
    </div>
  </section>

  <!-- Highlight Ringkasan Statistik Beasiswa -->
  <section class="py-8 bg-white relative z-20 -mt-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 bg-white p-6 rounded-3xl shadow-xl border border-gray-100 text-center">
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">150+</span>
        <span class="text-xs text-gray-500 font-medium">Penerima PIP Kemendikbud</span>
      </div>
      <div class="p-3 lg:border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">4</span>
        <span class="text-xs text-gray-500 font-medium">Jalur Beasiswa Aktif</span>
      </div>
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#8ebb14]">100%</span>
        <span class="text-xs text-gray-500 font-medium">Penyaluran Tepat Sasaran</span>
      </div>
      <div class="p-3">
        <span class="block font-bebas text-4xl sm:text-5xl text-amber-500">2x</span>
        <span class="text-xs text-gray-500 font-medium">Periode Tahunan (Semester)</span>
      </div>
    </div>
  </section>

  <!-- Program / Jenis Beasiswa -->
  <section id="jenis-beasiswa" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Bantuan &amp; Apresiasi Siswa</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">PROGRAM BEASISWA TERSEDIA</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          SMPN 1 Blang Pegayon memfasilitasi dan mengelola berbagai jalur dukungan pendidikan dari pemerintah pusat, daerah, maupun lembaga zakat/kemitraan.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Beasiswa 1: PIP -->
        <div class="p-8 rounded-3xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal">
          <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-[#305F8E] text-white flex items-center justify-center text-2xl shadow-md">
              <iconify-icon icon="solar:diploma-bold"></iconify-icon>
            </div>
            <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-wider">
              Pemerintah Pusat
            </span>
          </div>

          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">1. Program Indonesia Pintar (PIP)</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
            Bantuan tunai pendidikan dari Kemendikbudristek bagi siswa pemegang Kartu Indonesia Pintar (KIP), PKH, atau yang terdaftar dalam DTKS untuk membantu biaya personal pendidikan.
          </p>

          <div class="space-y-2 border-t border-gray-200/60 pt-4 text-xs text-gray-600">
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Nominal Bantuan:</span>
              <span class="font-bold text-[#244a70]">Rp 750.000 / Tahun</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Kriteria Utama:</span>
              <span class="font-bold text-[#305F8E]">Pemegang KIP / Terdata DTKS</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Metode Penyaluran:</span>
              <span class="font-bold text-gray-700">Pencairan Rekening SimPel</span>
            </div>
          </div>
        </div>

        <!-- Beasiswa 2: Beasiswa Prestasi -->
        <div class="p-8 rounded-3xl bg-gradient-to-br from-lime-50/60 to-white border border-lime-200 shadow-sm hover-lift reveal delay-100">
          <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-[#8ebb14] text-white flex items-center justify-center text-2xl shadow-md">
              <iconify-icon icon="solar:cup-star-bold"></iconify-icon>
            </div>
            <span class="px-3 py-1 bg-lime-100 text-[#8ebb14] font-bold text-[10px] rounded-full uppercase tracking-wider">
              Apresiasi Sekolah
            </span>
          </div>

          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">2. Beasiswa Prestasi Akademik &amp; Non-Akademik</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
            Penghargaan khusus dari sekolah &amp; komite untuk siswa berprestasi peringkat juara umum paralel kelas, serta peraih medali dalam ajang FLS2N, O2SN, OSN, atau MTQ.
          </p>

          <div class="space-y-2 border-t border-gray-200/60 pt-4 text-xs text-gray-600">
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Bentuk Bantuan:</span>
              <span class="font-bold text-[#244a70]">Bebas Biaya Kegiatan &amp; Tabungan</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Kriteria Utama:</span>
              <span class="font-bold text-[#8ebb14]">Juara Paralel / Lomba Tingkat Kab-Prov</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Penetapan:</span>
              <span class="font-bold text-gray-700">Akhir Semester</span>
            </div>
          </div>
        </div>

        <!-- Beasiswa 3: Baitul Mal / BAZNAS Gayo Lues -->
        <div class="p-8 rounded-3xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl shadow-md">
              <iconify-icon icon="solar:hands-heart-bold"></iconify-icon>
            </div>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-[10px] rounded-full uppercase tracking-wider">
              Pemerintah Daerah / Zakat
            </span>
          </div>

          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">3. Bantuan Santunan Baitul Mal / BAZNAS</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
            Program perlindungan sosial bagi peserta didik yatim, piatu, atau dari keluarga kurang mampu yang diusulkan melalui rekomendasi Baitul Mal Kabupaten Gayo Lues / BAZNAS.
          </p>

          <div class="space-y-2 border-t border-gray-200/60 pt-4 text-xs text-gray-600">
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Bentuk Bantuan:</span>
              <span class="font-bold text-[#244a70]">Santunan Perlengkapan &amp; Uang Saku</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Kriteria Utama:</span>
              <span class="font-bold text-amber-600">Anak Yatim / Piatu / Fakir Miskin</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Pengusulan:</span>
              <span class="font-bold text-gray-700">Kolektif Melalui Tim BK Sekolah</span>
            </div>
          </div>
        </div>

        <!-- Beasiswa 4: Tahfiz Al-Qur'an -->
        <div class="p-8 rounded-3xl bg-gradient-to-br from-blue-50/60 to-white border border-blue-200 shadow-sm hover-lift reveal delay-300">
          <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 rounded-2xl bg-[#305F8E] text-white flex items-center justify-center text-2xl shadow-md">
              <iconify-icon icon="solar:book-bookmark-bold"></iconify-icon>
            </div>
            <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-wider">
              Program Unggulan
            </span>
          </div>

          <h3 class="font-bebas text-2xl text-[#244a70] mb-2">4. Beasiswa Penghafal Al-Qur'an (Tahfiz)</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
            Beasiswa apresiasi dari mitra donatur sekolah bagi siswa yang berhasil menyelesaikan hafalan Al-Qur'an (Juz 30 penuh atau tambahan Juz lainnya) serta lulus tes munaqasyah.
          </p>

          <div class="space-y-2 border-t border-gray-200/60 pt-4 text-xs text-gray-600">
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Bentuk Bantuan:</span>
              <span class="font-bold text-[#244a70]">Uang Pembinaan &amp; Syahadah Tahfiz</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Kriteria Utama:</span>
              <span class="font-bold text-[#305F8E]">Lulus Ujian Munaqasyah Tahfiz</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="font-medium text-gray-500">Penyerahan:</span>
              <span class="font-bold text-gray-700">Momen Wisuda Tahfiz Sekolah</span>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Persyaratan Umum & Checkist Berkas -->
  <section id="persyaratan" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Kelengkapan Adminstrasi</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">BERKAS PERSYARATAN BEASISWA</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Silakan siapkan dan serahkan berkas dokumen fisik berikut ke Ruang Bimbingan Konseling (BK) / Panitia Beasiswa Sekolah.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Checklist Beasiswa PIP & Kurang Mampu -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm reveal">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#305F8E] flex items-center justify-center text-xl">
              <iconify-icon icon="solar:folder-with-files-bold"></iconify-icon>
            </div>
            <div>
              <h3 class="font-bebas text-2xl text-[#244a70]">Persyaratan Jalur PIP / Ekonomi</h3>
              <p class="text-xs text-gray-500">Bagi pengusulan PIP baru / Bantuan Kurang Mampu</p>
            </div>
          </div>

          <ul class="space-y-3 text-xs text-gray-600">
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Fotokopi Kartu Keluarga (KK) &amp; Akta Kelahiran Siswa (1 lembar).</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Fotokopi Kartu Indonesia Pintar (KIP) / PKH / KKS (jika ada).</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Surat Keterangan Tidak Mampu (SKTM) dari Pengulu/Kades setempat bagi yang belum memiliki KIP.</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Fotokopi Rapor Semester Terakhir (Disertai legalisir wali kelas).</span>
            </li>
          </ul>
        </div>

        <!-- Checklist Beasiswa Prestasi & Tahfiz -->
        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm reveal delay-100">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-lime-100 text-[#8ebb14] flex items-center justify-center text-xl">
              <iconify-icon icon="solar:medal-star-bold"></iconify-icon>
            </div>
            <div>
              <h3 class="font-bebas text-2xl text-[#244a70]">Persyaratan Jalur Prestasi &amp; Tahfiz</h3>
              <p class="text-xs text-gray-500">Bagi peraih juara kelas, lomba, &amp; penghafal Al-Qur'an</p>
            </div>
          </div>

          <ul class="space-y-3 text-xs text-gray-600">
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Fotokopi Sertifikat / Piagam Penghargaan Kejuaraan Resmi (Tingkat Kecamatan, Kab, Prov, atau Nasional).</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Fotokopi Rapor menunjukkan Peringkat Paralel (Bagi Jalur Prestasi Akademik).</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Kartu/Buku Setoran Hafalan Al-Qur'an yang ditandatangani Pembina Tahfiz (Bagi Jalur Tahfiz).</span>
            </li>
            <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-lg shrink-0 mt-0.5"></iconify-icon>
              <span>Surat Rekomendasi dari Guru Pembimbing / Wali Kelas.</span>
            </li>
          </ul>
        </div>

      </div>

    </div>
  </section>

  <!-- Alur Pengajuan Beasiswa -->
  <section id="alur-pengajuan" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Prosedur Transparan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">TAHAPAN PENGAJUAN &amp; PENYALURAN</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Proses verifikasi yang cermat memastikan bahwa bantuan pendidikan diterima oleh siswa yang paling berhak.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Step 1 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal">
          <span class="w-10 h-10 rounded-2xl bg-[#305F8E] text-white font-bebas text-xl flex items-center justify-center mb-4">1</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Pendataan / Sosialisasi</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Pengumuman pembukaan kuota beasiswa melalui wali kelas &amp; pengumpulan awal data siswa pemegang KIP/DTKS.
          </p>
        </div>

        <!-- Step 2 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal delay-100">
          <span class="w-10 h-10 rounded-2xl bg-[#305F8E] text-white font-bebas text-xl flex items-center justify-center mb-4">2</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Penyerahan Berkas</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Orang tua/siswa menyerahkan dokumen kelengkapan fisik ke Tim Beasiswa / BK Sekolah sesuai jadwal.
          </p>
        </div>

        <!-- Step 3 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal delay-200">
          <span class="w-10 h-10 rounded-2xl bg-[#8ebb14] text-white font-bebas text-xl flex items-center justify-center mb-4">3</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Verifikasi &amp; Usulan</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Tim Sekolah memverifikasi berkas, melakukan validasi Dapodik, dan mengunggah usulan ke dinas/kementerian.
          </p>
        </div>

        <!-- Step 4 -->
        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-100 hover-lift reveal delay-300">
          <span class="w-10 h-10 rounded-2xl bg-amber-500 text-white font-bebas text-xl flex items-center justify-center mb-4">4</span>
          <h3 class="font-bold text-[#244a70] text-base mb-2">Pencairan &amp; Laporan</h3>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Pencairan dana secara langsung ke rekening siswa atau penyerahan apresiasi pada acara resmi sekolah.
          </p>
        </div>

      </div>

    </div>
  </section>

  <!-- FAQ Beasiswa -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center mb-12 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Tanya Jawab</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">PERTANYAAN SEPUTAR BEASISWA</h2>
      </div>

      <div class="space-y-4 reveal">

        <details class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#244a70] text-sm sm:text-base">
            <span>Bagaimana cara mengecek apakah anak saya mendapatkan dana PIP?</span>
            <span class="transition group-open:rotate-180">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-[#305F8E] text-lg"></iconify-icon>
            </span>
          </summary>
          <p class="mt-3 text-xs text-gray-600 leading-relaxed font-light">
            Orang tua dapat menanyakan langsung kepada Tim Operator Dapodik / Guru BK di sekolah, atau secara mandiri mengecek melalui portal resmi Kemendikbud di <a href="https://pip.kemdikbud.go.id" target="_blank" class="text-blue-600 underline font-normal">pip.kemdikbud.go.id</a> menggunakan NISN dan NIK siswa.
          </p>
        </details>

        <details class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#244a70] text-sm sm:text-base">
            <span>Apakah siswa yang belum memiliki Kartu KIP tetap bisa mendaftar?</span>
            <span class="transition group-open:rotate-180">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-[#305F8E] text-lg"></iconify-icon>
            </span>
          </summary>
          <p class="mt-3 text-xs text-gray-600 leading-relaxed font-light">
            Bisa. Siswa dari keluarga kurang mampu yang belum ber-KIP dapat melampirkan Surat Keterangan Tidak Mampu (SKTM) dari kantor desa/kelurahan setempat agar diusulkan sekolah ke dalam usulan kuota PIP Dapodik / Bantuan Pemda.
          </p>
        </details>

        <details class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm [&_summary::-webkit-details-marker]:hidden">
          <summary class="flex items-center justify-between cursor-pointer font-bold text-[#244a70] text-sm sm:text-base">
            <span>Di mana lokasi ruang konsultasi Beasiswa di sekolah?</span>
            <span class="transition group-open:rotate-180">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-[#305F8E] text-lg"></iconify-icon>
            </span>
          </summary>
          <p class="mt-3 text-xs text-gray-600 leading-relaxed font-light">
            Konsultasi dan penyerahan berkas dapat dilayani setiap hari kerja (Senin–Jumat, 08.00–14.00 WIB) di Ruang Bimbingan &amp; Konseling (BK) / Tata Usaha SMPN 1 Blang Pegayon.
          </p>
        </details>

      </div>

    </div>
  </section>

  <!-- Layanan Informasi & Download Panduan -->
  <section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="bg-gradient-to-r from-[#244a70] via-[#305F8E] to-[#244a70] rounded-3xl p-8 sm:p-12 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-8 reveal">
        <div class="space-y-3 text-center md:text-left max-w-xl">
          <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-widest inline-block">
            Pusat Informasi
          </span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-white">BUTUH INFORMASI LEBIH LANJUT?</h2>
          <p class="text-xs sm:text-sm text-blue-100/90 font-light leading-relaxed">
            Unduh brosur petunjuk teknis pengajuan beasiswa atau hubungi panitia beasiswa sekolah melalui WhatsApp resmi SMPN 1 Blang Pegayon.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 shrink-0">
          @php($beasiswaDocument = \App\Models\SchoolDocument::where('slug', 'juknis-beasiswa')->where('status', 'published')->first())
          @if($beasiswaDocument)
            <a href="{{ route('dokumen.download', $beasiswaDocument->slug) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[#D4FF33] text-[#305F8E] font-bold text-xs rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
              <iconify-icon icon="solar:download-square-bold" class="text-xl"></iconify-icon>
              Juknis Beasiswa (PDF)
            </a>
          @else
            <span class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-white/15 px-6 py-3.5 text-xs font-bold uppercase tracking-wide text-blue-100">Juknis beasiswa belum diunggah</span>
          @endif
          <a href="https://wa.me/628123456789" target="_blank" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/10 backdrop-blur-md text-white border border-white/30 font-bold text-xs rounded-xl hover:bg-white/20 transition-all uppercase tracking-wide">
            <iconify-icon icon="solar:phone-calling-bold" class="text-xl"></iconify-icon>
            Layanan WA Sekolah
          </a>
        </div>
      </div>

    </div>
  </section>
</x-layout>
