<?php

namespace App\Models;

use App\Models\Concerns\HasPayment;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'prenoms', 'departement', 'commune', 'email', 'phone', 'school', 'level', 'status',
    'ip_address', 'registration_type', 'test_year', 'achievement', 'current_activity',
    'payment_method', 'payment_reference', 'payment_proof', 'payment_status', 'amount', 'paid_at',
])]
class TestRegistration extends Model
{
    use HasPayment;

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }
}
