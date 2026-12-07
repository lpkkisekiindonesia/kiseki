<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(20);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:articles,slug',
            'content' => 'required',
            'title_ja' => 'nullable|string|max:255',
            'content_ja' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120' // 5MB max
        ]);

        $data = $request->only(['title', 'content']);
        
        // Generate Slug
        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (\App\Models\Article::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $data['slug'] = $slug;

        try {
            
            $data['title_ja'] = $request->filled('title_ja') ? $request->title_ja : \App\Services\GeminiTranslator::translate($request->title);
            $data['content_ja'] = $request->filled('content_ja') ? $request->content_ja : \App\Services\GeminiTranslator::translate($request->content);
        } catch (\Exception $e) {
            $data['title_ja'] = $request->title_ja ?? $request->title;
            $data['content_ja'] = $request->content_ja ?? $request->content;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'articles/' . time() . '_' . $file->hashName();
            
            // Compress Image (resize to max 1200px width, 80% quality)
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->read($file);
            $image->scale(width: 1200);
            
            Storage::disk('public')->put($filename, (string) $image->toJpeg(80));
            $data['image_path'] = $filename;
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:articles,slug,' . $article->id,
            'content' => 'required',
            'title_ja' => 'nullable|string|max:255',
            'content_ja' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $data = $request->only(['title', 'content']);
        
        // Generate Slug
        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (\App\Models\Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $data['slug'] = $slug;

        $data['title_ja'] = $request->title_ja;
        $data['content_ja'] = $request->content_ja;

        if ($request->hasFile('image')) {
            if ($article->image_path) {
                Storage::disk('public')->delete($article->image_path);
            }
            $file = $request->file('image');
            $filename = 'articles/' . time() . '_' . $file->hashName();
            
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->read($file);
            $image->scale(width: 1200);
            
            Storage::disk('public')->put($filename, (string) $image->toJpeg(80));
            $data['image_path'] = $filename;
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        if ($article->image_path) {
            Storage::disk('public')->delete($article->image_path);
        }
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }
}


