<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'category', 'price'])]
class Product extends Model
{
    public function priceLabel(): string
    {
        return number_format($this->price, 0, ',', ' ').' ₽';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
