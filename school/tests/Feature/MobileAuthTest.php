<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class MobileAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('nom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('contacts')->nullable();
            $table->string('sex')->nullable();
            $table->string('email')->nullable();
            $table->string('login')->nullable();
            $table->string('account_type')->default('parent');
            $table->string('text_password')->nullable();
            $table->string('password')->nullable();
            $table->string('address')->nullable();
            $table->boolean('admin')->default(false);
            $table->string('CodeEtablissement')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('user_code');
            $table->string('title')->nullable();
            $table->timestamps();
            $table->foreign('user_code')->references('code')->on('users')->cascadeOnDelete();
        });
        Schema::create('ai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('ai_conversations')->cascadeOnDelete();
            $table->enum('role', ['user', 'assistant']);
            $table->text('content');
            $table->timestamps();
        });
    }

    protected function createUser(array $attributes): User
    {
        return User::forceCreate([
            'code' => $attributes['code'],
            'nom' => $attributes['nom'] ?? 'Nom',
            'prenom' => $attributes['prenom'] ?? 'Prenom',
            'contacts' => $attributes['contacts'] ?? '0600000000',
            'sex' => $attributes['sex'] ?? 'M',
            'email' => $attributes['email'] ?? sprintf('%s@example.com', $attributes['login'] ?? $attributes['code']),
            'login' => $attributes['login'],
            'account_type' => $attributes['account_type'] ?? 'parent',
            'text_password' => $attributes['text_password'] ?? null,
            'password' => $attributes['password'] ?? null,
            'address' => $attributes['address'] ?? 'Address',
            'admin' => $attributes['admin'] ?? false,
            'CodeEtablissement' => $attributes['CodeEtablissement'] ?? 'school-a',
        ]);
    }

    public function test_parent_login_returns_mobile_token_without_text_password(): void
    {
        $password = 'secret-parent';
        $user = $this->createUser([
            'code' => 'parent-001',
            'login' => 'parent.demo',
            'account_type' => 'parent',
            'text_password' => $password,
            'password' => bcrypt($password),
            'CodeEtablissement' => 'school-a',
        ]);

        $loggedStages = [];
        Log::shouldReceive('info')
            ->times(11)
            ->withArgs(function ($message, $context) use ($password, &$loggedStages) {
                $serializedContext = json_encode($context);
                if (is_array($context) && isset($context['stage'])) {
                    $loggedStages[] = $context['stage'];
                }

                return $message === 'Mobile login stage'
                    && is_array($context)
                    && !str_contains((string) $serializedContext, $password)
                    && !array_key_exists('token', $context)
                    && !array_key_exists('ai_token', $context)
                    && !array_key_exists('text_password', $context);
            });

        $response = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'parent.demo',
            'text_password' => $password,
        ]);

        $response->assertOk();
        $payload = $response->json();

        $this->assertSame('parent.demo', $payload[0]['login']);
        $this->assertSame('parent', $payload[0]['account_type']);
        $this->assertSame('parent-001', $payload[0]['code']);
        $this->assertArrayNotHasKey('text_password', $payload[0]);

        // Verify the 6 targeted stages were logged in sequence
        $this->assertContains('request_received', $loggedStages);
        $this->assertContains('user_lookup_completed', $loggedStages);
        $this->assertContains('password_verification_completed', $loggedStages);
        $this->assertContains('token_creation_started', $loggedStages);
        $this->assertContains('token_creation_completed', $loggedStages);
        $this->assertContains('response_prepared', $loggedStages);

        $token = $payload[0]['token'];
        $this->assertNotEmpty($token);
        $storedToken = PersonalAccessToken::findToken($token);

        $this->assertNotNull($storedToken);
        $this->assertTrue($storedToken->can('mobischo:mobile'));
        $this->assertNull($payload[0]['ai_token']);

        $this->assertDatabaseHas('personal_access_tokens', [
            'name' => 'mobischo-mobile',
        ]);

        $this->withToken($token)
            ->postJson('/api/ai/chat', ['message' => 'Où voir les absences de mon enfant ?'])
            ->assertForbidden();
    }

    public function test_invalid_credentials_keep_the_existing_error_response(): void
    {
        $this->createUser([
            'code' => 'parent-invalid-login',
            'login' => 'parent.invalid',
            'account_type' => 'parent',
            'text_password' => 'expected-password',
            'password' => bcrypt('expected-password'),
        ]);

        $loggedStages = [];
        Log::shouldReceive('info')
            ->atLeast()->once()
            ->withArgs(function ($message, $context) use (&$loggedStages) {
                if (is_array($context) && isset($context['stage'])) {
                    $loggedStages[$context['stage']] = $context;
                }
                return true;
            });

        // 1. Invalid password
        $response = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'parent.invalid',
            'text_password' => 'wrong-password',
        ]);

        $response->assertOk();
        $this->assertSame('Error', $response->json());
        $this->assertArrayHasKey('password_verification_completed', $loggedStages);
        $this->assertFalse($loggedStages['password_verification_completed']['password_matched']);

        // 2. Non-existent login
        $responseUnknown = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'unknown.user',
            'text_password' => 'any-password',
        ]);

        $responseUnknown->assertOk();
        $this->assertSame('Error', $responseUnknown->json());
        $this->assertArrayHasKey('user_lookup_completed', $loggedStages);
        $this->assertFalse($loggedStages['user_lookup_completed']['user_found']);
    }

    public function test_token_table_failure_returns_correlated_generic_error_and_redacts_secrets(): void
    {
        $password = 'mobile-login-private-password';
        $this->createUser([
            'code' => 'parent-token-failure',
            'login' => 'parent.token-failure',
            'account_type' => 'parent',
            'text_password' => $password,
            'password' => bcrypt($password),
        ]);

        Schema::dropIfExists('personal_access_tokens');
        Log::spy();

        $response = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'parent.token-failure',
            'text_password' => $password,
        ]);

        $response->assertStatus(500)->assertExactJson([
            'message' => 'The server encountered an error.',
            'request_id' => $response->json('request_id'),
        ]);
        $this->assertNotEmpty($response->json('request_id'));
        $this->assertStringNotContainsString($password, $response->getContent());

        $loggedContext = null;
        Log::shouldHaveReceived('error')
            ->once()
            ->with('Mobile login failed', \Mockery::on(function ($context) use (&$loggedContext) {
                $loggedContext = $context;
                return is_array($context)
                    && ($context['stage'] ?? null) === 'create_mobile_token'
                    && ($context['last_completed_stage'] ?? null) === 'token_creation_started'
                    && ($context['error_category'] ?? null) === 'database_error'
                    && ($context['request_id'] ?? null) !== ''
                    && ($context['mobile_token_created'] ?? null) === false;
            }));

        $this->assertSame($response->json('request_id'), $loggedContext['request_id']);
        $this->assertStringNotContainsString($password, $loggedContext['message']);
        $this->assertStringNotContainsString('SQL:', $loggedContext['message']);
        $this->assertStringNotContainsString('mobile-login-private-password', json_encode($loggedContext));
        $this->assertNotEmpty($loggedContext['file']);
        $this->assertIsInt($loggedContext['line']);
    }

    public function test_principal_ai_token_failure_is_logged_after_mobile_token_creation(): void
    {
        $password = 'principal-login-private-password';
        $this->createUser([
            'code' => 'principal-ai-token-failure',
            'login' => 'principal.ai-token-failure',
            'account_type' => 'principal',
            'text_password' => $password,
            'password' => bcrypt($password),
            'CodeEtablissement' => 'school-a',
        ]);
        DB::statement(<<<'SQL'
CREATE TRIGGER fail_principal_ai_token
BEFORE INSERT ON personal_access_tokens
WHEN NEW.name = 'mobischo-principal-ai'
BEGIN
    SELECT RAISE(ABORT, 'simulated AI token failure');
END;
SQL);
        Log::spy();

        $response = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'principal.ai-token-failure',
            'text_password' => $password,
        ]);

        $response->assertStatus(500)->assertJson([
            'message' => 'The server encountered an error.',
        ]);
        $this->assertNotEmpty($response->json('request_id'));
        $this->assertStringNotContainsString($password, $response->getContent());
        $this->assertDatabaseHas('personal_access_tokens', [
            'name' => 'mobischo-mobile',
        ]);

        $loggedContext = null;
        Log::shouldHaveReceived('error')
            ->once()
            ->with('Mobile login failed', \Mockery::on(function ($context) use (&$loggedContext) {
                $loggedContext = $context;
                return is_array($context)
                    && ($context['stage'] ?? null) === 'create_ai_token'
                    && ($context['last_completed_stage'] ?? null) === 'ai_token_creation_started'
                    && ($context['error_category'] ?? null) === 'database_error'
                    && ($context['mobile_token_created'] ?? null) === true
                    && ($context['ai_token_created'] ?? null) === false;
            }));

        $this->assertSame($response->json('request_id'), $loggedContext['request_id']);
        $this->assertStringNotContainsString($password, $loggedContext['message']);
        $this->assertStringNotContainsString('simulated AI token failure', $loggedContext['message']);
        $this->assertArrayNotHasKey('token', $loggedContext);
        $this->assertArrayNotHasKey('ai_token', $loggedContext);
        $this->assertNotEmpty($loggedContext['file']);
        $this->assertIsInt($loggedContext['line']);
    }

    public function test_mobile_login_diagnostic_is_secret_gated_and_returns_only_checkpoints(): void
    {
        config(['services.mobile_login_diagnostic_key' => 'test-diagnostic-key']);
        $this->createUser([
            'code' => 'parent-diagnostic',
            'login' => 'parent.diagnostic',
            'account_type' => 'parent',
            'text_password' => 'test-password',
            'password' => bcrypt('test-password'),
            'CodeEtablissement' => 'school-a',
        ]);

        $this->postJson('/api/mobile/login-diagnostic', [
            'action' => 'LOGIN',
            'login' => 'parent.diagnostic',
            'text_password' => 'test-password',
        ])->assertNotFound();

        $this->withHeader('X-Mobile-Login-Diagnostic-Key', 'incorrect-diagnostic-key')
            ->postJson('/api/mobile/login-diagnostic', [
                'action' => 'LOGIN',
                'login' => 'parent.diagnostic',
                'text_password' => 'test-password',
            ])
            ->assertNotFound();

        $this->withHeader('X-Mobile-Login-Diagnostic-Key', 'test-diagnostic-key')
            ->postJson('/api/mobile/login-diagnostic', [
                'action' => 'LOGIN',
                'login' => 'parent.diagnostic',
                'text_password' => 'test-password',
            ])
            ->assertOk()
            ->assertExactJson([
                'action_valid' => true,
                'credentials_present' => true,
                'user_found' => true,
                'legacy_password_match' => true,
                'hash_password_match' => true,
                'mobile_eligible' => true,
                'ai_eligible' => false,
                'personal_access_tokens_table_exists' => true,
                'tokenable_id_column_exists' => true,
                'tokenable_id_type' => 'integer',
                'users_code_column_exists' => true,
                'users_code_type' => 'varchar',
                'tokenable_id_compatible_with_user_code' => false,
            ]);
    }

    public function test_teacher_principal_and_administrator_logins_return_mobile_tokens(): void
    {
        $this->createUser([
            'code' => 'teacher-001',
            'login' => 'teacher.demo',
            'account_type' => 'enseignant',
            'text_password' => 'secret-teacher',
            'password' => bcrypt('secret-teacher'),
            'CodeEtablissement' => 'school-a',
        ]);

        $this->createUser([
            'code' => 'principal-001',
            'login' => 'principal.demo',
            'account_type' => 'principal',
            'text_password' => 'secret-principal',
            'password' => bcrypt('secret-principal'),
            'CodeEtablissement' => 'school-a',
        ]);

        $this->createUser([
            'code' => 'admin-001',
            'login' => 'admin.demo',
            'account_type' => 'administrateur',
            'text_password' => 'secret-admin',
            'password' => bcrypt('secret-admin'),
            'CodeEtablissement' => 'school-a',
        ]);
        $this->createUser([
            'code' => 'encadreur-001',
            'login' => 'encadreur.demo',
            'account_type' => 'encadreur',
            'text_password' => 'secret-encadreur',
            'password' => bcrypt('secret-encadreur'),
            'CodeEtablissement' => 'school-a',
        ]);

        $teacherResponse = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'teacher.demo',
            'text_password' => 'secret-teacher',
        ]);
        $teacherResponse->assertOk();
        $teacherToken = PersonalAccessToken::findToken($teacherResponse->json('0.token'));
        $this->assertNotNull($teacherToken);
        $this->assertTrue($teacherToken->can('mobischo:mobile'));
        $this->assertNull($teacherResponse->json('0.ai_token'));

        $principalResponse = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'principal.demo',
            'text_password' => 'secret-principal',
        ]);
        $principalResponse->assertOk();
        $principalMobileToken = PersonalAccessToken::findToken($principalResponse->json('0.token'));
        $principalAiToken = PersonalAccessToken::findToken($principalResponse->json('0.ai_token'));
        $this->assertNotNull($principalMobileToken);
        $this->assertTrue($principalMobileToken->can('mobischo:mobile'));
        $this->assertNotNull($principalAiToken);
        $this->assertTrue($principalAiToken->can('ai:chat'));

        $adminResponse = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'admin.demo',
            'text_password' => 'secret-admin',
        ]);
        $adminResponse->assertOk();
        $adminToken = PersonalAccessToken::findToken($adminResponse->json('0.token'));
        $this->assertNotNull($adminToken);
        $this->assertTrue($adminToken->can('mobischo:mobile'));
        $this->assertNull($adminResponse->json('0.ai_token'));

        $encadreurResponse = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'encadreur.demo',
            'text_password' => 'secret-encadreur',
        ]);
        $encadreurResponse->assertOk();
        $encadreurMobileToken = PersonalAccessToken::findToken($encadreurResponse->json('0.token'));
        $this->assertNotNull($encadreurMobileToken);
        $this->assertTrue($encadreurMobileToken->can('mobischo:mobile'));
        $this->assertFalse($encadreurMobileToken->can('ai:chat'));
        $this->assertNull($encadreurResponse->json('0.ai_token'));
    }

    public function test_legacy_admin_flag_does_not_get_an_ai_token(): void
    {
        $this->createUser([
            'code' => 'legacy-admin-001',
            'login' => 'legacy.admin',
            'account_type' => 'parent',
            'admin' => true,
            'text_password' => 'secret-admin-flag',
            'password' => bcrypt('secret-admin-flag'),
            'CodeEtablissement' => 'school-a',
        ]);

        $response = $this->postJson('/api/mobile/login', [
            'action' => 'LOGIN',
            'login' => 'legacy.admin',
            'text_password' => 'secret-admin-flag',
        ])->assertOk();

        $this->assertNull($response->json('0.ai_token'));
    }

    public function test_logout_revokes_current_token_and_requires_authentication(): void
    {
        $user = $this->createUser([
            'code' => 'parent-logout',
            'login' => 'logout.demo',
            'account_type' => 'parent',
            'text_password' => 'secret-logout',
            'password' => bcrypt('secret-logout'),
            'CodeEtablissement' => 'school-a',
        ]);

        $this->postJson('/api/mobile/logout')->assertUnauthorized();

        $token = $user->createToken('mobischo-mobile', ['mobischo:mobile']);
        $this->withToken($token->plainTextToken)
            ->postJson('/api/mobile/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
