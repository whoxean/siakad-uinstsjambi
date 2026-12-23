<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_upload_and_replace_a_profile_photo(): void
    {
        Storage::fake('public');

        $fotoLama = 'foto-profil/foto-lama.jpg';
        Storage::disk('public')->put($fotoLama, 'foto lama');
        $mahasiswa = User::factory()->create([
            'foto_profil' => $fotoLama,
            'role' => 'mahasiswa',
        ]);

        $response = $this->actingAs($mahasiswa)
            ->from(route('pengaturan.akun'))
            ->post(route('profil.foto'), [
                'foto_profil' => UploadedFile::fake()->image('foto-baru.jpg'),
            ]);

        $response->assertRedirect(route('pengaturan.akun'));
        $response->assertSessionHas('success', 'Foto profil berhasil diperbarui.');

        $mahasiswa->refresh();
        $this->assertNotSame($fotoLama, $mahasiswa->foto_profil);
        Storage::disk('public')->assertExists($mahasiswa->foto_profil);
        Storage::disk('public')->assertMissing($fotoLama);

        $this->actingAs($mahasiswa)
            ->get(route('profil'))
            ->assertOk()
            ->assertSee(asset('storage/'.$mahasiswa->foto_profil), false);
    }

    public function test_profile_page_shows_student_information_and_account_settings_are_separate(): void
    {
        $mahasiswa = User::factory()->create([
            'name' => 'Mahasiswa Profil',
            'role' => 'mahasiswa',
        ]);

        $profilResponse = $this->actingAs($mahasiswa)->get(route('profil'));

        $profilResponse->assertOk()
            ->assertSee('Mahasiswa Profil')
            ->assertSee('Informasi Mahasiswa')
            ->assertSee(route('pengaturan.akun'))
            ->assertDontSee('name="foto_profil"', false)
            ->assertDontSee('name="password_lama"', false);

        $this->get(route('pengaturan.akun'))
            ->assertOk()
            ->assertSee('name="foto_profil"', false)
            ->assertSee('name="password_lama"', false);
    }

    public function test_profile_photo_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($mahasiswa)
            ->from(route('pengaturan.akun'))
            ->post(route('profil.foto'), [
                'foto_profil' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]);

        $response->assertRedirect(route('pengaturan.akun'));
        $response->assertSessionHasErrors('foto_profil');

        $mahasiswa->refresh();
        $this->assertNull($mahasiswa->foto_profil);
        Storage::disk('public')->assertEmpty();
    }

    public function test_guest_cannot_upload_a_profile_photo(): void
    {
        Storage::fake('public');

        $this->post(route('profil.foto'), [
            'foto_profil' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertRedirect(route('login'));

        Storage::disk('public')->assertEmpty();
    }

    public function test_admin_can_see_student_profile_photos_in_the_student_list(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $mahasiswa = User::factory()->create([
            'foto_profil' => 'foto-profil/mahasiswa.jpg',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.mahasiswa'))
            ->assertOk()
            ->assertSee(asset('storage/'.$mahasiswa->foto_profil), false);
    }
}
