<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Payment_stu extends Model
{
     use HasFactory;
     public function student(){
          return $this->belongsto(student::class);
     }
    protected $fillable = [
        'student_id',
        'darkhast',
        'status',
        'transaction_id',
        'price',
    ];
}
