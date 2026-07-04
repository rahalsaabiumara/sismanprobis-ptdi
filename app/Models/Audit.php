<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Audit extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'status',
        'audit_date',
        'auditor',
        'findings',
        'file_path',
        'created_by',
    ];

    protected $casts = [
        'audit_date' => 'date',
    ];

    /**
     * Boot the model
     */
    protected static function booted()
    {
        // Automatically check and update to 'missing' status
        static::retrieved(function ($audit) {
            $audit->checkAndUpdateMissingStatus();
        });
    }

    /**
     * Check if audit should be marked as missing
     */
    public function checkAndUpdateMissingStatus()
    {
        // Only update if audit_date has passed, not completed, and not already missing
        if ($this->audit_date->isPast() && 
            !in_array($this->status, ['completed', 'missing'])) {
            $this->update(['status' => 'missing']);
        }
    }

    /**
     * Get the creator
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope: Upcoming audits
     */
    public function scopeUpcoming($query)
    {
        return $query->where('audit_date', '>=', now())
            ->where('status', '!=', 'completed')
            ->orderBy('audit_date', 'asc');
    }

    /**
     * Scope: Completed audits
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed')
            ->orderBy('audit_date', 'desc');
    }

    /**
     * Scope: Missing audits
     */
    public function scopeMissing($query)
    {
        return $query->where('status', 'missing')
            ->orderBy('audit_date', 'desc');
    }

    /**
     * Check if audit has an uploaded file
     */
    public function hasFile()
    {
        return !empty($this->file_path) && Storage::disk('public')->exists($this->file_path);
    }

    /**
     * Get the file URL
     */
    public function getFileUrl()
    {
        if ($this->hasFile()) {
            return Storage::disk('public')->url($this->file_path);
        }
        return null;
    }

    /**
     * Get the file name
     */
    public function getFileName()
    {
        if ($this->file_path) {
            return basename($this->file_path);
        }
        return null;
    }

    /**
     * Delete the uploaded file
     */
    public function deleteFile()
    {
        if ($this->hasFile()) {
            Storage::disk('public')->delete($this->file_path);
        }
    }
}
