<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'device_group_id',
        'playlist_id',
        'layout_id',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'repeat_day',
        'priority',
        'status'
    ];

    public function group()
    {
        return $this->belongsTo(DeviceGroup::class, 'device_group_id');
    }

    public function playlist()
    {
        return $this->belongsTo(Playlist::class);
    }

    public function layout()
    {
        return $this->belongsTo(Layout::class);
    }
}
