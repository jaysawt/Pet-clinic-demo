<?php

namespace App\Models;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Clinic extends Model
{
    use SoftDeletes;

    protected $fillable = ['clinic_name','location','address','website','phone','working_hours','email','status'];

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class)->withPivot(['status','availability','charges'])->withTimestamps();
    }
}
