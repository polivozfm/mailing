<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Newsletter extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'created_by',
        'template_id',
        'subject',
        'date_send',
        'recipients',
        'status',
        'total_recipients',
        'sent_count',
        'failed_count',
        'processing_started_at',
        'completed_at',
        'last_error',
    ];

    protected $casts = [
        'date_send' => 'datetime',
        'recipients' => 'array',
        'processing_started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function template()
    {
        return $this->belongsTo(HtmlTemplate::class, 'template_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs()
    {
        return $this->hasMany(NewsletterLog::class);
    }
}
