<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Task;

class Project extends Model
{
    use HasFactory;
    
    protected $fillable=[
        'name',
        'description',
        'status'
    ];

    public function tasks()
    {
    return $this->hasMany(Task::class);
    }
}
