<?php

namespace App\Models;

use App\Models\Traits\BelongsToMess;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory, BelongsToMess;

    protected $fillable = [
        'mess_id',
        'item_name',
        'unit',
        'current_stock',
        'min_alert_stock',
        'last_restocked_date',
        'notes',
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'min_alert_stock' => 'decimal:2',
        'last_restocked_date' => 'date',
    ];

    public function isLowStock(): bool
    {
        return (float) $this->current_stock <= (float) $this->min_alert_stock;
    }
}
