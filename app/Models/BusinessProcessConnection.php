<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProcessConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_process_id',
        'to_process_id',
        'label',
        'line_type',
    ];

    /**
     * Get the source process
     */
    public function fromProcess()
    {
        return $this->belongsTo(BusinessProcess::class, 'from_process_id');
    }

    /**
     * Get the target process
     */
    public function toProcess()
    {
        return $this->belongsTo(BusinessProcess::class, 'to_process_id');
    }
}
