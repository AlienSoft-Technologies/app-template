<?php

namespace Database\Seeders;

use App\Actions\Integrations\ProvisionOrganisationIntegrationsAction;
use App\Models\Organisation;
use Illuminate\Database\Seeder;

class IntegrationSeeder extends Seeder
{
    /**
     * Provision the default integration catalogue (WhatsApp, SMS via Africa's
     * Talking and email via SendGrid) for every organisation.
     *
     * Idempotent: the provisioning action matches on (organisation, name), so
     * re-running never duplicates rows or clobbers saved config.
     */
    public function run(): void
    {
        $provision = app(ProvisionOrganisationIntegrationsAction::class);

        Organisation::query()->each(fn (Organisation $organisation) => $provision->handle($organisation));
    }
}
