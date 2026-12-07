<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'clock_in_time',
        'clock_out_time',
    ];

    
    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    
    public function getDailyStatusAttribute(): string
    {
        return $this->clock_out_time ? 'completed' : 'clocked_in';
    }

    public function getIsCompleteAttribute(): bool
    {
        return filled($this->clock_out_time);
    }

    
    public function getDurationAttribute(): ?string
    {
        if (blank($this->clock_out_time)) {
            return null;
        }

        $in = strtotime((string) $this->clock_in_time);
        $out = strtotime((string) $this->clock_out_time);

        if ($in === false || $out === false || $out < $in) {
            return null;
        }

        $minutes = intdiv($out - $in, 60);

        return sprintf('%dh %02dm', intdiv($minutes, 60), $minutes % 60);
    }
}
