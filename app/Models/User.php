<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'surname', 'patronymic', 'login', 'email', 'password', 'phone',
        'is_blocked', 'block_reason', 'rules_accepted', 'role_id',
        'organization_name', 'city', 'category_id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
            'rules_accepted' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'executor_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'customer_id');
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'executor_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'executor_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest('created_at');
    }

    public function isCustomer(): bool
    {
        return $this->role?->name === 'customer';
    }

    public function isExecutor(): bool
    {
        return $this->role?->name === 'executor';
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
