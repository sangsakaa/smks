<?php

namespace App\Models;

use App\Events\ActiveActivityChanged;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'is_active'
    ];
    public function activeSession()
    {
        return $this->hasOne(ActivitySession::class)
            ->where('is_active', true);
    }

    public function sessions()
    {
        return $this->hasMany(ActivitySession::class);
    }
    public function attendances()
    {
        return $this->hasManyThrough(
            Attendance::class,
            ActivitySession::class
        );
    }
    
    public static function active()
    {
        return cache()->remember('active_activity', 60, function () {
            return self::where('is_active', 1)->first();
        });
    }
    
    protected static function booted()
    {
        static::saved(function ($activity) {
            Cache::forget('active_activity');

            if ($activity->is_active) {
                event(new ActiveActivityChanged($activity));
            }
        });
    }
}
