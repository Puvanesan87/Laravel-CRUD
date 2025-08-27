<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [ 'full_name','gender','dob','age','grade','address','phone_no','email','medium','status','photo'];
       
}
