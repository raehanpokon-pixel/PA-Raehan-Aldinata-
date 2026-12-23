<x-layout>
  <!-- Hero Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-10 -right-10 w-96 h-96 rounded-full bg-[#D4FF33]/15 blur-[100px] animate-glow pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Akademik</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Kurikulum Merdeka</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4 drop-shadow-sm">
        KURIKULUM MERDEKA
      </h1>
      <p class="reveal delay-200 text-lg sm:text-xl text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed">
        Pendidikan Berbasis Karakter, Pembelajaran Berdiferensiasi, dan Pengembangan Potensi Diri Siswa Secara Optimal di SMP Negeri 1 Blang Pegayon
      </p>
    </div>
  </section>

  <!-- Pilar Utama Kurikulum Merdeka -->
  <section class="py-16 bg-white relative z-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Pilar Pembelajaran</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">4 FOKUS UTAMA KURIKULUM MERDEKA</h2>
        <div class="w-16 h-1 bg-[#D4FF33] mx-auto rounded-full mt-2"></div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 hover-lift reveal">
          <div class="w-12 h-12 rounded-2xl bg-[#305F8E] text-white flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:user-speak-bold"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Pembelajaran Berdiferensiasi</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            Materi dan metode belajar disesuaikan dengan kesiapan, minat, serta gaya belajar unik tiap siswa (Visual, Auditori, Kinaestetik).
          </p>
        </div>

        <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 hover-lift reveal delay-100">
          <div class="w-12 h-12 rounded-2xl bg-[#8ebb14] text-white flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:stars-bold"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Projek P5 (Profil Pancasila)</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            Pembentukan karakter melalui kegiatan kokurikuler berbasis proyek langsung yang mengangkat kearifan lokal dan isu global.
          </p>
        </div>

        <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 hover-lift reveal delay-200">
          <div class="w-12 h-12 rounded-2xl bg-[#244a70] text-white flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:laptop-minimalistic-bold"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Integrasi Teknologi &amp; Digital</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            Pemanfaatan Platform Merdeka Mengajar (PMM), e-library, serta media interaktif berbasis digital dalam aktivitas kelas sehari-hari.
          </p>
        </div>

        <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 hover-lift reveal delay-300">
          <div class="w-12 h-12 rounded-2xl bg-[#D4FF33] text-[#305F8E] flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:chart-2-bold"></iconify-icon>
          </div>
          <h3 class="font-bold text-[#244a70] text-lg mb-2">Asesmen Holistik &amp; Formatik</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            Penilaian tidak sekadar angka akhir, melainkan evaluasi berkelanjutan pada aspek diagnostik, proses belajar, dan portofolio karya.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Struktur Pembelajaran & Jam Pelajaran -->
  <section class="py-16 bg-[#f0f9ff] border-t border-b border-[#305F8E]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Struktur Akademik</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">STRUKTUR MATERI &amp; JAM PELAJARAN (ALOKASI JP)</h2>
        <div class="w-16 h-1 bg-[#D4FF33] rounded-full mt-2"></div>
      </div>

      <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden reveal">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-[#305F8E] text-white text-xs uppercase tracking-wider font-semibold">
                <th class="py-4 px-6">Mata Pelajaran</th>
                <th class="py-4 px-6 text-center">Intrakurikuler / Minggu</th>
                <th class="py-4 px-6 text-center">Projek P5 / Tahun</th>
                <th class="py-4 px-6 text-center">Total Alokasi JP / Tahun</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Pendidikan Agama dan Budi Pekerti</td>
                <td class="py-3.5 px-6 text-center">2 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">108 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Pendidikan Pancasila</td>
                <td class="py-3.5 px-6 text-center">2 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">108 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Bahasa Indonesia</td>
                <td class="py-3.5 px-6 text-center">5 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">216 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Matematika</td>
                <td class="py-3.5 px-6 text-center">4 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">180 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Ilmu Pengetahuan Alam (IPA)</td>
                <td class="py-3.5 px-6 text-center">4 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">180 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Ilmu Pengetahuan Sosial (IPS)</td>
                <td class="py-3.5 px-6 text-center">3 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">144 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Bahasa Inggris</td>
                <td class="py-3.5 px-6 text-center">3 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">144 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">PJOK (Pendidikan Jasmani, Olahraga &amp; Kesehatan)</td>
                <td class="py-3.5 px-6 text-center">2 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">108 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Informatika</td>
                <td class="py-3.5 px-6 text-center">2 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">108 JP</td>
              </tr>
              <tr class="hover:bg-gray-50/80 transition-colors">
                <td class="py-3.5 px-6 font-semibold text-[#244a70]">Seni &amp; Prakarya / Muatan Lokal (Budaya Gayo)</td>
                <td class="py-3.5 px-6 text-center">2 JP</td>
                <td class="py-3.5 px-6 text-center">36 JP</td>
                <td class="py-3.5 px-6 text-center font-bold text-[#305F8E]">108 JP</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="p-4 bg-gray-50 border-t border-gray-100 text-[11px] text-gray-500 italic">
          * Catatan: 1 JP (Jam Pelajaran) berdurasi 40 menit. Alokasi P5 dilaksanakan secara blok mingguan atau bulanan sesuai kalender akademik sekolah.
        </div>
      </div>
    </div>
  </section>

  <!-- Fokus Projek Penguatan Profil Pelajar Pancasila (P5) -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 reveal">
        <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Kokurikuler Unggulan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">TEMA PROJEK P5 SMP NEGERI 1 BLANG PEGAYON</h2>
        <div class="w-16 h-1 bg-[#D4FF33] rounded-full mt-2"></div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Tema 1 -->
        <div class="bg-white rounded-3xl border border-gray-100 p-6 shadow-sm hover-lift reveal">
          <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg mb-4">
            01
          </div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-full">Kearifan Lokal</span>
          <h3 class="font-bold text-[#244a70] text-xl mt-3 mb-2">Pelestarian Seni &amp; Kerawang Gayo</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
            Siswa mengeksplorasi filosofi motif Kerawang Gayo, seni Tari Saman, serta kuliner khas daerah sebagai bentuk kebanggaan budaya lokal.
          </p>

          <div class="pt-4 border-t border-gray-100">
            <span class="text-[11px] font-semibold text-gray-500 block mb-1">Dimensi Profil Pancasila:</span>
            <div class="flex flex-wrap gap-1">
              <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Berkebinekaan Global</span>
              <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Kreatif</span>
            </div>
          </div>
        </div>

        <!-- Tema 2 -->
        <div class="bg-white rounded-3xl border border-gray-100 p-6 shadow-sm hover-lift reveal delay-100">
          <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#305F8E] flex items-center justify-center font-bold text-lg mb-4">
            02
          </div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-[#305F8E] bg-blue-50 px-2.5 py-1 rounded-full">Gaya Hidup Berkelanjutan</span>
          <h3 class="font-bold text-[#244a70] text-xl mt-3 mb-2">Pengolahan Sampah &amp; Green School</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
            Projek pengolahan sampah organik menjadi kompos, pembuatan ecobrick, serta penanaman apotek hidup di lingkungan sekolah.
          </p>

          <div class="pt-4 border-t border-gray-100">
            <span class="text-[11px] font-semibold text-gray-500 block mb-1">Dimensi Profil Pancasila:</span>
            <div class="flex flex-wrap gap-1">
              <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Gotong Royong</span>
              <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Bernalar Kritis</span>
            </div>
          </div>
        </div>

        <!-- Tema 3 -->
        <div class="bg-white rounded-3xl border border-gray-100 p-6 shadow-sm hover-lift reveal delay-200">
          <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-lg mb-4">
            03
          </div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 bg-amber-50 px-2.5 py-1 rounded-full">Kewirausahaan</span>
          <h3 class="font-bold text-[#244a70] text-xl mt-3 mb-2">Market Day &amp; Olahan Hasil Tani</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-4">
            Melatih jiwa kewirausahaan siswa melalui pengolahan hasil pertanian lokal (seperti kopi &amp; alpukat) menjadi produk bernilai jual.
          </p>

          <div class="pt-4 border-t border-gray-100">
            <span class="text-[11px] font-semibold text-gray-500 block mb-1">Dimensi Profil Pancasila:</span>
            <div class="flex flex-wrap gap-1">
              <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Mandiri</span>
              <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Kreatif</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Sistem Asesmen & Evaluasi -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6 reveal">
          <div>
            <span class="text-[#305F8E] font-semibold text-xs uppercase tracking-widest block mb-1">Penilaian Akademik</span>
            <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] tracking-tight">SISTEM ASESMEN KURIKULUM MERDEKA</h2>
            <div class="w-16 h-1 bg-[#D4FF33] rounded-full mt-2"></div>
          </div>
          <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
            Sistem evaluasi di SMP Negeri 1 Blang Pegayon dirancang untuk mengukur perkembangan nyata siswa tanpa membandingkan hasil antar-individu secara kaku.
          </p>

          <div class="space-y-4">
            <div class="flex gap-4 p-4 rounded-2xl bg-white border border-gray-100 shadow-sm">
              <div class="w-10 h-10 rounded-xl bg-[#305F8E]/10 text-[#305F8E] flex items-center justify-center shrink-0 text-xl">
                <iconify-icon icon="solar:notes-bold"></iconify-icon>
              </div>
              <div>
                <h4 class="font-bold text-[#244a70] text-sm">Asesmen Diagnostik (Awal)</h4>
                <p class="text-xs text-gray-500 font-light">Dilakukan sebelum pembelajaran dimulai untuk memetakan kemampuan dasar, gaya belajar, dan minat siswa.</p>
              </div>
            </div>

            <div class="flex gap-4 p-4 rounded-2xl bg-white border border-gray-100 shadow-sm">
              <div class="w-10 h-10 rounded-xl bg-[#8ebb14]/10 text-[#8ebb14] flex items-center justify-center shrink-0 text-xl">
                <iconify-icon icon="solar:chart-square-bold"></iconify-icon>
              </div>
              <div>
                <h4 class="font-bold text-[#244a70] text-sm">Asesmen Formatif (Proses)</h4>
                <p class="text-xs text-gray-500 font-light">Penilaian berkala selama KBM berupa kuis singkat, diskusi kelompok, presentasi, dan observasi perilaku.</p>
              </div>
            </div>

            <div class="flex gap-4 p-4 rounded-2xl bg-white border border-gray-100 shadow-sm">
              <div class="w-10 h-10 rounded-xl bg-[#244a70]/10 text-[#244a70] flex items-center justify-center shrink-0 text-xl">
                <iconify-icon icon="solar:document-bold"></iconify-icon>
              </div>
              <div>
                <h4 class="font-bold text-[#244a70] text-sm">Asesmen Sumatif (Akhir)</h4>
                <p class="text-xs text-gray-500 font-light">Evaluasi di akhir lingkup materi atau akhir semester untuk mengukur ketercapaian Tujuan Pembelajaran (TP).</p>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-[#305F8E] text-white p-8 rounded-3xl relative overflow-hidden reveal delay-100">
          <div class="absolute -bottom-10 -right-10 w-64 h-64 rounded-full bg-[#D4FF33]/10 blur-[80px] pointer-events-none"></div>
          <h3 class="font-bebas text-3xl text-white mb-4">RAPORT KURIKULUM MERDEKA</h3>
          <p class="text-xs text-blue-100 font-light leading-relaxed mb-6">
            Laporan hasil belajar siswa tidak hanya menyajikan angka nilai akademik, melainkan juga deskripsi capaian kompetensi siswa serta Rapor P5 yang menggambarkan kriteria karakter Profil Pelajar Pancasila.
          </p>

          <ul class="space-y-3 text-xs text-blue-100 border-t border-white/10 pt-6">
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#D4FF33] text-base"></iconify-icon>
              <span>Deskripsi Naratif Capaian Pembelajaran</span>
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#D4FF33] text-base"></iconify-icon>
              <span>Catatan Perkembangan Karakter P5</span>
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#D4FF33] text-base"></iconify-icon>
              <span>Laporan Kegiatan Ekstrakurikuler &amp; Kehadiran</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-16 bg-[#305F8E] text-white text-center relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 relative z-10 reveal">
      <h2 class="font-bebas text-3xl sm:text-4xl mb-4">Ada Pertanyaan Mengenai Kurikulum Merdeka?</h2>
      <p class="text-blue-100 text-sm mb-6 font-light max-w-xl mx-auto">
        Tim Kurikulum SMP Negeri 1 Blang Pegayon siap memberikan penjelasan lebih terperinci bagi calon orang tua murid.
      </p>
      <a href="#kontak" class="inline-block px-8 py-3.5 bg-[#D4FF33] text-[#305F8E] font-bold text-xs rounded-lg hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
        Hubungi Tim Kurikulum
      </a>
    </div>
  </section>
</x-layout>
