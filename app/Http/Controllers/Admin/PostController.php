<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        //retornar el post paginados de manera descendente
        $posts = Post::latest()->paginate();

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Category::all();

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
        ]);

        //asignar el user_id del post al usuario autenticado
        $data['user_id'] = auth('web')->id();

        $post = Post::create($data);


        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Post creado exitosamente',
            'text' => 'El post ha sido creado correctamente.',
        ]);

        return redirect()->route('admin.posts.edit', $post);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $data = request()->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'image'        => 'nullable|image|max:2048',
            'category_id'  => 'required|exists:categories,id',
            'excerpt'      => 'required_if:is_published,1|string',
            'content'      => 'required_if:is_published,1|string',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('image')) {

            // Eliminar la imagen anterior si existe
            if ($post->image_path) {
                Storage::delete($post->image_path);
            }

            // Generar nombre único basado en el slug
            $extension = $request->image->extension();
            $nameFile  = $post->slug . '.' . $extension;

            while (Storage::exists('posts/' . $nameFile)) {
                $nameFile = str_replace('.' . $extension, '-copia.' . $extension, $nameFile);
            }

            // Guardar con el nombre generado
            //$data['image_path'] = Storage::putFileAs('posts', $request->image, $nameFile);

            // Redimensionar la imagen antes de guardarla
            $upload = $request->file('image');
            $image = Image::read($upload)
                ->resize(300, 200);

            Storage::put(
                'posts/' . $nameFile,
                $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
            );

            $data['image_path'] = 'posts/' . $nameFile;
        }


        $post->update($data);

        session()->flash('swal', [
            'icon'  => 'success',
            'title' => 'Post actualizado exitosamente',
            'text'  => 'El post ha sido actualizado correctamente.',
        ]);

        return redirect()->route('admin.posts.edit', $post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
