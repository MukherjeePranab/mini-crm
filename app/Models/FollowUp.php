<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FollowUp extends Model
{
    protected $fillable = ['lead_id', 'follow_up_date', 'notes', 'status'];

    protected function casts(): array
    {
        return ['follow_up_date' => 'date'];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin()
            ? $query
            : $query->whereHas('lead', fn ($q) => $q->where('user_id', $user->id));
    }

    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->follow_up_date->lt(today());
    }
}
