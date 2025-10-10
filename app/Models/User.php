<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Users\Rol;
use App\Models\Users\Profile;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'username',
        'profile_id',
        'name',
        'email',
        'password',
        'status',
        'last_login',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        
    ];


    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'roles_users', 'user_id', 'rol_id');
    }



       public function profile()
    {
        // El 'foreign key' es 'profile_id' en la tabla 'users'
        return $this->belongsTo(Profile::class, 'profile_id');
    }



    // VERIFICAR LOS PERMISOS DEL MODULO'
    public function hasModule($moduleName)
            {
                 return $this->roles()->whereHas('modules', function ($q) use ($moduleName) {
                        $q->where('name', $moduleName);
                    })->exists();
            }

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




    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
