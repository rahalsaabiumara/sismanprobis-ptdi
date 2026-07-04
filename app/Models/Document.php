<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'category',
        'section',
        'document_type',
        'document_number',
        'version',
        'content',
        'file_path',
        'status',
        'created_by',
        'updated_by',
        'effective_date',
        'organisasi',
        'divisi',
        'subject',
        'sub_subject',
        'remark',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    /**
     * Get the user who created the document
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the document
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get category display name
     */
    public function getCategoryNameAttribute(): string
    {
        $names = [
            'kebijakan' => 'KEBIJAKAN',
            'cmu' => 'COMMAND MEDIA UMUM',
            'manual' => 'BOARD OF MANUAL',
            'qms' => 'QMS',
            'acs' => 'ACS',
            'doa' => 'DOA',
        ];

        return $names[$this->category] ?? strtoupper($this->category);
    }

    /**
     * Get section display name
     */
    public function getSectionNameAttribute(): string
    {
        return strtoupper($this->section);
    }

    /**
     * Scope to filter by category
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to filter by section
     */
    public function scopeBySection($query, string $section)
    {
        return $query->where('section', $section);
    }

    /**
     * Scope to filter active documents
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get the project this document belongs to
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the access logs for this document
     */
    public function accessLogs()
    {
        return $this->hasMany(DocumentAccessLog::class);
    }

    /**
     * Scope to filter by document type
     */
    public function scopeByDocumentType($query, string $documentType)
    {
        return $query->where('document_type', $documentType);
    }

    /**
     * Get document type display name
     */
    public function getDocumentTypeNameAttribute(): string
    {
        if (!$this->document_type) {
            return '';
        }
        return strtoupper(str_replace('-', ' ', $this->document_type));
    }

    /**
     * Get available document types for a category
     */
    public static function getDocumentTypesForCategory(string $category): array
    {
        $types = [
            'kebijakan' => ['kebijakan'], // Only Kebijakan
            'cmu' => [
                'pedoman',
                'ketentuan-pelaksanaan',
                'administrasi-prosedur',
                'internal-prosedur',
                'operational-prosedur',
                'work-instruction',
                'form',
            ],
            'qms' => [
                'manual',
                'prosedur',
                'quality-plan',
                'quality-special-inspection',
                'document',
                'work-instruction',
                'form',
            ],
            'doa' => [
                'manual',
                'prosedur',
                'quality-plan',
                'document',
                'work-instruction',
                'form',
            ],
            'acs' => [
                'manual',
                'prosedur',
                'quality-plan',
                'document',
                'work-instruction',
                'form',
            ],
            'non-aircraft' => [
                'manual',
                'prosedur',
                'quality-plan',
                'document',
                'work-instruction',
                'form',
            ],
            'manual' => ['manual'], // Board of Manual
        ];

        return $types[$category] ?? [];
    }

    /**
     * Get document type display names
     */
    public static function getDocumentTypeDisplayNames(): array
    {
        return [
            'kebijakan' => 'Kebijakan',
            'pedoman' => 'Pedoman',
            'ketentuan-pelaksanaan' => 'Ketentuan Pelaksanaan',
            'administrasi-prosedur' => 'Administrasi Prosedur',
            'internal-prosedur' => 'Internal Prosedur',
            'operational-prosedur' => 'Operational Prosedur',
            'manual' => 'Manual',
            'prosedur' => 'Prosedur',
            'quality-plan' => 'Quality Plan',
            'quality-special-inspection' => 'Quality Special Inspection',
            'document' => 'Document',
            'work-instruction' => 'Work Instruction',
            'form' => 'Form',
        ];
    }
}
