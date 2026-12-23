<x-layout>
  <!-- Hero Section -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-20 overflow-hidden">
    <!-- Grid & Glow Decorators -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-12 -right-12 w-96 h-96 rounded-full bg-[#8ebb14]/20 blur-[120px] animate-pulse pointer-events-none"></div>
    <div class="absolute bottom-0 left-10 w-72 h-72 rounded-full bg-[#D4FF33]/20 blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Status Badge & Breadcrumb -->
      <div class="flex flex-wrap items-center justify-center gap-3 mb-6">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100">
          <a href="{{ route('landing') }}" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
          <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
          <span class="text-[#D4FF33]">Formulir PPDB</span>
        </div>
        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
          Pendaftaran Dibuka T.A 2026/2027
        </span>
      </div>

      <h1 class="reveal font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        FORMULIR PENDAFTARAN PPDB ONLINE
      </h1>
      <p class="reveal delay-100 text-base sm:text-lg text-blue-100/90 max-w-2xl mx-auto font-light leading-relaxed mb-4">
        Isi data calon peserta didik baru SMP Negeri 1 Blang Pegayon dengan benar dan teliti. Pastikan seluruh dokumen fisik dan digital telah disiapkan.
      </p>
    </div>
  </section>

  <!-- Step Progress Indicator Bar -->
  <section class="bg-white border-b border-gray-100 sticky top-16 z-30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">

        <div class="flex items-center justify-center sm:justify-start gap-3 p-2 rounded-2xl bg-blue-50/70 border border-blue-100">
          <div class="w-8 h-8 rounded-xl bg-[#305F8E] text-white flex items-center justify-center font-bold text-xs shrink-0">1</div>
          <div class="text-left hidden sm:block">
            <h5 class="font-bold text-xs text-[#244a70]">Data Siswa</h5>
            <p class="text-[10px] text-gray-400">Identitas Pribadi</p>
          </div>
        </div>

        <div class="flex items-center justify-center sm:justify-start gap-3 p-2 rounded-2xl bg-gray-50 border border-gray-100">
          <div class="w-8 h-8 rounded-xl bg-gray-200 text-gray-600 flex items-center justify-center font-bold text-xs shrink-0">2</div>
          <div class="text-left hidden sm:block">
            <h5 class="font-bold text-xs text-gray-700">Orang Tua/Wali</h5>
            <p class="text-[10px] text-gray-400">Kontak &amp; Pekerjaan</p>
          </div>
        </div>

        <div class="flex items-center justify-center sm:justify-start gap-3 p-2 rounded-2xl bg-gray-50 border border-gray-100">
          <div class="w-8 h-8 rounded-xl bg-gray-200 text-gray-600 flex items-center justify-center font-bold text-xs shrink-0">3</div>
          <div class="text-left hidden sm:block">
            <h5 class="font-bold text-xs text-gray-700">Jalur &amp; Berkas</h5>
            <p class="text-[10px] text-gray-400">Unggah Dokumen</p>
          </div>
        </div>

        <div class="flex items-center justify-center sm:justify-start gap-3 p-2 rounded-2xl bg-gray-50 border border-gray-100">
          <div class="w-8 h-8 rounded-xl bg-gray-200 text-gray-600 flex items-center justify-center font-bold text-xs shrink-0">4</div>
          <div class="text-left hidden sm:block">
            <h5 class="font-bold text-xs text-gray-700">Konfirmasi</h5>
            <p class="text-[10px] text-gray-400">Submit &amp; Cetak Bukti</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Main Content Grid -->
  <section class="py-12 bg-gray-50/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Form Container (8 Columns) -->
        <div class="lg:col-span-8">
          <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-100 shadow-lg relative">

            <form action="{{ route('daftar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
              @csrf

              <!-- SECTION 1: DATA PRIBADI SISWA -->
              <div>
                <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-100">
                  <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#305F8E] flex items-center justify-center text-xl shrink-0">
                    <iconify-icon icon="solar:user-id-bold-duotone"></iconify-icon>
                  </div>
                  <div>
                    <h3 class="font-bebas text-2xl text-[#244a70]">1. DATA PRIBADI CALON SISWA</h3>
                    <p class="text-xs text-gray-500 font-light">Pastikan nama dan nomor identitas sesuai dengan Kartu Keluarga / Akta</p>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                  <!-- NISN -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      NISN (Nomor Induk Siswa Nasional) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                      <input
                        type="text"
                        name="nisn"
                        maxlength="10"
                        placeholder="Contoh: 0081234567"
                        class="w-full py-3 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                        required
                      >
                      <iconify-icon icon="solar:card-2-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                    </div>
                  </div>

                  <!-- NIK -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      NIK (Nomor Induk Kependudukan) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                      <input
                        type="text"
                        name="nik"
                        maxlength="16"
                        placeholder="16 digit sesuai Kartu Keluarga"
                        class="w-full py-3 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                        required
                      >
                      <iconify-icon icon="solar:document-text-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                    </div>
                  </div>

                  <!-- Nama Lengkap -->
                  <div class="sm:col-span-2">
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Nama Lengkap Siswa <span class="text-red-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                      <input
                        type="text"
                        name="full_name"
                        placeholder="Tuliskan nama lengkap tanpa gelar"
                        class="w-full py-3 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                        required
                      >
                      <iconify-icon icon="solar:user-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                    </div>
                  </div>

                  <!-- Tempat Lahir -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Tempat Lahir <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      name="birth_place"
                      placeholder="Kabupaten / Kota lahir"
                      class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                  </div>

                  <!-- Tanggal Lahir -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Tanggal Lahir <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="date"
                      name="birth_date"
                      class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                  </div>

                  <!-- Jenis Kelamin -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Jenis Kelamin <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3 pt-1">
                      <label class="flex items-center gap-2 p-2.5 rounded-xl border border-gray-200 bg-gray-50 cursor-pointer hover:bg-blue-50/50 transition-all text-xs">
                        <input type="radio" name="gender" value="L" class="text-[#305F8E] focus:ring-[#8ebb14]" required>
                        <span class="font-medium text-gray-700">Laki-Laki</span>
                      </label>
                      <label class="flex items-center gap-2 p-2.5 rounded-xl border border-gray-200 bg-gray-50 cursor-pointer hover:bg-pink-50/50 transition-all text-xs">
                        <input type="radio" name="gender" value="P" class="text-[#305F8E] focus:ring-[#8ebb14]">
                        <span class="font-medium text-gray-700">Perempuan</span>
                      </label>
                    </div>
                  </div>

                  <!-- Agama -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Agama <span class="text-red-500">*</span>
                    </label>
                    <select name="religion" class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all" required>
                      <option value="Islam" selected>Islam</option>
                      <option value="Kristen">Kristen Protestan</option>
                      <option value="Katolik">Katolik</option>
                      <option value="Hindu">Hindu</option>
                      <option value="Buddha">Buddha</option>
                      <option value="Khonghucu">Khonghucu</option>
                    </select>
                  </div>

                  <!-- Asal Sekolah SD/MI -->
                  <div class="sm:col-span-2">
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Nama Asal Sekolah (SD/MI) <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      name="origin_school"
                      placeholder="Contoh: SDN 1 Blangkejeren / MIS Blang Pegayon"
                      class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                  </div>

                  <!-- Alamat Tempat Tinggal -->
                  <div class="sm:col-span-2">
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Alamat Tempat Tinggal (Sesuai KK) <span class="text-red-500">*</span>
                    </label>
                    <textarea
                      name="address"
                      rows="3"
                      placeholder="Tuliskan Dusun, Desa/Kampung, Kecamatan, Kabupaten..."
                      class="w-full p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    ></textarea>
                  </div>

                </div>
              </div>

              <!-- SECTION 2: DATA ORANG TUA / WALI -->
              <div>
                <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-100">
                  <div class="w-10 h-10 rounded-xl bg-lime-100 text-[#8ebb14] flex items-center justify-center text-xl shrink-0">
                    <iconify-icon icon="solar:users-group-two-rounded-bold-duotone"></iconify-icon>
                  </div>
                  <div>
                    <h3 class="font-bebas text-2xl text-[#244a70]">2. DATA ORANG TUA / WALI</h3>
                    <p class="text-xs text-gray-500 font-light">Informasi identitas dan kontak penanggung jawab siswa</p>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                  <!-- Nama Ayah -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Nama Ayah Kandung <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      name="father_name"
                      placeholder="Sesuai Kartu Keluarga"
                      class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                  </div>

                  <!-- Pekerjaan Ayah -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Pekerjaan Ayah <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      name="father_job"
                      placeholder="PNS / Petani / Wiraswasta / dll"
                      class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                  </div>

                  <!-- Nama Ibu -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Nama Ibu Kandung <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      name="mother_name"
                      placeholder="Sesuai Kartu Keluarga"
                      class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                  </div>

                  <!-- Pekerjaan Ibu -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      Pekerjaan Ibu <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      name="mother_job"
                      placeholder="Ibu Rumah Tangga / PNS / dll"
                      class="w-full py-3 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                  </div>

                  <!-- No WhatsApp Aktif -->
                  <div class="sm:col-span-2">
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                      No. WhatsApp Aktif Orang Tua / Wali <span class="text-red-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                      <input
                        type="tel"
                        name="whatsapp_number"
                        placeholder="Contoh: 081234567890 (Pengumuman akan dikirim lewat WA)"
                        class="w-full py-3 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                        required
                      >
                      <iconify-icon icon="solar:phone-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                    </div>
                  </div>

                </div>
              </div>

              <!-- SECTION 3: JALUR PENDAFTARAN & DOKUMEN -->
              <div>
                <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-100">
                  <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shrink-0">
                    <iconify-icon icon="solar:folder-open-bold-duotone"></iconify-icon>
                  </div>
                  <div>
                    <h3 class="font-bebas text-2xl text-[#244a70]">3. JALUR PENDAFTARAN &amp; UNGGAH BERKAS</h3>
                    <p class="text-xs text-gray-500 font-light">Pilih jalur pendaftaran dan lampirkan foto/scan dokumen pendukung (PDF/JPG, max 2MB)</p>
                  </div>
                </div>

                <div class="space-y-6">

                  <!-- Jalur Pendaftaran Selector -->
                  <div>
                    <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-2">
                      Pilih Jalur Pendaftaran <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                      <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-[#8ebb14] transition-all">
                        <input type="radio" name="registration_path" value="zonasi" class="mt-1 text-[#8ebb14] focus:ring-[#8ebb14]" checked>
                        <div>
                          <span class="block font-bold text-xs text-gray-800">Jalur Zonasi (Dominan)</span>
                          <span class="block text-[11px] text-gray-500">Berdasarkan wilayah domisili terdekat sekolah.</span>
                        </div>
                      </label>

                      <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-[#8ebb14] transition-all">
                        <input type="radio" name="registration_path" value="afirmasi" class="mt-1 text-[#8ebb14] focus:ring-[#8ebb14]">
                        <div>
                          <span class="block font-bold text-xs text-gray-800">Jalur Afirmasi</span>
                          <span class="block text-[11px] text-gray-500">Siswa dari keluarga kurang mampu (KIP/PKH).</span>
                        </div>
                      </label>

                      <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-[#8ebb14] transition-all">
                        <input type="radio" name="registration_path" value="prestasi" class="mt-1 text-[#8ebb14] focus:ring-[#8ebb14]">
                        <div>
                          <span class="block font-bold text-xs text-gray-800">Jalur Prestasi</span>
                          <span class="block text-[11px] text-gray-500">Nilai rapor / kejuaraan akademik &amp; non-akademik.</span>
                        </div>
                      </label>

                      <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 cursor-pointer hover:border-[#8ebb14] transition-all">
                        <input type="radio" name="registration_path" value="perpindahan" class="mt-1 text-[#8ebb14] focus:ring-[#8ebb14]">
                        <div>
                          <span class="block font-bold text-xs text-gray-800">Perpindahan Orang Tua</span>
                          <span class="block text-[11px] text-gray-500">Dibuktikan surat tugas mutasi instansi/perusahaan.</span>
                        </div>
                      </label>

                    </div>
                  </div>

                  <!-- Upload Inputs Grid -->
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">

                    <!-- File 1: Kartu Keluarga -->
                    <div class="p-4 rounded-2xl border border-dashed border-gray-300 bg-gray-50/50 hover:bg-white transition-all">
                      <label class="block text-xs font-bold text-gray-700 mb-1">
                        Scan / Foto Kartu Keluarga (KK) <span class="text-red-500">*</span>
                      </label>
                      <p class="text-[10px] text-gray-400 mb-2">Format: JPG, PNG, atau PDF (Max 2MB)</p>
                      <input type="file" name="doc_kk" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#305F8E] hover:file:bg-blue-100 cursor-pointer" required>
                    </div>

                    <!-- File 2: Akta Kelahiran -->
                    <div class="p-4 rounded-2xl border border-dashed border-gray-300 bg-gray-50/50 hover:bg-white transition-all">
                      <label class="block text-xs font-bold text-gray-700 mb-1">
                        Scan / Foto Akta Kelahiran <span class="text-red-500">*</span>
                      </label>
                      <p class="text-[10px] text-gray-400 mb-2">Format: JPG, PNG, atau PDF (Max 2MB)</p>
                      <input type="file" name="doc_akta" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-lime-50 file:text-[#8ebb14] hover:file:bg-lime-100 cursor-pointer" required>
                    </div>

                    <!-- File 3: SKL / Ijazah SD -->
                    <div class="p-4 rounded-2xl border border-dashed border-gray-300 bg-gray-50/50 hover:bg-white transition-all">
                      <label class="block text-xs font-bold text-gray-700 mb-1">
                        Ijazah / Surat Keterangan Lulus (SKL) <span class="text-red-500">*</span>
                      </label>
                      <p class="text-[10px] text-gray-400 mb-2">Format: JPG, PNG, atau PDF (Max 2MB)</p>
                      <input type="file" name="doc_ijazah" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer" required>
                    </div>

                    <!-- File 4: Pasfoto 3x4 -->
                    <div class="p-4 rounded-2xl border border-dashed border-gray-300 bg-gray-50/50 hover:bg-white transition-all">
                      <label class="block text-xs font-bold text-gray-700 mb-1">
                        Pasfoto Terbaru Siswa (3x4 Latar Merah/Biru) <span class="text-red-500">*</span>
                      </label>
                      <p class="text-[10px] text-gray-400 mb-2">Format: JPG, PNG (Max 2MB)</p>
                      <input type="file" name="doc_photo" accept=".jpg,.jpeg,.png" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer" required>
                    </div>

                  </div>

                </div>
              </div>

              <!-- SECTION 4: PERNYATAAN & SUBMIT -->
              <div class="pt-4 border-t border-gray-100">

                <div class="bg-amber-50/60 p-4 rounded-2xl border border-amber-200/60 mb-6 flex items-start gap-3">
                  <iconify-icon icon="solar:shield-warning-bold" class="text-2xl text-amber-600 shrink-0 mt-0.5"></iconify-icon>
                  <div class="text-xs text-amber-900 leading-relaxed">
                    <strong>Pernyataan Kebenaran Data:</strong> Dengan menekan tombol pendaftaran di bawah ini, saya menyatakan bahwa seluruh data yang saya isikan di atas adalah benar dan sesuai dengan dokumen aslinya.
                  </div>
                </div>

                <label class="flex items-start gap-3 cursor-pointer mb-8">
                  <input type="checkbox" name="agreement" value="1" class="mt-1 rounded border-gray-300 text-[#8ebb14] focus:ring-[#8ebb14]" required>
                  <span class="text-xs text-gray-600">
                    Saya menyetujui syarat &amp; ketentuan pendaftaran di SMP Negeri 1 Blang Pegayon dan bersedia mengikuti prosedur seleksi dokumen yang ditetapkan panitia.
                  </span>
                </label>

                <!-- Action Button Group -->
                <div class="flex flex-col sm:flex-row items-center gap-4">
                  <button
                    type="submit"
                    class="w-full sm:flex-1 py-4 bg-[#8ebb14] hover:bg-[#7aa50f] text-white font-extrabold text-sm rounded-xl shadow-xl transition-all uppercase tracking-wider flex items-center justify-center gap-2 group"
                  >
                    <iconify-icon icon="solar:check-circle-bold" class="text-xl group-hover:scale-110 transition-transform"></iconify-icon>
                    Kirim Formulir Pendaftaran PPDB
                  </button>

                  <button
                    type="reset"
                    class="w-full sm:w-auto px-6 py-4 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition-all uppercase tracking-wider"
                  >
                    Reset Form
                  </button>
                </div>

              </div>

            </form>

          </div>
        </div>

        <!-- Sidebar Guidelines & Support (4 Columns) -->
        <div class="lg:col-span-4 space-y-6">

          <!-- Card 1: Checklist Berkas -->
          <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-md">
            <div class="flex items-center gap-2 text-[#244a70] mb-4">
              <iconify-icon icon="solar:clipboard-check-bold" class="text-2xl text-[#8ebb14]"></iconify-icon>
              <h4 class="font-bebas text-2xl">CHECKLIST SYARAT BERKAS</h4>
            </div>

            <ul class="space-y-3 text-xs text-gray-600 font-light">
              <li class="flex items-start gap-2.5">
                <iconify-icon icon="solar:check-square-bold" class="text-emerald-500 text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Fotokopi Kartu Keluarga (2 Lembar)</span>
              </li>
              <li class="flex items-start gap-2.5">
                <iconify-icon icon="solar:check-square-bold" class="text-emerald-500 text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Fotokopi Akta Kelahiran (2 Lembar)</span>
              </li>
              <li class="flex items-start gap-2.5">
                <iconify-icon icon="solar:check-square-bold" class="text-emerald-500 text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Fotokopi Ijazah / SKL SD/MI Dilegalisir</span>
              </li>
              <li class="flex items-start gap-2.5">
                <iconify-icon icon="solar:check-square-bold" class="text-emerald-500 text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Pasfoto 3x4 Warna Latar Merah (4 Lembar)</span>
              </li>
              <li class="flex items-start gap-2.5">
                <iconify-icon icon="solar:check-square-bold" class="text-emerald-500 text-base shrink-0 mt-0.5"></iconify-icon>
                <span>Fotokopi Kartu KIP/PKH (*Khusus Afirmasi)</span>
              </li>
            </ul>
          </div>

          <!-- Card 2: Jadwal PPDB -->
          <div class="bg-gradient-to-br from-[#244a70] to-[#305F8E] text-white rounded-3xl p-6 shadow-md relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-[#D4FF33]/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="flex items-center gap-2 mb-4">
              <iconify-icon icon="solar:calendar-mark-bold-duotone" class="text-2xl text-[#D4FF33]"></iconify-icon>
              <h4 class="font-bebas text-2xl text-white">JADWAL PENTING PPDB</h4>
            </div>

            <div class="space-y-3 text-xs">
              <div class="pb-2 border-b border-white/10 flex justify-between items-center">
                <span class="text-blue-100">Pendaftaran Online:</span>
                <span class="font-bold text-[#D4FF33]">1 Mei - 20 Juni 2026</span>
              </div>
              <div class="pb-2 border-b border-white/10 flex justify-between items-center">
                <span class="text-blue-100">Verifikasi Berkas Fisik:</span>
                <span class="font-bold text-white">21 - 25 Juni 2026</span>
              </div>
              <div class="pb-2 border-b border-white/10 flex justify-between items-center">
                <span class="text-blue-100">Pengumuman Kelulusan:</span>
                <span class="font-bold text-[#D4FF33]">28 Juni 2026</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-blue-100">Daftar Ulang:</span>
                <span class="font-bold text-white">1 - 5 Juli 2026</span>
              </div>
            </div>
          </div>

          <!-- Card 3: Hotline Helpdesk -->
          <div class="bg-emerald-50 rounded-3xl p-6 border border-emerald-100 shadow-sm text-center">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white mx-auto flex items-center justify-center text-2xl mb-3 shadow-md">
              <iconify-icon icon="solar:chat-round-dots-bold"></iconify-icon>
            </div>
            <h4 class="font-bebas text-2xl text-emerald-900 mb-1">BUTUH BANTUAN PENDAFTARAN?</h4>
            <p class="text-xs text-emerald-700 font-light mb-4">
              Panitia PPDB siap membantu kendala teknis pengisian formulir Anda secara langsung via WhatsApp.
            </p>
            <a
              href="https://wa.me/6281234567890"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center justify-center gap-2 w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-md"
            >
              <iconify-icon icon="solar:phone-calling-bold" class="text-base"></iconify-icon>
              Chat Panitia PPDB (WhatsApp)
            </a>
          </div>

        </div>

      </div>

    </div>
  </section>
</x-layout>

