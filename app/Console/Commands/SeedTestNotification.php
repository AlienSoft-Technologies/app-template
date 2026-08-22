<?php

namespace App\Console\Commands;

use App\Data\NotificationData;
use App\Enums\NotificationCategory;
use App\Models\User;
use App\Notifications\TestNotification;
use Illuminate\Console\Command;

class SeedTestNotification extends Command
{
    /**
     * @var string
     */
    protected $signature = 'notifications:seed-test {email? : Email of the user to notify (defaults to the first user)}';

    /**
     * @var string
     */
    protected $description = 'Seed two sample notifications (one organisation, one personal) for testing the notifications panel.';

    public function handle(): int
    {
        $email = $this->argument('email');

        $user = $email !== null
            ? User::query()->where('email', $email)->first()
            : User::query()->first();

        if ($user === null) {
            $this->error($email !== null
                ? "No user found with email [{$email}]."
                : 'No users found to seed notifications for.');

            return self::FAILURE;
        }

        $organisation = $user->currentOrganisation ?? $user->organisations()->first();

        // 1. Organisation-scoped notification with a resource link.
        $user->notify(new TestNotification(
            new NotificationData(
                title: __('Abud shared a new document in :project', ['project' => '#project-lyoko']),
                message: __('A new document was added to the project you follow.'),
                category: NotificationCategory::Task,
                url: $organisation !== null
                    ? route('organisation.dashboard', $organisation, absolute: false)
                    : route('dashboard', absolute: false),
                actor_name: 'Abud',
                actor_initials: 'AB',
            ),
            organisationId: $organisation?->getKey(),
        ));

        // 2. Personal notification (no organisation) nudging a security action.
        $user->notify(new TestNotification(
            new NotificationData(
                title: __('Set up two-factor authentication'),
                message: __('Add an extra layer of security to your account.'),
                category: NotificationCategory::General,
                url: route('security.edit', absolute: false),
            ),
            organisationId: null,
        ));

        $this->info("Seeded 2 test notifications for {$user->email}.");

        return self::SUCCESS;
    }
}
