<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'prenoms', 'departement', 'commune', 'school', 'email', 'phone', 'level', 'status', 'ip_address'])]
class DicteeRegistration extends Model
{
    //
}
