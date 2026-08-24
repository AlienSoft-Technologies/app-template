<?php

use App\Livewire\Settings\Security;
use App\Models\Organisation;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
});

it('issues an API token for valid credentials', function () {
    $user = User::factory()->create([
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/v1/tokens', [
        'email' => $user->email,
        'password' => 'password',
        'device_name' => 'Test Device',
    ]);

    $response->assertCreated()->assertJsonStructure(['data' => ['message', 'token']]);

    expect($user->tokens()->count())->toBe(1);
});

it('logs in through the documented API route', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->postJson('/api/v1/login', [
        'email' => $user->email,
        'password' => 'password',
        'device_name' => 'Documented client',
    ])->assertCreated()->assertJsonStructure(['data' => ['message', 'token']]);
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create([
        'password' => 'password',
    ]);

    $this->postJson('/api/v1/tokens', [
        'email' => $user->email,
        'password' => 'wrong-password',
        'device_name' => 'Test Device',
    ])->assertStatus(422);
});

it('allows an authenticated token to reach the user endpoint', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Device')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/user')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email);
});

it('returns the authenticated profile through the documented API route', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Device')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/profile')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email);
});

it('blocks the user endpoint without a token', function () {
    $this->getJson('/api/v1/user')->assertUnauthorized();
});

it('lists the organisations the authenticated user belongs to', function () {
    $user = User::factory()->create();
    $organisation = Organisation::createForOwner($user, 'Acme Collections');
    Organisation::createForOwner(User::factory()->create(), 'Other Org');

    $token = $user->createToken('Test Device')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/v1/organisations')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Acme Collections')
        ->assertJsonPath('data.0.is_owner', true);
});

it('logs out the current API client', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Device')->plainTextToken;

    $this->withToken($token)->deleteJson('/api/v1/logout')->assertNoContent();

    expect($user->fresh()->tokens()->count())->toBe(0);
});

it('renders the public API documentation', function () {
    $this->get('/docs')
        ->assertOk()
        ->assertSee('AlienSoft REST API')
        ->assertSee('Authentication')
        ->assertSee('List organisations');
});

it('renders a route-level API documentation page', function () {
    $this->get('/docs/logout')
        ->assertOk()
        ->assertSee('Logout all clients')
        ->assertSee('/api/v1/logout-all');
});

it('downloads the Postman collection', function () {
    $this->get('/docs/postman')
        ->assertOk()
        ->assertDownload('aliensoft-api-v1.postman_collection.json');
});

it('logs out every API client for the authenticated user', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Current device')->plainTextToken;
    $user->createToken('Other device');

    $this->withToken($token)->deleteJson('/api/v1/logout-all')->assertNoContent();

    expect($user->fresh()->tokens()->count())->toBe(0);
});

it('creates and revokes an API token from security settings', function () {
    $user = User::factory()->create();

    $component = Livewire::actingAs($user)
        ->test(Security::class)
        ->set('tokenName', 'Accounting integration')
        ->call('createApiToken')
        ->assertHasNoErrors()
        ->assertSet('showTokenModal', true);

    expect($component->get('plainTextToken'))->not->toBeEmpty()
        ->and($user->tokens()->count())->toBe(1)
        ->and($user->tokens()->first()->token)->not->toContain($component->get('plainTextToken'));

    $tokenId = $user->tokens()->first()->getKey();

    $component->call('closeTokenModal')
        ->assertSet('plainTextToken', '')
        ->call('confirmRevokeToken', $tokenId)
        ->call('revokeApiToken')
        ->assertSet('showRevokeTokenModal', false);

    expect($user->tokens()->count())->toBe(0);
});
