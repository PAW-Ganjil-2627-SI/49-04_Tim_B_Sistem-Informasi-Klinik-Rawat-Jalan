<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $room_id
 * @property string $code
 * @property string $name
 * @property string $category
 * @property int $quantity
 * @property string $unit
 * @property string $condition
 * @property Carbon|null $purchased_at
 * @property string|null $notes
 */
class MedicalEquipment extends Model
{
    use HasFactory;

    protected $table = 'medical_equipment';

    protected $fillable = [
        'room_id',
        'code',
        'name',
        'category',
        'quantity',
        'unit',
        'condition',
        'purchased_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchased_at' => 'date',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
