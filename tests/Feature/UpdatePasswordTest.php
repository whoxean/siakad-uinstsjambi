<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UpdatePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_is_rejected_when_the_old_password_is_incorrect(): void
    {
        $user = User::create([
            'nim' => '701230099',
            'name' => 'Mahasiswa Salah Password',
            'email' => 'mahasiswa-salah@example.test',
            'password' => Hash::make('password-lama'),
        ]);

        $response = $this->actingAs($user)->from('/pengaturan-akun')->post('/profil/password', [
            'password_lama' => 'password-salah',
            'password_baru' => 'password-baru',
            'password_baru_confirmation' => 'password-baru',
        ]);

        $response->assertRedirect('/pengaturan-akun');
        $response->assertSessionHasErrors([
            'password_lama' => 'Password lama tidak sesuai.',
        ]);

        $user->refresh();
        $this->assertTrue(Hash::check('password-lama', $user->password));
    }

    public function test_password_is_updated_when_the_input_is_valid(): void
    {
        $user = User::create([
            'nim' => '701230100',
            'name' => 'Mahasiswa Password Baru',
            'email' => 'mahasiswa-baru@example.test',
            'password' => Hash::make('password-lama'),
        ]);

        $response = $this->actingAs($user)->from('/pengaturan-akun')->post('/profil/password', [
            'password_lama' => 'password-lama',
            'password_baru' => 'password-baru',
            'password_baru_confirmation' => 'password-baru',
        ]);

        $response->assertRedirect('/pengaturan-akun');
        $response->assertSessionHas('success', 'Password berhasil diperbarui.');

        $user->refresh();
        $this->assertTrue(Hash::check('password-baru', $user->password));
    }
}
