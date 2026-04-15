<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'serial_number', 'status', 'employee_id'];

    protected $casts = [
        'employee_id' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isDamaged(): bool
    {
        return $this->status === 'damaged';
    }
}
