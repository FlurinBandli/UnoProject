<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_code',
        'name',
        'max_players',
        'host_id',
    ];
    public $timestamps = false;

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function games() {
        return $this->belongsToMany(Game::class);
    }

    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }    
    
}
