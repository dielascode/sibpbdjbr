<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'nip', 'email', 'password', 'phone_number', 'role', 'position', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'super_admin';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function user()
    {
        return $this->hasMany(CallCenter::class, 'user_id');
    }

    public function callCenters()
    {
        return $this->hasMany(CallCenter::class, 'user_id');
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            // Admin
            'admin_praben' => 'prabencana.index',
            'admin_gudang' => 'logistic.dashboard',
            'admin_logistik' => 'logistic.dashboard',
            'admin_pusdalop' => 'incident_reports.index',

            // Kepala Divisi
            'kepala_prabencana' => 'prabencana.index',
            'kepala_logistik' => 'logistic.dashboard',
            'kepala_pusdalop' => 'incident_reports.index',

            // Super Admin
            'super_admin' => 'admin.dashboard',

            default => 'login',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Admin',
            'admin_pusdalop' => 'Admin Pusdalops',
            'admin_praben' => 'Admin Prabencana',
            'admin_logistik' => 'Admin Logistik',
            'kepala_pusdalop' => 'Kepala Divisi Pusdalops',
            'kepala_prabencana' => 'Kepala Divisi Prabencana',
            'kepala_logistik' => 'Kepala Divisi Logistik',
            default => ucwords(str_replace('_', ' ', (string) $this->role)),
        };
    }

    public function divisionLabel(): string
    {
        return match ($this->role) {
            'super_admin' => 'Manajemen Sistem & TI BPBD',
            'admin_pusdalop', 'kepala_pusdalop' => 'Pusat Pengendalian Operasi (Pusdalops)',
            'admin_praben', 'kepala_prabencana' => 'Bidang Pencegahan & Kesiapsiagaan (Prabencana)',
            'admin_logistik', 'kepala_logistik' => 'Bidang Kedaruratan & Logistik',
            default => 'BPBD Kabupaten Jember',
        };
    }

    public function roleBadgeClass(): string
    {
        return match ($this->role) {
            'super_admin' => 'bg-purple-50 text-purple-600 dark:bg-purple-500/15 dark:text-purple-400',
            'kepala_pusdalop', 'kepala_prabencana', 'kepala_logistik' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400',
            'admin_pusdalop', 'admin_praben', 'admin_logistik' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-400',
            default => 'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300',
        };
    }

    public function getAvatarUrlAttribute(): string
    {
        if (! empty($this->avatar) && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        return asset('images/user/owner.png');
    }

    // ==========================================
    // RELASI TRC
    // ==========================================

    // Daftar penugasan yang diikuti oleh user.
    // Termasuk informasi apakah dia ketua atau anggota.
    public function trcAssignments(): BelongsToMany
    {
        return $this->belongsToMany(
            TrcAssignment::class,
            'trc_assignment_members',
            'user_id',
            'assignment_id'
        )->withPivot('member_role')->withTimestamps();
    }

    // Data keanggotaan TRC milik user.
    public function trcAssignmentMemberships(): HasMany
    {
        return $this->hasMany(TrcAssignmentMember::class, 'user_id');
    }

    // Penugasan yang dibuat atau diberikan oleh user.
    public function assignedTrcAssignments(): HasMany
    {
        return $this->hasMany(TrcAssignment::class, 'assigned_by');
    }

    // Penugasan yang diverifikasi oleh user.
    public function verifiedTrcAssignments(): HasMany
    {
        return $this->hasMany(TrcAssignment::class, 'verified_by');
    }

    // Riwayat aktivitas/status yang diubah oleh user.
    public function trcAssignmentStatusHistories(): HasMany
    {
        return $this->hasMany(
            TrcAssignmentStatusHistory::class,
            'changed_by'
        );
    }

    // Asesmen yang dibuat user.
    public function trcAssessments(): HasMany
    {
        return $this->hasMany(TrcAssessment::class, 'created_by');
    }

    // Laporan situasi yang dibuat user.
    public function trcSituationReports(): HasMany
    {
        return $this->hasMany(TrcSituationReport::class, 'created_by');
    }

    // Pengajuan kebutuhan yang dibuat user.
    public function trcResourceRequests(): HasMany
    {
        return $this->hasMany(TrcResourceRequest::class, 'requested_by');
    }

    // Pengajuan kebutuhan yang ditinjau user.
    public function reviewedTrcResourceRequests(): HasMany
    {
        return $this->hasMany(TrcResourceRequest::class, 'reviewed_by');
    }

    // Laporan akhir yang dibuat user.
    public function trcFinalReports(): HasMany
    {
        return $this->hasMany(TrcFinalReport::class, 'created_by');
    }

    // Laporan akhir yang diverifikasi user.
    public function reviewedTrcFinalReports(): HasMany
    {
        return $this->hasMany(TrcFinalReport::class, 'reviewed_by');
    }
}
