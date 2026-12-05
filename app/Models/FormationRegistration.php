<?php

namespace App\Models;

use App\Models\Concerns\HasPayment;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'formation_id', 'name', 'prenoms', 'email', 'phone', 'status', 'ip_address',
    'payment_method', 'payment_reference', 'payment_proof', 'payment_status', 'amount', 'paid_at',
])]
class FormationRegistration extends Model
{
    use HasPayment;

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }
}
