<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'type',
        'user_id',
        'status'
    ];

    public function phases()
    {
        return $this->hasMany(Phase::class);
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_tournament');
    }

}
