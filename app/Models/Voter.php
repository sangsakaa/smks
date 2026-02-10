<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    protected $table = 'voters';

    protected $fillable = [
        'voterable_id',
        'voterable_type',
        'has_voted',
    ];

    public function voterable()
    {
        return $this->morphTo();
    }

    public function vote()
    {
        return $this->hasOne(Vote::class);
    }
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    
}
