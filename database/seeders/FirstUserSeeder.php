<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Industry;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FirstUserSeeder extends Seeder
{
    /**
     * Seed the initial user and their organisation.
     *
     * Idempotent: the user is matched on email and the organisation is only
     * provisioned once, so the seeder can be re-run safely.
     */
    public function run(): void
    {
        $country = Country::where('name', 'Kenya')->first();

        $user = User::firstOrCreate(
            ['email' => 'jon@doe.com'],
            [
                'name' => 'Jon Doe',
                'phone' => $country ? '+'.$country->phone_code.'712345678' : '+254712345678',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        if ($user->ownedOrganisations()->where('name', 'Acme Corp')->exists()) {
            return;
        }

        $industry = Industry::where('name', 'Professional & Consulting Services')->first();

        Organisation::createForOwner($user, 'Acme Corp', [
            'industry_id' => $industry?->id,
            'country_id' => $country?->id,
            'phone' => $country ? '+'.$country->phone_code.'712345678' : '+254712345678',
            'email' => $user->email,
        ]);
    }
}
