<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Step extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'application_id', 'stage_id', 'title', 'description', 'planned_end_date',
        'actual_end_date', 'cost', 'result_photo_urls', 'revision_reason', 'updated_at',
    ];
    protected $casts = [
        'planned_end_date' => 'date', 'actual_end_date' => 'date',
        'result_photo_urls' => 'array', 'cost' => 'decimal:2', 'updated_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}
