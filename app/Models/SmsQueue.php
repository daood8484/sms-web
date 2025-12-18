<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SmsQueue extends Model
{
    protected $table = 'sms_queue';
    
    protected $fillable = [
        'phone_no',
        'message_text',
        'project_name',
        'status',
        'retry_count',
        'sent_at',
        'error_message',
        'receipt_id'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->receipt_id)) {
                $model->receipt_id = 'SMS-' . Str::uuid();
            }
        });
    }
}