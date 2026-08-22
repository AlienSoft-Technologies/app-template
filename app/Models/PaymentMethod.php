<?php

namespace App\Models;

use App\Enums\ProofOfPaymentType;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property string|null $transaction_number_regex
 * @property bool $has_cancellation_fee
 * @property ProofOfPaymentType $proof_of_payment_type
 * @property Status $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class PaymentMethod extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'transaction_number_regex',
        'has_cancellation_fee',
        'proof_of_payment_type',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'has_cancellation_fee' => 'boolean',
            'proof_of_payment_type' => ProofOfPaymentType::class,
            'status' => Status::class,
        ];
    }
}
