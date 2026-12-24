<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title'])]
class Status extends Model
{
    public const TITLES = ['новый', 'собран', 'доставлен', 'отменён'];

    public const NEW = 'новый';

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
