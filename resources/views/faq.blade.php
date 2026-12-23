<x-layout>
  <!-- Hero Section & Real-time Search Bar -->
  <section class="relative bg-[#305F8E] text-white pt-32 pb-24 overflow-hidden">
    <!-- Grid & Glow Decorators -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] pointer-events-none"></div>
    <div class="absolute -top-12 -right-12 w-96 h-96 rounded-full bg-[#8ebb14]/20 blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-10 w-72 h-72 rounded-full bg-[#D4FF33]/20 blur-[100px] pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
      <!-- Breadcrumb -->
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium text-blue-100 mb-6">
        <a href="/" class="hover:text-[#D4FF33] transition-colors">Beranda</a>
        <iconify-icon icon="solar:alt-arrow-right-bold" class="text-[10px] text-gray-300"></iconify-icon>
        <span class="text-[#D4FF33]">Pusat Bantuan & FAQ</span>
      </div>

      <h1 class="font-bebas text-5xl sm:text-6xl md:text-7xl text-white tracking-tight mb-4">
        PERTANYAAN YANG SERING DIAJUKAN
      </h1>
      <p class="text-base sm:text-lg text-blue-100/90 max-w-2xl mx-auto font-light leading-relaxed mb-8">
        Temukan jawaban cepat seputar Pendaftaran PPDB, Kegiatan Pembelajaran, Fasilitas Sekolah, dan Informasi Akademik SMP Negeri 1 Blang Pegayon.
      </p>

      <!-- Interactive Search Box Bar -->
      <div class="max-w-2xl mx-auto relative">
        <div class="relative flex items-center">
          <input
            type="text"
            id="faqSearch"
            onkeyup="searchFaq()"
            placeholder="Ketik kata kunci pertanyaan... (misal: syarat PPDB, seragam, KIP)"
            class="w-full py-4 pl-12 pr-12 bg-white text-gray-800 rounded-2xl text-sm font-medium shadow-2xl focus:outline-none focus:ring-4 focus:ring-[#8ebb14]/50 transition-all placeholder:text-gray-400"
          >
          <iconify-icon icon="solar:magnifer-bold" class="absolute left-4 text-2xl text-[#305F8E] pointer-events-none"></iconify-icon>
          <button type="button" onclick="resetFaqSearch()" class="absolute right-4 text-gray-400 hover:text-gray-600 hidden" id="clearSearchBtn">
            <iconify-icon icon="solar:close-circle-bold" class="text-xl"></iconify-icon>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Category Filter Pills & FAQ Content -->
  <section class="py-16 bg-gray-50/70 min-h-[600px]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Category Filter Tabs -->
      <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-12" id="categoryFilter">
        <button
          onclick="filterCategory('all')"
          class="faq-cat-btn active px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-[#305F8E] text-white shadow-md"
          data-category="all"
        >
          Semua Pertanyaan
        </button>
        <button
          onclick="filterCategory('ppdb')"
          class="faq-cat-btn px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#8ebb14] hover:text-[#305F8E]"
          data-category="ppdb"
        >
          <iconify-icon icon="solar:user-plus-bold" class="inline text-base mr-1 align-sub"></iconify-icon>
          PPDB & Pendaftaran
        </button>
        <button
          onclick="filterCategory('akademik')"
          class="faq-cat-btn px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#8ebb14] hover:text-[#305F8E]"
          data-category="akademik"
        >
          <iconify-icon icon="solar:notebook-bold" class="inline text-base mr-1 align-sub"></iconify-icon>
          Akademik & Kurikulum
        </button>
        <button
          onclick="filterCategory('fasilitas')"
          class="faq-cat-btn px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#8ebb14] hover:text-[#305F8E]"
          data-category="fasilitas"
        >
          <iconify-icon icon="solar:buildings-2-bold" class="inline text-base mr-1 align-sub"></iconify-icon>
          Fasilitas & Ekstrakurikuler
        </button>
        <button
          onclick="filterCategory('umum')"
          class="faq-cat-btn px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all bg-white text-gray-600 border border-gray-200 hover:border-[#8ebb14] hover:text-[#305F8E]"
          data-category="umum"
        >
          <iconify-icon icon="solar:info-square-bold" class="inline text-base mr-1 align-sub"></iconify-icon>
          Umum & Tata Tertib
        </button>
      </div>

      <!-- FAQ Accordion List Container -->
      <div class="space-y-4" id="faqList">

        <!-- KATEGORI: PPDB -->
        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="ppdb">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-blue-100 text-[#305F8E] flex items-center justify-center text-xs shrink-0 font-extrabold">01</span>
              Kapan waktu pendaftaran PPDB SMPN 1 Blang Pegayon dibuka?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            Pendaftaran PPDB Online SMPN 1 Blang Pegayon untuk Tahun Ajaran 2026/2027 dibuka mulai tanggal <strong class="text-gray-800">1 Mei s.d. 20 Juni 2026</strong>. Pengisian formulir dapat dilakukan secara mandiri melalui website ini atau datang langsung ke sekretariat PPDB di sekolah.
          </div>
        </details>

        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="ppdb">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-blue-100 text-[#305F8E] flex items-center justify-center text-xs shrink-0 font-extrabold">02</span>
              Apa saja jalur pendaftaran yang tersedia dalam PPDB?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            Terdapat 4 jalur resmi penerimaan pendaftaran:
            <ul class="list-disc pl-5 space-y-1 mt-2">
              <li><strong>Jalur Zonasi:</strong> Diperuntukkan bagi calon siswa dengan domisili terdekat sekolah.</li>
              <li><strong>Jalur Afirmasi:</strong> Diperuntukkan bagi siswa dari keluarga ekonomi tidak mampu (memiliki KIP/PKH/KKS).</li>
              <li><strong>Jalur Prestasi:</strong> Berdasarkan nilai akumulasi rapor SD/MI atau kejuaraan akademik & non-akademik.</li>
              <li><strong>Jalur Perpindahan Tugas Orang Tua/Wali:</strong> Dibuktikan dengan surat keputusan mutasi tugas resmi.</li>
            </ul>
          </div>
        </details>

        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="ppdb">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-blue-100 text-[#305F8E] flex items-center justify-center text-xs shrink-0 font-extrabold">03</span>
              Apakah pendaftaran PPDB di SMPN 1 Blang Pegayon dipungut biaya?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            <strong>Tidak ada biaya sama sekali (GRATIS).</strong> Seluruh proses seleksi dan pendaftaran PPDB di SMPN 1 Blang Pegayon dibiayai penuh oleh Anggaran Pemerintah/BOS dan bebas dari segala bentuk pungutan liar.
          </div>
        </details>

        <!-- KATEGORI: AKADEMIK -->
        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="akademik">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-lime-100 text-[#8ebb14] flex items-center justify-center text-xs shrink-0 font-extrabold">04</span>
              Kurikulum apa yang diterapkan di SMPN 1 Blang Pegayon?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            SMPN 1 Blang Pegayon menerapkan <strong class="text-gray-800">Kurikulum Merdeka</strong> secara menyeluruh untuk seluruh tingkatan kelas (VII, VIII, IX). Kurikulum ini menekankan pada pembelajaran berbasis projek (P5) dan pengembangan karakter Profil Pelajar Pancasila.
          </div>
        </details>

        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="akademik">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-lime-100 text-[#8ebb14] flex items-center justify-center text-xs shrink-0 font-extrabold">05</span>
              Bagaimana jam belajar operasional harian di sekolah?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            Kegiatan belajar mengajar (KBM) dilaksanakan lima hari sekolah (Senin - Jumat) mulai pukul <strong>07.30 WIB s.d. 14.30 WIB</strong>. Setiap pagi diawali dengan kegiatan literasi, doa bersama, dan pembiasaan karakter Islam.
          </div>
        </details>

        <!-- KATEGORI: FASILITAS -->
        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="fasilitas">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xs shrink-0 font-extrabold">06</span>
              Ekstrakurikuler apa saja yang dapat diikuti oleh siswa?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            Kami menyediakan beragam pilihan ekskul wajib dan pilihan, antara lain:
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 mt-3">
              <span class="p-2 bg-white rounded-lg border border-gray-100 font-medium">Pramuka (Wajib)</span>
              <span class="p-2 bg-white rounded-lg border border-gray-100 font-medium">PMR & UKS</span>
              <span class="p-2 bg-white rounded-lg border border-gray-100 font-medium">Seni Tari Tradisional</span>
              <span class="p-2 bg-white rounded-lg border border-gray-100 font-medium">Paskibra</span>
              <span class="p-2 bg-white rounded-lg border border-gray-100 font-medium">Futsal & Voli</span>
              <span class="p-2 bg-white rounded-lg border border-gray-100 font-medium">Klub Komputer & TIK</span>
            </div>
          </div>
        </details>

        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="fasilitas">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xs shrink-0 font-extrabold">07</span>
              Apakah sekolah memiliki Laboratorium Komputer dan Internet?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            Ya, sekolah dilengkapi dengan <strong>Laboratorium Komputer modern</strong> berbasis Chromebook/PC dengan jaringan internet Wi-Fi dedicated untuk menunjang Asesmen Nasional (ANBK) serta kegiatan pembelajaran digital siswa.
          </div>
        </details>

        <!-- KATEGORI: UMUM -->
        <details class="faq-item group bg-white rounded-2xl border border-gray-200/80 shadow-sm transition-all duration-200 overflow-hidden" data-category="umum">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none hover:bg-blue-50/30 transition-colors">
            <span class="font-bold text-sm sm:text-base text-[#244a70] flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center text-xs shrink-0 font-extrabold">08</span>
              Bagaimana cara menghubungi pihak sekolah jika terjadi kendala?
            </span>
            <div class="w-8 h-8 rounded-full bg-gray-100 group-open:bg-[#8ebb14] group-open:text-white text-gray-500 flex items-center justify-center transition-all shrink-0">
              <iconify-icon icon="solar:alt-arrow-down-bold" class="text-sm transition-transform duration-300 group-open:rotate-180"></iconify-icon>
            </div>
          </summary>
          <div class="px-6 pb-6 pt-2 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-100/80 bg-gray-50/30">
            Orang tua atau masyarakat dapat menghubungi Layanan Helpdesk Tata Usaha pada hari kerja (Senin–Jumat 08.00–14.00 WIB) via WhatsApp di nomor <strong class="text-emerald-600">+62 812-3456-7890</strong> atau melalui email resmi <strong class="text-[#305F8E]">smpn1blangpegayon@sch.id</strong>.
          </div>
        </details>

      </div>

      <!-- State Jika Hasil Pencarian Kosong -->
      <div id="noFaqResult" class="hidden text-center py-16 bg-white rounded-3xl border border-gray-100 shadow-sm mt-4">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-3xl mx-auto mb-4">
          <iconify-icon icon="solar:magnifer-bug-bold-duotone"></iconify-icon>
        </div>
        <h4 class="font-bebas text-2xl text-gray-800 mb-1">PERTANYAAN TIDAK DITEMUKAN</h4>
        <p class="text-xs text-gray-500 max-w-md mx-auto mb-6">
          Maaf, kami tidak menemukan jawaban dengan kata kunci tersebut. Coba gunakan kata kunci lain atau tanyakan langsung pada panitia.
        </p>
        <button onclick="resetFaqSearch()" class="px-5 py-2.5 bg-[#305F8E] text-white text-xs font-bold rounded-xl hover:bg-[#244a70] transition-all">
          Tampilkan Semua Pertanyaan
        </button>
      </div>

      <!-- Helpdesk CTA Banner Box -->
      <div class="mt-16 bg-gradient-to-r from-[#244a70] via-[#305F8E] to-[#244a70] rounded-3xl p-8 sm:p-10 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-[#D4FF33]/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="space-y-2 text-center md:text-left relative z-10">
          <span class="px-3 py-1 bg-white/10 text-[#D4FF33] border border-white/20 rounded-full text-[11px] font-bold uppercase tracking-wider">
            Masih Punya Pertanyaan Lain?
          </span>
          <h3 class="font-bebas text-3xl sm:text-4xl text-white tracking-wide">
            KAMI SIAP MEMBANTU ANDA SEKARANG
          </h3>
          <p class="text-xs sm:text-sm text-blue-100 max-w-xl font-light">
            Tim Layanan Informasi SMP Negeri 1 Blang Pegayon siap menjawab pertanyaan dan memberikan solusi cepat terkait kebutuhan sekolah Anda.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto relative z-10">
          <a
            href="https://wa.me/6281234567890"
            target="_blank"
            rel="noopener noreferrer"
            class="px-6 py-3.5 bg-[#8ebb14] hover:bg-[#7aa50f] text-white text-xs font-extrabold rounded-xl transition-all shadow-lg flex items-center justify-center gap-2 uppercase tracking-wider"
          >
            <iconify-icon icon="solar:phone-calling-bold" class="text-lg"></iconify-icon>
            Hubungi via WhatsApp
          </a>
          <a
            href="mailto:smpn1blangpegayon@sch.id"
            class="px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-2"
          >
            <iconify-icon icon="solar:letter-bold" class="text-lg"></iconify-icon>
            Kirim Email
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- JavaScript Sederhana Filter & Pencarian FAQ -->
  <script>
    function filterCategory(cat) {
      // Toggle Active Tab Button Style
      const buttons = document.querySelectorAll('.faq-cat-btn');
      buttons.forEach(btn => {
        if(btn.getAttribute('data-category') === cat) {
          btn.classList.add('bg-[#305F8E]', 'text-white', 'shadow-md');
          btn.classList.remove('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        } else {
          btn.classList.remove('bg-[#305F8E]', 'text-white', 'shadow-md');
          btn.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        }
      });

      // Show/Hide FAQ Items
      const items = document.querySelectorAll('.faq-item');
      let visibleCount = 0;

      items.forEach(item => {
        const itemCat = item.getAttribute('data-category');
        if(cat === 'all' || itemCat === cat) {
          item.style.display = 'block';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });

      checkResults(visibleCount);
    }

    function searchFaq() {
      const input = document.getElementById('faqSearch').value.toLowerCase();
      const clearBtn = document.getElementById('clearSearchBtn');
      const items = document.querySelectorAll('.faq-item');
      let visibleCount = 0;

      if(input.length > 0) {
        clearBtn.classList.remove('hidden');
      } else {
        clearBtn.classList.add('hidden');
      }

      items.forEach(item => {
        const text = item.textContent.toLowerCase();
        if(text.includes(input)) {
          item.style.display = 'block';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });

      checkResults(visibleCount);
    }

    function resetFaqSearch() {
      document.getElementById('faqSearch').value = '';
      document.getElementById('clearSearchBtn').classList.add('hidden');
      filterCategory('all');
    }

    function checkResults(count) {
      const noResult = document.getElementById('noFaqResult');
      if(count === 0) {
        noResult.classList.remove('hidden');
      } else {
        noResult.classList.add('hidden');
      }
    }
  </script>
</x-layout>
