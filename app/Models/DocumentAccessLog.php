<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentAccessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'user_id',
        'action',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the document that was accessed
     */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Get the user who accessed the document
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log a document access
     */
    public static function logAccess(int $documentId, int $userId, string $action = 'view')
    {
        return self::create([
            'document_id' => $documentId,
            'user_id' => $userId,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Get access logs for a specific document
     */
    public static function getDocumentLogs(int $documentId, int $limit = 50)
    {
        return self::where('document_id', $documentId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get access logs for a specific user
     */
    public static function getUserLogs(int $userId, int $limit = 50)
    {
        return self::where('user_id', $userId)
            ->with('document')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get all access logs (for master admin)
     */
    public static function getAllLogs(int $limit = 100)
    {
        return self::with(['document', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
