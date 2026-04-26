<?php

namespace App\Models;

use CodeIgniter\Model;

class TournamentParticipantModel extends Model
{
    protected $table            = 'tournament_participants';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'tournament_id', 'user_id', 'team_name', 'in_game_name', 'whatsapp', 'status'
    ];
}