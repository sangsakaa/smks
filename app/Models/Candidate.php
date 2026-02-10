<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'election_period_id',   // 🔥 WAJIB ADA
        'candidateable_id',
        'candidateable_type',
        'vision',
        'mission',
    ];



    public function candidateable()
    {
        return $this->morphTo();
    }
    public function candidates()
    {
        return $this->morphMany(Candidate::class, 'candidateable');
    }
    


    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
    public function electionPeriod()
    {
        return $this->belongsTo(ElectionPeriod::class);
    }
}
