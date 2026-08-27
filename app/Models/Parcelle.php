<?php

namespace App\Models;

use Database\Factories\ParcelleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcelle extends Model
{
    /** @use HasFactory<ParcelleFactory> */
    use HasFactory;

    public const STATUTS = [
        'en culture',
        'récoltée',
        'en jachère',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'culture',
        'superficie',
        'date_plantation',
        'statut',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'superficie' => 'decimal:2',
            'date_plantation' => 'date',
        ];
    }
}
