<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamTournament extends Model
{
    protected $table = 'team_tournament';

    protected $fillable = [
        'team_id',
        'tournament_id'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function standing()
    {
        return $this->hasOne(Standing::class);
    }
}
