<?php

// app/Models/LiveChatSession.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LiveChatSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_id',
        'status',
        'started_at',
        'ended_at',
        'last_activity'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'last_activity' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function messages()
    {
        return $this->hasMany(LiveChatMessage::class, 'session_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(LiveChatMessage::class, 'session_id')->latest();
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('last_activity', '<', Carbon::now()->subMinutes(2))
                    ->where('status', 'active');
    }

    public function isExpired()
    {
        return $this->status === 'active' && 
               $this->last_activity && 
               $this->last_activity->lt(Carbon::now()->subMinutes(2));
    }

    public function endSession()
    {
        $this->update([
            'status' => 'ended',
            'ended_at' => now()
        ]);
    }

    public function updateActivity()
    {
        $this->update(['last_activity' => now()]);
    }
}