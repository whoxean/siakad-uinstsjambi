<?php

namespace Tests\Feature;

use App\Models\Khs;
use App\Models\MataKuliah;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_and_delete_mahasiswa(): void
    {
        $admin = $this->createUser('admin', '700000001');

        $this->actingAs($admin)->post('/admin/mahasiswa', [
            'nim' => '701230200',
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa-baru@example.test',
            'prodi' => 'Sistem Informasi',
            'fakultas' => 'Sains dan Teknologi',
            'semester_aktif' => 'Ganjil 2026/2027',
            'password' => 'password-baru',
        ])->assertRedirect('/admin/mahasiswa')
            ->assertSessionHas('success');

        $mahasiswa = User::where('nim', '701230200')->firstOrFail();
        $this->assertTrue(Hash::check('password-baru', $mahasiswa->password));
        $this->assertSame('mahasiswa', $mahasiswa->role);

        $this->actingAs($admin)->delete('/admin/mahasiswa/'.$mahasiswa->id)
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertModelMissing($mahasiswa);
    }

    public function test_admin_can_store_and_update_grade(): void
    {
        $admin = $this->createUser('admin', '700000002');
        $mahasiswa = $this->createUser('mahasiswa', '701230201');
        $ruangan = Ruangan::create(['nama_ruangan' => 'Ruang 1']);
        $mataKuliah = MataKuliah::create([
            'kode_mk' => 'SI999',
            'nama_mk' => 'Pengujian Perangkat Lunak',
            'sks' => 3,
            'semester' => 7,
            'dosen_pengampu' => 'Dosen Penguji',
            'hari' => 'Senin',
            'jam' => '08:00 - 10:30',
            'ruangan_id' => $ruangan->id,
        ]);

        $this->actingAs($admin)->post('/admin/nilai', [
            'user_id' => $mahasiswa->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'nilai_angka' => 88,
        ])->assertRedirect('/admin/nilai')
            ->assertSessionHas('success');

        $khs = Khs::where('user_id', $mahasiswa->id)
            ->where('mata_kuliah_id', $mataKuliah->id)
            ->firstOrFail();

        $this->assertSame(88, $khs->nilai_angka);
        $this->assertSame('A', $khs->nilai_huruf);
        $this->assertSame('4.00', $khs->bobot);

        $this->actingAs($admin)->post('/admin/nilai', [
            'user_id' => $mahasiswa->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'nilai_angka' => 72,
        ])->assertRedirect('/admin/nilai');

        $khs->refresh();
        $this->assertSame(72, $khs->nilai_angka);
        $this->assertSame('B', $khs->nilai_huruf);
        $this->assertSame('3.00', $khs->bobot);
    }

    public function test_admin_can_create_a_course_using_the_c602_room(): void
    {
        $admin = $this->createUser('admin', '700000003');
        $ruangan = Ruangan::where('nama_ruangan', 'C602')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/matakuliah')
            ->assertOk()
            ->assertSee('C602');

        $this->actingAs($admin)->post('/admin/matakuliah', [
            'kode_mk' => 'SI998',
            'nama_mk' => 'Mata Kuliah Ruangan',
            'sks' => 3,
            'semester' => 5,
            'dosen_pengampu' => 'Dosen Penguji',
            'hari' => 'Senin',
            'jam' => '08:00 - 10:00',
            'ruangan_id' => $ruangan->id,
        ])->assertRedirect('/admin/matakuliah')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('mata_kuliahs', [
            'kode_mk' => 'SI998',
            'ruangan_id' => $ruangan->id,
        ]);
    }

    private function createUser(string $role, string $nim): User
    {
        return User::factory()->create([
            'nim' => $nim,
            'name' => $role === 'admin' ? 'Administrator' : 'Mahasiswa Penguji',
            'role' => $role,
            'password' => 'password',
        ]);
    }
}
