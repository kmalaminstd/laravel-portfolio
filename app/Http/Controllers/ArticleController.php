<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('category')->latest()->paginate(15);

        return view('admin.articles.index', [
            'articles' => $articles,
            'pageTitle' => 'Articles',
            'breadcrumbs' => [['label' => 'Articles']],
        ]);
    }

    public function publicIndex()
    {
        $articles = Article::published()->with('category')->latest()->paginate(10);

        return view('home.articles', [
            'articles' => $articles,
            'pageTitle' => 'Blog',
        ]);
    }

    public function publicShow(Article $article)
    {
        if (!$article->is_published || !$article->published_at || $article->published_at > now()) {
            abort(404);
        }

        $article->increment('view_count');

        return view('home.article', [
            'article' => $article,
            'pageTitle' => $article->title,
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.articles.create', [
            'categories' => $categories,
            'pageTitle' => 'Create Article',
            'breadcrumbs' => [
                ['label' => 'Articles', 'url' => url('/admin/article')],
                ['label' => 'Create'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->makeSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        Article::create($data);

        return redirect('/admin/article')->with('success', 'Article created.');
    }

    public function edit(Article $article)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => $categories,
            'pageTitle' => 'Edit Article',
            'breadcrumbs' => [
                ['label' => 'Articles', 'url' => url('/admin/article')],
                ['label' => $article->title],
            ],
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->makeSlug($data['title'], $article->id);
        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published'] && empty($article->published_at)) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $article->update($data);

        return redirect('/admin/article')->with('success', 'Article updated.');
    }

    public function destroy(Article $article)
    {
        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }
        $article->delete();

        return back()->with('success', 'Article deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:articles,slug',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
        ]);
    }

    private function makeSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $i = 1;
        while (Article::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
