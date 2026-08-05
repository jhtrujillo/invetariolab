<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'keyname'];

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'profiles_modules')
                    ->withPivot('can_read', 'can_create', 'can_edit', 'can_delete');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_profiles');
    }
}
