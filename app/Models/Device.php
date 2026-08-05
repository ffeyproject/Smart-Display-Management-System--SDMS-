<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'device_group_id',
        'layout_id',
        'playlist_id',
        'device_name',
        'device_code',
        'ip_address',
        'status',
        'last_online'
    ];

    protected $casts = [
        'last_online' => 'datetime',
    ];

    public function group()
    {
        return $this->belongsTo(DeviceGroup::class, 'device_group_id');
    }

    public function layout()
    {
        return $this->belongsTo(Layout::class);
    }

    public function playlist()
    {
        return $this->belongsTo(Playlist::class);
    }

    public function logs()
    {
        return $this->hasMany(DeviceLog::class);
    }
}
