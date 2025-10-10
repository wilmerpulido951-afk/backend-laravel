<?php

namespace App\Models\Users;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'Profiles';
    protected $fillable = ['id_profile', 'name', 'description'];
}
