<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'current_player_id',
        'direction',
        'current_turn',
        'state'
    ];

    protected $casts = [
        'direction' => 'boolean',
        'state' => 'array',

    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function currentPlayer()
    {
        return $this->belongsTo(User::class, 'current_player_id');
    }
}
