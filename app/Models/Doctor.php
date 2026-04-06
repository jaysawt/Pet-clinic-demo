<?php

namespace App\Models;

use App\Models\Clinic;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use SoftDeletes;

    protected $fillable = ['name','speciality','experience','education','phone_number'];

    public function clinics(){
        return $this->belongsToMany(Clinic::class)->withPivot(['status','availability','charges'])->withTimestamps();
    }
}
