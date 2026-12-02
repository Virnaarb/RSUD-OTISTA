<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'complaint_number',
        'source',
        'source_details',
        'sumber_laporan',
        'reporter_name',
        'reporter_username',
        'reporter_nik',
        'reporter_birth_date',
        'reporter_phone',
        'reporter_address',
        'patient_name',
        'patient_medical_record',
        'complaint_type',
        'profesi',
        'petugas_matrix',
        'fasilitas_matrix',
        'sistem_lainnya',
        'sistem_masalah',
        'sistem_masalah_lainnya',
        'laporan_via',
        'complaint_description',
        'complaint_location',
        'incident_date',
        'attachments',
        'status',
        'priority',
        'period_year',
        'assigned_to_department_id',
        'assigned_to_user_id',
        'created_by',
        'internal_notes',
        'resolved_at',
    ];

    protected $casts = [
        'attachments'         => 'array',
        'profesi'             => 'array',
        'petugas_matrix'      => 'array',
        'fasilitas_matrix'    => 'array',
        'sistem_lainnya'      => 'array',
        'sistem_masalah'      => 'array',
        'laporan_via'         => 'array',
        'sumber_laporan'      => 'array',
        'reporter_birth_date' => 'date',
        'incident_date'       => 'datetime',
        'resolved_at'         => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($complaint) {
            if (empty($complaint->complaint_number)) {
                $complaint->complaint_number = self::generateComplaintNumber();
            }
        });
    }

    public static function generateComplaintNumber(): string
    {
        $date = now()->format('Ymd');
        $lastComplaint = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastComplaint ? (int) substr($lastComplaint->complaint_number, -4) + 1 : 1;

        return 'SPK-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public static function sourceOptions(): array
    {
        return [
            'direct'         => 'Direct / Langsung',
            'call_center'    => 'Call Center',
            'google_form'    => 'Formulir Google Form',
            'google_review'  => 'Google Review',
            'instagram_dm'   => 'DM Sosial Media',
            'sosmed_comment' => 'Komentar Sosial Media',
            'mobile_jkn'     => 'Aplikasi Mobile JKN',
            'elapor'         => 'e-Lapor',
            'kotak_saran'    => 'Kotak Saran',
            'lainnya'        => 'Lain-lain',
        ];
    }

    public function scopeFromSource(Builder $query, string $source): Builder
    {
        return $query->where(function (Builder $sourceQuery) use ($source) {
            $sourceQuery->where('source', $source)
                ->orWhereJsonContains('sumber_laporan', $source);
        });
    }

    public function assignedToDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'assigned_to_department_id');
    }

    public function assignedToUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class);
    }

    public function ccDepartments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'complaint_cc_departments');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ComplaintStatusHistory::class)->orderBy('changed_at');
    }

    public function getSourceLabelAttribute(): string
    {
        return self::sourceOptions()[$this->source] ?? ($this->source ?: 'Tidak diketahui');
    }

    public function getSourceLabelsAttribute(): array
    {
        $sources = $this->sumber_laporan;
        if (!is_array($sources) || empty($sources)) {
            $sources = $this->source ? [$this->source] : [];
        }

        $sourceOptions = self::sourceOptions();
        $labels = array_map(
            fn ($source) => $sourceOptions[$source] ?? $source,
            array_filter($sources)
        );

        return array_values(array_unique($labels));
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'in_progress' => 'Diproses',
            'resolved' => 'Selesai',
            'rejected' => 'Ditolak',
            default => $this->status,
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return match($this->priority) {
            'low' => 'Rendah',
            'medium' => 'Sedang',
            'high' => 'Tinggi',
            'urgent' => 'Mendesak',
            default => $this->priority,
        };
    }
}
