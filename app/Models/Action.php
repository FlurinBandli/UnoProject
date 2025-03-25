<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    use HasFactory;

    protected $fillable = ['action_name']; 
    public $timestamps = false;
    public function cards()
    {
        return $this->belongsToMany(Card::class, 'card_action');
    }
}
