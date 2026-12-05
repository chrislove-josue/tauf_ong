<?php

namespace App\Models;

use App\Models\Concerns\HasPayment;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'prenoms', 'departement', 'commune', 'school', 'email', 'phone', 'level', 'status',
    'ip_address', 'payment_method', 'payment_reference', 'payment_proof', 'payment_status', 'amount', 'paid_at',
])]
class DicteeRegistration extends Model
{
    use HasPayment;

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }
}
