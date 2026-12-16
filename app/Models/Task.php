<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'titulo',
        'fecha_entrega',
        'prioridad',
        'tipo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
