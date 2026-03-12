<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Standing extends Model
{
    protected $fillable = [
        'team_tournament_id',
        'played',
        'wins',
        'draws',
        'losses',
        'goals_for',
        'goals_against',
        'points'
    ];

    public function teamTournament()
    {
        return $this->belongsTo(TeamTournament::class);
    }
}
