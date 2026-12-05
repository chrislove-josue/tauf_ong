<?php

namespace App\Models\Concerns;

trait HasPayment
{
    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'moov' => 'Moov Money',
            'mtn' => 'MTN Mobile Money',
            'celtiis' => 'Celtiis',
            default => $this->payment_method ?: '—',
        };
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'paye' => 'Confirmé',
            'rejete' => 'Rejeté',
            'sans_paiement' => 'Sans paiement',
            default => 'En attente',
        };
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paye';
    }
}
