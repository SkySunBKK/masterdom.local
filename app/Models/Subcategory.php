<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    public $timestamps = false;
    protected $fillable = ['category_id', 'name', 'description', 'is_active'];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
