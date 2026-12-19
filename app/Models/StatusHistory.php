<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    public $timestamps = false;
    protected $fillable = ['application_id', 'old_status_id', 'new_status_id', 'changed_by_user_id', 'changed_at', 'comment'];
    protected $casts = ['changed_at' => 'datetime'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function oldStatus()
    {
        return $this->belongsTo(Status::class, 'old_status_id');
    }

    public function newStatus()
    {
        return $this->belongsTo(Status::class, 'new_status_id');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
