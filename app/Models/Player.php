<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'age',
        'jersey_number',
        'position',
        'team_id'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

}
