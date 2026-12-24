<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'address', 'phone', 'email', 'website'])]
class Publisher extends Model
{
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
