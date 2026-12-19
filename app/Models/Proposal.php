<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'application_id', 'executor_id', 'total_cost', 'estimated_duration',
        'work_description', 'comment', 'sent_at', 'status', 'updated_at',
    ];
    protected $casts = ['sent_at' => 'datetime', 'updated_at' => 'datetime', 'total_cost' => 'decimal:2'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }
}
