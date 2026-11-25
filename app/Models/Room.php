<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $building_id
 * @property string $name
 * @property string $code
 * @property string $poli_type
 * @property int $floor
 * @property bool $is_active
 */
class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'building_id',
        'name',
        'code',
        'poli_type',
        'floor',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function equipment(): HasMany
    {
        return $this->hasMany(MedicalEquipment::class);
    }
}
