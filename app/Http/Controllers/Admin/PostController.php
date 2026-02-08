<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    
    public function index()
    {
        $posts = Post::with(['category', 'user'])
            ->latest()
            ->paginate(15);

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
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'is_breaking' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

       
        $validated['user_id'] = auth()->id();

    
        $validated['slug'] = Str::slug($validated['title']);

       
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Post::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $validated['is_breaking'] = $request->has('is_breaking') ? true : false;

       
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

       
        Post::create($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post created successfully!');
    }

    
    public function show(Post $post)
    {
        $post->load(['category', 'user']);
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
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'is_breaking' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

      
        $validated['slug'] = Str::slug($validated['title']);

       
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Post::where('slug', $validated['slug'])->where('id', '!=', $post->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

      
        $validated['is_breaking'] = $request->has('is_breaking') ? true : false;

      
        if ($request->hasFile('image')) {
         
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

       
        $post->update($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post updated successfully!');
    }

   
    public function destroy(Post $post)
    {
      
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

       
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post deleted successfully!');
    }
}
