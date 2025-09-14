<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();
        return view('Veterinarians.blog.index', compact('blogs'));
    }
    public function showpage()
    {
        $blogs = Blog::latest()->paginate(6);
        return view('user.blog', compact('blogs'));
    }
    
    public function create()
    {
        return view('Veterinarians.blog.create');
    }

    /**
     * Store new blog
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'image'   => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'content' => 'required|string',
            'author'  => 'nullable|string|max:255',
        ]);

        $imageName = $request->file('image')->getClientOriginalName();
        $path = $request->file('image')->storeAs('blogs', $imageName, 'public');

        Blog::create([
            'title'   => $request->title,
            'image'   => 'blogs/'.$imageName,
            'content' => $request->content,
            'author'  => $request->author ?? 'Admin',
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(Blog $blog)
    {
        return view('Veterinarians.blog.edit', compact('blog'));
    }

    /**
     * Update blog
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'content' => 'required|string',
            'author'  => 'nullable|string|max:255',
        ]);

        // handle new image
        if ($request->hasFile('image')) {
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }

            $imageName = $request->file('image')->getClientOriginalName();
            $path = $request->file('image')->storeAs('blogs', $imageName, 'public');
            $blog->image = 'blogs/'.$imageName;
        }

        $blog->title   = $request->title;
        $blog->content = $request->content;
        $blog->author  = $request->author ?? 'Admin';
        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    /**
     * Delete blog
     */
    public function destroy(Blog $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }
}
