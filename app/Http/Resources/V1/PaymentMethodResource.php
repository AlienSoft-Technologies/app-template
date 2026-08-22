<?php

namespace App\Http\Resources\V1;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PaymentMethod
 */
class PaymentMethodResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'transaction_number_regex' => $this->transaction_number_regex,
            'has_cancellation_fee' => $this->has_cancellation_fee,
            'proof_of_payment_type' => $this->proof_of_payment_type->get(),
            'status' => $this->status->get(),
            'created_at' => $this->created_at,
        ];
    }
}
