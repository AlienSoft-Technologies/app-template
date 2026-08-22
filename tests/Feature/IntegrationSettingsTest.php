<?php

use App\Enums\IntegrationStatus;
use App\Livewire\Organisations\IntegrationSettings;
use App\Models\Organisation;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
});

it('provisions the default integrations for a new organisation', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    expect($organisation->integrations()->pluck('name'))
        ->toContain('WhatsApp Business API', "SMS (Africa's Talking)", 'Email (SendGrid)')
        ->and($organisation->integrations()->where('status', IntegrationStatus::NotConnected)->count())->toBe(3);
});

it('renders the integrations settings page for the owner', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    $this->actingAs($owner)
        ->get(route('organisation.settings.integrations', $organisation))
        ->assertOk()
        ->assertSee('Integrations')
        ->assertSee('Communication Channels')
        ->assertSee('WhatsApp Business API')
        ->assertSee('Connect');
});

it('forbids a member without update permission from the integrations page', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    $member = User::factory()->create(['current_organisation_id' => $organisation->id]);
    $organisation->members()->attach($member);
    setPermissionsTeamId($organisation->getKey());
    $member->assignRole('Viewer');

    $this->actingAs($member)
        ->get(route('organisation.settings.integrations', $organisation))
        ->assertForbidden();
});

it('connects an integration and opens the configure modal', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');
    $integration = $organisation->integrations()->where('name', 'Email (SendGrid)')->firstOrFail();

    Livewire::actingAs($owner)
        ->test(IntegrationSettings::class, ['organisation' => $organisation])
        ->call('connect', $integration->getKey())
        ->assertSet('configuringId', $integration->getKey())
        ->assertDispatched('modal-show', name: 'configure-integration');

    expect($integration->refresh()->status)->toBe(IntegrationStatus::Connected);
});

it('pauses and disconnects a connected integration', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');
    $integration = $organisation->integrations()->firstOrFail();
    $integration->update(['status' => IntegrationStatus::Connected]);

    $component = Livewire::actingAs($owner)
        ->test(IntegrationSettings::class, ['organisation' => $organisation])
        ->call('pause', $integration->getKey());

    expect($integration->refresh()->status)->toBe(IntegrationStatus::Paused);

    $component->call('disconnect', $integration->getKey());

    expect($integration->refresh()->status)->toBe(IntegrationStatus::NotConnected);
});

it('saves edited configuration while preserving value types', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');
    $integration = $organisation->integrations()->where('name', "SMS (Africa's Talking)")->firstOrFail();

    Livewire::actingAs($owner)
        ->test(IntegrationSettings::class, ['organisation' => $organisation])
        ->call('configure', $integration->getKey())
        ->set('form.username', 'acme')
        ->set('form.api_key', 'atsk_live_123')
        ->set('form.sandbox', false)
        ->call('saveConfig')
        ->assertHasNoErrors();

    $config = $integration->refresh()->config;

    expect($config['username'])->toBe('acme')
        ->and($config['api_key'])->toBe('atsk_live_123')
        ->and($config['sandbox'])->toBeFalse();
});

it('filters integrations by status', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');
    $organisation->integrations()->where('name', 'Email (SendGrid)')->update(['status' => IntegrationStatus::Connected]);

    Livewire::actingAs($owner)
        ->test(IntegrationSettings::class, ['organisation' => $organisation])
        ->set('statusFilter', 'connected')
        ->assertSee('Email (SendGrid)')
        ->assertDontSee('WhatsApp Business API');
});

it('searches integrations by name', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    Livewire::actingAs($owner)
        ->test(IntegrationSettings::class, ['organisation' => $organisation])
        ->set('search', 'WhatsApp')
        ->assertSee('WhatsApp Business API')
        ->assertDontSee('SendGrid');
});
