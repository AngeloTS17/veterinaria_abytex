<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $site = SiteContent::settings();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $featuredServices = $services->where('is_featured', true)->values();

        if ($featuredServices->isEmpty()) {
            $featuredServices = $services->take(6)->values();
        }

        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('name')
            ->limit(4)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->limit(4)
                ->get();
        }

        $teamMembers = TeamMember::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(3)
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_visible', true)
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $news = Post::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $whatsappUrl = SiteContent::whatsappUrl(
            'Hola, quiero información sobre los servicios de '.$site['site_name'].'.',
            $site,
        );

        return view('site.home', [
            'site' => $site,
            'services' => $services,
            'featuredServices' => $featuredServices,
            'featuredProducts' => $featuredProducts,
            'teamMembers' => $teamMembers,
            'testimonials' => $testimonials,
            'faqs' => $faqs,
            'news' => $news,
            'whatsappUrl' => $whatsappUrl,
        ]);
    }
}
