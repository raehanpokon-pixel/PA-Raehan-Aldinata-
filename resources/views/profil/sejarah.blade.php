<x-layout>
  <!-- Hero Banner Header Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-10 -left-10 w-96 h-96 rounded-full bg-[#D4FF33]/15 blur-[100px] animate-glow pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Breadcrumb Nav -->
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Profil</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Sejarah &amp; Identitas</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4 drop-shadow-sm">
        SEJARAH &amp; IDENTITAS SEKOLAH
      </h1>
      <p class="reveal delay-200 text-lg sm:text-xl text-blue-100/90 max-w-2xl mx-auto font-light leading-relaxed">
        Jejak Panjang Perjalanan, Legitimasi Resmi, dan Identitas Visual SMP Negeri 1 Blang Pegayon
      </p>
    </div>
  </section>

  <!-- Narasi Utama Sejarah Section -->
  <section class="py-20 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Text Narasi -->
        <div class="lg:col-span-7 reveal-left space-y-6">
          <div>
            <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Latar Belakang Pendirian</span>
            <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight leading-none mb-4">
              Membangun Tonggak Pendidikan di Bumi Gayo Lues
            </h2>
            <div class="w-20 h-1.5 bg-[#D4FF33] rounded-full"></div>
          </div>

          <div class="prose prose-lg text-gray-600 font-light leading-relaxed space-y-4 text-sm sm:text-base">
            <p>
              Berdirinya <strong class="text-[#244a70] font-semibold">SMP Negeri 1 Blang Pegayon</strong> tidak terlepas dari aspirasi dan cita-cita besar masyarakat Kecamatan Blang Pegayon untuk memiliki pusat pendidikan menengah pertama yang mandiri, berkualitas, dan terjangkau bagi generasi muda setempat.
            </p>
            <p>
              Pada awal pembentukannya, fasilitas sekolah masih sangat terbatas. Namun, berkat semangat gotong royong tokoh masyarakat, dukungan Pemerintah Kabupaten Gayo Lues, serta dedikasi para guru perintis, sekolah ini berhasil menyelenggarakan kegiatan belajar mengajar secara konsisten dan meluluskan angkatan demi angkatan murid yang berprestasi.
            </p>
            <p>
              Seiring berjalannya waktu, SMPN 1 Blang Pegayon terus mengalami transformasi pesat. Dari gedung sederhana hingga kini berkembang menjadi kompleks pendidikan modern yang dilengkapi laboratorium IPA, laboratorium komputer, perpustakaan digital, serta sarana olahraga yang memadai, tanpa mengesampingkan akar budaya serta nilai-nilai syariat Islam yang menjadi ciri khas daerah Gayo Lues.
            </p>
          </div>
        </div>

        <!-- Visual Side Card -->
        <div class="lg:col-span-5 reveal-right">
          <div class="relative p-8 rounded-3xl bg-gradient-to-br from-[#244a70] to-[#305F8E] text-white shadow-2xl overflow-hidden">
            <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
              <iconify-icon icon="solar:history-bold-duotone" class="text-[220px] text-white"></iconify-icon>
            </div>

            <div class="relative z-10 space-y-6">
              <div class="w-14 h-14 rounded-2xl bg-[#D4FF33] text-[#305F8E] flex items-center justify-center font-bold">
                <iconify-icon icon="solar:library-bold" class="text-3xl"></iconify-icon>
              </div>

              <h3 class="font-bebas text-3xl text-white tracking-wide">
                KOMITMEN LINTAS GENERASI
              </h3>

              <p class="text-xs text-blue-100 font-light leading-relaxed">
                "Lebih dari sekadar bangunan fisik, sejarah SMPN 1 Blang Pegayon adalah kisah tentang kerja keras, dedikasi pendidik, dan harapan ribuan keluarga di Blang Pegayon untuk masa depan anak-anak mereka."
              </p>

              <div class="pt-6 border-t border-white/10 grid grid-cols-2 gap-4 text-center">
                <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                  <span class="block font-bold text-[#D4FF33] text-xl">20+</span>
                  <span class="text-[11px] text-blue-200">Tahun Mengabdi</span>
                </div>
                <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                  <span class="block font-bold text-[#D4FF33] text-xl">1000+</span>
                  <span class="text-[11px] text-blue-200">Alumni Tersebar</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Periodesasi Sejarah (Timeline Detail) -->
  <section class="py-20 bg-[#f0f9ff] border-t border-b border-[#305F8E]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Fase Milestone Perkembangan</span>
        <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight">PERIODESASI PERJALANAN</h2>
        <div class="w-16 h-1.5 bg-[#D4FF33] rounded-full mx-auto mt-3"></div>
      </div>

      <div class="max-w-4xl mx-auto relative">
        <!-- Vertical Line Line -->
        <div class="hidden sm:block absolute left-1/2 transform -translate-x-1/2 top-0 bottom-0 w-0.5 bg-[#305F8E]/20"></div>

        <div class="space-y-12">
          <!-- Timeline Item 1 -->
          <div class="relative flex flex-col sm:flex-row items-center reveal">
            <div class="flex items-center justify-start w-full sm:w-1/2 sm:pr-8 mb-4 sm:mb-0 sm:text-right">
              <div class="w-full bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift">
                <span class="inline-block px-3 py-1 bg-[#305F8E] text-white text-xs font-bold rounded-full mb-2">Fase I: Rintisan Awal</span>
                <h3 class="font-bold text-[#244a70] text-lg mb-2">Pendirian &amp; Penataan Lembaga</h3>
                <p class="text-xs text-gray-600 font-light leading-relaxed">
                  Inisiasi pendirian sekolah oleh Dinas Pendidikan dan Pemkab Gayo Lues guna menampung lulusan SD dari seluruh desa di Kecamatan Blang Pegayon. Operasional awal dimulai dengan beberapa rombel utama.
                </p>
              </div>
            </div>
            <div class="absolute left-1/2 transform -translate-x-1/2 hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-[#305F8E] text-[#D4FF33] border-4 border-white shadow-md z-10 font-bold text-xs">
              01
            </div>
            <div class="w-full sm:w-1/2 sm:pl-8"></div>
          </div>

          <!-- Timeline Item 2 -->
          <div class="relative flex flex-col sm:flex-row items-center reveal delay-100">
            <div class="w-full sm:w-1/2 sm:pr-8"></div>
            <div class="absolute left-1/2 transform -translate-x-1/2 hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-[#305F8E] text-[#D4FF33] border-4 border-white shadow-md z-10 font-bold text-xs">
              02
            </div>
            <div class="flex items-center justify-start w-full sm:w-1/2 sm:pl-8">
              <div class="w-full bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift">
                <span class="inline-block px-3 py-1 bg-[#8ebb14] text-white text-xs font-bold rounded-full mb-2">Fase II: Pembangunan Sarpras</span>
                <h3 class="font-bold text-[#244a70] text-lg mb-2">Ekspansional Gedung &amp; Fasilitas</h3>
                <p class="text-xs text-gray-600 font-light leading-relaxed">
                  Pembangunan gedung permanen tambahan, laboratorium sains, ruang perpustakaan, musholla, serta perbaikan lapangan olahraga. Akreditasi sekolah terus membaik.
                </p>
              </div>
            </div>
          </div>

          <!-- Timeline Item 3 -->
          <div class="relative flex flex-col sm:flex-row items-center reveal delay-200">
            <div class="flex items-center justify-start w-full sm:w-1/2 sm:pr-8 mb-4 sm:mb-0 sm:text-right">
              <div class="w-full bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift">
                <span class="inline-block px-3 py-1 bg-[#305F8E] text-white text-xs font-bold rounded-full mb-2">Fase III: Penguatan Akademik</span>
                <h3 class="font-bold text-[#244a70] text-lg mb-2">Prestasi &amp; Pelestarian Seni Gayo</h3>
                <p class="text-xs text-gray-600 font-light leading-relaxed">
                  Mulai mencetak prestasi di ajang OSN, O2SN, dan FLS2N tingkat kabupaten. Pembentukan grup seni Tari Saman dan Bines sekolah sebagai wujud pelestarian kearifan lokal.
                </p>
              </div>
            </div>
            <div class="absolute left-1/2 transform -translate-x-1/2 hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-[#305F8E] text-[#D4FF33] border-4 border-white shadow-md z-10 font-bold text-xs">
              03
            </div>
            <div class="w-full sm:w-1/2 sm:pl-8"></div>
          </div>

          <!-- Timeline Item 4 -->
          <div class="relative flex flex-col sm:flex-row items-center reveal delay-300">
            <div class="w-full sm:w-1/2 sm:pr-8"></div>
            <div class="absolute left-1/2 transform -translate-x-1/2 hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-[#305F8E] text-[#D4FF33] border-4 border-white shadow-md z-10 font-bold text-xs">
              04
            </div>
            <div class="flex items-center justify-start w-full sm:w-1/2 sm:pl-8">
              <div class="w-full bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover-lift">
                <span class="inline-block px-3 py-1 bg-[#8ebb14] text-white text-xs font-bold rounded-full mb-2">Fase IV: Era Digital &amp; Kurikulum Merdeka</span>
                <h3 class="font-bold text-[#244a70] text-lg mb-2">Transformasi Modern &amp; Berkarakter</h3>
                <p class="text-xs text-gray-600 font-light leading-relaxed">
                  Penerapan penuh Kurikulum Merdeka, peningkatan literasi digital guru dan siswa melalui ANBK, serta pembiasaan karakter Profil Pelajar Pancasila berlandaskan nilai syariat.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Riwayat Kepemimpinan Sekolah -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Pengabdian Kepala Sekolah</span>
        <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight">RIWAYAT KEPEMIMPINAN</h2>
        <div class="w-16 h-1.5 bg-[#D4FF33] rounded-full mx-auto mt-3"></div>
      </div>

      <div class="max-w-4xl mx-auto bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm reveal">
        <div class="space-y-4">
          <!-- Leader 1 -->
          <div class="p-4 rounded-xl bg-white border border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover-lift">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 rounded-full bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center font-bold text-sm shrink-0">
                01
              </div>
              <div>
                <h4 class="font-bold text-[#244a70] text-base">Drs. H. Ahmad Rizal, M.Pd.</h4>
                <p class="text-xs text-gray-500">Kepala Sekolah Aktif</p>
              </div>
            </div>
            <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-xs rounded-full">
              Periode Sekarang
            </span>
          </div>

          <!-- Leader 2 -->
          <div class="p-4 rounded-xl bg-white border border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover-lift">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center font-bold text-sm shrink-0">
                02
              </div>
              <div>
                <h4 class="font-bold text-[#244a70] text-base">Kepala Sekolah Pendahulu II</h4>
                <p class="text-xs text-gray-500">Penguatan Manajemen &amp; Sarana Akademik</p>
              </div>
            </div>
            <span class="px-3 py-1 bg-gray-100 text-gray-600 font-medium text-xs rounded-full">
              Periode Sebelumnya
            </span>
          </div>

          <!-- Leader 3 -->
          <div class="p-4 rounded-xl bg-white border border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover-lift">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center font-bold text-sm shrink-0">
                03
              </div>
              <div>
                <h4 class="font-bold text-[#244a70] text-base">Kepala Sekolah Pendahulu I</h4>
                <p class="text-xs text-gray-500">Perintis Operasional Sekolah</p>
              </div>
            </div>
            <span class="px-3 py-1 bg-gray-100 text-gray-600 font-medium text-xs rounded-full">
              Periode Rintisan
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Identitas Resmi Sekolah Section -->
  <section class="py-20 bg-[#f0f9ff] border-t border-b border-[#305F8E]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Legitimasi &amp; Data Kelembagaan</span>
        <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight">IDENTITAS RESMI SEKOLAH</h2>
        <div class="w-16 h-1.5 bg-[#D4FF33] rounded-full mx-auto mt-3"></div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Data Card -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm reveal-left">
          <h3 class="font-bold text-[#244a70] text-xl mb-6 pb-4 border-b border-gray-100 flex items-center gap-2">
            <iconify-icon icon="solar:document-text-bold" class="text-[#305F8E] text-2xl"></iconify-icon>
            Profil Formal Lembaga
          </h3>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8 text-sm">
            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">Nama Sekolah</span>
              <span class="font-bold text-[#244a70] text-base">SMP Negeri 1 Blang Pegayon</span>
            </div>

            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">NPSN</span>
              <span class="font-bold text-[#244a70] text-base">1080XXXX</span>
            </div>

            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">NSS</span>
              <span class="font-bold text-[#244a70] text-base">20111XXXXXXX</span>
            </div>

            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">Status Sekolah</span>
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 mt-1">
                Negeri
              </span>
            </div>

            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">Bentuk Pendidikan</span>
              <span class="font-bold text-[#244a70]">Sekolah Menengah Pertama (SMP)</span>
            </div>

            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">Status Kepemilikan</span>
              <span class="font-bold text-[#244a70]">Pemerintah Kabupaten Gayo Lues</span>
            </div>

            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">SK Pendirian Sekolah</span>
              <span class="font-semibold text-gray-700">421/XXX/SK/200X</span>
            </div>

            <div>
              <span class="text-xs text-gray-400 block uppercase font-medium">Akreditasi</span>
              <span class="inline-flex items-center gap-1 font-bold text-[#8ebb14]">
                <iconify-icon icon="solar:stars-bold" class="text-lg"></iconify-icon>
                Terakreditasi (B)
              </span>
            </div>
          </div>
        </div>

        <!-- Alamat & Kontak Card -->
        <div class="bg-[#244a70] text-white rounded-3xl p-8 shadow-xl relative overflow-hidden reveal-right flex flex-col justify-between">
          <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
            <iconify-icon icon="solar:map-point-bold-duotone" class="text-[200px] text-white"></iconify-icon>
          </div>

          <div>
            <h3 class="font-bold text-white text-xl mb-6 pb-4 border-b border-white/10 flex items-center gap-2">
              <iconify-icon icon="solar:map-point-bold" class="text-[#D4FF33] text-2xl"></iconify-icon>
              Lokasi &amp; Kontak
            </h3>

            <div class="space-y-4 text-xs font-light text-blue-100">
              <div>
                <span class="text-blue-300 font-semibold block uppercase text-[10px] tracking-wider">Alamat Lengkap</span>
                <p class="text-sm font-normal mt-0.5">
                  Jl. Blang Pegayon, Kecamatan Blang Pegayon, Kabupaten Gayo Lues, Provinsi Aceh, Kode Pos 24653.
                </p>
              </div>

              <div>
                <span class="text-blue-300 font-semibold block uppercase text-[10px] tracking-wider">Email Resmi</span>
                <p class="text-sm font-normal mt-0.5">smpn1blangpegayon@gmail.sch.id</p>
              </div>

              <div>
                <span class="text-blue-300 font-semibold block uppercase text-[10px] tracking-wider">Waktu Belajar</span>
                <p class="text-sm font-normal mt-0.5">Pagi / 6 Hari Kerja (Senin - Sabtu)</p>
              </div>
            </div>
          </div>

          <div class="pt-6 border-t border-white/10 mt-6">
            <a href="#lokasi-map" class="inline-flex items-center gap-2 text-xs font-bold text-[#D4FF33] hover:underline">
              <span>Buka Petunjuk Arah (Google Maps)</span>
              <iconify-icon icon="solar:alt-arrow-right-bold"></iconify-icon>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Makna Logo & Identitas Visual -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">Filosofi Lambang</span>
        <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight">MAKNA LOGO SEKOLAH</h2>
        <div class="w-16 h-1.5 bg-[#D4FF33] rounded-full mx-auto mt-3"></div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Logo Feature 1 -->
        <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:star-bold" class="text-2xl text-[#8ebb14]"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-2">Bintang Segi Lima</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Melambangkan Ketuhanan Yang Maha Esa dan penanaman nilai-nilai syariat Islam yang melandasi setiap langkah pendidikan.
          </p>
        </div>

        <!-- Logo Feature 2 -->
        <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal delay-100">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:book-bookmark-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-2">Buku Terbuka</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Menyimbolkan semangat ilmu pengetahuan, literasi, serta komitmen belajar sepanjang hayat tanpa henti.
          </p>
        </div>

        <!-- Logo Feature 3 -->
        <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:palette-bold" class="text-2xl text-[#305F8E]"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-2">Motif Kerawang Gayo</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Wujud kebanggaan dan pelestarian identitas budaya lokal Gayo Lues sebagai pondasi nilai mulia siswa.
          </p>
        </div>

        <!-- Logo Feature 4 -->
        <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal delay-300">
          <div class="w-12 h-12 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center mb-4">
            <iconify-icon icon="solar:shield-keyhole-bold" class="text-2xl text-[#8ebb14]"></iconify-icon>
          </div>
          <h4 class="font-bold text-[#244a70] text-base mb-2">Perisai Segi Lima</h4>
          <p class="text-xs text-gray-500 font-light leading-relaxed">
            Melambangkan benteng perlindungan moral dan karakter generasi muda dari pengaruh negatif era globalisasi.
          </p>
        </div>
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
        Lihat daftar dewan guru dan struktur organisasi pengelola SMP Negeri 1 Blang Pegayon.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="#guru" class="pulse-btn px-8 py-4 bg-[#D4FF33] text-[#305F8E] font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl uppercase tracking-wide text-sm sm:text-base">
          Daftar Guru &amp; Staf
        </a>
        <a href="#fasilitas" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-lg border border-white/20 transition-all uppercase tracking-wide text-sm sm:text-base backdrop-blur-md">
          Lihat Fasilitas
        </a>
      </div>
    </div>
  </section>
</x-layout>
