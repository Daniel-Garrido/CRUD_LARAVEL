<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    //Habilitar asignacion masiva
    protected $fillable = ['body'];

    //definir relacion con Post
    public function post(){
        return $this->belongsTo(Post::class);
    }
}
