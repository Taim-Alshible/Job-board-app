<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Guarded;
#[Guarded(['id','created_at','updated_at'])]
class JobPost extends Model
{
    public function skills(){
        return $this->belongsToMany(Skill::class);
    }

    public function employerProfile(){
        return $this->belongsTo(EmployerProfile::class);
    }
}
