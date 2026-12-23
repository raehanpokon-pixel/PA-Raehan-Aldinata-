<x-layout>
  <!-- Hero Banner Header Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute top-[-10%] right-[-5%] w-96 h-96 rounded-full bg-[#D4FF33]/15 blur-[100px] animate-glow pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Breadcrumb Nav -->
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Profil</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Sambutan Kepala Sekolah</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4 drop-shadow-sm">
        SAMBUTAN KEPALA SEKOLAH
      </h1>
      <p class="reveal delay-200 text-lg sm:text-xl text-blue-100/90 max-w-2xl mx-auto font-light leading-relaxed">
        SMP Negeri 1 Blang Pegayon — Membangun Generasi Cerdas, Berkarakter, dan Berakhlak Mulia di Kabupaten Gayo Lues
      </p>
    </div>
  </section>

  <!-- Main Content Section -->
  <section class="py-20 md:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

        <!-- Left Column: Card Foto & Profil Kepala Sekolah -->
        <div class="lg:col-span-5 reveal-left sticky top-28">
          <div class="relative rounded-2xl shadow-2xl overflow-hidden bg-gray-900 border border-gray-100 group">
            <!-- Foto Utama -->
            <div class="h-[420px] sm:h-[500px] relative overflow-hidden">
              <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80"
                   alt="Kepala Sekolah SMPN 1 Blang Pegayon"
                   class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
              <div class="absolute inset-0 bg-gradient-to-t from-[#244a70] via-[#244a70]/40 to-transparent"></div>
            </div>

            <!-- Detail Info Card Overlay -->
            <div class="p-8 relative z-10 bg-[#244a70] text-white border-t border-white/10">
              <span class="inline-block px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-xs rounded-full uppercase tracking-widest mb-3">
                Kepala Sekolah
              </span>
              <h3 class="font-bebas text-3xl sm:text-4xl text-white leading-tight mb-1">
                Drs. H. Ahmad Rizal, M.Pd.
              </h3>
              <p class="text-xs text-blue-200 font-light tracking-wide mb-4">
                NIP. 19680512 199403 1 004
              </p>

              <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs text-blue-100">
                <span class="flex items-center gap-1.5">
                  <iconify-icon icon="solar:buildings-3-bold" class="text-[#D4FF33] text-base"></iconify-icon>
                  SMPN 1 Blang Pegayon
                </span>
                <span class="flex items-center gap-1.5">
                  <iconify-icon icon="solar:map-point-bold" class="text-[#D4FF33] text-base"></iconify-icon>
                  Gayo Lues
                </span>
              </div>
            </div>
          </div>

          <!-- Kutipan Singkat Card -->
          <div class="mt-6 p-6 rounded-2xl bg-[#f0f9ff] border border-[#305F8E]/20 shadow-sm hover-lift">
            <div class="flex items-start gap-3">
              <iconify-icon icon="solar:quote-up-bold" class="text-[#305F8E] text-3xl shrink-0 mt-1"></iconify-icon>
              <p class="text-sm text-[#244a70] italic font-medium leading-relaxed">
                "Pendidikan bukan sekadar mengisi wadah, melainkan menyalakan api karakter, minat, dan mimpi setiap anak bangsa."
              </p>
            </div>
          </div>
        </div>

        <!-- Right Column: Isi Teks Sambutan Lengkap -->
        <div class="lg:col-span-7 reveal-right space-y-8">

          <!-- Salam Pembuka -->
          <div>
            <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-2">
              Assalamu'alaikum Warahmatullahi Wabarakatuh
            </span>
            <h2 class="font-bebas text-4xl sm:text-5xl text-[#244a70] tracking-tight leading-none mb-6">
              Selamat Datang di Website Resmi SMP Negeri 1 Blang Pegayon
            </h2>
            <div class="w-20 h-1.5 bg-[#D4FF33] rounded-full mb-6"></div>
          </div>

          <!-- Paragraf Sambutan -->
          <div class="prose prose-lg text-gray-600 font-light leading-relaxed space-y-5">
            <p>
              Puji dan syukur marilah kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, atas rahmat, taufik, serta hidayah-Nya sehingga kita senantiasa diberikan kesehatan dan kesempatan untuk terus mengabdi di dunia pendidikan. Shalawat serta salam semoga senantiasa tercurah kepada junjungan kita Nabi Besar Muhammad SAW.
            </p>
            <p>
              Saya menyambut hangat kehadiran Anda di situs web resmi <strong class="text-[#244a70] font-semibold">SMP Negeri 1 Blang Pegayon</strong>. Media informasi digital ini kami hadirkan sebagai sarana transparansi, komunikasi, serta jendela informasi bagi seluruh masyarakat, orang tua peserta didik, alumni, dan pemangku kepentingan di Kabupaten Gayo Lues maupun Indonesia pada umumnya.
            </p>
            <p>
              Di era transformasi teknologi yang bergerak cepat, SMP Negeri 1 Blang Pegayon terus berbenah dan berkomitmen menyelenggarakan pendidikan yang relevan, inklusif, serta berkualitas tinggi melalui penerapan <strong class="text-[#244a70] font-semibold">Kurikulum Merdeka</strong>.
            </p>
          </div>

          <!-- 3 Pilar Komitmen Utama -->
          <div class="pt-4">
            <h4 class="font-bold text-[#244a70] text-lg uppercase tracking-wider mb-6 flex items-center gap-2">
              <iconify-icon icon="solar:star-bold" class="text-[#8ebb14]"></iconify-icon>
              Pilar Utama Pendidikan Kami
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <!-- Card 1 -->
              <div class="p-5 rounded-xl bg-gray-50 border border-gray-100 hover-lift">
                <div class="w-10 h-10 rounded-lg bg-[#305F8E]/10 flex items-center justify-center text-[#305F8E] mb-3">
                  <iconify-icon icon="solar:heart-angle-bold" class="text-2xl"></iconify-icon>
                </div>
                <h5 class="font-bold text-[#244a70] text-base mb-2">Karakter Islami</h5>
                <p class="text-xs text-gray-500 leading-relaxed">Pembiasaan shalat berjamaah, tahfiz Al-Qur'an, dan penanaman budi pekerti luhur.</p>
              </div>

              <!-- Card 2 -->
              <div class="p-5 rounded-xl bg-gray-50 border border-gray-100 hover-lift">
                <div class="w-10 h-10 rounded-lg bg-[#305F8E]/10 flex items-center justify-center text-[#305F8E] mb-3">
                  <iconify-icon icon="solar:laptop-bold-duotone" class="text-2xl"></iconify-icon>
                </div>
                <h5 class="font-bold text-[#244a70] text-base mb-2">Unggul Akademik</h5>
                <p class="text-xs text-gray-500 leading-relaxed">Penguasaan ilmu pengetahuan, literasi komputer, dan pemikiran kritis inovatif.</p>
              </div>

              <!-- Card 3 -->
              <div class="p-5 rounded-xl bg-gray-50 border border-gray-100 hover-lift">
                <div class="w-10 h-10 rounded-lg bg-[#305F8E]/10 flex items-center justify-center text-[#305F8E] mb-3">
                  <iconify-icon icon="solar:palette-bold-duotone" class="text-2xl"></iconify-icon>
                </div>
                <h5 class="font-bold text-[#244a70] text-base mb-2">Budaya Gayo</h5>
                <p class="text-xs text-gray-500 leading-relaxed">Pelestarian nilai seni budaya lokal seperti Tari Saman, Bines, dan Kerawang Gayo.</p>
              </div>
            </div>
          </div>

          <!-- Paragraf Penutup & Harapan -->
          <div class="prose prose-lg text-gray-600 font-light leading-relaxed space-y-4 pt-2">
            <p>
              Kami percaya bahwa keberhasilan pendidikan tidak hanya ditentukan oleh pihak sekolah semata, melainkan merupakan hasil sinergi yang harmonis antara sekolah, keluarga, dan lingkungan masyarakat.
            </p>
            <p>
              Terima kasih atas kepercayaan Bapak, Ibu, dan seluruh masyarakat yang telah mengamanahkan pendidikan putra-putrinya kepada SMP Negeri 1 Blang Pegayon. Mari bersama-sama kita wujudkan generasi Gayo Lues yang cerdas, santun, dan siap menyongsong masa depan emas.
            </p>
          </div>

          <!-- Tanda Tangan Block -->
          <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-400 uppercase tracking-widest font-semibold mb-1">Wassalamu'alaikum Wr. Wb.</p>
              <p class="font-bold text-[#244a70] text-lg">Drs. H. Ahmad Rizal, M.Pd.</p>
              <p class="text-xs text-gray-500">Kepala SMP Negeri 1 Blang Pegayon</p>
            </div>
            <div class="w-16 h-16 rounded-full bg-[#f0f9ff] border border-[#305F8E]/20 flex items-center justify-center text-[#305F8E] shadow-sm">
              <iconify-icon icon="solar:verified-check-bold" class="text-3xl text-[#8ebb14]"></iconify-icon>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Stat Highlight Banner (Konsisten dengan Home) -->
  <section class="py-16 bg-[#f0f9ff] border-t border-b border-[#305F8E]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover-lift">
          <div class="text-4xl font-bold text-[#305F8E] mb-1 stat-number" data-target="30" data-suffix="+">0</div>
          <div class="text-xs sm:text-sm font-medium text-gray-600 uppercase tracking-wider">Guru &amp; Staf</div>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover-lift">
          <div class="text-4xl font-bold text-[#305F8E] mb-1 stat-number" data-target="500" data-suffix="+">0</div>
          <div class="text-xs sm:text-sm font-medium text-gray-600 uppercase tracking-wider">Siswa Aktif</div>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover-lift">
          <div class="text-4xl font-bold text-[#305F8E] mb-1 stat-number" data-target="100" data-suffix="%">0</div>
          <div class="text-xs sm:text-sm font-medium text-gray-600 uppercase tracking-wider">Kelulusan</div>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm hover-lift">
          <div class="text-4xl font-bold text-[#305F8E] mb-1 stat-number" data-target="25" data-suffix="+">0</div>
          <div class="text-xs sm:text-sm font-medium text-gray-600 uppercase tracking-wider">Prestasi Daerah</div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner Section -->
  <section class="py-20 bg-[#305F8E] text-center text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="reveal max-w-4xl mx-auto px-4 relative z-10">
      <span class="inline-block px-4 py-1.5 bg-[#D4FF33] text-[#305F8E] text-xs font-bold rounded-full uppercase tracking-widest mb-6">
        Informasi Pendaftaran PPDB T.A. 2026/2027
      </span>
      <h2 class="font-bebas text-4xl sm:text-5xl md:text-6xl mb-6 leading-tight tracking-wide">
        Mari Bergabung Bersama SMP Negeri 1 Blang Pegayon
      </h2>
      <p class="text-blue-100 text-base sm:text-lg mb-8 font-light max-w-2xl mx-auto">
        Ketahui lebih lanjut mengenai visi, misi, kurikulum unggulan, dan fasilitas sekolah untuk masa depan putra-putri Anda.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="#offre" class="pulse-btn px-8 py-4 bg-[#D4FF33] text-[#305F8E] font-bold rounded-lg hover:bg-[#ccee22] transition-all shadow-xl uppercase tracking-wide text-sm sm:text-base">
          Daftar PPDB Sekarang
        </a>
        <a href="#visi-misi" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-lg border border-white/20 transition-all uppercase tracking-wide text-sm sm:text-base backdrop-blur-md">
          Lihat Visi &amp; Misi
        </a>
      </div>
    </div>
  </section>
</x-layout>
