<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\ExtracurricularRegistration;
use App\Models\PpdbRegistration;
use App\Models\StudentSuggestion;
use App\Models\TahfizRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicSubmissionController extends Controller
{
    public function storePpdb(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nisn' => ['required', 'digits:10', 'unique:spmb_registrations,nisn'],
            'nik' => ['required', 'digits:16', 'unique:spmb_registrations,nik'],
            'full_name' => ['required', 'string', 'max:150'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'religion' => ['required', Rule::in(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'])],
            'origin_school' => ['required', 'string', 'max:180'],
            'address' => ['required', 'string', 'max:2000'],
            'father_name' => ['required', 'string', 'max:150'],
            'father_job' => ['required', 'string', 'max:100'],
            'mother_name' => ['required', 'string', 'max:150'],
            'mother_job' => ['required', 'string', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'registration_path' => ['required', Rule::in(['zonasi', 'afirmasi', 'prestasi', 'perpindahan'])],
            'doc_kk' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'doc_akta' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'doc_ijazah' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'doc_photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'agreement' => ['accepted'],
        ], [
            'nisn.digits' => 'NISN harus terdiri dari 10 digit angka.',
            'nisn.unique' => 'NISN ini sudah pernah digunakan untuk pendaftaran.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK ini sudah pernah digunakan untuk pendaftaran.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'doc_kk.max' => 'Ukuran file Kartu Keluarga maksimal 2 MB.',
            'doc_akta.max' => 'Ukuran file Akta Kelahiran maksimal 2 MB.',
            'doc_ijazah.max' => 'Ukuran file Ijazah/SKL maksimal 2 MB.',
            'doc_photo.max' => 'Ukuran pasfoto maksimal 2 MB.',
            'agreement.accepted' => 'Persetujuan pendaftaran wajib dicentang.',
        ]);

        $registrationNumber = $this->generateRegistrationNumber();

        $paths = [
            'doc_kk_path' => $request->file('doc_kk')->store('ppdb/' . now()->year, 'local'),
            'doc_akta_path' => $request->file('doc_akta')->store('ppdb/' . now()->year, 'local'),
            'doc_ijazah_path' => $request->file('doc_ijazah')->store('ppdb/' . now()->year, 'local'),
            'doc_photo_path' => $request->file('doc_photo')->store('ppdb/' . now()->year, 'local'),
        ];

        PpdbRegistration::create([
            ...collect($validated)->except(['doc_kk', 'doc_akta', 'doc_ijazah', 'doc_photo'])->all(),
            ...$paths,
            'user_id' => $request->user()?->id,
            'registration_number' => $registrationNumber,
            'agreement' => true,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('daftar')
            ->with('success', 'Pendaftaran berhasil dikirim. Simpan nomor pendaftaran Anda.')
            ->with('registration_number', $registrationNumber);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'category' => ['required', Rule::in(['ppdb', 'akademik', 'alumni', 'saran', 'lainnya'])],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Pesan Anda berhasil dikirim. Petugas sekolah akan menindaklanjutinya.');
    }

    public function storeExtracurricular(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'nisn' => ['required', 'string', 'max:30'],
            'class_name' => ['required', Rule::in(['VII-1', 'VII-2', 'VIII-1', 'VIII-2', 'IX-1', 'IX-2'])],
            'parent_phone' => ['required', 'string', 'max:30'],
            'first_choice' => ['required', Rule::in(['saman', 'silat', 'futsal', 'sains', 'rohis', 'volly', 'jurnalistik'])],
            'second_choice' => ['required', 'different:first_choice', Rule::in(['saman', 'silat', 'futsal', 'sains', 'rohis', 'volly', 'jurnalistik'])],
            'motivation' => ['nullable', 'string', 'max:2000'],
            'agreement' => ['accepted'],
        ]);

        ExtracurricularRegistration::create([...$validated, 'agreement' => true]);

        return back()->with('success', 'Pendaftaran ekstrakurikuler berhasil dikirim.');
    }

    public function storeSuggestion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['nullable', 'string', 'max:150'],
            'class_name' => ['required', Rule::in(['7', '8', '9'])],
            'category' => ['required', Rule::in(['fasilitas', 'kegiatan', 'ekstrakulikuler', 'lainnya'])],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        $validated['is_anonymous'] = blank($validated['student_name'] ?? null);
        if ($validated['is_anonymous']) {
            $validated['student_name'] = null;
        }

        StudentSuggestion::create($validated);

        return back()->with('success', 'Aspirasi Anda berhasil dikirim kepada pengurus MPK.');
    }

    public function storeTahfiz(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'class_level' => ['required', Rule::in(['7', '8', '9'])],
            'memorization_level' => ['nullable', Rule::in(['belum', 'beberapa-surah', 'juz-30', 'lebih'])],
            'parent_phone' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        TahfizRegistration::create($validated);

        return back()->with('success', 'Pendaftaran program Tahfiz berhasil dikirim.');
    }

    private function generateRegistrationNumber(): string
    {
        do {
            $number = 'SPMB-' . now()->year . '-' . Str::upper(Str::random(6));
        } while (PpdbRegistration::where('registration_number', $number)->exists());

        return $number;
    }
}
