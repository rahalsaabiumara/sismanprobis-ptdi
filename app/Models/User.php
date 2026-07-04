<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_doa_admin',
        'department',
        'profile_picture',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_doa_admin' => 'boolean',
        ];
    }

    /**
     * Check if user is Master (super admin)
     */
    public function isMaster(): bool
    {
        return $this->role === 'master';
    }

    /**
     * Check if user is Admin (any admin role: master, umum, sk, qms, acs, doa with admin flag)
     */
    public function isAdmin(): bool
    {
        $adminRoles = ['master', 'umum', 'sk', 'qms', 'acs'];
        
        if (in_array($this->role, $adminRoles)) {
            return true;
        }
        
        // DOA users with admin flag are also admins
        if ($this->role === 'doa' && $this->is_doa_admin) {
            return true;
        }
        
        return false;
    }

    /**
     * Check if user can read a document category
     */
    public function canRead(string $category): bool
    {
        // Master can read everything
        if ($this->isMaster()) {
            return true;
        }

        // Define read permissions
        $readableCategories = [
            'user' => ['kebijakan', 'cmu', 'qms', 'acs'],
            'doa' => ['kebijakan', 'cmu', 'qms', 'acs', 'doa', 'non-aircraft'], // DOA users can read DOA and NON-AIRCRAFT docs
            'umum' => ['kebijakan', 'cmu', 'qms', 'acs'],
            'sk' => ['kebijakan', 'cmu', 'manual', 'qms', 'acs'],
            'qms' => ['kebijakan', 'cmu', 'qms', 'acs'],
            'acs' => ['kebijakan', 'cmu', 'qms', 'acs'],
        ];

        return in_array($category, $readableCategories[$this->role] ?? []);
    }

    /**
     * Check if user can create/update/delete documents in a category
     */
    public function canManage(string $category): bool
    {
        // Master can manage everything
        if ($this->isMaster()) {
            return true;
        }

        // Define management permissions
        $manageableCategories = [
            'doa' => $this->is_doa_admin ? ['doa', 'non-aircraft'] : [],
            'umum' => ['kebijakan', 'cmu'],
            'sk' => ['manual'],
            'qms' => ['qms'],
            'acs' => ['acs'],
        ];

        return in_array($category, $manageableCategories[$this->role] ?? []);
    }

    /**
     * Get all categories this user can read
     */
    public function getReadableCategories(): array
    {
        if ($this->isMaster()) {
            return ['kebijakan', 'cmu', 'manual', 'qms', 'acs', 'doa', 'non-aircraft'];
        }

        $readableCategories = [
            'user' => ['kebijakan', 'cmu', 'qms', 'acs'],
            'doa' => ['kebijakan', 'cmu', 'qms', 'acs', 'doa', 'non-aircraft'], // DOA users can read DOA and NON-AIRCRAFT docs
            'umum' => ['kebijakan', 'cmu', 'qms', 'acs'],
            'sk' => ['kebijakan', 'cmu', 'manual', 'qms', 'acs'],
            'qms' => ['kebijakan', 'cmu', 'qms', 'acs'],
            'acs' => ['kebijakan', 'cmu', 'qms', 'acs'],
        ];

        return $readableCategories[$this->role] ?? [];
    }

    /**
     * Get all categories this user can manage
     */
    public function getManageableCategories(): array
    {
        if ($this->isMaster()) {
            return ['kebijakan', 'cmu', 'manual', 'qms', 'acs', 'doa', 'non-aircraft'];
        }

        $manageableCategories = [
            'doa' => $this->is_doa_admin ? ['doa', 'non-aircraft'] : [],
            'umum' => ['kebijakan', 'cmu'],
            'sk' => ['manual'],
            'qms' => ['qms'],
            'acs' => ['acs'],
        ];

        return $manageableCategories[$this->role] ?? [];
    }

    /**
     * Projects owned by this user
     */
    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'owner_id');
    }

    /**
     * Projects this user is a member of
     */
    public function projectMemberships()
    {
        return $this->hasMany(ProjectMember::class);
    }

    /**
     * Projects this user can access (owned or member)
     */
    public function accessibleProjects()
    {
        return $this->belongsToMany(Project::class, 'project_members')
            ->withPivot('role', 'can_create', 'can_edit', 'can_delete')
            ->withTimestamps();
    }
}
