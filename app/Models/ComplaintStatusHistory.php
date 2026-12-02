<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintStatusHistory extends Model
{
    protected $fillable = [
        'complaint_id',
        'user_id',
        'old_status',
        'new_status',
        'notes',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(Complaint $complaint, string $newStatus, ?int $userId = null, ?string $notes = null): void
    {
        if ($complaint->status === $newStatus) return;
        self::create([
            'complaint_id' => $complaint->id,
            'user_id'      => $userId ?? auth()->id(),
            'old_status'   => $complaint->status,
            'new_status'   => $newStatus,
            'notes'        => $notes,
            'changed_at'   => now(),
        ]);
    }
}
