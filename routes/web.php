<?php

use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminDirectoryController;
use App\Http\Controllers\AdminInboxController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\GuruNilaiController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicLibraryController;
use App\Http\Controllers\AdminLibraryController;
use App\Http\Controllers\SchoolDocumentController;
use App\Http\Controllers\PublicSubmissionController;
use App\Http\Controllers\TeacherPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/home', [PublicPageController::class, 'home'])->name('home');
Route::get('/berita', [PublicPageController::class, 'news'])->name('informasi.berita');
Route::get('/pengumuman', [PublicPageController::class, 'announcements'])->name('informasi.pengumuman');
Route::get('/agenda', [PublicPageController::class, 'agendas'])->name('informasi.agenda');
Route::get('/galeri', [PublicPageController::class, 'gallery'])->name('informasi.galeri');
Route::get('/direktori', [PublicPageController::class, 'directory'])->name('informasi.direktori');
Route::get('/perpustakaan', [PublicLibraryController::class, 'index'])->name('perpustakaan');
Route::get('/perpustakaan/{book}/baca', [PublicLibraryController::class, 'read'])->name('perpustakaan.read');
Route::get('/perpustakaan/{book}/unduh', [PublicLibraryController::class, 'download'])->name('perpustakaan.download');
Route::get('/dokumen/{slug}', [SchoolDocumentController::class, 'download'])->name('dokumen.download');

