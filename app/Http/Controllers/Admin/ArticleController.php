<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::query()->latestPublished()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => new Article([
                'category' => 'News',
                'published_at' => now()->toDateString(),
                'is_published' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Article::uniqueSlug($data['title']);
        $data['image'] = $this->storeImage($request, $data['slug']);

        $article = Article::create($data);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Article added.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', ['article' => $article]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request);

        if ($data['title'] !== $article->title) {
            $data['slug'] = Article::uniqueSlug($data['title'], $article->id);
        }

        if ($image = $this->storeImage($request, $data['slug'] ?? $article->slug)) {
            $data['image'] = $image;
        }

        $article->update($data);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Article saved.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteUploadedImage($article->image);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Article deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:'.implode(',', array_keys(Article::CATEGORIES))],
            'excerpt' => ['nullable', 'string', 'max:280'],
            'body' => ['nullable', 'string', 'max:20000'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? now()->toDateString();
        unset($data['image_file']);

        return $data;
    }

    private function storeImage(Request $request, string $slug): ?string
    {
        if (! $request->hasFile('image_file')) {
            return null;
        }

        $directory = public_path('images/news');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $file = $request->file('image_file');
        $name = $slug.'-'.Str::lower(Str::random(6)).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $name);

        return 'images/news/'.$name;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'images/news/')) {
            return;
        }

        $file = public_path($path);

        if (is_file($file)) {
            unlink($file);
        }
    }
}
