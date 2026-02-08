<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
  
    public function index()
    {

        $categories = Category::all();

        $sliderPosts = Post::published()
            ->whereNotNull('image')
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        $breakingNews = Post::published()
            ->breaking()
            ->orderBy('published_at', 'desc')
            ->take(10)
            ->get();

        $latestNews = Post::published()
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();

        $mainFeedPosts = Post::published()
            ->orderBy('published_at', 'desc')
            ->skip(6)
            ->take(12)
            ->get();

        return view('home', compact(
            'categories',
            'sliderPosts',
            'breakingNews',
            'latestNews',
            'mainFeedPosts'
        ));
    }

    public function showCategory($slug)
    {
      
        $category = Category::where('slug', $slug)->firstOrFail();

        $categories = Category::all();

        $posts = Post::where('category_id', $category->id)
            ->published()
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('frontend.category', compact('category', 'categories', 'posts'));
    }

    public function showPost($slug)
    {
        $post = Post::where('slug', $slug)
            ->published()
            ->with(['category', 'user'])
            ->firstOrFail();

        $categories = Category::all();

        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->published()
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        return view('frontend.post', compact('post', 'categories', 'relatedPosts'));
    }
    public function search(Request $request)
    {
        $query = $request->input('query');

        if (!$query) {
            return redirect()->route('home');
        }

        $posts = Post::where('title', 'LIKE', "%{$query}%")
            ->orWhere('content', 'LIKE', "%{$query}%")
            ->published() 
            ->orderBy('published_at', 'desc')
            ->get();

        $categories = Category::all();

        return view('frontend.search', compact('posts', 'query', 'categories'));
    }
 
    public function profile()
    {
        $user = auth()->user();
        return view('frontend.profile', compact('user'));
    }

    public function deleteAccount()
    {
        $user = auth()->user(); 
        
        auth()->logout();       
        $user->delete();        

        return redirect('/')->with('status', 'Account deleted successfully!');
    }
}

