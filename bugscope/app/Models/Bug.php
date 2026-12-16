<?php

namespace App\Models;

use App\Enums\Priority;
use App\Enums\Severity;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description', 'status', 'priority', 'severity', 'assignee_id'])]
class Bug extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['priority' => Priority::class, 'severity' => Severity::class, 'status' => Status::class];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function changes(): HasMany
    {
        return $this->hasMany(StatusChange::class);
    }

    public function scopeAccessibleTo(Builder $query, User $user): Builder
    {
        return $query->whereHas('project', fn (Builder $projects) => $projects->accessibleTo($user));
    }

    public function recordStatus(User $actor, ?Status $previous): void
    {
        $this->changes()->create(['user_id' => $actor->id, 'previous' => $previous, 'current' => $this->status]);
    }
}
