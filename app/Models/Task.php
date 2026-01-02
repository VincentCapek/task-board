<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class Task extends Model
{
    use HasFactory;

    public const STATUSES = ['todo', 'doing', 'done'];
    public const PRIORITIES = ['low', 'medium', 'high'];

    protected $fillable = [
        'title',
        'details',
        'status',
        'priority',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    protected $appends = [
        'is_overdue',
        'is_due_today',
    ];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date instanceof Carbon
            ? $this->due_date->isBefore(Carbon::today())
            : false;
    }

    public function getIsDueTodayAttribute(): bool
    {
        return $this->due_date instanceof Carbon
            ? $this->due_date->isSameDay(Carbon::today())
            : false;
    }

    /* SCOPES */
    public function scopeWithTags(Builder $query): Builder
    {
        return $query->with('tags');
    }

    public function scopeSearch(Builder $query, ?string $term = ''): Builder
    {

        $term = trim((string) $term);
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('details', 'like', "%{$term}%");
        });
    }

    public function scopeStatus(Builder $query, ?string $status = ''): Builder
    {

        $status = trim((string) $status);
        if (empty($status) || !in_array($status, self::STATUSES, true)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopePriority(Builder $query, ?string $priority = ''): Builder
    {
        $priority = trim((string) $priority);
        if (empty($priority) || !in_array($priority, self::PRIORITIES, true)) {
            return $query;
        }

        return $query->where('priority', $priority);
    }

    public function scopeTagged(Builder $query, ?int $tagId = null): Builder
    {
        if (!$tagId) {
            return $query;
        }

        return $query->whereHas('tags', function (Builder $q) use ($tagId) {
            $q->whereKey($tagId);
        });
    }

    public function scopeOverdue(Builder $query, bool $overdue = true): Builder
    {
        if (!$overdue) {
            return $query;
        }

        return $query->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString());
    }

    public function scopeOrderByDueDateNullsLast(Builder $query, string $direction = 'desc'): Builder
    {

        $direction = strtolower($direction);
        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        return $query->orderByRaw('case when due_date is null then 1 else 0 end')
            ->orderBy('due_date', $direction);
    }

    public function scopeSortBy(Builder $query, string $sort = 'created_at', string $direction = 'desc'): Builder
    {
        $sort = in_array($sort, ['created_at', 'due_date'], true) ? $sort : 'created_at';

        $direction = strtolower($direction);
        $direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'desc';

        if ($sort === 'due_date') {
            return $query->orderByDueDateNullsLast($direction);
        }

        return $query->orderBy('created_at', $direction);
    }

    public function scopeForBoard(Builder $query): Builder
    {
        return $query->withTags()
            ->orderByDueDateNullsLast()
            ->orderBy('created_at', 'desc');
    }
}
