<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'executor_id', 'service_type_id', 'description', 'min_price',
        'unit', 'image_url', 'is_active', 'moderation_status',
    ];
    protected $casts = ['is_active' => 'boolean', 'min_price' => 'decimal:2'];

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }
}
