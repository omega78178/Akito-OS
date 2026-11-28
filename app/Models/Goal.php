<?php

namespace App\Models;

use Database\Factories\GoalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Goal extends Model
{
    /** @use HasFactory<GoalFactory> */
    use HasFactory;
    protected $fillable = [
        'area',
        'title',
        'target_value',
        'current_value',
        'unit',
        'deadline',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    /** Voortgang in procenten (0-100) */
    public function progress(): int
    {
        if (! $this->target_value) {
            return 0;
        }

        return (int) min(100, round($this->current_value / $this->target_value * 100));
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
