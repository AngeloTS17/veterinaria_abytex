<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $site = SiteContent::settings();

        $teamMembers = TeamMember::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('site.equipo.index', [
            'site' => $site,
            'teamMembers' => $teamMembers,
            'whatsappUrl' => SiteContent::whatsappUrl('Hola, quiero información sobre el equipo veterinario.', $site),
        ]);
    }
}
