<?php

namespace App\Models;

use Database\Factories\AppleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Apple extends Model
{
    /** @use HasFactory<AppleFactory> */
    use HasFactory;

    public const COLORS = ['green', 'red', 'yellow'];

    public const CREATE_COUNT_MAX = 10;

    public const FALL_COUNT_MAX = 5;

    private $goodHours = 5;

    #[Override]
    protected function casts(): array
    {
        return [
            'grow_up' => 'datetime',
            'fall' => 'datetime',
            'eat_percent' => 'decimal:2',
            'color' => 'string:255',
        ];
    }

    public function scopeId($query, $id)
    {
        return $query->where('id', $id);
    }

    public function scopeGrowUp($query, $grow_up)
    {
        return $query->where('grow_up', $grow_up);
    }

    public function scopeFall($query, $fall)
    {
        return $query->where('fall', $fall);
    }

    public function scopeEatPercent($query, $eat_percent)
    {
        return $query->where('eat_percent', $eat_percent);
    }

    public function scopeColor($query, $color)
    {
        return $query->when($color, function ($query, $color) {
            return $query->where('color', 'like', '%'.$color.'%');
        });
    }

    public function checkIfBed(int $id): bool
    {
        $apple = self::query()->findOrFail($id);

        return $apple->fall !== null && $apple->fall->lessThanOrEqualTo(now()->subHours($this->goodHours));
    }

    public function checkIfBedText(int $id): string
    {
        if ($this->checkIfBed($id)) {
            return 'Испорчено';
        }

        return 'Съедобно';
    }

    public function deleteBed(): bool
    {
        Apple::query()
            ->where('fall', '<=', now()->subHours($this->goodHours))
            ->delete();

        return true;
    }
}
