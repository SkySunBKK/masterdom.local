<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Check extends Model
{
    public $timestamps = false;
    protected $fillable = ['profile_id', 'user_id', 'check_status_id', 'decision', 'reason', 'check_date'];
}
