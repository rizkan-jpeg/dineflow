<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    public const CATEGORIES = ['Hidangan utama', 'Sate & bakaran', 'Pendamping', 'Minuman', 'Penutup'];
    public const TAGS = ['pedas' => 'Pedas', 'vegetarian' => 'Vegetarian', 'favorit' => 'Favorit'];

    protected $fillable = ['name', 'category', 'description', 'price', 'photo', 'tags', 'is_available', 'is_signature'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean', 'is_signature' => 'boolean'];
    }

    public function orderItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeAvailable($q)
    {
        return $q->where('is_available', true);
    }

    public function tagList(): array
    {
        return array_values(array_filter(explode(',', (string) $this->tags)));
    }

    public function photoUrl(int $w = 600, int $h = 450): ?string
    {
        return $this->photo ? "https://images.unsplash.com/photo-{$this->photo}?auto=format&fit=crop&w={$w}&h={$h}&q=75" : null;
    }
}
