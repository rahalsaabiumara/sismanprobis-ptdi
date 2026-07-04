<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentView extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'document_id',
        'user_id',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public $timestamps = false;

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function recordView($documentId, $userId)
    {
        return static::create([
            'document_id' => $documentId,
            'user_id' => $userId,
            'viewed_at' => now(),
        ]);
    }

    public static function getRecentlyViewed($userId, $limit = 10)
    {
        return static::with('document')
            ->where('user_id', $userId)
            ->orderBy('viewed_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
