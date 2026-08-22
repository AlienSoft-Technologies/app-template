<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Seed the reference list of payment methods.
     *
     * Idempotent: each method is matched on its code so the seeder can be re-run
     * safely without creating duplicates. The status is left to the column
     * default (active) so re-running never clobbers a manually changed status.
     */
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Cheque Deposit Slip',
                'code' => 'CHEQUE',
                'description' => 'Payments made by cheque.',
                'transaction_number_regex' => '^\d{6}$',
                'has_cancellation_fee' => true,
                'proof_of_payment_type' => 'document',
            ],
            [
                'name' => 'Mpesa',
                'code' => 'MPESA',
                'description' => 'Payments made via Mpesa.',
                'transaction_number_regex' => '^[A-Z0-9]{10}$',
                'proof_of_payment_type' => 'message',
            ],
            [
                'name' => 'ETF',
                'code' => 'ETF',
                'description' => 'Payments made via electronic funds transfer.',
                'transaction_number_regex' => '^\d{2}/\d{2}/\d{4}$',
                'proof_of_payment_type' => 'document',
            ],
            [
                'name' => 'RTGS',
                'code' => 'RTGS',
                'description' => 'Payments made via RTGS.',
                'transaction_number_regex' => '^\d{2}/\d{2}/\d{4}$',
                'proof_of_payment_type' => 'document',
            ],
            [
                'name' => 'Cash Deposit Slip',
                'code' => 'CASH',
                'description' => 'Payments made in cash.',
                'proof_of_payment_type' => 'document',
            ],
            [
                'name' => 'Other',
                'code' => 'OTHER',
                'description' => 'Payments made in using other methods not listed.',
                'proof_of_payment_type' => 'other',
            ],
        ];

        foreach ($methods as $data) {
            PaymentMethod::updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'] ?? null,
                    'transaction_number_regex' => $data['transaction_number_regex'] ?? null,
                    'has_cancellation_fee' => $data['has_cancellation_fee'] ?? false,
                    'proof_of_payment_type' => $data['proof_of_payment_type'],
                ],
            );
        }
    }
}
