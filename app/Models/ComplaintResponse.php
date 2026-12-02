<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintResponse extends Model
{
    protected $fillable = [
        'complaint_id',
        'user_id',
        'response_text',
        'followup_action',
        'followup_result',
        'documentation_files',
        'followup_by',
        'followup_date',
        'followup_status',
        'response_type',
        'attachments',
    ];

    protected $casts = [
        'attachments'          => 'array',
        'documentation_files'  => 'array',
        'followup_date'        => 'date',
    ];

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
