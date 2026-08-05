<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function labInventories()
    {
        return $this->belongsToMany(LabInventory::class, 'lab_inventory_project')
                    ->withTimestamps();
    }
}
