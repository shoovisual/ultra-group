<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductView extends Model
{
    protected $fillable = ['product_id', 'viewed_on', 'views'];

    protected function casts(): array
    {
        return [
            'viewed_on' => 'date',
            'views' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Count one view per browser session per day. */
    public static function record(int $productId): void
    {
        $today = now()->toDateString();
        $key = 'product_viewed.'.$productId;

        if (session($key) === $today) {
            return;
        }

        session([$key => $today]);

        $row = static::query()->firstOrCreate(
            ['product_id' => $productId, 'viewed_on' => $today],
            ['views' => 0],
        );

        $row->increment('views');
    }
}
