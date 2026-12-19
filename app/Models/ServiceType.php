<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    public $timestamps = false;
    protected $fillable = ['subcategory_id', 'name', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
