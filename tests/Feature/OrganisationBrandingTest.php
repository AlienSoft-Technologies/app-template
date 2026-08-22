<?php

use App\Livewire\Organisations\AiTrainingSettings;
use App\Livewire\Organisations\BrandingSettings;
use App\Models\Organisation;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
});

it('renders the branding settings page for the owner', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    $this->actingAs($owner)
        ->get(route('organisation.settings.branding', $organisation))
        ->assertOk()
        ->assertSee('Brand Identity')
        ->assertSee('Letterhead Image')
        ->assertSee('Footer Image')
        ->assertSee('Sample Preview');
});

it('renders the ai training settings page for the owner', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    $this->actingAs($owner)
        ->get(route('organisation.settings.ai-training', $organisation))
        ->assertOk()
        ->assertSee('AI Training');
});

it('forbids a member without update permission from the branding pages', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    $member = User::factory()->create(['current_organisation_id' => $organisation->id]);
    $organisation->members()->attach($member);
    setPermissionsTeamId($organisation->getKey());
    $member->assignRole('Viewer');

    $this->actingAs($member)
        ->get(route('organisation.settings.branding', $organisation))
        ->assertForbidden();

    $this->actingAs($member)
        ->get(route('organisation.settings.ai-training', $organisation))
        ->assertForbidden();
});

it('populates the branding form from the existing organisation', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections', [
        'brand_primary_color' => '#112233',
        'brand_accent_color' => '#445566',
        'sender_name' => 'Acme Collections',
        'reply_to_email' => 'collections@acme.test',
    ]);

    Livewire::actingAs($owner)
        ->test(BrandingSettings::class, ['organisation' => $organisation])
        ->assertSet('brandPrimaryColor', '#112233')
        ->assertSet('brandAccentColor', '#445566')
        ->assertSet('senderName', 'Acme Collections')
        ->assertSet('replyToEmail', 'collections@acme.test');
});

it('defaults the brand colours when the organisation has none', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    Livewire::actingAs($owner)
        ->test(BrandingSettings::class, ['organisation' => $organisation])
        ->assertSet('brandPrimaryColor', BrandingSettings::DEFAULT_PRIMARY_COLOR)
        ->assertSet('brandAccentColor', BrandingSettings::DEFAULT_ACCENT_COLOR);
});

it('saves brand colours, sender name and reply-to email', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    Livewire::actingAs($owner)
        ->test(BrandingSettings::class, ['organisation' => $organisation])
        ->set('brandPrimaryColor', '#0d2357')
        ->set('brandAccentColor', '#c9a227')
        ->set('senderName', 'AlienSoft Collections')
        ->set('replyToEmail', 'collections@aliensoft.com')
        ->call('save')
        ->assertHasNoErrors();

    $organisation->refresh();

    expect($organisation->brand_primary_color)->toBe('#0d2357')
        ->and($organisation->brand_accent_color)->toBe('#c9a227')
        ->and($organisation->sender_name)->toBe('AlienSoft Collections')
        ->and($organisation->reply_to_email)->toBe('collections@aliensoft.com');
});

it('rejects invalid colour codes and reply-to emails', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    Livewire::actingAs($owner)
        ->test(BrandingSettings::class, ['organisation' => $organisation])
        ->set('brandPrimaryColor', 'not-a-colour')
        ->set('replyToEmail', 'not-an-email')
        ->call('save')
        ->assertHasErrors(['brandPrimaryColor', 'replyToEmail']);
});

it('uploads and removes the letterhead and footer images', function () {
    Storage::fake('public');

    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    Livewire::actingAs($owner)
        ->test(BrandingSettings::class, ['organisation' => $organisation])
        ->set('letterhead', UploadedFile::fake()->image('letterhead.png', 2000, 400))
        ->set('footerImage', UploadedFile::fake()->image('footer.png', 2000, 250))
        ->call('save')
        ->assertHasNoErrors();

    $organisation->refresh();

    expect($organisation->letterhead_path)->not->toBeNull()
        ->and($organisation->footer_path)->not->toBeNull()
        ->and($organisation->letterhead_url)->toContain($organisation->letterhead_path)
        ->and($organisation->footer_url)->toContain($organisation->footer_path);

    Storage::disk('public')->assertExists($organisation->letterhead_path);
    Storage::disk('public')->assertExists($organisation->footer_path);

    [$letterheadPath, $footerPath] = [$organisation->letterhead_path, $organisation->footer_path];

    Livewire::actingAs($owner)
        ->test(BrandingSettings::class, ['organisation' => $organisation])
        ->call('removeLetterhead')
        ->call('removeFooterImage');

    $organisation->refresh();

    expect($organisation->letterhead_path)->toBeNull()
        ->and($organisation->footer_path)->toBeNull()
        ->and($organisation->letterhead_url)->toBeNull()
        ->and($organisation->footer_url)->toBeNull();

    Storage::disk('public')->assertMissing($letterheadPath);
    Storage::disk('public')->assertMissing($footerPath);
});

it('rejects a letterhead with the wrong aspect ratio', function () {
    Storage::fake('public');

    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    Livewire::actingAs($owner)
        ->test(BrandingSettings::class, ['organisation' => $organisation])
        ->set('letterhead', UploadedFile::fake()->image('letterhead.png', 500, 500))
        ->call('save')
        ->assertHasErrors(['letterhead']);
});

it('toggles ai training consent', function () {
    $owner = User::factory()->create();
    $organisation = Organisation::createForOwner($owner, 'Acme Collections');

    expect($organisation->allow_ai_training)->toBeFalse();

    Livewire::actingAs($owner)
        ->test(AiTrainingSettings::class, ['organisation' => $organisation])
        ->assertSet('allowAiTraining', false)
        ->set('allowAiTraining', true);

    expect($organisation->refresh()->allow_ai_training)->toBeTrue();

    Livewire::actingAs($owner)
        ->test(AiTrainingSettings::class, ['organisation' => $organisation])
        ->assertSet('allowAiTraining', true)
        ->set('allowAiTraining', false);

    expect($organisation->refresh()->allow_ai_training)->toBeFalse();
});