Route::get('/sambutan', fn () => view('profil.sambutan'));
Route::get('/visi-misi', fn () => view('profil.visi-misi'));
Route::get('/sejarah', fn () => view('profil.sejarah'));
Route::get('/struktur', fn () => view('profil.struktur'));
Route::get('/guru-staff', fn () => view('profil.guru-staff'));
Route::get('/sarana', fn () => view('profil.sarana'));
Route::get('/kurikulum', fn () => view('akademik.kurikulum'));
Route::get('/kalender', fn () => view('akademik.kalender'));
Route::get('/jadwal', fn () => view('akademik.jadwal'));
Route::get('/prestasi', fn () => view('akademik.prestasi'));
Route::get('/ekstrakulikuler', fn () => view('kesiswaan.ekstrakulikuler'));
Route::get('/osis', fn () => view('kesiswaan.osis'));
Route::get('/tahfiz', fn () => view('kesiswaan.tahfiz'));
Route::get('/tata-tertib', fn () => view('kesiswaan.tata-tertib'));
Route::get('/beasiswa', fn () => view('kesiswaan.beasiswa'));
Route::get('/offre', fn () => view('offre'));
Route::get('/kontak', fn () => view('kontak'))->name('kontak');
Route::post('/kontak', [PublicSubmissionController::class, 'storeContact'])->middleware('throttle:5,1')->name('kontak.store');
Route::get('/daftar', fn () => view('daftar'))->name('daftar');
Route::post('/daftar', [PublicSubmissionController::class, 'storePpdb'])->middleware('throttle:3,1')->name('daftar.store');
Route::post('/ekstrakulikuler/daftar', [PublicSubmissionController::class, 'storeExtracurricular'])->middleware('throttle:5,1')->name('ekstrakulikuler.store');
Route::post('/osis/aspirasi', [PublicSubmissionController::class, 'storeSuggestion'])->middleware('throttle:5,1')->name('osis.store');
Route::post('/tahfiz/daftar', [PublicSubmissionController::class, 'storeTahfiz'])->middleware('throttle:5,1')->name('tahfiz.store');
Route::get('/faq', fn () => view('faq'));

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminContentController::class, 'dashboard'])->name('dashboard');

    Route::get('/berita', [AdminContentController::class, 'newsIndex'])->name('berita');
    Route::post('/berita', [AdminContentController::class, 'storeNews'])->name('berita.store');
    Route::put('/berita/{post}', [AdminContentController::class, 'updateNews'])->name('berita.update');
    Route::delete('/berita/{post}', [AdminContentController::class, 'destroyNews'])->name('berita.destroy');

    Route::get('/pengumuman', [AdminContentController::class, 'announcementsIndex'])->name('pengumuman');
    Route::post('/pengumuman', [AdminContentController::class, 'storeAnnouncement'])->name('pengumuman.store');
    Route::put('/pengumuman/{announcement}', [AdminContentController::class, 'updateAnnouncement'])->name('pengumuman.update');
    Route::delete('/pengumuman/{announcement}', [AdminContentController::class, 'destroyAnnouncement'])->name('pengumuman.destroy');

    Route::get('/agenda', [AdminContentController::class, 'agendasIndex'])->name('agenda');
    Route::post('/agenda', [AdminContentController::class, 'storeAgenda'])->name('agenda.store');
    Route::put('/agenda/{agenda}', [AdminContentController::class, 'updateAgenda'])->name('agenda.update');
    Route::delete('/agenda/{agenda}', [AdminContentController::class, 'destroyAgenda'])->name('agenda.destroy');

    Route::get('/galeri', [AdminContentController::class, 'galleryIndex'])->name('galeri');
    Route::post('/galeri', [AdminContentController::class, 'storeGallery'])->name('galeri.store');
    Route::delete('/galeri/{galleryItem}', [AdminContentController::class, 'destroyGallery'])->name('galeri.destroy');

    Route::get('/perpustakaan', [AdminLibraryController::class, 'index'])->name('perpustakaan');
    Route::post('/perpustakaan', [AdminLibraryController::class, 'store'])->name('perpustakaan.store');
    Route::put('/perpustakaan/{book}', [AdminLibraryController::class, 'update'])->name('perpustakaan.update');
    Route::delete('/perpustakaan/{book}', [AdminLibraryController::class, 'destroy'])->name('perpustakaan.destroy');

    Route::get('/dokumen', [SchoolDocumentController::class, 'index'])->name('dokumen');
    Route::post('/dokumen', [SchoolDocumentController::class, 'store'])->name('dokumen.store');
    Route::put('/dokumen/{document}', [SchoolDocumentController::class, 'update'])->name('dokumen.update');
    Route::delete('/dokumen/{document}', [SchoolDocumentController::class, 'destroy'])->name('dokumen.destroy');

    Route::get('/siswa', [AdminDirectoryController::class, 'students'])->name('siswa');
    Route::post('/siswa', [AdminDirectoryController::class, 'storeStudent'])->name('siswa.store');
    Route::put('/siswa/{student}', [AdminDirectoryController::class, 'updateStudent'])->name('siswa.update');
    Route::delete('/siswa/{student}', [AdminDirectoryController::class, 'destroyStudent'])->name('siswa.destroy');

    Route::get('/guru', [AdminDirectoryController::class, 'teachers'])->name('guru');
    Route::post('/guru', [AdminDirectoryController::class, 'storeTeacher'])->name('guru.store');
    Route::put('/guru/{teacher}', [AdminDirectoryController::class, 'updateTeacher'])->name('guru.update');
    Route::delete('/guru/{teacher}', [AdminDirectoryController::class, 'destroyTeacher'])->name('guru.destroy');

    Route::get('/pendaftaran', [AdminDirectoryController::class, 'registrations'])->name('pendaftaran');
    Route::get('/pendaftaran/{registration}/dokumen/{document}', [AdminDirectoryController::class, 'downloadRegistrationDocument'])->name('pendaftaran.document');
    Route::put('/pendaftaran/{registration}', [AdminDirectoryController::class, 'updateRegistration'])->name('pendaftaran.update');

    Route::get('/masukan', [AdminInboxController::class, 'index'])->name('masukan');
    Route::patch('/masukan/{type}/{id}', [AdminInboxController::class, 'update'])->name('masukan.update');
});

Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/', fn () => redirect()->route('guru.dashboard'));
    Route::get('/dashboard', [TeacherPortalController::class, 'dashboard'])->name('dashboard');

    Route::get('/jadwal', [TeacherPortalController::class, 'schedules'])->name('jadwal');
    Route::post('/jadwal', [TeacherPortalController::class, 'storeSchedule'])->name('jadwal.store');
    Route::delete('/jadwal/{schedule}', [TeacherPortalController::class, 'destroySchedule'])->name('jadwal.destroy');

    Route::get('/kelas', [TeacherPortalController::class, 'classes'])->name('kelas');
    Route::post('/kelas/siswa', [TeacherPortalController::class, 'storeStudent'])->name('kelas.students.store');
    Route::post('/kelas/{student}/absensi', [TeacherPortalController::class, 'storeAttendance'])->name('kelas.attendance');

    Route::get('/tugas', [TeacherPortalController::class, 'materials'])->name('tugas');
    Route::post('/tugas', [TeacherPortalController::class, 'storeMaterial'])->name('tugas.store');
    Route::delete('/tugas/{material}', [TeacherPortalController::class, 'destroyMaterial'])->name('tugas.destroy');

    Route::get('/nilai', [GuruNilaiController::class, 'index'])->name('nilai');
    Route::post('/nilai/upload', [GuruNilaiController::class, 'store'])->name('nilai.upload');

    Route::get('/profil', [TeacherPortalController::class, 'profile'])->name('profil');
    Route::put('/profil', [TeacherPortalController::class, 'updateProfile'])->name('profil.update');
});

