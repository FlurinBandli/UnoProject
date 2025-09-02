<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = ['bild_value'];
    public $timestamps = false;
    public function cards()
    {
        return $this->hasMany(Card::class);
    }
}
