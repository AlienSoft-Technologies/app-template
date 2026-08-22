<?php

namespace Database\Seeders;

use App\Models\Organisation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            CountrySeeder::class,
            IndustrySeeder::class,
            CurrencySeeder::class,
            PaymentMethodSeeder::class,
        ]);

        // if (app()->environment('testing')) {
        //     $owner = User::factory()->create([
        //         'name' => 'Test User',
        //         'email' => 'test@example.com',
        //     ]);

        //     Organisation::createForOwner($owner, 'Wegon AI Demo');
        // }

        if (! app()->environment('production')) {
            $this->call(FirstUserSeeder::class);
        }

        // Backfill default integrations for any organisations that predate the
        // auto-provisioning in Organisation::createForOwner. Idempotent.
        $this->call(IntegrationSeeder::class);
    }
}
