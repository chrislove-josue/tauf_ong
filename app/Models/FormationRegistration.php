<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['formation_id', 'name', 'prenoms', 'email', 'phone', 'status', 'ip_address'])]
class FormationRegistration extends Model
{
    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }
}
