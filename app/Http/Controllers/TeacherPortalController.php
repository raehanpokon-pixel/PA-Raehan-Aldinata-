<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\TeachingSchedule;
use App\Models\TeacherProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherPortalController extends Controller
{
    public function dashboard(): View
    {
        $teacherId = auth()->id();
        $today = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'][now()->dayOfWeekIso];

        return view('guru.dashboard', [
            'scheduleCount' => TeachingSchedule::where('teacher_id', $teacherId)->count(),
            'classCount' => TeachingSchedule::where('teacher_id', $teacherId)->distinct('class_name')->count('class_name'),
            'materialCount' => LearningMaterial::where('teacher_id', $teacherId)->count(),
            'gradeCount' => \Illuminate\Support\Facades\DB::table('nilai_uploads')->where('guru_id', $teacherId)->sum('jumlah_siswa'),
            'todaySchedules' => TeachingSchedule::where('teacher_id', $teacherId)
                ->where('weekday', $today)
                ->orderBy('start_time')
                ->take(5)
                ->get(),
            'recentMaterials' => LearningMaterial::where('teacher_id', $teacherId)->latest()->take(5)->get(),
        ]);
    }

    public function schedules(): View
    {
        $schedules = TeachingSchedule::where('teacher_id', auth()->id())
            ->orderByRaw("CASE weekday WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('start_time')
            ->get();

        return view('guru.jadwal', compact('schedules'));
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'weekday' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'subject' => ['required', 'string', 'max:100'],
            'class_name' => ['required', 'string', 'max:30'],
            'room' => ['nullable', 'string', 'max:50'],
        ]);

        TeachingSchedule::create([...$validated, 'teacher_id' => auth()->id()]);

        return back()->with('success', 'Jadwal mengajar berhasil ditambahkan.');
    }

    public function destroySchedule(TeachingSchedule $schedule): RedirectResponse
    {
        abort_unless($schedule->teacher_id === auth()->id(), 403);
        $schedule->delete();

        return back()->with('success', 'Jadwal mengajar berhasil dihapus.');
    }

    public function classes(): View
    {
        $classNames = TeachingSchedule::where('teacher_id', auth()->id())
            ->distinct()
            ->pluck('class_name');

        $students = Student::query()
            ->where('status', 'Aktif')
            ->where(function ($query) use ($classNames) {
                $query->where('homeroom_teacher_id', auth()->id());
                if ($classNames->isNotEmpty()) {
                    $query->orWhereIn('class_name', $classNames);
                }
            })
            ->with(['attendances' => fn ($query) => $query->whereDate('attendance_date', today())])
            ->orderBy('class_name')
            ->orderBy('name')
            ->get();

        return view('guru.kelas', [
            'students' => $students,
            'classes' => $classNames->merge($students->pluck('class_name'))->unique()->values(),
            'attendanceSummary' => [
                'Hadir' => StudentAttendance::where('teacher_id', auth()->id())->whereDate('attendance_date', today())->where('status', 'Hadir')->count(),
                'Izin' => StudentAttendance::where('teacher_id', auth()->id())->whereDate('attendance_date', today())->where('status', 'Izin')->count(),
                'Sakit' => StudentAttendance::where('teacher_id', auth()->id())->whereDate('attendance_date', today())->where('status', 'Sakit')->count(),
                'Alpa' => StudentAttendance::where('teacher_id', auth()->id())->whereDate('attendance_date', today())->where('status', 'Alpa')->count(),
            ],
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
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:30'],
        ]);

        $allowedClasses = TeachingSchedule::where('teacher_id', auth()->id())->pluck('class_name');
        if ($allowedClasses->isNotEmpty() && ! $allowedClasses->contains($validated['class_name'])) {
            return back()->withErrors(['class_name' => 'Anda hanya dapat menambahkan siswa ke kelas yang ada pada jadwal mengajar Anda.'])->withInput();
        }

        Student::create([...$validated, 'homeroom_teacher_id' => auth()->id(), 'status' => 'Aktif']);

        return back()->with('success', 'Data siswa berhasil ditambahkan ke kelas.');
    }

    public function storeAttendance(Request $request, Student $student): RedirectResponse
    {
        $allowedClasses = TeachingSchedule::where('teacher_id', auth()->id())->pluck('class_name');
        abort_unless(
            $student->homeroom_teacher_id === auth()->id() || $allowedClasses->contains($student->class_name),
            403
        );

        $validated = $request->validate([
            'status' => ['required', Rule::in(['Hadir', 'Izin', 'Sakit', 'Alpa'])],
            'note' => ['nullable', 'string', 'max:255'],
            'attendance_date' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        StudentAttendance::updateOrCreate(
            ['student_id' => $student->id, 'attendance_date' => $validated['attendance_date'] ?? today()],
            [
                'teacher_id' => auth()->id(),
                'status' => $validated['status'],
                'note' => $validated['note'] ?? null,
            ]
        );

        return back()->with('success', 'Kehadiran siswa berhasil disimpan.');
    }

    public function materials(): View
    {
        $materials = LearningMaterial::where('teacher_id', auth()->id())->latest()->paginate(15);

        return view('guru.tugas', [
            'materials' => $materials,
            'materialCount' => LearningMaterial::where('teacher_id', auth()->id())->count(),
            'taskCount' => LearningMaterial::where('teacher_id', auth()->id())->where('type', 'Tugas')->count(),
        ]);
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(['Materi', 'Tugas', 'Latihan'])],
            'class_name' => ['required', 'string', 'max:30'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'description' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        LearningMaterial::create([...$validated, 'teacher_id' => auth()->id()]);

        return back()->with('success', 'Materi/tugas berhasil disimpan.');
    }

    public function destroyMaterial(LearningMaterial $material): RedirectResponse
    {
        abort_unless($material->teacher_id === auth()->id(), 403);
        $material->delete();

        return back()->with('success', 'Materi/tugas berhasil dihapus.');
    }

    public function profile(): View
    {
        $profile = TeacherProfile::firstOrNew(['user_id' => auth()->id()], [
            'full_name' => auth()->user()->name,
            'position' => 'Guru',
            'status' => 'Aktif',
        ]);

        return view('guru.profil', compact('profile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:40', Rule::unique('teacher_profiles', 'nip')->ignore($user->teacherProfile?->id)],
            'position' => ['required', 'string', 'max:100'],
            'subject' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->update(['name' => $validated['name'], 'phone' => $validated['phone'] ?? null]);

        TeacherProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $validated['name'],
                'nip' => $validated['nip'] ?? null,
                'position' => $validated['position'],
                'subject' => $validated['subject'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'status' => 'Aktif',
            ]
        );

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}

