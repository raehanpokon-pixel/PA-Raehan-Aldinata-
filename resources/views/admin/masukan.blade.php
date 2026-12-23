<x-layout-admin title="Kotak Masuk & Pendaftaran" active="masukan">
    <div class="mb-6">
        <h2 class="text-xl font-extrabold">Kotak Masuk & Pendaftaran Siswa</h2>
        <p class="mt-1 text-sm text-slate-500">Tindak lanjuti pesan kontak, pendaftaran ekskul, aspirasi, dan Tahfiz.</p>
    </div>
    @php
        $sections = [
            ['title' => 'Pesan kontak', 'type' => 'pesan', 'records' => $messages, 'statuses' => ['Baru', 'Diproses', 'Selesai']],
            ['title' => 'Pendaftaran ekstrakurikuler', 'type' => 'ekstrakurikuler', 'records' => $extracurriculars, 'statuses' => ['Menunggu', 'Diterima', 'Ditolak']],
            ['title' => 'Aspirasi siswa / MPK', 'type' => 'aspirasi', 'records' => $suggestions, 'statuses' => ['Baru', 'Diproses', 'Selesai']],
            ['title' => 'Pendaftaran Tahfiz', 'type' => 'tahfiz', 'records' => $tahfizRegistrations, 'statuses' => ['Menunggu', 'Diterima', 'Ditolak']],
        ];
    @endphp
    @foreach($sections as $section)
        <section class="panel mb-6 overflow-hidden">
            <div class="border-b border-slate-100 p-5">
                <h3 class="font-extrabold">{{ $section['title'] }}</h3>
                <p class="mt-1 text-xs text-slate-400">{{ $section['records']->count() }} data terbaru</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($section['records'] as $record)
                    <article class="flex flex-col gap-3 p-5 lg:flex-row lg:items-start">
                        <div class="min-w-0 flex-1">
                            <h4 class="text-sm font-extrabold">
                                {{ $record->name ?? $record->student_name ?? ($record->is_anonymous ? 'Anonim' : 'Aspirasi') }}
                            </h4>
                            <p class="mt-1 whitespace-pre-line text-xs leading-5 text-slate-500">
                                {{ $record->message ?? (($record->class_name ?? $record->class_level ?? '').' · '.($record->first_choice ?? $record->memorization_level ?? '')) }}
                            </p>
                            @if(isset($record->phone) && $record->phone)
                                <p class="mt-1 text-xs text-slate-500">Telepon: {{ $record->phone }}</p>
                            @endif
                            @if(isset($record->parent_phone) && $record->parent_phone)
                                <p class="mt-1 text-xs text-slate-500">Kontak orang tua: {{ $record->parent_phone }}</p>
                            @endif
                            <p class="mt-2 text-[10px] text-slate-400">{{ $record->created_at->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <form action="{{ route('admin.masukan.update', [$section['type'], $record->id]) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="field min-w-[130px]">
                                @foreach($section['statuses'] as $status)
                                    <option value="{{ $status }}" @selected($record->status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <button class="btn-primary" type="submit">Perbarui</button>
                        </form>
                    </article>
                @empty
                    <p class="p-6 text-center text-xs text-slate-400">Belum ada data.</p>
                @endforelse
            </div>
        </section>
    @endforeach
</x-layout-admin>