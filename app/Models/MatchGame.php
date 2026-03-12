<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchGame extends Model
{
    protected $fillable = [
        'match_date',
        'match_time',
        'phase_id',
        'home_team_id',
        'away_team_id',
        'home_goals',
        'away_goals',
        'status'
    ];

    public function phase()
    {
        return $this->belongsTo(Phase::class);
    }

    public function homeTeam()
    {
        return $this->belongsTo(Team::class,'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class,'away_team_id');
    }

    public function goals()
    {
        return $this->hasMany(Goal::class);
    }
}
