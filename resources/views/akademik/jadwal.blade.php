<x-layout>
  <!-- Hero Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-16 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Breadcrumb Nav -->
      <div class="reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span>Akademik</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Jadwal Pelajaran</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl text-white tracking-tight mb-3">
        JADWAL PELAJARAN SMT I &amp; II
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-2xl mx-auto font-light mb-6">
        Alokasi Jam Kegiatan Belajar Mengajar (KBM) SMP Negeri 1 Blang Pegayon
      </p>

      <div class="reveal delay-300 flex justify-center">
        @php($jadwalDocument = \App\Models\SchoolDocument::where('slug', 'jadwal-pelajaran')->where('status', 'published')->first())
        @if($jadwalDocument)
          <a href="{{ route('dokumen.download', $jadwalDocument->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
            <iconify-icon icon="solar:file-download-bold" class="text-lg"></iconify-icon>
            Unduh Jadwal Lengkap (PDF)
          </a>
        @else
          <span class="inline-flex cursor-not-allowed items-center gap-2 rounded-xl bg-white/15 px-6 py-3 text-xs font-bold uppercase tracking-wide text-blue-100"><iconify-icon icon="solar:file-warning-bold"></iconify-icon>PDF jadwal belum diunggah</span>
        @endif
      </div>
    </div>
  </section>

  <!-- Filter Tingkat Kelas & Waktu KBM -->
  <section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Jam Operasional KBM Info -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10 reveal">
        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex items-center gap-4">
          <div class="w-10 h-10 rounded-xl bg-[#305F8E] text-white flex items-center justify-center text-xl shrink-0">
            <iconify-icon icon="solar:clock-circle-bold"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] text-gray-400 font-semibold uppercase block">Senin - Kamis</span>
            <span class="font-bold text-[#244a70] text-sm">07.30 - 13.30 WIB</span>
          </div>
        </div>

        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex items-center gap-4">
          <div class="w-10 h-10 rounded-xl bg-[#8ebb14] text-white flex items-center justify-center text-xl shrink-0">
            <iconify-icon icon="solar:clock-circle-bold"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] text-gray-400 font-semibold uppercase block">Jumat (Yasinan &amp; Ekskul)</span>
            <span class="font-bold text-[#244a70] text-sm">07.30 - 11.30 WIB</span>
          </div>
        </div>

        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 flex items-center gap-4">
          <div class="w-10 h-10 rounded-xl bg-[#244a70] text-white flex items-center justify-center text-xl shrink-0">
            <iconify-icon icon="solar:bell-bold"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] text-gray-400 font-semibold uppercase block">Durasi 1 JP</span>
            <span class="font-bold text-[#244a70] text-sm">40 Menit</span>
          </div>
        </div>
      </div>

      <!-- Tab Tingkat Kelas -->
      <div class="flex justify-center gap-2 mb-8 reveal">
        <button class="px-6 py-2.5 rounded-full bg-[#305F8E] text-white font-bold text-xs shadow-sm">
          Kelas VII (Tujuh)
        </button>
        <button class="px-6 py-2.5 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 font-bold text-xs transition-all">
          Kelas VIII (Delapan)
        </button>
        <button class="px-6 py-2.5 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 font-bold text-xs transition-all">
          Kelas IX (Sembilan)
        </button>
      </div>

      <!-- Jadwal Mingguan Table -->
      <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden reveal">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-[#305F8E] text-white text-xs uppercase tracking-wider font-semibold">
                <th class="py-4 px-6 w-28">Hari</th>
                <th class="py-4 px-6 w-36">Waktu</th>
                <th class="py-4 px-6">Mata Pelajaran</th>
                <th class="py-4 px-6">Guru Pengampu</th>
                <th class="py-4 px-6 text-center">Ruang</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
              <!-- Senin -->
              <tr class="bg-blue-50/30">
                <td rowspan="3" class="py-4 px-6 font-bold text-[#305F8E] align-top">SENIN</td>
                <td class="py-3 px-6">07.30 - 08.10</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Upacara Bendera</td>
                <td class="py-3 px-6 text-gray-500">Seluruh Dewan Guru</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-gray-100 rounded text-[10px]">Lapangan</span></td>
              </tr>
              <tr class="bg-blue-50/30">
                <td class="py-3 px-6">08.10 - 10.10</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Bahasa Indonesia</td>
                <td class="py-3 px-6 text-gray-500">Ibu Siti Aminah, S.Pd.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-blue-100 text-[#305F8E] rounded font-bold text-[10px]">R. VII-1</span></td>
              </tr>
              <tr class="bg-blue-50/30">
                <td class="py-3 px-6">10.30 - 13.30</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Matematika</td>
                <td class="py-3 px-6 text-gray-500">Bapak Ahmad Rivaldi, M.Pd.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-blue-100 text-[#305F8E] rounded font-bold text-[10px]">R. VII-1</span></td>
              </tr>

              <!-- Selasa -->
              <tr>
                <td rowspan="2" class="py-4 px-6 font-bold text-[#305F8E] align-top">SELASA</td>
                <td class="py-3 px-6">07.30 - 10.10</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">IPA Terpadu</td>
                <td class="py-3 px-6 text-gray-500">Ibu Cut Nurhaliza, S.Si.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded font-bold text-[10px]">Lab IPA</span></td>
              </tr>
              <tr>
                <td class="py-3 px-6">10.30 - 13.30</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Bahasa Inggris</td>
                <td class="py-3 px-6 text-gray-500">Bapak Rahmad Hidayat, S.Pd.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-blue-100 text-[#305F8E] rounded font-bold text-[10px]">R. VII-1</span></td>
              </tr>

              <!-- Rabu -->
              <tr class="bg-blue-50/30">
                <td rowspan="2" class="py-4 px-6 font-bold text-[#305F8E] align-top">RABU</td>
                <td class="py-3 px-6">07.30 - 10.10</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Informatika / TIK</td>
                <td class="py-3 px-6 text-gray-500">Bapak Hendra Wijaya, S.Kom.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-purple-100 text-purple-800 rounded font-bold text-[10px]">Lab Komp</span></td>
              </tr>
              <tr class="bg-blue-50/30">
                <td class="py-3 px-6">10.30 - 13.30</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">IPS Terpadu</td>
                <td class="py-3 px-6 text-gray-500">Ibu Marlina, S.Pd.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-blue-100 text-[#305F8E] rounded font-bold text-[10px]">R. VII-1</span></td>
              </tr>

              <!-- Kamis -->
              <tr>
                <td rowspan="2" class="py-4 px-6 font-bold text-[#305F8E] align-top">KAMIS</td>
                <td class="py-3 px-6">07.30 - 10.10</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Pendidikan Agama Islam</td>
                <td class="py-3 px-6 text-gray-500">Bapak Tengku Muhammad, S.Ag.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-blue-100 text-[#305F8E] rounded font-bold text-[10px]">R. VII-1</span></td>
              </tr>
              <tr>
                <td class="py-3 px-6">10.30 - 13.30</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">PJOK (Olahraga)</td>
                <td class="py-3 px-6 text-gray-500">Bapak Zulkifli, S.Pd. Kor</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded font-bold text-[10px]">Lapangan</span></td>
              </tr>

              <!-- Jumat -->
              <tr class="bg-blue-50/30">
                <td rowspan="2" class="py-4 px-6 font-bold text-[#305F8E] align-top">JUMAT</td>
                <td class="py-3 px-6">07.30 - 08.30</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Yasinan &amp; Bimbingan Karakter</td>
                <td class="py-3 px-6 text-gray-500">Tim Kerohanian</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded font-bold text-[10px]">Musholla</span></td>
              </tr>
              <tr class="bg-blue-50/30">
                <td class="py-3 px-6">08.30 - 11.30</td>
                <td class="py-3 px-6 font-semibold text-[#244a70]">Seni Budaya Gayo &amp; P5 Projek</td>
                <td class="py-3 px-6 text-gray-500">Ibu Nuraini, S.Pd.</td>
                <td class="py-3 px-6 text-center"><span class="px-2 py-0.5 bg-blue-100 text-[#305F8E] rounded font-bold text-[10px]">Sanggar Seni</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</x-layout>
