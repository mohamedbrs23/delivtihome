<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /*****************************
     *  🔹 Vérification Admin
     *****************************/
    private function checkAdmin()
    {
        if (!session()->has('admin_logged')) {
            return redirect()->route('admin.login')->send();
        }
    }

    /*****************************
     *  🔹 Actions Admin
     *****************************/

    // Liste des articles
    public function index()
    {
        $this->checkAdmin();

        $blogs = Blog::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    // Formulaire création
    public function create()
    {
        $this->checkAdmin();

        return view('admin.blogs.create');
    }

    // Stockage nouvel article
    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'title'   => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image'   => 'nullable|image|max:2048',
            'status'  => 'required|boolean',
        ]);

        $data = $request->only(['title', 'excerpt', 'content', 'status']);

        $slug = Str::slug($request->title);
        $count = Blog::where('slug', $slug)->count();
        if ($count > 0) $slug .= '-' . ($count + 1);
        $data['slug'] = $slug;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Article créé avec succès !');
    }

    // Formulaire édition
    public function edit(Blog $blog)
    {
        $this->checkAdmin();

        return view('admin.blogs.edit', compact('blog'));
    }

    // Mise à jour article
    public function update(Request $request, Blog $blog)
    {
        $this->checkAdmin();

        $request->validate([
            'title'   => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image'   => 'nullable|image|max:2048',
            'status'  => 'required|boolean',
        ]);

        $data = $request->only(['title', 'excerpt', 'content', 'status']);

        $slug = Str::slug($request->title);
        $count = Blog::where('slug', $slug)->where('id', '!=', $blog->id)->count();
        if ($count > 0) $slug .= '-' . ($count + 1);
        $data['slug'] = $slug;

        if ($request->hasFile('image')) {
            if ($blog->image) \Storage::disk('public')->delete($blog->image);
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Article mis à jour avec succès !');
    }

    // Supprimer article
    public function destroy(Blog $blog)
    {
        $this->checkAdmin();

        if ($blog->image) \Storage::disk('public')->delete($blog->image);
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Article supprimé !');
    }
}
