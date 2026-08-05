<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';
    protected $fillable = ['title', 'type', 'file_path', 'thumbnail', 'duration', 'status'];

    public function playlistItems()
    {
        return $this->hasMany(PlaylistItem::class);
    }
}
