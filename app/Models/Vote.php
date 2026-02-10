<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = ['voter_id', 'candidate_id'];

    public function voter()
    {
        return $this->belongsTo(Voter::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function voterable()
    {
        return $this->morphTo();
    }
    
    
    
    
    
}
