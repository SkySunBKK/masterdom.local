<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petition extends Model
{
    protected $fillable = ['user_id', 'application_id', 'sender_name', 'sender_email', 'subject', 'description', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function messages()
    {
        return $this->hasMany(Appeal::class, 'petition_id')->orderBy('created_at');
    }
}
