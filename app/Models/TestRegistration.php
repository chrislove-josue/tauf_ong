<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'prenoms', 'departement', 'commune', 'email', 'phone', 'school', 'level', 'status', 'ip_address'])]
class TestRegistration extends Model
{
    //
}
