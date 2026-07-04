<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'status',
        'department',
        'owner_id',
        'start_date',
        'deadline',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function isOverdue(): bool
    {
        return $this->deadline && $this->deadline->isPast() && $this->status !== 'completed';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', ['planning', 'active'])
            ->where('deadline', '>=', now())
            ->orderBy('deadline', 'asc');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'project_members')
            ->withPivot('role', 'can_create', 'can_edit', 'can_delete')
            ->withTimestamps();
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Calculate progress based on documents
     */
    public function getProgressAttribute(): int
    {
        $totalDocs = $this->documents()->count();
        if ($totalDocs === 0) {
            return 0;
        }

        // Count completed documents (assuming 'active' status means completed)
        $completedDocs = $this->documents()->where('status', 'active')->count();
        
        return (int) round(($completedDocs / $totalDocs) * 100);
    }

    /**
     * Check if user can access this project
     */
    public function userCanAccess(User $user): bool
    {
        if ($user->isMaster()) {
            return true;
        }

        // Check department match
        if ($user->department !== $this->department) {
            return false;
        }

        return true;
    }

    /**
     * Check if user is owner or member of this project
     */
    public function userIsMember(User $user): bool
    {
        if ($this->owner_id === $user->id) {
            return true;
        }

        return $this->members()->where('user_id', $user->id)->exists();
    }

    /**
     * Check if user can manage documents in this project
     */
    public function userCanManageDocuments(User $user, string $action = 'edit'): bool
    {
        // Owner can do everything
        if ($this->owner_id === $user->id) {
            return true;
        }

        // Check member permissions
        $member = $this->members()->where('user_id', $user->id)->first();
        if (!$member) {
            return false;
        }

        return $member->{"can_$action"} ?? false;
    }
}
