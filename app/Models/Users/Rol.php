<?php

namespace App\Models\Users;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Module;


class Rol extends Model
{
    protected $table = 'roles';  // Aquí aseguramos que la tabla sea "roles"
    protected $fillable = ['id_rol', 'name', 'description'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'roles_users', 'rol_id', 'user_id');
    }


    public function modules()
    {
        return $this->belongsToMany(Module::class, 'roles_modules', 'rol_id', 'module_id');
    }

}
