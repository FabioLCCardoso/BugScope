<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['/', '/dashboard', '/bugs', '/projetos'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
        $this->get('/login')->assertOk();
    }

    public function test_registration_hashes_password_and_normalizes_email(): void
    {
        $this->post('/register', ['name' => 'Bia', 'email' => 'Bia@site.com', 'password' => 'minhasenha', 'password_confirmation' => 'minhasenha'])->assertRedirect('/dashboard');
        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('bia@site.com', $user->email);
        $this->assertTrue(Hash::check('minhasenha', $user->password));
    }

    public function test_duplicate_email_and_bad_confirmation_are_rejected(): void
    {
        User::factory()->create(['email' => 'ana@site.com']);
        $this->post('/register', ['name' => 'Ana', 'email' => 'ANA@site.com', 'password' => 'minhasenha', 'password_confirmation' => 'outra'])->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_invalid_login_followed_by_login_and_logout(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'errada'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
