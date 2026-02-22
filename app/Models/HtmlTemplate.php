<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HtmlTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'html_templates';

    protected $fillable = [
        'created_by',
        'name',
        'html_raw',
        'html_sanitized',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function newsletters(){ return $this->hasMany(\App\Models\Newsletter::class,'template_id'); }
}
