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
        <span class="text-[#D4FF33]">OSIS &amp; MPK</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        OSIS &amp; MPK SMPN 1 BLANG PEGAYON
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed mb-8">
        Wadah Kepemimpinan, Inovasi, dan Aspirasi Siswa dalam Membangun Generasi Berkarakter, Berbudaya Gayo, serta Berprestasi Unggul.
      </p>

      <!-- Quick Action CTA -->
      <div class="reveal delay-300 flex flex-wrap justify-center gap-4">
        <a href="#pengurus" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
          <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-lg"></iconify-icon>
          Struktur Pengurus
        </a>
        <a href="#prokja" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white border border-white/30 font-bold text-xs sm:text-sm rounded-xl hover:bg-white/20 transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:notes-bold" class="text-lg"></iconify-icon>
          Program Kerja Unggulan
        </a>
        <a href="#aspirasi" class="inline-flex items-center gap-2 px-6 py-3 bg-[#8ebb14] text-white font-bold text-xs sm:text-sm rounded-xl hover:bg-[#7aa50f] transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:chat-round-dots-bold" class="text-lg"></iconify-icon>
          Kotak Aspirasi MPK
        </a>
      </div>
    </div>
  </section>

  <!-- Statistik Ringkas Organisasi -->
  <section class="py-8 bg-white relative z-20 -mt-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 bg-white p-6 rounded-3xl shadow-xl border border-gray-100 text-center">
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">36</span>
        <span class="text-xs text-gray-500 font-medium">Pengurus OSIS Aktif</span>
      </div>
      <div class="p-3 lg:border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">18</span>
        <span class="text-xs text-gray-500 font-medium">Perwakilan Kelas (MPK)</span>
      </div>
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#8ebb14]">8</span>
        <span class="text-xs text-gray-500 font-medium">Seksi Bidang (Sekbid)</span>
      </div>
      <div class="p-3">
        <span class="block font-bebas text-4xl sm:text-5xl text-amber-500">12+</span>
        <span class="text-xs text-gray-500 font-medium">Agenda Tahunan</span>
      </div>
    </div>
  </section>

  <!-- Dual Peran Organisasi: OSIS vs MPK -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Sinergi Lembaga Kesiswaan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">DUDUK PERAN OSIS &amp; MPK</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Dua pilar utama organisasi kesiswaan yang saling melengkapi dalam menjalankan roda kepemimpinan dan pengawasan di lingkungan SMPN 1 Blang Pegayon.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- OSIS Card -->
        <div class="p-8 rounded-3xl bg-gradient-to-br from-blue-50/50 to-white border border-blue-100 shadow-sm relative overflow-hidden reveal">
          <div class="w-12 h-12 rounded-2xl bg-[#305F8E] text-white flex items-center justify-center text-2xl mb-6 shadow-md">
            <iconify-icon icon="solar:cup-star-bold"></iconify-icon>
          </div>
          <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-wider block w-max mb-3">
            Badan Eksekutif Siswa
          </span>
          <h3 class="font-bebas text-2xl sm:text-3xl text-[#244a70] mb-3">OSIS (Organisasi Siswa Intra Sekolah)</h3>
          <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-6">
            Berperan sebagai pelaksana utama kegiatan kesiswaan. OSIS merancang, menginisiasi, dan mengeksekusi berbagai program kerja di bidang keagamaan, olahraga, seni budaya, akademik, sosial, hingga lingkungan.
          </p>
          <ul class="space-y-2 text-xs text-gray-600 font-medium">
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-base"></iconify-icon>
              Pelaksana Peringatan Hari Besar Nasional &amp; Islam
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-base"></iconify-icon>
              Pengelola Kegiatan Ekstrakurikuler &amp; Pentas Seni
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-base"></iconify-icon>
              Penggerak Aksi Sosial &amp; Pelestarian Budaya Gayo
            </li>
          </ul>
        </div>

        <!-- MPK Card -->
        <div class="p-8 rounded-3xl bg-gradient-to-br from-lime-50/40 to-white border border-lime-100 shadow-sm relative overflow-hidden reveal delay-100">
          <div class="w-12 h-12 rounded-2xl bg-[#8ebb14] text-white flex items-center justify-center text-2xl mb-6 shadow-md">
            <iconify-icon icon="solar:shield-user-bold"></iconify-icon>
          </div>
          <span class="px-3 py-1 bg-lime-100 text-[#8ebb14] font-bold text-[10px] rounded-full uppercase tracking-wider block w-max mb-3">
            Badan Legislatif &amp; Pengawas
          </span>
          <h3 class="font-bebas text-2xl sm:text-3xl text-[#244a70] mb-3">MPK (Majelis Perwakilan Kelas)</h3>
          <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-6">
            Perwakilan dari setiap perutusan kelas yang bertugas mengevaluasi kinerja OSIS, menyerap aspirasi seluruh siswa, serta menyusun garis besar program kesiswaan bersama pembina sekolah.
          </p>
          <ul class="space-y-2 text-xs text-gray-600 font-medium">
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-base"></iconify-icon>
              Penampung &amp; Penyalur Suara Aspirasi Siswa
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-base"></iconify-icon>
              Pengawas &amp; Evaluator Kinerja Pengurus OSIS
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-base"></iconify-icon>
              Penyelenggara Pemilihan Umum Ketua OSIS (Pemilwa)
            </li>
          </ul>
        </div>

      </div>
    </div>
  </section>

  <!-- Visi & Misi OSIS Masa Bakti 2025/2026 -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-[#305F8E] rounded-3xl p-8 sm:p-12 text-white relative overflow-hidden reveal">
        <div class="absolute -bottom-10 -right-10 w-72 h-72 rounded-full bg-white/5 pointer-events-none"></div>

        <div class="max-w-3xl">
          <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-widest block w-max mb-4">
            Masa Bakti 2025/2026
          </span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-white mb-4">VISI &amp; MISI PENGURUS OSIS</h2>

          <div class="space-y-6">
            <!-- Visi -->
            <div class="p-6 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20">
              <span class="text-xs font-bold text-[#D4FF33] uppercase tracking-wider block mb-1">Visi Utama</span>
              <p class="text-sm sm:text-base text-blue-50 font-light leading-relaxed">
                "Mewujudkan OSIS SMPN 1 Blang Pegayon sebagai wadah organisasi yang solid, berakhlak mulia, berprestasi dalam bidang akademik dan non-akademik, serta aktif melestarikan seni budaya lokal Gayo."
              </p>
            </div>

            <!-- Misi List -->
            <div>
              <span class="text-xs font-bold text-[#D4FF33] uppercase tracking-wider block mb-3">Misi Strategis</span>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-blue-100 font-light">
                <div class="flex items-start gap-2">
                  <span class="w-5 h-5 rounded-full bg-[#D4FF33] text-[#305F8E] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                  <span>Meningkatkan kegiatan keagamaan dan pembentukan karakter Islami siswa.</span>
                </div>
                <div class="flex items-start gap-2">
                  <span class="w-5 h-5 rounded-full bg-[#D4FF33] text-[#305F8E] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                  <span>Mengembangkan minat dan bakat siswa melalui ekstrakurikuler serta ajang kejuaraan.</span>
                </div>
                <div class="flex items-start gap-2">
                  <span class="w-5 h-5 rounded-full bg-[#D4FF33] text-[#305F8E] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                  <span>Menggalakkan pelestarian seni tradisional tari Saman, Didong, dan Kerawang Gayo.</span>
                </div>
                <div class="flex items-start gap-2">
                  <span class="w-5 h-5 rounded-full bg-[#D4FF33] text-[#305F8E] font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                  <span>Membangun lingkungan sekolah hijau, asri, serta responsif terhadap kebersihan.</span>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Struktur Kepengurusan Utama -->
  <section id="pengurus" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Pimpinan Organisasi</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">STRUKTUR PENGURUS INTI</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Jajaran pimpinan OSIS dan MPK SMP Negeri 1 Blang Pegayon yang mengemban amanah kepemimpinan siswa.
        </p>
      </div>

      <!-- Top Leader Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        <!-- Ketua OSIS -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm text-center hover-lift reveal">
          <div class="w-24 h-24 mx-auto rounded-full overflow-hidden mb-4 border-2 border-[#305F8E] p-1">
            <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=300&q=80" alt="Ketua OSIS" class="w-full h-full object-cover rounded-full">
          </div>
          <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-wider inline-block mb-2">
            Ketua OSIS
          </span>
          <h3 class="font-bold text-[#244a70] text-base">Rian Ardiansyah</h3>
          <p class="text-xs text-gray-400 font-light">Kelas VIII-A</p>
        </div>

        <!-- Wakil Ketua OSIS -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm text-center hover-lift reveal delay-100">
          <div class="w-24 h-24 mx-auto rounded-full overflow-hidden mb-4 border-2 border-[#8ebb14] p-1">
            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=300&q=80" alt="Wakil OSIS" class="w-full h-full object-cover rounded-full">
          </div>
          <span class="px-3 py-1 bg-lime-100 text-[#8ebb14] font-bold text-[10px] rounded-full uppercase tracking-wider inline-block mb-2">
            Wakil Ketua OSIS
          </span>
          <h3 class="font-bold text-[#244a70] text-base">Aulia Rahmah</h3>
          <p class="text-xs text-gray-400 font-light">Kelas VIII-B</p>
        </div>

        <!-- Ketua MPK -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm text-center hover-lift reveal delay-200">
          <div class="w-24 h-24 mx-auto rounded-full overflow-hidden mb-4 border-2 border-[#305F8E] p-1">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" alt="Ketua MPK" class="w-full h-full object-cover rounded-full">
          </div>
          <span class="px-3 py-1 bg-purple-100 text-purple-700 font-bold text-[10px] rounded-full uppercase tracking-wider inline-block mb-2">
            Ketua MPK
          </span>
          <h3 class="font-bold text-[#244a70] text-base">M. Rizky Pratama</h3>
          <p class="text-xs text-gray-400 font-light">Kelas IX-A</p>
        </div>

        <!-- Pembina OSIS -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm text-center hover-lift reveal delay-300">
          <div class="w-24 h-24 mx-auto rounded-full overflow-hidden mb-4 border-2 border-amber-500 p-1">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80" alt="Pembina OSIS" class="w-full h-full object-cover rounded-full">
          </div>
          <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-[10px] rounded-full uppercase tracking-wider inline-block mb-2">
            Pembina OSIS
          </span>
          <h3 class="font-bold text-[#244a70] text-base">Nuraini, S.Pd.</h3>
          <p class="text-xs text-gray-400 font-light">Guru Seni Budaya</p>
        </div>

      </div>

      <!-- Seksi Bidang (Sekbid OSIS) -->
      <div class="mt-12">
        <h3 class="font-bebas text-2xl text-[#244a70] text-center mb-6">SEKSI BIDANG (SEKBID) OSIS</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

          <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-blue-100 text-[#305F8E] flex items-center justify-center font-bold text-xs">01</div>
              <h4 class="font-bold text-[#244a70] text-sm">Sekbid Keagamaan &amp; Ketakwaan</h4>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Bertanggung jawab atas kegiatan Yasinan Jumat, Peringatan PHBI, dan pengelolaan Musholla sekolah.
            </p>
          </div>

          <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-lime-100 text-[#8ebb14] flex items-center justify-center font-bold text-xs">02</div>
              <h4 class="font-bold text-[#244a70] text-sm">Sekbid Budi Pekerti &amp; Kedisiplinan</h4>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Membantu penegakan kedisiplinan pakaian seragam, piket gerbang, dan pembentukan karakter mulia.
            </p>
          </div>

          <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs">03</div>
              <h4 class="font-bold text-[#244a70] text-sm">Sekbid Akademik &amp; Keilmuan</h4>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Mengordinasikan klub belajar olimpiade (OSN), kelompok mading, dan kegiatan literasi sekolah.
            </p>
          </div>

          <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs">04</div>
              <h4 class="font-bold text-[#244a70] text-sm">Sekbid Olahraga &amp; Kesehatan</h4>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Mengelola turnamen Classmeeting, latihan O2SN, dan kegiatan senam kesegaran jasmani berkala.
            </p>
          </div>

          <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xs">05</div>
              <h4 class="font-bold text-[#244a70] text-sm">Sekbid Seni &amp; Kebudayaan Gayo</h4>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Mengembangkan minat seni tari Saman, Didong, musik tradisional, dan pergelaran FLS2N.
            </p>
          </div>

          <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">06</div>
              <h4 class="font-bold text-[#244a70] text-sm">Sekbid Lingkungan &amp; Kebersihan</h4>
            </div>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Menggerakkan program Green School, daur ulang sampah, serta pemeliharaan taman antarkelas.
            </p>
          </div>

        </div>
      </div>

    </div>
  </section>

  <!-- Program Kerja Unggulan OSIS -->
  <section id="prokja" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Agenda Kegiatan Siswa</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">PROGRAM KERJA UNGGULAN</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- Prokja 1 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm reveal">
          <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=600&q=80" alt="Pentas Seni" class="w-full h-48 object-cover">
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-[#305F8E] uppercase tracking-wider block">Agenda Tahunan</span>
            <h3 class="font-bold text-[#244a70] text-base">Pentas Seni &amp; Budaya Gayo</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Ajang unjuk kebolehan kreasi tarian tradisional, Didong, peragaan busana Kerawang Gayo, serta pameran karya seni siswa.
            </p>
          </div>
        </div>

        <!-- Prokja 2 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm reveal delay-100">
          <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=600&q=80" alt="Classmeeting" class="w-full h-48 object-cover">
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-[#8ebb14] uppercase tracking-wider block">Akhir Semester</span>
            <h3 class="font-bold text-[#244a70] text-base">Pegayon Classmeeting Cup</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Kompetisi olahraga antarkelas meliputi Futsal, Voli, Pencak Silat, serta Lomba Cerdas Cermat interaktif antar-ruang kelas.
            </p>
          </div>
        </div>

        <!-- Prokja 3 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm reveal delay-200">
          <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=600&q=80" alt="Bakti Sosial" class="w-full h-48 object-cover">
          <div class="p-6 space-y-3">
            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block">Kepedulian Sosial</span>
            <h3 class="font-bold text-[#244a70] text-base">Bakti Sosial &amp; Go Green Pegayon</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Aksi gotong royong pembersihan fasilitas publik, penanaman bibit pohon di area Blang Pegayon, serta penyaluran bantuan sosial.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Kotak Aspirasi MPK -->
  <section id="aspirasi" class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="bg-gradient-to-br from-[#244a70] to-[#305F8E] p-8 sm:p-12 rounded-3xl text-white shadow-xl reveal">
        <div class="text-center max-w-xl mx-auto mb-8">
          <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-widest block w-max mx-auto mb-3">
            Suara Siswa Pegayon
          </span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-white">KOTAK ASPIRASI MPK ONLINE</h2>
          <p class="text-xs sm:text-sm text-blue-100 font-light mt-1">
            Punya saran, ide fasilitas, kritik membangun, atau keluhan terkait kegiatan kesiswaan? Sampaikan secara langsung kepada pengurus MPK secara transparan.
          </p>
        </div>

        <form action="{{ route('osis.store') }}" method="POST" class="space-y-4 max-w-2xl mx-auto">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-blue-100 mb-1">Nama Siswa (Opsional / Anonim)</label>
              <input type="text" name="student_name" placeholder="Kosongkan jika ingin anonim" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-all">
            </div>
            <div>
              <label class="block text-xs font-medium text-blue-100 mb-1">Kelas *</label>
              <select name="class_name" required class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:outline-none focus:bg-white/20 transition-all">
                <option value="" class="text-gray-800">-- Pilih Kelas --</option>
                <option value="7" class="text-gray-800">Kelas VII</option>
                <option value="8" class="text-gray-800">Kelas VIII</option>
                <option value="9" class="text-gray-800">Kelas IX</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-blue-100 mb-1">Kategori Aspirasi *</label>
            <select name="category" required class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:outline-none focus:bg-white/20 transition-all">
              <option value="" class="text-gray-800">-- Pilih Topik --</option>
              <option value="fasilitas" class="text-gray-800">Fasilitas Sekolah &amp; Lingkungan</option>
              <option value="kegiatan" class="text-gray-800">Usulan Program Kerja OSIS</option>
              <option value="ekstrakulikuler" class="text-gray-800">Kegiatan Ekstrakurikuler</option>
              <option value="lainnya" class="text-gray-800">Lain-lain</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-medium text-blue-100 mb-1">Pesan / Aspirasi *</label>
            <textarea name="message" required rows="4" placeholder="Tuliskan masukan atau usulanmu di sini..." class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-all"></textarea>
          </div>

          <button type="submit" class="w-full py-3.5 bg-[#D4FF33] hover:bg-[#ccee22] text-[#305F8E] font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
            <iconify-icon icon="solar:plain-bold" class="text-base"></iconify-icon>
            Kirim Aspirasi Sekarang
          </button>
        </form>
      </div>

    </div>
  </section>
</x-layout>

