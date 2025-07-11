<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HouseRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'identifier',
        'name_en',
        'name_de',
        'description_en',
        'description_de',
        'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    protected $attributes = [
        'enabled' => false,
    ];

    public $timestamps = false;
}
