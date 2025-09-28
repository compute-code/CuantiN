<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class credentials extends Model
{
    protected $table='userdetails';
    protected $fillable=['name','password','phonenumber','email','status','joined_at'];
    protected $primaryKey="MainKey";
}
