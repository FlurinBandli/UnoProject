<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = ['avatar_id', 'name', 'path', 'type', 'sort_order'];

    protected $appends = ['url'];

    public function getUrlAttribute(): ?string
    {
        return $this->path ?  asset($this->path) : null;
    }
}
