<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Reservation extends Model
{
    public const SLOTS = ['11:00', '12:00', '13:00', '17:00', '18:00', '19:00', '20:00'];
    public const STATUSES = ['confirmed' => 'Terkonfirmasi', 'seated' => 'Sudah duduk', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'no_show' => 'Tidak datang'];
    public const TONES = ['confirmed' => 'brand', 'seated' => 'warn', 'completed' => 'ok', 'cancelled' => 'neutral', 'no_show' => 'danger'];
    /** Statuses that occupy the table for the slot. */
    public const ACTIVE = ['confirmed', 'seated'];

    protected $fillable = ['user_id', 'dining_table_id', 'date', 'time', 'party_size', 'note', 'status', 'created_at'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    protected static function booted(): void
    {
        static::creating(function (Reservation $r) {
            do {
                $r->code = 'RSV-'.Str::upper(Str::random(5));
            } while (static::where('code', $r->code)->exists());
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class, 'dining_table_id');
    }

    public function startsAt(): Carbon
    {
        return $this->date->copy()->setTimeFromTimeString($this->time);
    }

    /** Smallest free table that fits the party, or null. */
    public static function findTable(string $date, string $time, int $party): ?DiningTable
    {
        $taken = static::whereDate('date', $date)->where('time', $time)->whereIn('status', self::ACTIVE)->pluck('dining_table_id');

        return DiningTable::where('capacity', '>=', $party)->whereNotIn('id', $taken)->orderBy('capacity')->orderBy('id')->first();
    }
}
