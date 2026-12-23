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
        <span>Program Unggulan</span>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Tahfiz &amp; Keagamaan</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        PROGRAM TAHFIZ &amp; KEAGAMAAN
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-3xl mx-auto font-light leading-relaxed mb-8">
        Membentuk Generasi Rabbani yang Berakhlak Mulia, Mencintai Al-Qur'an, dan Teguh Menjalankan Nilai-Nilai Keislaman di Environment SMPN 1 Blang Pegayon.
      </p>

      <!-- Quick Action CTA -->
      <div class="reveal delay-300 flex flex-wrap justify-center gap-4">
        <a href="#tahfiz" class="inline-flex items-center gap-2 px-6 py-3 bg-[#D4FF33] text-[#305F8E] font-bold text-xs sm:text-sm rounded-xl hover:bg-[#ccee22] transition-all shadow-lg uppercase tracking-wide">
          <iconify-icon icon="solar:book-bookmark-bold" class="text-lg"></iconify-icon>
          Program Tahfiz Al-Qur'an
        </a>
        <a href="#kegiatan" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white border border-white/30 font-bold text-xs sm:text-sm rounded-xl hover:bg-white/20 transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:hands-heart-bold" class="text-lg"></iconify-icon>
          Pembiasaan Keagamaan
        </a>
        <a href="#daftar-tahfiz" class="inline-flex items-center gap-2 px-6 py-3 bg-[#8ebb14] text-white font-bold text-xs sm:text-sm rounded-xl hover:bg-[#7aa50f] transition-all uppercase tracking-wide">
          <iconify-icon icon="solar:pen-new-square-bold" class="text-lg"></iconify-icon>
          Daftar Program Tahfiz
        </a>
      </div>
    </div>
  </section>

  <!-- Statistik Capaian Keagamaan -->
  <section class="py-8 bg-white relative z-20 -mt-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 bg-white p-6 rounded-3xl shadow-xl border border-gray-100 text-center">
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#244a70]">Juz 30</span>
        <span class="text-xs text-gray-500 font-medium">Target Minimal Kelulusan</span>
      </div>
      <div class="p-3 lg:border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#305F8E]">120+</span>
        <span class="text-xs text-gray-500 font-medium">Siswa Peserta Tahfiz</span>
      </div>
      <div class="p-3 border-r border-gray-100">
        <span class="block font-bebas text-4xl sm:text-5xl text-[#8ebb14]">4</span>
        <span class="text-xs text-gray-500 font-medium">Guru Pembina &amp; Ustadz</span>
      </div>
      <div class="p-3">
        <span class="block font-bebas text-4xl sm:text-5xl text-amber-500">100%</span>
        <span class="text-xs text-gray-500 font-medium">Siswa Mengikuti Pembiasaan</span>
      </div>
    </div>
  </section>

  <!-- Pilar Program Keagamaan -->
  <section id="tahfiz" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Kurikulum Karakter Islami</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">PROGRAM TAHFIZ AL-QUR'AN</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Metode bimbingan hafalan yang disesuaikan dengan kemampuan siswa, memadukan teknik talaqqi, muraja'ah terstruktur, dan ujian munaqasyah berkala.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- Kelas Reguler Tahfiz -->
        <div class="p-8 rounded-3xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal">
          <div class="w-12 h-12 rounded-2xl bg-[#305F8E] text-white flex items-center justify-center text-2xl mb-6 shadow-md">
            <iconify-icon icon="solar:notebook-bold-duotone"></iconify-icon>
          </div>
          <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-wider block w-max mb-3">
            Seluruh Siswa
          </span>
          <h3 class="font-bebas text-2xl text-[#244a70] mb-3">Tahfiz Reguler (Juz 30)</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
            Program wajib bagi seluruh siswa target hafalan Juz 30 (Surah An-Naba hingga An-Nas) yang disetorkan secara bertahap setiap jam keagamaan pagi.
          </p>
          <ul class="space-y-2 text-xs text-gray-600 font-medium">
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-base"></iconify-icon>
              Setoran 2-3 kali seminggu
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-base"></iconify-icon>
              Panduan Tajwid &amp; Makhraj dasar
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#8ebb14] text-base"></iconify-icon>
              Buku Penghubung Hafalan
            </li>
          </ul>
        </div>

        <!-- Kelas Khusus / Peminatan -->
        <div class="p-8 rounded-3xl bg-gradient-to-br from-blue-50/70 to-white border border-blue-200 shadow-sm hover-lift reveal delay-100">
          <div class="w-12 h-12 rounded-2xl bg-[#8ebb14] text-white flex items-center justify-center text-2xl mb-6 shadow-md">
            <iconify-icon icon="solar:stars-bold-duotone"></iconify-icon>
          </div>
          <span class="px-3 py-1 bg-lime-100 text-[#8ebb14] font-bold text-[10px] rounded-full uppercase tracking-wider block w-max mb-3">
            Kelas Ekstrakurikuler
          </span>
          <h3 class="font-bebas text-2xl text-[#244a70] mb-3">Klub Tahfiz Unggulan</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
            Diperuntukkan bagi siswa yang memiliki minat dan komitmen menambah hafalan melampaui Juz 30 (Juz 1, 2, dan Surah Pilihan seperti Yasin, Al-Mulk, Al-Waqi'ah).
          </p>
          <ul class="space-y-2 text-xs text-gray-600 font-medium">
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-base"></iconify-icon>
              Bimbingan intensif sore hari
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-base"></iconify-icon>
              Persiapan Musabaqah Hifzil Qur'an (MHQ)
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-[#305F8E] text-base"></iconify-icon>
              Pendampingan Talaqqi Khusus
            </li>
          </ul>
        </div>

        <!-- Wisuda & Sertifikasi -->
        <div class="p-8 rounded-3xl bg-gray-50 border border-gray-100 shadow-sm hover-lift reveal delay-200">
          <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl mb-6 shadow-md">
            <iconify-icon icon="solar:medal-ribbon-star-bold-duotone"></iconify-icon>
          </div>
          <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-[10px] rounded-full uppercase tracking-wider block w-max mb-3">
            Apresiasi Kelulusan
          </span>
          <h3 class="font-bebas text-2xl text-[#244a70] mb-3">Wisuda Tahfiz &amp; Syahadah</h3>
          <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
            Pemberian piagam penghargaan (syahadah) dan prosesi Wisuda Tahfiz tahunan bagi siswa yang telah menyelesaikan target hafalan dan lulus munaqasyah.
          </p>
          <ul class="space-y-2 text-xs text-gray-600 font-medium">
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-amber-500 text-base"></iconify-icon>
              Ujian Munaqasyah Tim Penguji
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-amber-500 text-base"></iconify-icon>
              Prosesi Wisuda Bersama Orang Tua
            </li>
            <li class="flex items-center gap-2">
              <iconify-icon icon="solar:check-circle-bold" class="text-amber-500 text-base"></iconify-icon>
              Sertifikat Resmi Sekolah
            </li>
          </ul>
        </div>

      </div>
    </div>
  </section>

  <!-- Kegiatan Pembiasaan Keagamaan Rutin -->
  <section id="kegiatan" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#305F8E] uppercase tracking-widest block mb-2">Budaya Islami Sekolah</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">KEGIATAN PEMBIASAAN KEAGAMAAN</h2>
        <p class="text-xs sm:text-sm text-gray-500 font-light">
          Rangkaian aktivitas harian dan mingguan yang dirancang untuk membangun kebiasaan ibadah dan budi pekerti luhur.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Activity Card 1 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm flex items-start gap-4 reveal">
          <div class="w-14 h-14 rounded-2xl bg-blue-100 text-[#305F8E] flex items-center justify-center text-3xl shrink-0">
            <iconify-icon icon="solar:sun-bold"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold text-[#8ebb14] uppercase tracking-wider block mb-1">Rutin Pagi</span>
            <h3 class="font-bold text-[#244a70] text-base mb-1">Shalat Dhuha &amp; Asmaul Husna</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Pelaksanaan Shalat Dhuha berjamaah dan pembacaan Asmaul Husna bersama di lapangan/musholla sebelum jam pelajaran pertama dimulai.
            </p>
          </div>
        </div>

        <!-- Activity Card 2 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm flex items-start gap-4 reveal delay-100">
          <div class="w-14 h-14 rounded-2xl bg-lime-100 text-[#8ebb14] flex items-center justify-center text-3xl shrink-0">
            <iconify-icon icon="solar:book-bookmark-minimalistic-bold"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold text-[#305F8E] uppercase tracking-wider block mb-1">Setiap Jumat Pagi</span>
            <h3 class="font-bold text-[#244a70] text-base mb-1">Yasinan &amp; Tausiyah Jumat</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Pembacaan Surah Yasin, doa bersama, dan penyampaian kultum singkat oleh siswa atau guru pembina untuk mengasah kecerdasan spiritual.
            </p>
          </div>
        </div>

        <!-- Activity Card 3 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm flex items-start gap-4 reveal delay-200">
          <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center text-3xl shrink-0">
            <iconify-icon icon="solar:users-group-rounded-bold"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold text-purple-600 uppercase tracking-wider block mb-1">Harian Siang</span>
            <h3 class="font-bold text-[#244a70] text-base mb-1">Shalat Dzuhur Berjamaah</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Pelaksanaan Shalat Dzuhur berjamaah secara bergantian antar-jenjang kelas yang didampingi oleh wali kelas dan guru piket.
            </p>
          </div>
        </div>

        <!-- Activity Card 4 -->
        <div class="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm flex items-start gap-4 reveal delay-300">
          <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-3xl shrink-0">
            <iconify-icon icon="solar:cup-bold"></iconify-icon>
          </div>
          <div>
            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block mb-1">Peringatan Hari Besar</span>
            <h3 class="font-bold text-[#244a70] text-base mb-1">Peringatan PHBI &amp; Lomba Keagamaan</h3>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
              Peringatan Isra Mi'raj, Maulid Nabi, Pasa Ramadan, Serta Lomba MTQ, Azan, dan Kaligrafi tingkat sekolah.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Jadwal Rutinitas Keagamaan -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12 reveal">
        <span class="text-xs font-bold text-[#8ebb14] uppercase tracking-widest block mb-2">Agendakan Kegiatan</span>
        <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70]">JADWAL KEGIATAN KEAGAMAAN</h2>
      </div>

      <div class="overflow-x-auto bg-white rounded-3xl border border-gray-100 shadow-sm reveal">
        <table class="w-full text-left border-collapse min-w-[600px]">
          <thead>
            <tr class="bg-[#305F8E] text-white font-bebas tracking-wide text-sm sm:text-base">
              <th class="p-4 pl-6">Hari</th>
              <th class="p-4">Waktu</th>
              <th class="p-4">Kegiatan</th>
              <th class="p-4">Peserta</th>
              <th class="p-4 pr-6">Lokasi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 text-xs text-gray-600">
            <tr class="hover:bg-gray-50/80 transition-colors">
              <td class="p-4 pl-6 font-bold text-[#244a70]">Senin - Kamis</td>
              <td class="p-4">07:15 - 07:30 WIB</td>
              <td class="p-4 font-medium text-gray-800">Shalat Dhuha &amp; Zikir Pagi</td>
              <td class="p-4">Seluruh Siswa</td>
              <td class="p-4 pr-6">Musholla / Lapangan Utama</td>
            </tr>
            <tr class="hover:bg-gray-50/80 transition-colors">
              <td class="p-4 pl-6 font-bold text-[#244a70]">Senin - Kamis</td>
              <td class="p-4">12:30 - 13:00 WIB</td>
              <td class="p-4 font-medium text-gray-800">Shalat Dzuhur Berjamaah</td>
              <td class="p-4">Jadwal Bergiliran</td>
              <td class="p-4 pr-6">Musholla Sekolah</td>
            </tr>
            <tr class="hover:bg-gray-50/80 transition-colors">
              <td class="p-4 pl-6 font-bold text-[#244a70]">Jumat</td>
              <td class="p-4">07:30 - 08:30 WIB</td>
              <td class="p-4 font-medium text-gray-800">Yasinan, Diba' &amp; Kultum Siswa</td>
              <td class="p-4">Seluruh Siswa &amp; Guru</td>
              <td class="p-4 pr-6">Halaman Sekolah</td>
            </tr>
            <tr class="hover:bg-gray-50/80 transition-colors">
              <td class="p-4 pl-6 font-bold text-[#244a70]">Selasa &amp; Kamis</td>
              <td class="p-4">14:30 - 16:00 WIB</td>
              <td class="p-4 font-medium text-gray-800">Klub Intensif Tahfiz Al-Qur'an</td>
              <td class="p-4">Siswa Peminatan Tahfiz</td>
              <td class="p-4 pr-6">Ruang Kelas Khusus</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </section>

  <!-- Form Pendaftaran Klub Tahfiz -->
  <section id="daftar-tahfiz" class="py-16 bg-gray-50 border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="bg-gradient-to-br from-[#244a70] to-[#305F8E] p-8 sm:p-12 rounded-3xl text-white shadow-xl reveal">
        <div class="text-center max-w-xl mx-auto mb-8">
          <span class="px-3 py-1 bg-[#D4FF33] text-[#305F8E] font-bold text-[10px] rounded-full uppercase tracking-widest block w-max mx-auto mb-3">
            Gabung Klub Tahfiz
          </span>
          <h2 class="font-bebas text-3xl sm:text-4xl text-white">FORMULIR PEMINATAN TAHFIZ</h2>
          <p class="text-xs sm:text-sm text-blue-100 font-light mt-1">
            Daftarkan diri atau putra/putri Anda untuk mengikuti kelas pembimbingan hafalan Al-Qur'an intensif di SMPN 1 Blang Pegayon.
          </p>
        </div>

        <form action="{{ route('tahfiz.store') }}" method="POST" class="space-y-4 max-w-2xl mx-auto">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-blue-100 mb-1">Nama Lengkap Siswa *</label>
              <input type="text" name="student_name" required placeholder="Masukkan nama siswa" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-all">
            </div>
            <div>
              <label class="block text-xs font-medium text-blue-100 mb-1">Kelas *</label>
              <select name="class_level" required class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:outline-none focus:bg-white/20 transition-all">
                <option value="" class="text-gray-800">-- Pilih Kelas --</option>
                <option value="7" class="text-gray-800">Kelas VII</option>
                <option value="8" class="text-gray-800">Kelas VIII</option>
                <option value="9" class="text-gray-800">Kelas IX</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-blue-100 mb-1">Capaian Hafalan Saat Ini</label>
              <select name="memorization_level" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:outline-none focus:bg-white/20 transition-all">
                <option value="" class="text-gray-800">-- Pilih Capaian --</option>
                <option value="belum" class="text-gray-800">Belum Ada Hafalan</option>
                <option value="beberapa-surah" class="text-gray-800">Beberapa Surah Pendek</option>
                <option value="juz-30" class="text-gray-800">Juz 30 Selesai</option>
                <option value="lebih" class="text-gray-800">&gt; 1 Juz</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-medium text-blue-100 mb-1">Nomor WhatsApp Orang Tua *</label>
              <input type="tel" name="parent_phone" required placeholder="Contoh: 081234567890" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-all">
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-blue-100 mb-1">Catatan / Harapan Orang Tua</label>
            <textarea name="notes" rows="3" placeholder="Tuliskan harapan atau kondisi kelancaran membaca Al-Qur'an anak..." class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-xs text-white placeholder-blue-200 focus:outline-none focus:bg-white/20 transition-all"></textarea>
          </div>

          <button type="submit" class="w-full py-3.5 bg-[#D4FF33] hover:bg-[#ccee22] text-[#305F8E] font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
            <iconify-icon icon="solar:check-read-bold" class="text-base"></iconify-icon>
            Kirim Pendaftaran Tahfiz
          </button>
        </form>
      </div>

    </div>
  </section>
</x-layout>

