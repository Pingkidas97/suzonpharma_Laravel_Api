<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
// implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    public function roles_created()
    {
        return $this->hasMany(Role::class);
    }

    public function permission()
    {
        return $this->hasMany(Permission::class);
    }

    public function role()
    {
        return $this->belongsTo(Adminrole::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function adminrole()
    {
        return $this->belongsTo(Adminrole::class, "role_id");
    }

    // public function getJWTIdentifier()
    // {
    // return $this->getKey();
    // }
    // public function getJWTCustomClaims()
    // {
    // return [];
    // }
    public function getRequiredData(string $editUrl, string $statusUrl, string $srNo): \stdClass
    {
        $adminUser = new \stdClass();
        $adminUser->id = $this->id;
        $adminUser->name = $this->name;
        $adminUser->email = $this->email;
        $adminUser->adminrole = $this->adminrole->name;
        $adminUser->editUrl = route($editUrl, $this);
        $adminUser->statusUrl = route($statusUrl, $this);
        $adminUser->status = $this->status;
        $adminUser->srNo = $srNo;
        return $adminUser;
    }
}

