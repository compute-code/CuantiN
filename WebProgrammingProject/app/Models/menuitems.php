<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class menuitems extends Model
{
    //
    protected $fillable=["name","image","menutype","description"];
    protected $primaryKey="id";
}
