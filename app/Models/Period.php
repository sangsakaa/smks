<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $fillable = [
        'name',
        'semester',
        'academic_year',
        'start_date',
        'end_date',
    ];
    protected static function booted()
    {
        static::updating(function ($period) {
            if ($period->is_active == 1) {
                \App\Models\Period::where('id', '!=', $period->id)
                    ->update(['is_active' => 0]);
            }
        });
    }
    public static function active()
    {
        return self::where('is_active', true)->first();
    }
}
