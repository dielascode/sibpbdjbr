<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    use HasFactory;

    const VALIDATED_FIELDS = [
        'date', 'event_id', 'incident_id', 'spot_id', 'subdistrict_id',
        'village_id', 'hamlet', 'street', 'rt', 'rw', 'latitude', 'longitude', 'desc',
    ];

    protected $table = 'incident_reports';

    protected $fillable = [
        'user_id',
        'date',
        'event_id',
        'incident_id',
        'spot_id',
        'subdistrict_id',
        'village_id',
        'hamlet',
        'street',
        'rt',
        'rw',
        'latitude',
        'longitude',
        'desc',
        'validation_status',
        'validation_note',
        'validated_by',
        'validated_at',
    ];

    protected $casts = ['validated_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function ($report) {
            $report->validation_status ??= 'pending';
        });

        static::updating(function ($report) {
            // data utama diubah (bukan proses validasi) -> kembali menunggu validasi
            if ($report->isDirty(self::VALIDATED_FIELDS) && ! $report->isDirty('validation_status')) {
                $report->validation_status = 'pending';
                $report->validation_note   = null;
                $report->validated_by      = null;
                $report->validated_at      = null;
            }
        });
    }

    // ===== Relasi =====

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function event()
    {
        return $this->belongsTo(TypeOfEvent::class, 'event_id');
    }

    public function incident()
    {
        return $this->belongsTo(TypeOfIncident::class, 'incident_id');
    }

    public function spot()
    {
        return $this->belongsTo(TypeOfSpots::class, 'spot_id');
    }

    public function subdistrict()
    {
        return $this->belongsTo(SubDistrict::class, 'subdistrict_id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function houseImpact()
    {
        return $this->hasOne(HouseImpact::class, 'incident_reports_id');
    }

    public function populationImpact()
    {
        return $this->hasOne(PopulationImpact::class, 'incident_reports_id');
    }

    public function victim()
    {
        return $this->hasOne(Victim::class, 'incident_reports_id');
    }

    public function infrastructureImpacts()
    {
        return $this->hasMany(InfrastructureImpact::class, 'incident_reports_id');
    }

    public function otherImpacts()
    {
        return $this->hasMany(OtherImpact::class, 'incident_reports_id');
    }

    public function incidentDocs()
    {
        return $this->hasMany(IncidentDocs::class, 'incident_reports_id');
    }

    public function handlingHistories()
    {
        return $this->hasMany(HandlingHistory::class, 'incident_reports_id');
    }

    // ===== Accessor & Helper =====

    public function getFullAddressAttribute(): string
    {
        $rtRw = ($this->rt || $this->rw)
            ? 'RT ' . ($this->rt ?: '-') . '/RW ' . ($this->rw ?: '-')
            : null;

        return collect([
            $this->hamlet ? 'Dsn. ' . $this->hamlet : null,
            $this->street,
            $rtRw,
            $this->village?->name ? 'Desa ' . $this->village->name : null,
            $this->subdistrict?->name ? 'Kec. ' . $this->subdistrict->name : null,
        ])->filter()->implode(', ');
    }

    public function getLabelAttribute(): string
    {
        return collect([
            \Carbon\Carbon::parse($this->date)->format('d-m-Y'),
            $this->incident?->name,
            $this->village?->name,
        ])->filter()->implode(' - ');
    }

        public function scopeApproved($query)
    {
        return $query->where('validation_status', 'approved'); // samakan dengan isApproved()
    }

    public function isApproved(): bool
    {
        return $this->validation_status === 'approved';
    }
    public function trcAssignments()
    {
        return $this->hasMany(TrcAssignment::class, 'incident_report_id');
    }
}