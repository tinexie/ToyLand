<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'quantity', 'total', 'date', 'address', 'payment', 'status_id'])]
class Order extends Model
{
    public const MAX_QUANTITY = 10;

    public const PAYMENTS = ['Наличными курьеру', 'Банковской картой курьеру', 'Онлайн на сайте'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function totalLabel(): string
    {
        return number_format($this->total, 0, ',', ' ').' ₽';
    }
}
