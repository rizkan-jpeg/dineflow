<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const TYPES = ['pickup' => 'Ambil sendiri', 'dine_in' => 'Makan di tempat'];
    public const STATUSES = ['received' => 'Diterima', 'cooking' => 'Dimasak', 'ready' => 'Siap', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
    public const FLOW = ['received' => 'cooking', 'cooking' => 'ready', 'ready' => 'completed'];
    public const TONES = ['received' => 'neutral', 'cooking' => 'warn', 'ready' => 'brand', 'completed' => 'ok', 'cancelled' => 'danger'];
    public const METHODS = ['qris' => 'QRIS', 'ewallet' => 'E-wallet', 'card' => 'Kartu debit'];
    public const SERVICE_RATE = 0.05;

    protected $fillable = ['user_id', 'type', 'pickup_time', 'note', 'subtotal', 'service', 'total', 'payment_method', 'status', 'created_at', 'updated_at'];

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            do {
                $o->code = 'DF-'.Str::upper(Str::random(5));
            } while (static::where('code', $o->code)->exists());
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
