<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'sort_order'];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
