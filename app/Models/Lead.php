<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    public const STATUSES = ['new', 'contacted', 'qualified', 'converted', 'lost'];
    public const SOURCES  = ['website', 'call', 'referral'];

    // new → contacted → qualified → converted / lost
    public const FLOW = [
        'new'       => ['contacted'],
        'contacted' => ['qualified'],
        'qualified' => ['converted', 'lost'],
        'converted' => [],
        'lost'      => [],
    ];

    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'company', 'source', 'status', 'expected_value',
    ];

    protected function casts(): array
    {
        return ['expected_value' => 'decimal:2'];
    }

    /* ---------- Relationships ---------- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    /* ---------- Scopes ---------- */

    // Admin → everything, Sales → only assigned leads
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where('user_id', $user->id);
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['search'] ?? null, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($f['source'] ?? null, fn ($q, $v) => $q->where('source', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));
    }

    /* ---------- Helpers ---------- */

    public function allowedNextStatuses(): array
    {
        return self::FLOW[$this->status] ?? [];
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'new'       => 'text-bg-primary',
            'contacted' => 'text-bg-info',
            'qualified' => 'text-bg-warning',
            'converted' => 'text-bg-success',
            'lost'      => 'text-bg-danger',
            default     => 'text-bg-secondary',
        };
    }
}
