<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SolutionController extends Controller
{
    public function index(): View
    {
        return view('admin.solutions.index', ['solutions' => Solution::ordered()->get()]);
    }

    public function create(): View
    {
        $count = Solution::count();

        return view('admin.solutions.edit', [
            'solution' => new Solution([
                'sort_order' => $count === 0 ? 0 : ((int) Solution::max('sort_order')) + 1,
                'number' => str_pad((string) ($count + 1), 2, '0', STR_PAD_LEFT),
                'cta_label' => 'Talk to our team',
                'cta_url' => 'contact',
                'card_cta' => 'Find out more',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Solution::uniqueSlug($data['title']);
        $data['number'] = str_pad((string) (Solution::count() + 1), 2, '0', STR_PAD_LEFT);
        $data['image'] = $this->storeImage($request, $data['slug']);

        $solution = Solution::create($data);

        return redirect()->route('admin.solutions.edit', $solution)->with('status', 'Solution added.');
    }

    public function edit(Solution $solution): View
    {
        return view('admin.solutions.edit', ['solution' => $solution]);
    }

    public function update(Request $request, Solution $solution): RedirectResponse
    {
        $data = $this->validated($request, $solution);

        if ($image = $this->storeImage($request, $solution->slug)) {
            $data['image'] = $image;
        }

        $solution->update($data);

        return redirect()->route('admin.solutions.edit', $solution)->with('status', 'Solution saved.');
    }

    private function validated(Request $request, ?Solution $solution = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'eyebrow' => ['required', 'string', 'max:120'],
            'heading' => ['required', 'string', 'max:160'],
            'body' => ['nullable', 'string', 'max:2000'],
            'card_body' => ['nullable', 'string', 'max:200'],
            'card_tags' => ['nullable', 'string', 'max:500'],
            'card_cta' => ['nullable', 'string', 'max:80'],
            'items' => ['nullable', 'string', 'max:3000'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $split = fn (?string $text) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text))));
        $data['card_tags'] = $split($data['card_tags'] ?? null);
        $data['items'] = $split($data['items'] ?? null);
        $data['sort_order'] = (int) ($data['sort_order'] ?? $solution?->sort_order ?? 0);
        unset($data['image_file']);

        return $data;
    }

    private function storeImage(Request $request, string $slug): ?string
    {
        if (! $request->hasFile('image_file')) {
            return null;
        }

        $file = $request->file('image_file');
        $name = 'solution-'.$slug.'-'.Str::lower(Str::random(6)).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('images/home'), $name);

        return $name;
    }
}
