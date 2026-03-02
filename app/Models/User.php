<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'password',
        'role',
        'nis',
        'kelas',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke aspirasi
     */
    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class);
    }

    /**
     * Check if user is admin
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is siswa
     *
     * @return bool
     */
    public function isSiswa()
    {
        return $this->role === 'siswa';
    }

    /**
     * Get profile photo URL
     *
     * @return string
     */
    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }

        // Default avatar berdasarkan role
        if ($this->isAdmin()) {
            return asset('images/default-admin-avatar.png');
        } else {
            return asset('images/default-student-avatar.png');
        }
    }

    /**
     * Get profile photo or default
     *
     * @return string
     */
    public function profilePhoto()
    {
        if ($this->profile_photo && Storage::disk('public')->exists($this->profile_photo)) {
            return asset('storage/' . $this->profile_photo);
        }

        // Return default avatar URL
        return $this->getDefaultAvatar();
    }

    /**
     * Get default avatar based on role
     *
     * @return string
     */
    public function getDefaultAvatar()
    {
        // Generate avatar dengan initial
        $initial = strtoupper(substr($this->username, 0, 1));
        $color = $this->isAdmin() ? '4e73df' : '1cc88a';

        // Menggunakan UI Avatars API untuk generate avatar otomatis
        return "https://ui-avatars.com/api/?name=" . urlencode($this->username) . "&color=ffffff&background={$color}&size=200&bold=true";
    }
}
