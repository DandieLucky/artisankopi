<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class RestaurantTable extends Model
{
    use HasFactory;

    protected $table = 'restaurant_tables';

    protected $fillable = [
        'table_number',
        'name',
        'token',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($table) {
            if (empty($table->token)) {
                $table->token = Str::random(24);
            }
        });
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }

    public function getQrUrlAttribute(): string
    {
        return url('/menu?table=' . $this->token);
    }

    /**
     * True jika token meja pernah di-regenerate SETELAH standee kemungkinan
     * sudah dicetak — dipakai untuk peringatan "cetak ulang QR" di halaman print.
     * Kita tandai via updated_at token: kalau token berubah dalam 24 jam terakhir,
     * anggap standee lama berisiko mati.
     */
    public function isTokenStale(): bool
    {
        return $this->updated_at !== null
            && $this->updated_at->gt(now()->subDay())
            && $this->wasChanged('token') === false
            && $this->created_at !== null
            && $this->updated_at->ne($this->created_at);
    }
}
