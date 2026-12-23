<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruNilaiController extends Controller
{
    public function index()
    {
        $uploads = DB::table('nilai_uploads')
            ->where('guru_id', auth()->id())
            ->latest()
            ->get();

        $latestUpload = $uploads->first();

        // Susun seluruh catatan nilai menjadi satu daftar untuk rekap dan Early Warning System.
        $ewsStudents = $uploads->flatMap(function ($upload) {
            $records = json_decode($upload->data_nilai, true) ?: [];

            return collect($records)->map(function ($student) use ($upload) {
                $score = (float) (
                    $student['nilai']
                    ?? $student['rata_rata']
                    ?? (((float) ($student['nilai_tugas'] ?? 0) + (float) ($student['nilai_ulangan'] ?? 0)) / 2)
                );

                return [
                    'nama_siswa' => $student['nama_siswa'] ?? $upload->nama_file,
                    'kelas' => $upload->kelas,
                    'semester' => $upload->semester,
                    'nilai' => $score,
                    'status' => $score >= 70 ? 'Tuntas' : 'Perlu bimbingan',
                    'tanggal' => $upload->created_at,
                ];
            });
        })->values();

        $ewsSummary = [
            'tuntas' => $ewsStudents->where('status', 'Tuntas')->count(),
            'bimbingan' => $ewsStudents->where('status', 'Perlu bimbingan')->count(),
            'total' => $ewsStudents->count(),
        ];

        return view('guru.nilai', compact('uploads', 'latestUpload', 'ewsStudents', 'ewsSummary'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_siswa' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:30'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'kelas.required' => 'Kelas wajib dipilih.',
            'semester.required' => 'Semester wajib dipilih.',
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai minimal 0.',
            'nilai.max' => 'Nilai maksimal 100.',
        ]);

        $nilai = round((float) $validated['nilai'], 2);
        $dataNilai = [[
            'nama_siswa' => $validated['nama_siswa'],
            'nilai' => $nilai,
            'nilai_tugas' => $nilai,
            'nilai_ulangan' => $nilai,
            'rata_rata' => $nilai,
        ]];

        DB::table('nilai_uploads')->insert([
            'guru_id' => auth()->id(),
            'nama_file' => 'Input manual - ' . $validated['nama_siswa'],
            'kelas' => $validated['kelas'],
            'semester' => $validated['semester'],
            'jumlah_siswa' => 1,
            'data_nilai' => json_encode($dataNilai, JSON_UNESCAPED_UNICODE),
            'file_path' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('guru.nilai')->with('success', 'Nilai siswa berhasil disimpan.');
    }
}


