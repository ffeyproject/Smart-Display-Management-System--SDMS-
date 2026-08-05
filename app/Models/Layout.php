<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layout extends Model
{
    protected $fillable = ['name', 'json_layout', 'background', 'status'];

    protected $casts = [
        'json_layout' => 'array',
    ];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}
