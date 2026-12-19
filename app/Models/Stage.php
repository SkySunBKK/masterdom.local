<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    public $timestamps = false;
    protected $fillable = ['name'];

    public function steps()
    {
        return $this->hasMany(Step::class);
    }
}
