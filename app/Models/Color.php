<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    use HasFactory;

    protected $fillable = ['color']; 
    public $timestamps = false;
    public function cards()
    {
        return $this->hasMany(Card::class);
    }
}
