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
        <span class="text-[#D4FF33]">Kalender Akademik</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl text-white tracking-tight mb-3">
        KALENDER AKADEMIK
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-2xl mx-auto font-light mb-8">
        Jadwal Kegiatan Pembelajaran, Ujian, Hari Libur, dan Agenda Sekolah SMP Negeri 1 Blang Pegayon
      </p>

      <!-- Action Download PDF -->
      <div class="reveal delay-300 flex justify-center">
        @php($kalenderDocument = \App\Models\SchoolDocument::where('slug', 'kalender-akademik')->where('status', 'published')->first())
        @if($kalenderDocument)
          <a href="{{ route('dokumen.download', $kalenderDocument->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
            <iconify-icon icon="solar:file-download-bold" class="text-lg"></iconify-icon>
            Unduh Kalender Akademik (PDF)
          </a>
        @else
          <span class="inline-flex cursor-not-allowed items-center gap-2 rounded-xl bg-white/15 px-6 py-3 text-xs font-bold uppercase tracking-wide text-blue-100"><iconify-icon icon="solar:file-warning-bold"></iconify-icon>PDF kalender belum diunggah</span>
        @endif
      </div>
    </div>
  </section>

  <!-- Agenda Semester Ganjil & Genap -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

      <!-- Semester Ganjil -->
      <div class="reveal">
        <div class="flex items-center gap-3 mb-6 pb-2 border-b border-gray-100">
          <span class="w-3 h-8 bg-[#305F8E] rounded-full"></span>
          <h2 class="font-bebas text-2xl sm:text-3xl text-[#244a70]">SEMESTER GANJIL</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md">Juli</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Masa Pengenalan Lingkungan Sekolah (MPLS)</h3>
            <p class="text-xs text-gray-500 font-light">Hari pertama masuk sekolah & orientasi siswa baru kelas VII.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md">September</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Asesmen Sumatif Tengah Semester & ANBK</h3>
            <p class="text-xs text-gray-500 font-light">Evaluasi tengah semester ganjil dan Asesmen Nasional Berbasis Komputer.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md">Oktober</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Gelaran Gelar Karya P5 (Tema 1)</h3>
            <p class="text-xs text-gray-500 font-light">Pameran dan pentas seni projek Profil Pelajar Pancasila kearifan lokal.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-blue-100 text-[#305F8E] rounded-md">Desember</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Asesmen Sumatif Akhir Semester (ASAS)</h3>
            <p class="text-xs text-gray-500 font-light">Ujian akhir semester ganjil berbasis komputer / kertas.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-[#8ebb14]/20 text-[#8ebb14] rounded-md">Akhir Desember</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Pembagian Rapor & Libur Semester</h3>
            <p class="text-xs text-gray-500 font-light">Penyerahan Laporan Hasil Belajar dan libur semester ganjil.</p>
          </div>
        </div>
      </div>

      <!-- Semester Genap -->
      <div class="reveal">
        <div class="flex items-center gap-3 mb-6 pb-2 border-b border-gray-100">
          <span class="w-3 h-8 bg-[#8ebb14] rounded-full"></span>
          <h2 class="font-bebas text-2xl sm:text-3xl text-[#244a70]">SEMESTER GENAP</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-md">Januari</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Awal KBM Semester Genap</h3>
            <p class="text-xs text-gray-500 font-light">Hari pertama pembelajaran efektif semester genap.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-md">Maret</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Asesmen Sumatif Tengah Semester Genap</h3>
            <p class="text-xs text-gray-500 font-light">Evaluasi tengah semester genap & persiapan Ujian Sekolah IX.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-md">Mei</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Asesmen Akhir Jenjang (Kelas IX)</h3>
            <p class="text-xs text-gray-500 font-light">Ujian kelulusan akhir bagi seluruh siswa kelas IX.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-md">Juni</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Asesmen Sumatif Kenaikan Kelas (ASAK)</h3>
            <p class="text-xs text-gray-500 font-light">Ujian akhir kenaikan kelas bagi siswa kelas VII dan VIII.</p>
          </div>

          <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100 hover-lift">
            <span class="text-[10px] font-bold px-2.5 py-1 bg-[#D4FF33] text-[#305F8E] rounded-md">Akhir Juni</span>
            <h3 class="font-bold text-[#244a70] text-sm mt-3 mb-1">Pelepasan Kelas IX & Pembagian Rapor</h3>
            <p class="text-xs text-gray-500 font-light">Acara wisuda kelulusan dan penyerahan rapor kenaikan kelas.</p>
          </div>
        </div>
      </div>

    </div>
  </section>
</x-layout>
