<?php

namespace App\Models;

use App\Observers\PostObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(PostObserver::class)]

class Post extends Model
{

    use HasFactory;

    //Habilitar asignacion masiva
    protected $fillable = [
        'title',
        'slug',
        'image_path',
        'excerpt',
        'content',
        'is_published',
        'published_at',
        'user_id',
        'category_id',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    //definir relacion con Category
    public function category(){
        return $this->belongsTo(Category::class);
    }

    //definir relacion con User
    public function user(){
        return $this->belongsTo(User::class);
    }

    //definir relacion con Comment
    function comments(){
        return $this->hasMany(Comment::class);
    }

    //definir relacion muchos a muchos con Tag
    public function tags(){
        return $this->belongsToMany(Tag::class);
    }   
}
