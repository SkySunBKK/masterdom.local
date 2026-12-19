<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appeal extends Model
{
    public $timestamps = false;
    protected $fillable = ['petition_id', 'author_id', 'message', 'created_at', 'is_admin_reply'];
    protected $casts = ['created_at' => 'datetime', 'is_admin_reply' => 'boolean'];

    public function petition()
    {
        return $this->belongsTo(Petition::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
