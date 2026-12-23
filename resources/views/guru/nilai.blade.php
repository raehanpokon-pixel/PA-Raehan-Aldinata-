<x-layout-guru title="Nilai Siswa" active="nilai">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div><p class="eyebrow">Evaluasi pembelajaran</p><h2 class="mt-2 text-xl font-extrabold">Nilai Siswa</h2><p class="mt-1 text-sm text-slate-500">Catat dan pantau perkembangan nilai siswa secara manual.</p></div>
        <button type="button" onclick="openUploadModal()" class="btn-primary"><i data-lucide="plus" class="h-4 w-4"></i>Tambah Nilai</button>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700"><i data-lucide="check-circle-2" class="h-5 w-5"></i>{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"><p class="font-extrabold">Data belum berhasil disimpan</p><ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="panel mb-6 overflow-hidden">
        <div class="flex flex-col gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div><p class="eyebrow">Early Warning System</p><h3 class="mt-1 text-sm font-extrabold">Pemantauan Ketuntasan Siswa</h3><p class="mt-1 text-[11px] text-slate-400">Klasifikasi otomatis berdasarkan nilai dengan batas ketuntasan 70.</p></div>
            <span class="w-fit rounded-full bg-[#edf4fa] px-3 py-1.5 text-[10px] font-extrabold text-[#234f78]">Ambang batas: 70</span>
        </div>
        <div class="grid gap-5 p-5 lg:grid-cols-[minmax(0,1fr)_minmax(260px,0.85fr)] lg:items-center">
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4">
                    <div class="flex items-center gap-2 text-emerald-700"><i data-lucide="circle-check" class="h-4 w-4"></i><span class="text-[10px] font-extrabold uppercase tracking-wider">Tuntas</span></div>
                    <p class="mt-3 text-3xl font-extrabold tabular-nums text-emerald-800">{{ $ewsSummary['tuntas'] }}</p>
                    <p class="mt-1 text-[10px] font-medium text-emerald-700">Nilai ≥ 70</p>
                </div>
                <div class="rounded-2xl border border-rose-100 bg-rose-50/70 p-4">
                    <div class="flex items-center gap-2 text-rose-700"><i data-lucide="alert-triangle" class="h-4 w-4"></i><span class="text-[10px] font-extrabold uppercase tracking-wider">Perlu bimbingan</span></div>
                    <p class="mt-3 text-3xl font-extrabold tabular-nums text-rose-800">{{ $ewsSummary['bimbingan'] }}</p>
                    <p class="mt-1 text-[10px] font-medium text-rose-700">Nilai di bawah 70</p>
                </div>
                <div class="col-span-2 flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                    <span class="text-xs font-semibold text-slate-500">Total siswa tercatat</span>
                    <span class="text-lg font-extrabold tabular-nums text-slate-800">{{ $ewsSummary['total'] }}</span>
                </div>
            </div>
            <div class="min-w-0">
                @if($ewsSummary['total'] > 0)
                    <div class="mx-auto h-[220px] max-w-[360px]"><canvas id="ews-chart" aria-label="Grafik perbandingan siswa tuntas dan perlu bimbingan" role="img"></canvas></div>
                @else
                    <div class="flex h-[220px] flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 text-center"><i data-lucide="chart-no-axes-column-increasing" class="h-8 w-8 text-slate-300"></i><p class="mt-3 text-xs font-bold text-slate-500">Belum ada data untuk grafik</p><p class="mt-1 text-[10px] text-slate-400">Tambahkan nilai siswa untuk memulai pemantauan EWS.</p></div>
                @endif
            </div>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">
            <div class="mb-3 flex items-center justify-between gap-3"><h4 class="text-xs font-extrabold text-slate-700">Daftar siswa yang perlu perhatian</h4><span class="text-[10px] font-semibold text-rose-600">{{ $ewsSummary['bimbingan'] }} siswa</span></div>
            @php($studentsAtRisk = $ewsStudents->where('status', 'Perlu bimbingan'))
            @if($studentsAtRisk->isNotEmpty())
                <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($studentsAtRisk as $student)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-rose-100 bg-rose-50/50 px-3 py-2.5"><div class="min-w-0"><p class="truncate text-xs font-bold text-slate-700">{{ $student['nama_siswa'] }}</p><p class="mt-0.5 text-[10px] text-slate-400">{{ $student['kelas'] }} · {{ $student['semester'] }}</p></div><span class="shrink-0 rounded-lg bg-rose-100 px-2 py-1 text-xs font-extrabold text-rose-700">{{ number_format($student['nilai'], 1, ',', '.') }}</span></div>
                    @endforeach
                </div>
            @else
                <p class="rounded-xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">{{ $ewsSummary['total'] > 0 ? 'Tidak ada siswa yang perlu bimbingan. Semua nilai telah mencapai batas ketuntasan.' : 'Belum ada data nilai siswa.' }}</p>
            @endif
        </div>
    </section>

    <div id="upload-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/50 p-4 backdrop-blur-sm" onclick="if(event.target===this)closeUploadModal()">
        <section role="dialog" aria-modal="true" aria-labelledby="upload-modal-title" class="w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex items-center gap-3"><div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#edf4fa] text-[#234f78]"><i data-lucide="clipboard-pen-line" class="h-5 w-5"></i></div><div><h3 id="upload-modal-title" class="text-base font-extrabold text-slate-800">Tambah Nilai Siswa</h3><p class="mt-1 text-xs text-slate-400">Isi data siswa dan nilai secara manual.</p></div></div>
                <button type="button" onclick="closeUploadModal()" aria-label="Tutup popup" class="flex h-9 w-9 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form action="{{ route('guru.nilai.upload') }}" method="POST" class="grid gap-4 p-6">
                @csrf
                <label class="block text-xs font-bold text-slate-600">Nama Siswa
                    <input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}" required maxlength="150" placeholder="Masukkan nama siswa" class="field mt-2">
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block text-xs font-bold text-slate-600">Kelas
                        <select name="kelas" required class="field mt-2"><option value="">Pilih kelas</option><option value="VII-A" @selected(old('kelas')==='VII-A')>VII-A</option><option value="VIII-A" @selected(old('kelas')==='VIII-A')>VIII-A</option><option value="IX-A" @selected(old('kelas')==='IX-A')>IX-A</option></select>
                    </label>
                    <label class="block text-xs font-bold text-slate-600">Semester
                        <select name="semester" required class="field mt-2"><option value="">Pilih semester</option><option value="Ganjil" @selected(old('semester')==='Ganjil')>Ganjil</option><option value="Genap" @selected(old('semester')==='Genap')>Genap</option></select>
                    </label>
                </div>
                <label class="block text-xs font-bold text-slate-600">Nilai
                    <input type="number" name="nilai" value="{{ old('nilai') }}" required min="0" max="100" step="0.01" placeholder="0 - 100" class="field mt-2">
                    <span class="mt-2 block text-[10px] font-medium text-slate-400">Masukkan nilai antara 0 sampai 100.</span>
                </label>
                <div class="flex flex-col-reverse justify-end gap-2 border-t border-slate-100 pt-4 sm:flex-row">
                    <button type="button" onclick="closeUploadModal()" class="rounded-xl border border-slate-200 px-4 py-3 text-xs font-bold text-slate-500 transition hover:bg-slate-50">Batal</button>
                    <button type="submit" class="btn-primary"><i data-lucide="save" class="h-4 w-4"></i>Simpan Nilai</button>
                </div>
            </form>
        </section>
    </div>

    <section class="panel overflow-hidden">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between"><div><h3 class="text-sm font-extrabold">Rekap Nilai Siswa</h3><p class="mt-1 text-[11px] text-slate-400">Rekap seluruh nilai yang telah diinput.</p></div><div class="flex gap-2"><select id="grade-class" class="field sm:w-36" onchange="filterGrades()"><option value="Semua">Semua kelas</option><option>VII-A</option><option>VIII-A</option><option>IX-A</option></select><button type="button" onclick="exportGrades()" class="btn-primary"><i data-lucide="download" class="h-4 w-4"></i>Ekspor CSV</button></div></div>
        <div class="overflow-x-auto"><table id="grade-table" class="w-full min-w-[540px] text-left"><thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-400"><tr><th class="px-5 py-4">Nama siswa</th><th class="px-5 py-4">Kelas</th><th class="px-5 py-4">Semester</th><th class="px-5 py-4">Nilai</th><th class="px-5 py-4">Keterangan</th></tr></thead><tbody class="divide-y divide-slate-100 text-xs">
        @forelse($ewsStudents as $student)
            <tr data-grade-row data-grade-class="{{ $student['kelas'] }}"><td class="px-5 py-4 font-bold">{{ $student['nama_siswa'] }}</td><td class="px-5 py-4">{{ $student['kelas'] }}</td><td class="px-5 py-4">{{ $student['semester'] }}</td><td class="px-5 py-4 font-extrabold">{{ number_format($student['nilai'], 1, ',', '.') }}</td><td class="px-5 py-4">@if($student['status'] === 'Tuntas')<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">Tuntas</span>@else<span class="rounded-full bg-rose-50 px-2.5 py-1 text-[10px] font-bold text-rose-700">Perlu bimbingan</span>@endif</td></tr>
        @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada nilai yang dicatat.</td></tr>
        @endforelse
        </tbody></table></div>
    </section>
    @if($ewsSummary['total'] > 0)
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const ewsCanvas = document.getElementById('ews-chart');
        if (ewsCanvas && window.Chart) {
            new Chart(ewsCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Tuntas', 'Perlu bimbingan'],
                    datasets: [{
                        data: [@json($ewsSummary['tuntas']), @json($ewsSummary['bimbingan'])],
                        backgroundColor: ['#15966a', '#e15b65'],
                        borderColor: '#ffffff',
                        borderWidth: 5,
                        hoverOffset: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 18, font: { family: 'DM Sans', size: 11, weight: '600' } } },
                        tooltip: { callbacks: { label: context => ' ' + context.label + ': ' + context.raw + ' siswa' } }
                    }
                }
            });
        }
    </script>
    @endif
    <script>
    function openUploadModal(){const modal=document.getElementById('upload-modal');if(!modal)return;modal.classList.remove('hidden');modal.classList.add('flex');document.body.classList.add('overflow-hidden');}
    function closeUploadModal(){const modal=document.getElementById('upload-modal');if(!modal)return;modal.classList.add('hidden');modal.classList.remove('flex');document.body.classList.remove('overflow-hidden');}
    document.addEventListener('keydown',function(e){if(e.key==='Escape')closeUploadModal()});
    if(@json($errors->any())){document.addEventListener('DOMContentLoaded',openUploadModal);}
    function filterGrades(){const c=document.getElementById('grade-class').value;document.querySelectorAll('[data-grade-row]').forEach(r=>r.classList.toggle('hidden',c!=='Semua'&&r.dataset.gradeClass!==c))}
    function exportGrades(){const rows=[...document.querySelectorAll('#grade-table tr')].filter(r=>!r.classList.contains('hidden'));const csv=rows.map(r=>[...r.querySelectorAll('th,td')].map(c=>'"'+c.innerText.trim().replace(/"/g,'""')+'"').join(',')).join('\r\n');const a=document.createElement('a');a.href=URL.createObjectURL(new Blob(['\ufeff'+csv],{type:'text/csv;charset=utf-8;'}));a.download='rekap-nilai-siswa.csv';a.click();URL.revokeObjectURL(a.href)}
    </script>
</x-layout-guru>
