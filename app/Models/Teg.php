<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teg extends Model
{
    protected $fillable=['name_uz','name_ru', 'slug'];

    public function posts(){
        return $this->belongsToMany(Post::class);
    }
}
