<?php

namespace App\Enums;

enum ProofOfPaymentType: string
{
    case Document = 'document';
    case Message = 'message';
    case Other = 'other';

    public function color(): string
    {
        return match ($this) {
            self::Document => 'primary',
            self::Message => 'info',
            self::Other => 'secondary',
        };
    }

    /**
     * @return array{value: string, color: string, label: string}
     */
    public function get(): array
    {
        return [
            'value' => $this->value,
            'color' => $this->color(),
            'label' => ucwords($this->value),
        ];
    }
}
