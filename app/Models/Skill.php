<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class Skill extends Model
{
    public function jobPosts()
    {
        return $this->belongsToMany(JobPost::class);
    }
}
