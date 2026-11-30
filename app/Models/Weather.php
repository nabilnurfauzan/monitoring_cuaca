<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Weather extends Model
{
    use HasFactory;

    protected $table = 'weathers';

    protected $fillable = [
        'location',
        'temperature',
        'humidity',
        'wind_speed',
        'condition',
        'recorded_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'temperature' => 'float',
        'humidity'    => 'integer',
        'wind_speed'  => 'float',
    ];

    // Daftar kondisi cuaca yang tersedia (dipakai di form & badge warna)
    public static function conditions(): array
    {
        return ['Cerah', 'Berawan', 'Hujan Ringan', 'Hujan Lebat', 'Badai', 'Kabut'];
    }

    public function conditionBadgeClass(): string
    {
        return match ($this->condition) {
            'Cerah'        => 'bg-warning text-dark',
            'Berawan'      => 'bg-secondary',
            'Hujan Ringan' => 'bg-info text-dark',
            'Hujan Lebat'  => 'bg-primary',
            'Badai'        => 'bg-danger',
            'Kabut'        => 'bg-light text-dark border',
            default        => 'bg-secondary',
        };
    }
}
