<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'group_id',
        'message',
        'file_path',
        'original_filename',
        'is_read',
    ];

    // Sender
    public function fromUser() {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    // Receiver (nullable)
    public function toUser() {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    // Group (nullable)
    public function group() {
        return $this->belongsTo(Group::class, 'group_id');
    }
}
