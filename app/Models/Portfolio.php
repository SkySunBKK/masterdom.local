<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    public $timestamps = false;
    protected $fillable = ['profile_id', 'image_url', 'description', 'created_at'];
}
