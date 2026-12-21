<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $site = SiteContent::settings();
        $categoryParam = $request->query('category');
        $searchParam = $request->query('q');
        $selectedCategory = is_string($categoryParam) ? trim($categoryParam) : '';
        $search = is_string($searchParam) ? trim($searchParam) : '';

        $categories = Product::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->distinct()
            ->pluck('category')
            ->all();

        $products = Product::query()
            ->where('is_active', true)
            ->when($selectedCategory !== '', function (Builder $query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';

                $query->where(function (Builder $query) use ($like): void {
                    $query->where('name', 'like', $like)
                        ->orWhere('short_description', 'like', $like)
                        ->orWhere('category', 'like', $like);
                });
            })
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        return view('site.tienda.index', [
            'site' => $site,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'products' => $products,
        ]);
    }

    public function show(string $slug): View
    {
        $site = SiteContent::settings();

        $product = Product::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Product::query()
            ->where('is_active', true)
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(3)
            ->get();

        $whatsappUrl = SiteContent::whatsappUrl(
            'Hola, quiero pedir "'.$product->name.'" ('.SiteContent::price($product->price).'). ¿Está disponible?',
            $site,
        );

        return view('site.tienda.show', [
            'site' => $site,
            'product' => $product,
            'related' => $related,
            'whatsappUrl' => $whatsappUrl,
        ]);
    }
}
