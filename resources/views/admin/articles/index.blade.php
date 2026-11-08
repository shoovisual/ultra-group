@extends('layouts.admin')

@section('title', 'News and articles')
@section('subtitle', $articles->count().' in the library.')

@section('actions')
    <a href="{{ route('news') }}" target="_blank" class="text-sm text-[#6b6b6b] hover:text-ink">View page</a>
    <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 bg-primary px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
        <i data-lucide="plus" class="h-4 w-4"></i>
        Add article
    </a>
@endsection

@section('content')
    <div class="overflow-x-auto bg-white">
        <table class="w-full min-w-[48rem] text-sm">
            <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                <tr>
                    <th class="px-5 py-3">Article</th>
                    <th class="px-5 py-3">Type</th>
                    <th class="px-5 py-3">Published</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr class="border-t border-[#eceae4]">
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="flex items-center gap-3">
                                <img src="{{ $article->imageUrl() }}" alt="" class="h-12 w-16 shrink-0 object-cover">
                                <span>
                                    <span class="block font-semibold hover:underline">{{ $article->title }}</span>
                                    <span class="block text-xs text-[#6b6b6b]">{{ $article->excerpt }}</span>
                                </span>
                            </a>
                        </td>
                        <td class="px-5 py-3">{{ $article->category }}</td>
                        <td class="px-5 py-3 text-[#6b6b6b]">{{ $article->published_at?->format('j M Y') }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $article->is_published ? 'bg-[#e6f4ea] text-[#1f7a3e]' : 'bg-[#f1f1ee] text-[#6b6b6b]' }}">{{ $article->is_published ? 'Published' : 'Hidden' }}</span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-3">
                                @if ($article->is_published)
                                    <a href="{{ route('news.show', $article) }}" target="_blank" class="inline-flex rounded-full bg-ink/10 p-1.5 text-ink" aria-label="View {{ $article->title }}" title="View">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.articles.edit', $article) }}" class="inline-flex rounded-full bg-primary/30 p-1.5 text-ink" aria-label="Edit {{ $article->title }}" title="Edit">
                                    <i data-lucide="edit" class="h-4 w-4"></i>
                                </a>
                                <form method="post" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Delete ' + {{ \Illuminate\Support\Js::from($article->title) }} + '?')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="inline-flex rounded-full bg-red-100 p-1.5 text-red-600" aria-label="Delete {{ $article->title }}" title="Delete">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-[#6b6b6b]">No articles yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
