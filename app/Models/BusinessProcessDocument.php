<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProcessDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_process_id',
        'process_name',
        'process_owner',
        'objectives',
        'inputs',
        'process_description',
        'activities',
        'resources',
        'outputs',
        'kpis',
        'monitoring_methods',
        'related_documents',
        'referenced_processes',
        'regulations',
        'pdf_path',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'inputs' => 'array',
        'activities' => 'array',
        'resources' => 'array',
        'outputs' => 'array',
        'kpis' => 'array',
        'monitoring_methods' => 'array',
        'related_documents' => 'array',
        'referenced_processes' => 'array',
        'regulations' => 'array',
    ];

    /**
     * Get the business process
     */
    public function businessProcess()
    {
        return $this->belongsTo(BusinessProcess::class);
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
     * Get related document models
     */
    public function getRelatedDocumentModels()
    {
        if (!$this->related_documents) {
            return collect();
        }

        return Document::whereIn('id', $this->related_documents)->get();
    }

    /**
     * Get referenced business process models
     */
    public function getReferencedProcessModels()
    {
        if (!$this->referenced_processes) {
            return collect();
        }

        return BusinessProcess::whereIn('id', $this->referenced_processes)->get();
    }
}
