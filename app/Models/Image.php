<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Image extends Model
{

    use HasFactory;

    protected $fillable = ['avatar_id', 'name', 'path', 'type', 'sort_order'];

    protected $appends = ['url'];

    public function getUrlAttribute(): ?string
    {
        return $this->path ?  asset($this->path) : null;
    }
}
