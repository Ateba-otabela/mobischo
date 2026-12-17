<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebLoginTest extends TestCase
{
    use RefreshDatabase;

    private function createLoginUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'code' => 'WEB-LOGIN-TEST',
            'nom' => 'Test',
            'prenom' => 'Admin',
            'sex' => 'F',
            'login' => 'web-login-test',
            'contacts' => '123456789',
            'password' => Hash::make('ValidPass1!'),
            'account_type' => 'administrateur',
            'admin' => true,
        ], $attributes));
    }

    public function test_administrator_can_log_in_and_is_redirected_to_dashboard(): void
    {
        $this->createLoginUser();

        $this->post('/login', [
            'login' => 'web-login-test',
            'password' => 'ValidPass1!',
        ])->assertRedirect('/home');

        $this->get('/home')->assertOk()->assertViewIs('main');
    }

    public function test_administrator_can_log_in_with_legacy_text_password(): void
    {
        $this->createLoginUser([
            'password' => Hash::make('different-password'),
            'text_password' => 'LegacyPass1!',
        ]);

        $this->post('/login', [
            'login' => 'web-login-test',
            'password' => 'LegacyPass1!',
        ])->assertRedirect('/home');
    }

    public function test_non_administrator_cannot_log_in_to_the_web_dashboard(): void
    {
        $this->createLoginUser([
            'account_type' => 'enseignant',
            'admin' => false,
        ]);

        $this->from('/login')->post('/login', [
            'login' => 'web-login-test',
            'password' => 'ValidPass1!',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }
}
