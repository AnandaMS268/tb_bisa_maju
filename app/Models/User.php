<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['username', 'name', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'user_id');
    }

    public function logActivities()
    {
        return $this->hasMany(LogActivity::class, 'user_id');
    }

    public function isManager(): bool
    {
        return $this->role === 'Manager';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['Admin', 'Manager']);
    }

    public function canManageStok(): bool
    {
        return in_array($this->role, ['Admin', 'Manager', 'CS']);
    }
}
