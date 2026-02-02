<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable=['title_uz','title_ru','image','slug','category_id','view','body_uz','body_ru','meta_title','meta_description','meta_keywords', 'is_special'];

    public function tegs(){
        return $this->belongsToMany(Teg::class);
    }
}
