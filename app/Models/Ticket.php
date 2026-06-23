<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'tickets';
    public $timestamps = false;

    protected $fillable = [
        'title', 'description', 'status', 'user_id', 'category_id', 'priority_id', 'assigned_to'
    ];

    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function category() { return $this->belongsTo(Category::class, 'category_id'); }
    public function priority() { return $this->belongsTo(Priority::class, 'priority_id'); }

    public function assignedStaff()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->orderBy('created_at', 'asc');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'OPEN' => 'Otwarte',
            'IN_PROGRESS' => 'W trakcie',
            'CLOSED' => 'Zamknięte',
            default => $this->status,
        };
    }
}