<?php

namespace Tests\Feature;

use App\Models\PpdbRegistration;
use App\Models\LibraryBook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Test',
            'email' => $email,
            'role' => $role,
            'password' => Hash::make('Password123!'),
        ]);
    }

    public function test_public_homepage_returns_successful_response(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_public_information_pages_render_database_lists(): void
    {
        foreach (['informasi.berita', 'informasi.pengumuman', 'informasi.agenda', 'informasi.galeri', 'informasi.direktori', 'perpustakaan'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_remaining_public_pages_render_successfully(): void
    {
        foreach ([
            '/home', '/sambutan', '/visi-misi', '/sejarah', '/struktur',
            '/guru-staff', '/sarana', '/kurikulum', '/kalender', '/jadwal',
            '/prestasi', '/ekstrakulikuler', '/osis', '/tahfiz', '/tata-tertib',
            '/beasiswa', '/offre', '/kontak', '/daftar', '/faq',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_contact_message_is_saved_to_database(): void
    {
        $this->post(route('kontak.store'), [
            'name' => 'Orang Tua Siswa',
            'email' => 'ortu@example.test',
            'phone' => '081234567890',
            'category' => 'akademik',
            'message' => 'Saya ingin memperoleh informasi mengenai kegiatan pembelajaran.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Orang Tua Siswa',
            'category' => 'akademik',
            'status' => 'Baru',
        ]);
    }

    public function test_extracurricular_registration_matches_frontend_choices(): void
    {
        $this->post(route('ekstrakulikuler.store'), [
            'student_name' => 'Siswa Ekstrakurikuler',
            'nisn' => '0081234567',
            'class_name' => 'VII-1',
            'parent_phone' => '081234567890',
            'first_choice' => 'saman',
            'second_choice' => 'silat',
            'motivation' => 'Ingin mengembangkan kemampuan seni dan kedisiplinan.',
            'agreement' => '1',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('extracurricular_registrations', [
            'student_name' => 'Siswa Ekstrakurikuler',
            'class_name' => 'VII-1',
            'first_choice' => 'saman',
            'second_choice' => 'silat',
            'status' => 'Menunggu',
        ]);
    }

    public function test_tahfiz_registration_is_saved_to_database(): void
    {
        $this->post(route('tahfiz.store'), [
            'student_name' => 'Siswa Tahfiz',
            'class_level' => '8',
            'memorization_level' => 'juz-30',
            'parent_phone' => '081234567890',
            'notes' => 'Ingin mengikuti program tahfiz secara rutin.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('tahfiz_registrations', [
            'student_name' => 'Siswa Tahfiz',
            'class_level' => '8',
            'memorization_level' => 'juz-30',
            'status' => 'Menunggu',
        ]);
    }

    public function test_student_suggestion_is_saved_to_database(): void
    {
        $this->post(route('osis.store'), [
            'student_name' => '',
            'class_name' => '8',
            'category' => 'fasilitas',
            'message' => 'Mohon penambahan tempat sampah di halaman sekolah.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('student_suggestions', [
            'student_name' => null,
            'class_name' => '8',
            'category' => 'fasilitas',
            'is_anonymous' => true,
        ]);
    }

    public function test_ppdb_registration_stores_uploaded_documents_privately(): void
    {
        Storage::fake('local');

        $this->post(route('daftar.store'), [
            'nisn' => '0123456789',
            'nik' => '1234567890123456',
            'full_name' => 'Calon Peserta Didik',
            'birth_place' => 'Blangkejeren',
            'birth_date' => '2010-02-10',
            'gender' => 'L',
            'religion' => 'Islam',
            'origin_school' => 'SD Negeri 1',
            'address' => 'Blang Pegayon, Gayo Lues',
            'father_name' => 'Nama Ayah',
            'father_job' => 'Petani',
            'mother_name' => 'Nama Ibu',
            'mother_job' => 'Ibu Rumah Tangga',
            'whatsapp_number' => '081234567890',
            'registration_path' => 'zonasi',
            'doc_kk' => UploadedFile::fake()->image('kk.jpg'),
            'doc_akta' => UploadedFile::fake()->image('akta.jpg'),
            'doc_ijazah' => UploadedFile::fake()->image('ijazah.jpg'),
            'doc_photo' => UploadedFile::fake()->image('pasfoto.jpg'),
            'agreement' => '1',
        ])->assertRedirect(route('daftar'))
          ->assertSessionHas('success')
          ->assertSessionHas('registration_number');

        $registration = PpdbRegistration::firstOrFail();

        $this->assertStringStartsWith('SPMB-' . now()->year . '-', $registration->registration_number);
        Storage::disk('local')->assertExists($registration->doc_kk_path);
        Storage::disk('local')->assertExists($registration->doc_akta_path);
        Storage::disk('local')->assertExists($registration->doc_ijazah_path);
        Storage::disk('local')->assertExists($registration->doc_photo_path);
    }

    public function test_admin_can_publish_news_and_open_all_management_pages(): void
    {
        $admin = $this->makeUser('admin', 'admin-test@example.test');

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Kegiatan Literasi Sekolah',
                'category' => 'Kegiatan',
                'excerpt' => 'Kegiatan literasi bersama siswa.',
                'body' => 'Sekolah melaksanakan kegiatan literasi untuk meningkatkan minat baca siswa.',
                'status' => 'published',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('news_posts', [
            'title' => 'Kegiatan Literasi Sekolah',
            'status' => 'published',
            'user_id' => $admin->id,
        ]);

        $this->get(route('admin.berita'))->assertOk();
        $this->actingAs($this->makeUser('guru', 'role-check-guru@example.test'))
            ->get(route('admin.dashboard'))->assertRedirect(route('guru.dashboard'));
        $this->actingAs($admin);

        foreach ([
            'admin.dashboard',
            'admin.berita',
            'admin.pengumuman',
            'admin.agenda',
            'admin.galeri',
            'admin.perpustakaan',
            'admin.dokumen',
            'admin.siswa',
            'admin.guru',
            'admin.pendaftaran',
            'admin.masukan',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_upload_and_publish_a_private_library_pdf(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $admin = $this->makeUser('admin', 'library-admin@example.test');

        $this->actingAs($admin)
            ->post(route('admin.perpustakaan.store'), [
                'title' => 'Buku Uji Perpustakaan',
                'author' => 'Tim Sekolah',
                'isbn' => '9780000000001',
                'category' => 'bse',
                'class_level' => 'VIII',
                'pages' => 120,
                'description' => 'Buku uji untuk memeriksa alur unggah dan unduh PDF.',
                'book_file' => UploadedFile::fake()->create('buku-uji.pdf', 20, 'application/pdf'),
                'status' => 'published',
                'is_featured' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $book = LibraryBook::firstOrFail();

        Storage::disk('local')->assertExists($book->file_path);
        $this->get(route('perpustakaan'))->assertOk()->assertSee('Buku Uji Perpustakaan');
        $this->get(route('perpustakaan.download', $book))->assertOk();

        $this->assertDatabaseHas('library_books', [
            'id' => $book->id,
            'status' => 'published',
            'downloads' => 1,
            'is_featured' => true,
        ]);
    }

    public function test_admin_can_upload_and_publish_a_school_document(): void
    {
        Storage::fake('local');
        $admin = $this->makeUser('admin', 'documents-admin@example.test');

        $this->actingAs($admin)
            ->post(route('admin.dokumen.store'), [
                'title' => 'Jadwal Pelajaran',
                'slug' => 'jadwal-pelajaran',
                'category' => 'Akademik',
                'description' => 'Jadwal kegiatan belajar mengajar.',
                'file' => UploadedFile::fake()->create('jadwal.pdf', 10, 'application/pdf'),
                'status' => 'published',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $document = \App\Models\SchoolDocument::firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);

        $this->get(route('dokumen.download', 'jadwal-pelajaran'))->assertOk();

        $this->assertDatabaseHas('school_documents', [
            'slug' => 'jadwal-pelajaran',
            'status' => 'published',
            'downloads' => 1,
        ]);
    }

    public function test_teacher_can_save_schedule_and_open_all_portal_pages(): void
    {
        $teacher = $this->makeUser('guru', 'guru-test@example.test');

        $this->actingAs($teacher)
            ->post(route('guru.jadwal.store'), [
                'weekday' => 'Senin',
                'start_time' => '07:30',
                'end_time' => '08:50',
                'subject' => 'Matematika',
                'class_name' => 'VII-A',
                'room' => 'Ruang 1',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('teaching_schedules', [
            'teacher_id' => $teacher->id,
            'weekday' => 'Senin',
            'subject' => 'Matematika',
            'class_name' => 'VII-A',
        ]);

        $this->post(route('guru.kelas.students.store'), [
            'name' => 'Siswa Uji',
            'nis' => 'TEST-001',
            'nisn' => 'TESTNISN001',
            'class_name' => 'VII-A',
            'gender' => 'L',
            'parent_name' => 'Orang Tua Uji',
            'parent_phone' => '081234567890',
        ])->assertRedirect()->assertSessionHas('success');

        $student = \App\Models\Student::where('nis', 'TEST-001')->firstOrFail();

        $this->post(route('guru.kelas.attendance', $student), [
            'attendance_date' => today()->toDateString(),
            'status' => 'Hadir',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('student_attendances', [
            'student_id' => $student->id,
            'teacher_id' => $teacher->id,
            'status' => 'Hadir',
        ]);

        $this->post(route('guru.tugas.store'), [
            'title' => 'Tugas Matematika Bab 1',
            'type' => 'Tugas',
            'class_name' => 'VII-A',
            'deadline' => today()->addDays(7)->toDateString(),
            'description' => 'Kerjakan latihan halaman 10 sampai 12.',
            'status' => 'published',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('learning_materials', [
            'teacher_id' => $teacher->id,
            'title' => 'Tugas Matematika Bab 1',
            'type' => 'Tugas',
            'class_name' => 'VII-A',
        ]);

        $this->actingAs($this->makeUser('admin', 'role-check-admin@example.test'))
            ->get(route('guru.dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($teacher);

        foreach ([
            'guru.dashboard',
            'guru.jadwal',
            'guru.kelas',
            'guru.tugas',
            'guru.nilai',
            'guru.profil',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }
}