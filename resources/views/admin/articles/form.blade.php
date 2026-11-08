@extends('layouts.admin')

@section('title', $article->exists ? 'Edit article' : 'Add article')
@section('subtitle', $article->exists ? $article->title : 'A new item for News and articles.')

@section('actions')
    @if ($article->exists && $article->is_published)
        <a href="{{ route('news.show', $article) }}" target="_blank" class="text-sm text-[#6b6b6b] hover:text-ink">View on site</a>
    @endif
    <a href="{{ route('admin.articles.index') }}" class="text-sm font-semibold hover:underline">All articles</a>
@endsection

@section('content')
    @php $field = 'mt-1.5 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink'; @endphp

    <form method="post" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_20rem]">
        @csrf
        @if ($article->exists) @method('put') @endif

        <section class="bg-white p-6">
            <h2 class="font-bold">Article</h2>
            <div class="mt-4 grid gap-4">
                <label class="block text-sm font-medium">Title *
                    <input name="title" required value="{{ old('title', $article->title) }}" class="{{ $field }} h-11">
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium">Type *
                        <select name="category" required class="{{ $field }} h-11">
                            @foreach (\App\Models\Article::CATEGORIES as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $article->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">Published on
                        <input name="published_at" type="date" value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}" class="{{ $field }} h-11">
                    </label>
                </div>
                <label class="block text-sm font-medium">Summary
                    <textarea name="excerpt" rows="3" maxlength="280" class="{{ $field }} py-2.5">{{ old('excerpt', $article->excerpt) }}</textarea>
                </label>
                <label class="block text-sm font-medium">Body <span class="font-normal text-[#8a8a8a]">(leave a blank line between paragraphs)</span>
                    <textarea name="body" rows="12" class="{{ $field }} py-2.5">{{ old('body', $article->body) }}</textarea>
                </label>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="bg-white p-6">
                <h2 class="font-bold">Photo</h2>
                @if ($article->image)
                    <img src="{{ $article->imageUrl() }}" alt="" class="mt-4 aspect-[4/3] w-full object-cover">
                @endif
                <label class="mt-4 block text-sm font-medium">{{ $article->image ? 'Replace photo' : 'Add photo' }}
                    <input name="image_file" type="file" accept="image/*" class="mt-1.5 block w-full text-sm file:mr-3 file:border-0 file:bg-ink file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                </label>
            </section>
            <section class="bg-white p-6">
                <label class="flex items-start gap-3 text-sm">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published)) class="mt-0.5 h-4 w-4 accent-[#FFCA08]">
                    <span><span class="block font-semibold">Visible on the website</span><span class="text-xs text-[#6b6b6b]">Hidden articles stay in the admin.</span></span>
                </label>
                <button type="submit" class="mt-5 inline-flex w-full items-center justify-between bg-primary px-4 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                    {{ $article->exists ? 'Save changes' : 'Add article' }}
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </section>
        </aside>
    </form>

    @if ($article->exists)
        <form method="post" action="{{ route('admin.articles.destroy', $article) }}" class="mt-6" onsubmit="return confirm('Delete ' + {{ \Illuminate\Support\Js::from($article->title) }} + '?')">
            @csrf
            @method('delete')
            <button type="submit" class="text-sm text-[#b42318] hover:underline">Delete this article</button>
        </form>
    @endif
@endsection
