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
        return $this->belongsToMany(User::class, 'game_user', 'game_id', 'user_id');
    }

    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }    
    
}
