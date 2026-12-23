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
        <span class="text-[#D4FF33]">Kontak &amp; Lokasi</span>
      </div>

      <h1 class="reveal delay-100 font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        KONTAK &amp; LOKASI SEKOLAH
      </h1>
      <p class="reveal delay-200 text-base sm:text-lg text-blue-100/90 max-w-2xl mx-auto font-light leading-relaxed mb-6">
        Hubungi kami atau kunjungi langsung kampus SMP Negeri 1 Blang Pegayon. Kami siap melayani informasi seputar akademik, PPDB, dan administrasi sekolah.
      </p>
    </div>
  </section>

  <!-- Quick Contact Cards Bar -->
  <section class="bg-white border-b border-gray-100 py-10 relative z-20 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Card 1: Alamat -->
        <div class="bg-gray-50/70 p-6 rounded-3xl border border-gray-100 hover-lift transition-all">
          <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#305F8E] flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:map-point-wave-bold-duotone"></iconify-icon>
          </div>
          <h4 class="font-bebas text-xl text-[#244a70] mb-1">ALAMAT SEKOLAH</h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            Jl. Cinta Maju, Kec. Blang Pegayon, Kabupaten Gayo Lues, Aceh 24653
          </p>
        </div>

        <!-- Card 2: Telepon & WA -->
        <div class="bg-gray-50/70 p-6 rounded-3xl border border-gray-100 hover-lift transition-all">
          <div class="w-12 h-12 rounded-2xl bg-lime-50 text-[#8ebb14] flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:phone-calling-bold-duotone"></iconify-icon>
          </div>
          <h4 class="font-bebas text-xl text-[#244a70] mb-1">TELEPON / WHATSAPP</h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            <span class="block font-semibold text-gray-700">+62 812-3456-7890</span>
            <span class="block text-gray-500">Sekretariat &amp; Layanan Informasi</span>
          </p>
        </div>

        <!-- Card 3: Email -->
        <div class="bg-gray-50/70 p-6 rounded-3xl border border-gray-100 hover-lift transition-all">
          <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:letter-bold-duotone"></iconify-icon>
          </div>
          <h4 class="font-bebas text-xl text-[#244a70] mb-1">EMAIL RESMI</h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            <span class="block font-semibold text-gray-700">info@smpn1blangpegayon.sch.id</span>
            <span class="block text-gray-500">Tata Usaha &amp; Pengaduan</span>
          </p>
        </div>

        <!-- Card 4: Jam Operasional -->
        <div class="bg-gray-50/70 p-6 rounded-3xl border border-gray-100 hover-lift transition-all">
          <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mb-4">
            <iconify-icon icon="solar:clock-circle-bold-duotone"></iconify-icon>
          </div>
          <h4 class="font-bebas text-xl text-[#244a70] mb-1">JAM LAYANAN</h4>
          <p class="text-xs text-gray-600 font-light leading-relaxed">
            <span class="block font-semibold text-gray-700">Senin - Sabtu: 07.30 - 14.00 WIB</span>
            <span class="block text-emerald-600 font-medium">Minggu / Libur Nasional: Tutup</span>
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Map and Contact Form Section -->
  <section class="py-16 bg-gray-50/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

        <!-- Interactive Map Column (7 Cols) -->
        <div class="lg:col-span-7 flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-2 mb-3">
              <span class="px-3 py-1 bg-blue-100 text-[#305F8E] font-extrabold text-[10px] rounded-full uppercase tracking-wider">
                Lokasi Google Maps
              </span>
              <span class="text-xs text-gray-400 font-mono">NPSN: 10103758</span>
            </div>
            <h2 class="font-bebas text-3xl sm:text-4xl text-[#244a70] mb-2">PETA LOKASI KAMPUS SEKOLAH</h2>
            <p class="text-xs sm:text-sm text-gray-600 font-light mb-6">
              Gunakan peta petunjuk lokasi interaktif di bawah ini untuk mempermudah navigasi perjalanan Anda menuju SMPN 1 Blang Pegayon.
            </p>

            <!-- Map Container -->
            <div class="w-full h-[400px] sm:h-[450px] rounded-3xl overflow-hidden border border-gray-200 shadow-md relative bg-gray-200 group">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15926.291772658826!2d97.3115!3d3.9833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zM8KwNTknNTkuOSJOIDk3wrAxOCc0MS40IkU!5e0!3m2!1sid!2sid!4v1680000000000!5m2!1sid!2sid"
                width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="w-full h-full grayscale-[20%] group-hover:grayscale-0 transition-all duration-500"
              ></iframe>

              <!-- Floating Action Badge -->
              <a
                href="https://maps.google.com"
                target="_blank"
                rel="noopener noreferrer"
                class="absolute bottom-4 right-4 px-4 py-2.5 bg-[#244a70] hover:bg-[#305F8E] text-white rounded-xl text-xs font-bold shadow-lg flex items-center gap-2 transition-all"
              >
                <iconify-icon icon="solar:routing-2-bold" class="text-base text-[#D4FF33]"></iconify-icon>
                Buka Petunjuk Arah
              </a>
            </div>
          </div>

          <!-- Transportation & Route Notes -->
          <div class="mt-6 bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-start gap-3">
            <iconify-icon icon="solar:info-square-bold" class="text-2xl text-[#8ebb14] shrink-0 mt-0.5"></iconify-icon>
            <p class="text-xs text-gray-600 leading-relaxed">
              <strong>Petunjuk Akses:</strong> Lokasi sekolah berjarak sekitar 10-15 menit dari pusat kota Blangkejeren via jalur utama Blang Pegayon, berada di kawasan lingkungan pendidikan yang asri dan aman.
            </p>
          </div>
        </div>

        <!-- Contact Form Column (5 Cols) -->
        <div class="lg:col-span-5">
          <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-lg relative">

            <div class="mb-6">
              <span class="px-3 py-1 bg-lime-100 text-[#8ebb14] font-extrabold text-[10px] rounded-full uppercase tracking-wider inline-block mb-2">
                Kirim Pesan
              </span>
              <h3 class="font-bebas text-3xl text-[#244a70]">FORMULIR HUBUNGI KAMI</h3>
              <p class="text-xs text-gray-500 font-light">
                Ada pertanyaan, kritik, atau saran? Kirimkan pesan Anda melalui formulir di bawah ini.
              </p>
            </div>

            <form action="{{ route('kontak.store') }}" method="POST" class="space-y-4">
              @csrf

              <!-- Nama Lengkap -->
              <div>
                <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                  Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <div class="relative flex items-center">
                  <input
                    type="text"
                    name="name"
                    placeholder="Masukkan nama Anda..."
                    class="w-full py-3 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                    required
                  >
                  <iconify-icon icon="solar:user-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                </div>
              </div>

              <!-- Email / No. WhatsApp -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                    Email
                  </label>
                  <div class="relative flex items-center">
                    <input
                      type="email"
                      name="email"
                      placeholder="nama@email.com"
                      class="w-full py-3 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                    >
                    <iconify-icon icon="solar:letter-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                    No. WhatsApp <span class="text-red-500">*</span>
                  </label>
                  <div class="relative flex items-center">
                    <input
                      type="tel"
                      name="phone"
                      placeholder="0812xxxx"
                      class="w-full py-3 pl-10 pr-4 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                      required
                    >
                    <iconify-icon icon="solar:phone-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                  </div>
                </div>
              </div>

              <!-- Kategori Pesan -->
              <div>
                <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                  Kategori Keperluan <span class="text-red-500">*</span>
                </label>
                <div class="relative flex items-center">
                  <select
                    name="category"
                    class="w-full py-3 pl-10 pr-8 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] appearance-none cursor-pointer transition-all"
                    required
                  >
                    <option value="">-- Pilih Kategori --</option>
                    <option value="ppdb">Informasi PPDB 2026</option>
                    <option value="akademik">Layanan Akademik &amp; Kurikulum</option>
                    <option value="alumni">Pendataan Alumni / Legalisir</option>
                    <option value="saran">Saran &amp; Masukan</option>
                    <option value="lainnya">Lainnya</option>
                  </select>
                  <iconify-icon icon="solar:widget-3-bold" class="absolute left-3.5 text-gray-400 text-base pointer-events-none"></iconify-icon>
                  <iconify-icon icon="solar:alt-arrow-down-bold" class="absolute right-3.5 text-gray-400 text-xs pointer-events-none"></iconify-icon>
                </div>
              </div>

              <!-- Isi Pesan -->
              <div>
                <label class="block text-xs font-extrabold text-gray-700 uppercase tracking-wider mb-1">
                  Isi Pesan <span class="text-red-500">*</span>
                </label>
                <textarea
                  name="message"
                  rows="4"
                  placeholder="Tuliskan pertanyaan atau pesan Anda secara jelas di sini..."
                  class="w-full p-3.5 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#8ebb14] transition-all"
                  required
                ></textarea>
              </div>

              <!-- Submit Button -->
              <button
                type="submit"
                class="w-full py-4 bg-[#8ebb14] hover:bg-[#7aa50f] text-white font-extrabold text-xs rounded-xl shadow-lg transition-all uppercase tracking-wider flex items-center justify-center gap-2"
              >
                <iconify-icon icon="solar:plain-bold" class="text-base"></iconify-icon>
                Kirim Pesan Sekarang
              </button>

            </form>

          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Layanan Kontak Cepat / Department Directory -->
  <section class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="px-3 py-1 bg-amber-100 text-amber-800 font-extrabold text-[10px] rounded-full uppercase tracking-wider inline-block mb-3">
          Layanan Spesifik
        </span>
        <h2 class="font-bebas text-4xl text-[#244a70]">NARAHUBUNG BIDANG SEKOLAH</h2>
        <p class="text-xs sm:text-sm text-gray-600 font-light">
          Hubungi secara langsung petugas penanggung jawab sesuai dengan bidang kebutuhan Anda:
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Unit 1: Panitia PPDB -->
        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 hover-lift transition-all">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#305F8E] flex items-center justify-center text-xl shrink-0">
              <iconify-icon icon="solar:pen-new-square-bold-duotone"></iconify-icon>
            </div>
            <div>
              <h4 class="font-bebas text-xl text-[#244a70] leading-tight">PANITIA PPDB 2026</h4>
              <span class="text-[10px] text-gray-400">Pendaftaran &amp; Informasi Siswa Baru</span>
            </div>
          </div>
          <div class="space-y-2 text-xs text-gray-600">
            <div class="flex items-center justify-between py-1.5 border-b border-gray-200/60">
              <span class="text-gray-400">Penanggung Jawab:</span>
              <span class="font-semibold text-gray-700">Ketua Panitia PPDB</span>
            </div>
            <div class="flex items-center justify-between py-1.5 border-b border-gray-200/60">
              <span class="text-gray-400">WhatsApp Hotline:</span>
              <a href="https://wa.me/6281234567890" class="font-bold text-[#305F8E] hover:underline">+62 812-3456-7890</a>
            </div>
          </div>
        </div>

        <!-- Unit 2: Humas & Alumni -->
        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 hover-lift transition-all">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-lime-100 text-[#8ebb14] flex items-center justify-center text-xl shrink-0">
              <iconify-icon icon="solar:users-group-two-rounded-bold-duotone"></iconify-icon>
            </div>
            <div>
              <h4 class="font-bebas text-xl text-[#244a70] leading-tight">HUMAS &amp; ALUMNI</h4>
              <span class="text-[10px] text-gray-400">Kemitraan &amp; Tracer Study</span>
            </div>
          </div>
          <div class="space-y-2 text-xs text-gray-600">
            <div class="flex items-center justify-between py-1.5 border-b border-gray-200/60">
              <span class="text-gray-400">Penanggung Jawab:</span>
              <span class="font-semibold text-gray-700">Wakaka Humas</span>
            </div>
            <div class="flex items-center justify-between py-1.5 border-b border-gray-200/60">
              <span class="text-gray-400">WhatsApp Hotline:</span>
              <a href="https://wa.me/6281234567891" class="font-bold text-[#8ebb14] hover:underline">+62 812-3456-7891</a>
            </div>
          </div>
        </div>

        <!-- Unit 3: Tata Usaha (TU) -->
        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100 hover-lift transition-all">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-xl shrink-0">
              <iconify-icon icon="solar:document-bold-duotone"></iconify-icon>
            </div>
            <div>
              <h4 class="font-bebas text-xl text-[#244a70] leading-tight">TATA USAHA (TU)</h4>
              <span class="text-[10px] text-gray-400">Surat Keterangan &amp; Legalisir</span>
            </div>
          </div>
          <div class="space-y-2 text-xs text-gray-600">
            <div class="flex items-center justify-between py-1.5 border-b border-gray-200/60">
              <span class="text-gray-400">Penanggung Jawab:</span>
              <span class="font-semibold text-gray-700">Kepala TU Sekolah</span>
            </div>
            <div class="flex items-center justify-between py-1.5 border-b border-gray-200/60">
              <span class="text-gray-400">WhatsApp Hotline:</span>
              <a href="https://wa.me/6281234567892" class="font-bold text-purple-700 hover:underline">+62 812-3456-7892</a>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>
</x-layout>

