<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_login_redirects_to_the_student_dashboard(): void
    {
        $student = $this->createUser('701230400', 'mahasiswa');

        $response = $this->post('/login', [
            'nim' => $student->nim,
            'password' => 'password-uji',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        $admin = $this->createUser('700000400', 'admin');

        $response = $this->post('/login', [
            'nim' => $admin->nim,
            'password' => 'password-uji',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_login_returns_to_login_with_an_error(): void
    {
        $student = $this->createUser('701230401', 'mahasiswa');

        $response = $this->from('/')->post('/login', [
            'nim' => $student->nim,
            'password' => 'password-salah',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors([
            'nim' => 'NIM atau Password salah.',
        ]);
        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $student = $this->createUser('701230402', 'mahasiswa');

        $response = $this->actingAs($student)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    private function createUser(string $nim, string $role): User
    {
        return User::factory()->create([
            'nim' => $nim,
            'name' => 'Pengguna Penguji',
            'role' => $role,
            'password' => 'password-uji',
        ]);
    }
}
