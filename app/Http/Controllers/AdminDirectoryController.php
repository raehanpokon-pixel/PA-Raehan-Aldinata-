<?php

namespace App\Http\Controllers;

use App\Models\PpdbRegistration;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDirectoryController extends Controller
{
    public function students(Request $request): View
    {
        $students = Student::query()
            ->when($request->filled('q'), fn ($query) => $query->where(function ($sub) use ($request) {
                $term = $request->string('q');
                $sub->where('name', 'like', '%' . $term . '%')
                    ->orWhere('nisn', 'like', '%' . $term . '%')
                    ->orWhere('nis', 'like', '%' . $term . '%');
            }))
            ->when($request->filled('class'), fn ($query) => $query->where('class_name', $request->string('class')))
            ->orderBy('class_name')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.siswa', [
            'students' => $students,
            'studentCount' => Student::where('status', 'Aktif')->count(),
            'maleCount' => Student::where('gender', 'L')->count(),
            'femaleCount' => Student::where('gender', 'P')->count(),
        ]);
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nis' => ['nullable', 'string', 'max:30', 'unique:students,nis'],
            'nisn' => ['nullable', 'string', 'max:20', 'unique:students,nisn'],
            'class_name' => ['required', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'homeroom_teacher_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif', 'Lulus', 'Pindah'])],
        ]);

        Student::create($validated);

        return back()->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function updateStudent(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nis' => ['nullable', 'string', 'max:30', Rule::unique('students', 'nis')->ignore($student->id)],
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('students', 'nisn')->ignore($student->id)],
            'class_name' => ['required', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'homeroom_teacher_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif', 'Lulus', 'Pindah'])],
        ]);

        $student->update($validated);

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroyStudent(Student $student): RedirectResponse
    {
        $student->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    public function teachers(Request $request): View
    {
        $teachers = TeacherProfile::with('user')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($sub) use ($request) {
                $term = $request->string('q');
                $sub->where('full_name', 'like', '%' . $term . '%')
                    ->orWhere('nip', 'like', '%' . $term . '%')
                    ->orWhere('position', 'like', '%' . $term . '%')
                    ->orWhere('subject', 'like', '%' . $term . '%');
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.guru', [
            'teachers' => $teachers,
            'teacherCount' => TeacherProfile::count(),
            'activeTeacherCount' => TeacherProfile::where('status', 'Aktif')->count(),
        ]);
    }

    public function storeTeacher(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:40', 'unique:teacher_profiles,nip'],
            'position' => ['required', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user = null;
        if (filled($validated['email'] ?? null)) {
            if (blank($validated['password'] ?? null)) {
                return back()->withErrors(['password' => 'Kata sandi minimal 8 karakter wajib diisi untuk membuat akun login guru.'])->withInput();
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'guru',
                'phone' => $validated['phone'] ?? null,
            ]);
        }

        TeacherProfile::create([
            'user_id' => $user?->id,
            'full_name' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'position' => $validated['position'],
            'subject' => $validated['subject'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Data guru/staf berhasil ditambahkan.');
    }

    public function updateTeacher(Request $request, TeacherProfile $teacher): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:40', Rule::unique('teacher_profiles', 'nip')->ignore($teacher->id)],
            'position' => ['required', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($teacher->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($teacher->user) {
            $teacher->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'] ?? $teacher->user->email,
                'phone' => $validated['phone'] ?? null,
                ...(! blank($validated['password'] ?? null) ? ['password' => $validated['password']] : []),
            ]);
        } elseif (filled($validated['email'] ?? null)) {
            if (blank($validated['password'] ?? null)) {
                return back()->withErrors(['password' => 'Kata sandi minimal 8 karakter wajib diisi untuk membuat akun login guru.'])->withInput();
            }
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'guru',
                'phone' => $validated['phone'] ?? null,
            ]);
            $teacher->user_id = $user->id;
        }

        $teacher->update([
            'full_name' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'position' => $validated['position'],
            'subject' => $validated['subject'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'status' => $validated['status'],
            'user_id' => $teacher->user_id,
        ]);

        return back()->with('success', 'Profil guru/staf berhasil diperbarui.');
    }

    public function destroyTeacher(TeacherProfile $teacher): RedirectResponse
    {
        $teacher->delete();

        return back()->with('success', 'Data guru/staf berhasil dihapus. Akun login (jika ada) tetap dipertahankan.');
    }

    public function registrations(): View
    {
        $registrations = PpdbRegistration::latest()->paginate(20);

        return view('admin.pendaftaran', [
            'registrations' => $registrations,
            'registrationCount' => PpdbRegistration::count(),
            'pendingCount' => PpdbRegistration::where('status', 'Menunggu')->count(),
            'verifiedCount' => PpdbRegistration::where('status', 'Terverifikasi')->count(),
        ]);
    }

    public function downloadRegistrationDocument(PpdbRegistration $registration, string $document)
    {
        $fields = [
            'kk' => 'doc_kk_path',
            'akta' => 'doc_akta_path',
            'ijazah' => 'doc_ijazah_path',
            'pasfoto' => 'doc_photo_path',
        ];

        abort_unless(isset($fields[$document]), 404);
        $path = $registration->{$fields[$document]};
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = Str::slug($registration->full_name) . '-' . $document . '.' . $extension;

        return Storage::disk('local')->download($path, $filename);
    }
    public function updateRegistration(Request $request, PpdbRegistration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Menunggu', 'Terverifikasi', 'Perlu perbaikan', 'Ditolak'])],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'class_name' => ['nullable', 'string', 'max:30'],
        ]);

        if ($validated['status'] === 'Terverifikasi') {
            $request->validate(['class_name' => ['required', 'string', 'max:30']]);

            Student::updateOrCreate(
                ['nisn' => $registration->nisn],
                [
                    'name' => $registration->full_name,
                    'class_name' => $validated['class_name'],
                    'gender' => $registration->gender,
                    'birth_date' => $registration->birth_date,
                    'parent_name' => $registration->father_name,
                    'parent_phone' => $registration->whatsapp_number,
                    'address' => $registration->address,
                    'status' => 'Aktif',
                ]
            );
        }

        $registration->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
