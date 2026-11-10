<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Laravel\Sanctum\HasApiTokens;


#[Fillable(['name', 'email', 'password', 'phone_number', 'role', 'position'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'super_admin';
    }
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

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

    // app/Models/User.php
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            // Admin
            'admin_praben' => 'prabencana.index',
            'admin_logistik' => 'logistic.dashboard',
            'admin_pusdalop' => 'pusdalop.dashboard',

            // Kepala Divisi
            'kepala_prabencana' => 'prabencana.index',
            'kepala_logistik' => 'logistic.dashboard',
            'kepala_pusdalop' => 'incident_reports.index',

            // Super Admin
            'super_admin' => 'admin.dashboard',

            default => 'login',
        };
    }
}
