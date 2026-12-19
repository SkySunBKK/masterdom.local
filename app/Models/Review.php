<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public $timestamps = false;
    protected $fillable = ['application_id', 'customer_id', 'executor_id', 'rating', 'comment', 'published_at', 'is_hidden', 'hidden_reason'];
    protected $casts = ['published_at' => 'datetime', 'is_hidden' => 'boolean', 'rating' => 'integer'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }
}
