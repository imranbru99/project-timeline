<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineBar extends Model
{
    protected $table = 'timeline_bars';

    protected $fillable = ['name', 'start_on', 'end_on', 'slipped'];

    protected $casts = ['start_on' => 'date', 'end_on' => 'date', 'slipped' => 'boolean'];
}
