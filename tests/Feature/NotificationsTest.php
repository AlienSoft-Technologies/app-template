<?php

use App\Data\NotificationData;
use App\Enums\NotificationCategory;
use App\Livewire\Notifications\NotificationBell;
use App\Livewire\Notifications\NotificationsPanel;
use App\Models\Organisation;
use App\Models\User;
use App\Notifications\TestNotification;
use Livewire\Livewire;

/**
 * Send a notification to a user, optionally scoped to an organisation.
 */
function notify(User $user, string $title, ?Organisation $organisation = null, ?string $url = null): void
{
    $user->notify(new TestNotification(
        new NotificationData(
            title: $title,
            message: 'Body for '.$title,
            category: NotificationCategory::General,
            url: $url,
        ),
        organisationId: $organisation?->getKey(),
    ));
}

it('seeds two notifications through the command', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    $this->artisan('notifications:seed-test', ['email' => $user->email])
        ->assertSuccessful();

    expect($user->notifications()->count())->toBe(2)
        ->and($user->notifications()->whereNotNull('organisation_id')->count())->toBe(1)
        ->and($user->notifications()->whereNull('organisation_id')->count())->toBe(1);
});

it('stores the organisation id as a column, not in the payload', function () {
    $user = User::factory()->create();
    $organisation = Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'Org scoped', $organisation);

    $notification = $user->notifications()->first();

    expect($notification->organisation_id)->toBe($organisation->id)
        ->and($notification->data)->not->toHaveKey('organisation_id');
});

it('counts unread notifications on the bell', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'One');
    notify($user, 'Two');

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->assertSee('One')
        ->assertSee('Two');

    expect($user->unreadNotifications()->count())->toBe(2);
});

it('only shows unread notifications in the bell dropdown', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'Still unread');
    notify($user, 'Already read');
    $user->notifications()->firstWhere('data->title', 'Already read')->markAsRead();

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->assertSee('Still unread')
        ->assertDontSee('Already read');
});

it('filters notifications by the organisation and personal tabs', function () {
    $user = User::factory()->create();
    $organisation = Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'Org notification', $organisation);
    notify($user, 'Personal notification');

    // Organisation tab only shows the org-scoped one.
    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->call('setTab', 'organisation')
        ->assertSee('Org notification')
        ->assertDontSee('Personal notification');

    // Personal tab only shows the unscoped one.
    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->call('setTab', 'personal')
        ->assertSee('Personal notification')
        ->assertDontSee('Org notification');
});

it('marks a single notification as read via the x button', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'Read me');
    $id = $user->notifications()->first()->id;

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->call('markRead', $id);

    expect($user->notifications()->first()->read_at)->not->toBeNull();
});

it('renders a notification with a url as a link to that resource', function () {
    $user = User::factory()->create();
    $organisation = Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'Go somewhere', $organisation, '/acme/dashboard');

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->assertSeeHtml('href="'.url('/acme/dashboard').'"')
        ->assertSeeHtml('wire:navigate');
});

it('renders a notification without a url as a non-navigating row', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'No link', null, null);

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->assertSee('No link')
        ->assertDontSeeHtml('wire:navigate');
});

it('clears all notifications', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'One');
    notify($user, 'Two');

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->call('clearAll');

    expect($user->unreadNotifications()->count())->toBe(0);
});

it('searches and filters unread in the full panel', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    notify($user, 'Invoice reminder');
    notify($user, 'Weekly digest');

    // Search narrows the list.
    Livewire::actingAs($user)
        ->test(NotificationsPanel::class)
        ->set('search', 'Invoice')
        ->assertSee('Invoice reminder')
        ->assertDontSee('Weekly digest');

    // Marking one read and filtering to unread hides it.
    $first = $user->notifications()->first();
    $first->markAsRead();

    Livewire::actingAs($user)
        ->test(NotificationsPanel::class)
        ->set('unreadOnly', true)
        ->assertDontSee($first->data['title']);
});

it('opens the full panel when the bell dispatches the event', function () {
    $user = User::factory()->create();
    Organisation::createForOwner($user, 'Acme Collections');

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->call('viewAll')
        ->assertDispatched('open-notifications-panel');
});
