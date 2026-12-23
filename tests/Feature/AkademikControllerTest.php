<?php

namespace Tests\Feature;

use App\Models\Khs;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AkademikControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_transcript_pages(): void
    {
        $this->get('/transkrip')->assertRedirect(route('login'));
        $this->get('/transkrip/cetak')->assertRedirect(route('login'));
    }

    public function test_student_can_add_a_course_without_exceeding_the_credit_limit(): void
    {
        $student = $this->createStudent('701230300');
        $existingCourse = $this->createCourse('SI901', 21);
        $newCourse = $this->createCourse('SI902', 3);

        Krs::create([
            'user_id' => $student->id,
            'mata_kuliah_id' => $existingCourse->id,
        ]);

        $response = $this->actingAs($student)
            ->from('/krs')
            ->post('/krs/tambah', ['mata_kuliah_id' => $newCourse->id]);

        $response->assertRedirect('/krs');
        $response->assertSessionHas('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
        $this->assertDatabaseHas('krs', [
            'user_id' => $student->id,
            'mata_kuliah_id' => $newCourse->id,
            'status' => 'disetujui',
        ]);
    }

    public function test_student_cannot_add_a_duplicate_course_or_exceed_the_credit_limit(): void
    {
        $student = $this->createStudent('701230301');
        $existingCourse = $this->createCourse('SI903', 21);
        $courseAtLimit = $this->createCourse('SI904', 3);
        $courseOverLimit = $this->createCourse('SI905', 1);

        Krs::create([
            'user_id' => $student->id,
            'mata_kuliah_id' => $existingCourse->id,
        ]);
        Krs::create([
            'user_id' => $student->id,
            'mata_kuliah_id' => $courseAtLimit->id,
        ]);

        $this->actingAs($student)
            ->from('/krs')
            ->post('/krs/tambah', ['mata_kuliah_id' => $courseAtLimit->id])
            ->assertRedirect('/krs')
            ->assertSessionHas('error', 'Mata kuliah tersebut sudah ada di KRS Anda.');

        $this->post('/krs/tambah', ['mata_kuliah_id' => $courseOverLimit->id])
            ->assertRedirect('/krs')
            ->assertSessionHas('error', 'Gagal mengambil mata kuliah. Total SKS melebihi batas maksimal 24 SKS.');

        $this->assertDatabaseMissing('krs', [
            'user_id' => $student->id,
            'mata_kuliah_id' => $courseOverLimit->id,
        ]);
    }

    public function test_dashboard_shows_the_weighted_grade_average(): void
    {
        $student = $this->createStudent('701230302');
        $course = $this->createCourse('SI906', 3);

        Khs::create([
            'user_id' => $student->id,
            'mata_kuliah_id' => $course->id,
            'nilai_angka' => 80,
            'nilai_huruf' => 'A-',
            'bobot' => 3.75,
        ]);

        $response = $this->actingAs($student)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('ipk', '3.75');
        $response->assertViewHas('totalSksKhs', 3);
    }

    private function createStudent(string $nim): User
    {
        return User::factory()->create([
            'nim' => $nim,
            'name' => 'Mahasiswa Penguji',
            'role' => 'mahasiswa',
        ]);
    }

    private function createCourse(string $code, int $credits): MataKuliah
    {
        $ruangan = Ruangan::firstOrCreate(['nama_ruangan' => 'Ruang Uji']);

        return MataKuliah::create([
            'kode_mk' => $code,
            'nama_mk' => 'Mata Kuliah '.$code,
            'sks' => $credits,
            'semester' => 1,
            'dosen_pengampu' => 'Dosen Penguji',
            'hari' => 'Senin',
            'jam' => '08:00 - 10:00',
            'ruangan_id' => $ruangan->id,
        ]);
    }
}
