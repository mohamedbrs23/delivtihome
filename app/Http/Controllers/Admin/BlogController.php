<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // Liste des articles
    public function index()
    {
        $blogs = Blog::latest()->paginate(10); // pagination admin
        return view('admin.blogs.index', compact('blogs'));
    }

    // Formulaire création
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Stockage nouvel article
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'title'   => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image'   => 'nullable|image|max:2048',
            'status'  => 'required|boolean',
        ]);

        $data = $request->only(['title', 'excerpt', 'content', 'status']);

        // Slug unique
        $slug = Str::slug($request->title);
        $count = Blog::where('slug', $slug)->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }
        $data['slug'] = $slug;

        // Upload image si présent
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Article créé avec succès !');
    }

    // Formulaire édition
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    // Mise à jour article
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image'   => 'nullable|image|max:2048',
            'status'  => 'required|boolean',
        ]);

        $data = $request->only(['title', 'excerpt', 'content', 'status']);

        // Slug unique (ignore l'article actuel)
        $slug = Str::slug($request->title);
        $count = Blog::where('slug', $slug)->where('id', '!=', $blog->id)->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }
        $data['slug'] = $slug;

        // Upload nouvelle image si présente
        if ($request->hasFile('image')) {
            // Supprime ancienne image si existante
            if ($blog->image) {
                \Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Article mis à jour avec succès !');
    }

    // Supprimer article
    public function destroy(Blog $blog)
    {
        // Supprime image si existe
        if ($blog->image) {
            \Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Article supprimé !');
    }
}
