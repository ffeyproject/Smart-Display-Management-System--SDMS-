<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    protected $fillable = ['name', 'description', 'loop', 'status'];

    public function items()
    {
        return $this->hasMany(PlaylistItem::class)->orderBy('sequence');
    }

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}
