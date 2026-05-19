<?php


namespace App\Observers;
use App\Models\Post;

class PostObserver
{
    //
    public function updating(Post $post)
    {
        // Si el post se marca como publicado y no tiene fecha de publicación, asignar la fecha actual
        if($post->is_published == 1 && !$post->published_at){
            $post->published_at = now();  
        }

    }
    
}
