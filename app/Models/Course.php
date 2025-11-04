<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    //
    

    protected $fillable = ['name', 'code', 'credit'];
    
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class);
    }

     public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
    
}