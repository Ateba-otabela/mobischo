<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChangePasswordValidationTest extends TestCase
{
    use RefreshDatabase;

    private function createPasswordTestUser(): User
    {
        return User::create([
            'code' => 'PASSWORD-TEST',
            'nom' => 'Test',
            'prenom' => 'User',
            'sex' => 'F',
            'login' => 'password-test',
            'contacts' => '123',
            'password' => Hash::make('Current1!'),
            'text_password' => 'Current1!',
        ]);
    }

    public function test_seven_character_password_is_rejected(): void
    {
        $user = $this->createPasswordTestUser();

        $this->actingAs($user)
            ->from('/myaccount')
            ->post('/update_password', [
                'old_password' => 'Current1!',
                'new_password' => 'Aa1!bcd',
                'new_password_confirmation' => 'Aa1!bcd',
            ])
            ->assertRedirect('/myaccount')
            ->assertSessionHasErrors('new_password');

        $this->assertTrue(Hash::check('Current1!', $user->fresh()->password));
    }

    public function test_eight_character_password_is_accepted(): void
    {
        $user = $this->createPasswordTestUser();

        $this->actingAs($user)
            ->post('/update_password', [
                'old_password' => 'Current1!',
                'new_password' => 'Aa1!bcde',
                'new_password_confirmation' => 'Aa1!bcde',
            ])
            ->assertRedirect('/myaccount');

        $this->assertTrue(Hash::check('Aa1!bcde', $user->fresh()->password));
    }

    public function test_mobile_endpoint_rejects_seven_character_password(): void
    {
        $user = $this->createPasswordTestUser();

        $response = $this->postJson('/login.php', [
            'action' => 'CHANGE PASSWORD',
            'login' => $user->login,
            'current_password' => 'Current1!',
            'new_password' => 'Aa1!bcd',
            'new_password_confirmation' => 'Aa1!bcd',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('new_password');
        $this->assertTrue(Hash::check('Current1!', $user->fresh()->password));
    }

    public function test_mobile_endpoint_rejects_passwords_without_required_complexity(): void
    {
        $user = $this->createPasswordTestUser();

        $this->postJson('/login.php', [
            'action' => 'CHANGE PASSWORD',
            'login' => $user->login,
            'current_password' => 'Current1!',
            'new_password' => 'abcdefgh',
            'new_password_confirmation' => 'abcdefgh',
        ])->assertStatus(422)->assertJsonValidationErrors('new_password');

        $this->assertTrue(Hash::check('Current1!', $user->fresh()->password));
    }

    public function test_mobile_endpoint_rejects_mismatched_confirmation(): void
    {
        $user = $this->createPasswordTestUser();

        $this->postJson('/login.php', [
            'action' => 'CHANGE PASSWORD',
            'login' => $user->login,
            'current_password' => 'Current1!',
            'new_password' => 'Aa1!bcde',
            'new_password_confirmation' => 'Aa1!bcdf',
        ])->assertStatus(422)->assertJsonValidationErrors('new_password');

        $this->assertTrue(Hash::check('Current1!', $user->fresh()->password));
    }

    public function test_mobile_endpoint_rejects_an_incorrect_current_password(): void
    {
        $user = $this->createPasswordTestUser();

        $this->postJson('/login.php', [
            'action' => 'CHANGE PASSWORD',
            'login' => $user->login,
            'current_password' => 'current1!',
            'new_password' => 'Aa1!bcde',
            'new_password_confirmation' => 'Aa1!bcde',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('current_password');

        $this->assertTrue(Hash::check('Current1!', $user->fresh()->password));
    }

    public function test_mobile_endpoint_accepts_eight_character_password(): void
    {
        $user = $this->createPasswordTestUser();

        $response = $this->postJson('/login.php', [
            'action' => 'CHANGE PASSWORD',
            'login' => $user->login,
            'current_password' => 'Current1!',
            'new_password' => 'Aa1!bcde',
            'new_password_confirmation' => 'Aa1!bcde',
        ]);

        $this->assertSame('Success', $response->json());
        $this->assertTrue(Hash::check('Aa1!bcde', $user->fresh()->password));
        $this->assertNull($user->fresh()->text_password);

        $this->postJson('/login.php', [
            'action' => 'LOGIN',
            'login' => $user->login,
            'text_password' => 'Aa1!bcde',
        ])->assertOk()
            ->assertJsonPath('0.must_change_password', false);
    }

    public function test_mobile_user_can_log_in_after_changing_password(): void
    {
        $user = $this->createPasswordTestUser();

        $this->postJson('/login.php', [
            'action' => 'CHANGE PASSWORD',
            'login' => $user->login,
            'current_password' => 'Current1!',
            'new_password' => 'NewPass1!',
            'new_password_confirmation' => 'NewPass1!',
        ])->assertOk();

        $this->assertNull($user->fresh()->text_password);
        $this->assertTrue(Hash::check('NewPass1!', $user->fresh()->password));

        $this->postJson('/login.php', [
            'action' => 'LOGIN',
            'login' => $user->login,
            'text_password' => 'NewPass1!',
        ])->assertOk()->assertJsonPath('0.login', $user->login);

        $this->postJson('/login.php', [
            'action' => 'LOGIN',
            'login' => $user->login,
            'text_password' => 'Current1!',
        ])->assertOk();
    }
}
