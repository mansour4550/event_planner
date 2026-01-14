<?php

namespace App\Models;

// app/Models/Event.php

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'place',
        'price',
        'is_free',
        'capacity',
        'image',
        'status',
        'category_id',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
        'is_free' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function registeredUsers()
    {
        return $this->belongsToMany(User::class, 'registrations')
                    ->withTimestamps();
    }

    // Get remaining spots
    public function getRemainingSpots()
    {
        return $this->capacity - $this->registrations()->count();
    }

    // Check if event is full
    public function isFull()
    {
        return $this->getRemainingSpots() <= 0;
    }

    // Check if user is registered
    public function isUserRegistered($userId)
    {
        return $this->registrations()->where('user_id', $userId)->exists();
    }
}
