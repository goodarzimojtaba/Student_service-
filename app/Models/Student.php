<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
     use HasFactory;
     protected $fillable = [
        'fullname',
        'code_melli',
        'birth_date',
        'paye_reshte',
        'father_name',
        'darkhast',
        'role',
    ];
    public function payment(){
        return $this->hasmany(payment_stu::class);
    }
}
