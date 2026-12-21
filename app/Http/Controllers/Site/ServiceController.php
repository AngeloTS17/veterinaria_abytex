<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $site = SiteContent::settings();
        $categoryParam = $request->query('category');
        $selectedCategory = is_string($categoryParam) ? trim($categoryParam) : '';

        $categories = Service::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->distinct()
            ->pluck('category')
            ->all();

        $services = Service::query()
            ->where('is_active', true)
            ->when($selectedCategory !== '', function (Builder $query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('site.servicios.index', [
            'site' => $site,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'services' => $services,
            'whatsappUrl' => SiteContent::whatsappUrl('Hola, quiero información sobre los servicios veterinarios.', $site),
        ]);
    }

    public function show(string $slug): View
    {
        $site = SiteContent::settings();

        $service = Service::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Service::query()
            ->where('is_active', true)
            ->where('category', $service->category)
            ->where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(3)
            ->get();

        return view('site.servicios.show', [
            'site' => $site,
            'service' => $service,
            'related' => $related,
            'whatsappUrl' => SiteContent::whatsappUrl(
                'Hola, quiero consultar por el servicio de '.$service->name.'.',
                $site,
            ),
        ]);
    }
}
