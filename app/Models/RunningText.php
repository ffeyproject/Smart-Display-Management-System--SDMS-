<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RunningText extends Model
{
    protected $fillable = ['title', 'content', 'speed', 'font_size', 'font_color', 'background_color', 'status'];
}
