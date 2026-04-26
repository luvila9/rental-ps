<?php

namespace App\Models;

use CodeIgniter\Model;

class TournamentMatchModel extends Model
{
    protected $table            = 'tournament_matches';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'tournament_id', 'round', 'match_number', 
        'player1_id', 'player2_id', 'winner_id', 
        'score1', 'score2', 'status'
    ];
}