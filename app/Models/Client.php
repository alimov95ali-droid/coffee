<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Client extends  Authenticatable
{
    protected $fillable=["name","email","password"];
}
