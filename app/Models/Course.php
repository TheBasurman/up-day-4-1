<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['title', 'description', 'duration'];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
