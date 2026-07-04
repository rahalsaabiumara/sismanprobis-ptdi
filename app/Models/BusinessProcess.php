<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProcess extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'department',
        'level',
        'parent_id',
        'position_x',
        'position_y',
        'order',
        'shape',
        'color',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'level' => 'integer',
        'position_x' => 'integer',
        'position_y' => 'integer',
        'order' => 'integer',
    ];

    /**
     * Get the parent process
     */
    public function parent()
    {
        return $this->belongsTo(BusinessProcess::class, 'parent_id');
    }

    /**
     * Get the child processes
     */
    public function children()
    {
        return $this->hasMany(BusinessProcess::class, 'parent_id')->orderBy('order');
    }

    /**
     * Get all descendants recursively
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    /**
     * Get connections where this process is the source
     */
    public function outgoingConnections()
    {
        return $this->hasMany(BusinessProcessConnection::class, 'from_process_id');
    }

    /**
     * Get connections where this process is the target
     */
    public function incomingConnections()
    {
        return $this->hasMany(BusinessProcessConnection::class, 'to_process_id');
    }

    /**
     * Get all connections
     */
    public function connections()
    {
        return $this->outgoingConnections()->union($this->incomingConnections()->toBase());
    }

    /**
     * Get the process document (turtle diagram data)
     */
    public function processDocument()
    {
        return $this->hasOne(BusinessProcessDocument::class);
    }

    /**
     * Get the creator
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the updater
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope to filter by level
     */
    public function scopeByLevel($query, int $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Scope to filter by department
     */
    public function scopeByDepartment($query, string $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope to get root processes (level 0)
     */
    public function scopeRoot($query)
    {
        return $query->where('level', 0)->whereNull('parent_id');
    }

    /**
     * Get breadcrumb path
     */
    public function getBreadcrumb()
    {
        $breadcrumb = collect([$this]);
        $current = $this;
        
        while ($current->parent) {
            $current = $current->parent;
            $breadcrumb->prepend($current);
        }
        
        return $breadcrumb;
    }
}
