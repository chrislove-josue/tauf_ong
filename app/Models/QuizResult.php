<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'score', 'total', 'answers', 'ip_address'])]
class QuizResult extends Model
{
    protected function casts(): array
    {
        return ['answers' => 'array'];
    }

    public function percentage(): int
    {
        return $this->total > 0 ? (int) round($this->score / $this->total * 100) : 0;
    }
}
