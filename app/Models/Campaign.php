<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'user_id',
        'content_id',
        'campaign_name',
        'subject',
        'email_body',
        'recipient_email',
        'schedule_time',
        'status',
    ];

    protected $casts = [
        'schedule_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function content()
    {
        return $this->belongsTo(Content::class);
    }

    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }
}