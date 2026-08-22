<?php

namespace App\Actions\Integrations;

use App\Enums\IntegrationStatus;
use App\Models\Organisation;

/**
 * Provisions the default set of third-party integrations for an organisation.
 *
 * Idempotent: each integration is matched on (organisation, name) so it can be
 * run when an organisation is created and re-run safely from a seeder without
 * creating duplicates. Only the presentational metadata is refreshed on re-run
 * — a member's saved config and connection status are left untouched.
 */
class ProvisionOrganisationIntegrationsAction
{
    private Organisation $organisation;

    public function handle(Organisation $organisation): void
    {

        $this->organisation = $organisation;

        foreach ($this->defaults() as $definition) {
            $integration = $organisation->integrations()->firstOrNew(['name' => $definition['name']]);

            // Presentational metadata is always refreshed so copy tweaks land.
            $integration->fill([
                'category' => $definition['category'],
                'icon' => $definition['icon'],
                'description' => $definition['description'],
                'support_meta' => $definition['support_meta'],
            ]);

            // Config and status are only seeded on first creation, leaving a
            // member's saved credentials and connection state untouched.
            if (! $integration->exists) {
                $integration->config = $definition['config'];
                $integration->status = $this->initialStatus();
            }

            $integration->save();
        }
    }

    /**
     * The catalogue of integrations every organisation starts with.
     *
     * @return array<int, array<string, mixed>>
     */
    public function defaults(): array
    {
        return [
            [
                'name' => 'WhatsApp Business API',
                'category' => 'Communication Channels',
                'icon' => 'images/integrations/whatsapp.png',
                'description' => 'Send automated messages & notifications',
                'support_meta' => 'Create credentials in the '
                    .'<a href="https://developers.facebook.com/docs/whatsapp/cloud-api" target="_blank" rel="noopener">WhatsApp Cloud API</a> '
                    .'dashboard. You will need the phone number ID and a permanent access token.',
                'config' => [
                    'phone_number_id' => '',
                    'business_account_id' => '',
                    'access_token' => '',
                    'sandbox' => true,
                ],
            ],
            [
                'name' => "SMS (Africa's Talking)",
                'category' => 'Communication Channels',
                'icon' => 'images/integrations/sms.png',
                'description' => 'Bulk SMS for payment reminders',
                'support_meta' => 'Find your API key and username in the '
                    .'<a href="https://account.africastalking.com/apps/sandbox/settings/key" target="_blank" rel="noopener">Africa&rsquo;s Talking dashboard</a>. '
                    .'Use username <code>sandbox</code> while testing.',
                'config' => [
                    'username' => '',
                    'api_key' => '',
                    'sender_id' => '',
                    'sandbox' => true,
                ],
            ],
            [
                'name' => 'Email (SendGrid)',
                'category' => 'Communication Channels',
                'icon' => 'images/integrations/email.png',
                'description' => 'Transactional email delivery',
                'support_meta' => 'Generate an API key under '
                    .'<a href="https://app.sendgrid.com/settings/api_keys" target="_blank" rel="noopener">SendGrid &rsaquo; Settings &rsaquo; API Keys</a>. '
                    .'The sender email must be a verified sender or authenticated domain.',
                'config' => [
                    'api_key' => '',
                    'from_email' => '',
                    'reply_to_email' => $this->organisation->reply_to_email ?? $this->organisation->email,
                    'sender_name' => $this->organisation->sender_name ?? $this->organisation->name,
                    'sandbox' => true,
                ],
            ],
        ];
    }

    /**
     * The status a freshly provisioned integration starts in.
     */
    protected function initialStatus(): IntegrationStatus
    {
        return IntegrationStatus::NotConnected;
    }
}
