<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'customer_id', 'category_id', 'subcategory_id', 'status_id',
        'title', 'description', 'city', 'address',
        'desired_start_date', 'planned_end_date', 'budget_min', 'budget_max',
        'photo_urls', 'is_blocked', 'block_reason',
    ];

    protected $casts = [
        'photo_urls' => 'array',
        'is_blocked' => 'boolean',
        'desired_start_date' => 'date',
        'planned_end_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }

    public function steps()
    {
        return $this->hasMany(Step::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(StatusHistory::class)->orderBy('changed_at');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
