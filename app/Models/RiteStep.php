<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiteStep extends Model
{
    protected $table = 'rite_steps';

    protected $fillable = ['rite_name', 'journey', 'rite_day', 'done_on', 'completed', 'group_name', 'coach_note'];

    protected $casts = ['done_on' => 'date', 'completed' => 'boolean'];
}
