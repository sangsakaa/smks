<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElectionPeriod extends Model
{
    protected $fillable = ['name', 'year_start', 'year_end', 'is_active'];

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}
