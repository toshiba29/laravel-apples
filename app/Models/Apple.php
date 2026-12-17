<?php

namespace App\Models;

use DateInterval;
use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Override;

class Apple extends Model
{
    /** @use HasFactory<\Database\Factories\AppleFactory> */
    use HasFactory;

    public const COLORS = ['green', 'red', 'yellow'];
    public const CREATE_COUNT_MAX = 10;
    public const FALL_COUNT_MAX = 5;

    private $goodHours = 5;

    #[Override]
    protected function casts()
    {
        return [
            'grow_up' => 'datetime', 
            'fall' => 'datetime',
            'eat_percent' => 'decimal:2',
            'color' => 'string:255'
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
            return $query->where('color', 'like', '%' . $color . '%');
        });
    }   

    public function checkIfBed(int $id)
    {
        $apple = self::find($id);
        $dateFall = new DateTime($apple->fall);
        $dateCurrent = new DateTime('now');
        $dateCurrent->sub(new DateInterval('PT' . $this->goodHours . 'H'));
        if($dateFall <= $dateCurrent){
            return true;
        }

        return false;
    }

    

    public function checkIfBedText(int $id)
    {
        if ($this->checkIfBed($id)) {
            return 'Испорчено';
        }

        return 'Съедобно';
    }

    public function deleteBed()
    {
        $dateCurrent = new DateTime('now');
        $dateCurrent->sub(new DateInterval('PT' . $this->goodHours . 'H'));
        Apple::where('fall', '<', $dateCurrent ->format('Y-m-d H:i:s'))->delete();
        return true;
    }
}
