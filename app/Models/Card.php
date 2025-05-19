<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_id',
        'color_id',
    ];
    public $timestamps = false;
    public function action()
    {
        return $this->belongsToMany(Action::class, 'card_action');
    }
    public function color()
    {
        return $this->belongsTo(Color::class);
    }
    public function picture()
    {
        return $this->belongsTo(Picture::class);
    }
}
