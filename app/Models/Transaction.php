<?php

namespace App\Models;

use App\Casts\MoneyCast;
use App\TransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['amount', 'type', 'category_id', 'description'];

    protected $dateFormat = "Y-m-d\TH:i:s";

    protected function casts(): array
    {
        return [
            'amount' => MoneyCast::class,
            'type' => TransactionType::class,
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
