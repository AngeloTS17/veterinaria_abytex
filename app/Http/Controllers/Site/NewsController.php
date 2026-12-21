<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $site = SiteContent::settings();
        $categoryParam = $request->query('category');
        $selectedCategory = is_string($categoryParam) ? trim($categoryParam) : '';

        $categories = Post::query()
            ->published()
            ->orderBy('category')
            ->distinct()
            ->pluck('category')
            ->all();

        $featured = Post::query()
            ->published()
            ->when($selectedCategory !== '', function (Builder $query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->where('is_featured', true)
            ->orderByDesc('published_at')
            ->first();

        $posts = Post::query()
            ->published()
            ->when($selectedCategory !== '', function (Builder $query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('site.noticias.index', [
            'site' => $site,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'featured' => $featured,
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): View
    {
        $site = SiteContent::settings();

        $post = Post::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $post->loadMissing('teamMember');

        $related = Post::query()
            ->published()
            ->where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $shareUrl = 'https://wa.me/?text='.rawurlencode(
            $post->title.' - '.route('noticias.show', ['slug' => $post->slug]),
        );

        return view('site.noticias.show', [
            'site' => $site,
            'post' => $post,
            'related' => $related,
            'shareUrl' => $shareUrl,
        ]);
    }
}
