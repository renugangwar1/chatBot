<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
          'profile_photo',
        'password',
        'last_seen', // 👈 add if you want mass-assignment for last_seen
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_seen' => 'datetime', // 👈 cast for Carbon support
    ];

    /**
     * Check if user is online.
     */
    public function isOnline()
    {
        return $this->last_seen && $this->last_seen->gt(now()->subMinutes(2));
    }

    // Private messages sent
public function sentMessages() {
    return $this->hasMany(Message::class, 'from_user_id');
}

// Private messages received
public function receivedMessages() {
    return $this->hasMany(Message::class, 'to_user_id');
}

// Groups user belongs to
public function groups() {
    return $this->belongsToMany(Group::class, 'group_users');
}

// Messages in groups
public function groupMessages() {
    return $this->hasManyThrough(Message::class, Group::class, 'id', 'group_id', 'id', 'id');
}

}
