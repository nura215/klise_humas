<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'media_report_id',
        'session_id',
        'ip_address',
        'user_agent',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(MediaReport::class, 'media_report_id');
    }
}
