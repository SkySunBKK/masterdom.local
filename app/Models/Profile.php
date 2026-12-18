<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'description',
        'avatar_url',
        'moderation_status',
        'moderation_comment',
        'submitted_at',
        'moderated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
