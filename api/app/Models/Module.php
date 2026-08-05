<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'relative_ur'];

    public function profiles()
    {
        return $this->belongsToMany(Profile::class, 'profiles_modules');
    }
}
