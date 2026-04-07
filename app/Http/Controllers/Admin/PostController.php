<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('category')->latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'required|string|unique:posts,slug',
            'excerpt'      => 'required|string',
            'content'      => 'required|string',
            'image'        => 'nullable|image|max:2048',
            'user_id'      => 'required|exists:users,id',
            'category_id'  => 'required|exists:categories,id',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        // Subir imagen si existe
        if ($request->hasFile('image')) {
            $validated['img_path'] = $request->file('image')->store('posts', 'public');
        } else {
            $validated['img_path'] = 'posts/default.jpg';
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('info', 'Post creado.');
    }

    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'required|string|unique:posts,slug,' . $post->id,
            'excerpt'      => 'required|string',
            'content'      => 'required|string',
            'image'        => 'nullable|image|max:2048',
            'user_id'      => 'required|exists:users,id',
            'category_id'  => 'required|exists:categories,id',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        // Subir nueva imagen y eliminar la anterior
        if ($request->hasFile('image')) {
            if ($post->img_path && $post->img_path !== 'posts/default.jpg') {
                Storage::disk('public')->delete($post->img_path);
            }
            $validated['img_path'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Post actualizado.');
    }

    public function destroy(Post $post)
    {
        // Eliminar imagen al borrar el post
        if ($post->img_path && $post->img_path !== 'posts/default.jpg') {
            Storage::disk('public')->delete($post->img_path);
        }

        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post eliminado.');
    }
}