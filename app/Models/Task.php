<?php

namespace App\Models;

use App\Http\Enums\TaskPriority;
use App\Http\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;
    protected $fillable = ['project_id', 'name', 'description', 'status', 'priority', 'deadline'];

    protected $casts = [
        'status' => TaskStatus::class,
        'priority' => TaskPriority::class,
    ];

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
