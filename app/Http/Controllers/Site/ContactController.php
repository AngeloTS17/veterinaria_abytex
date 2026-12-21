<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\SiteContent;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $site = SiteContent::settings();

        return view('site.contacto.index', [
            'site' => $site,
            'whatsappUrl' => SiteContent::whatsappUrl('Hola, quiero comunicarme con la clínica.', $site),
        ]);
    }
}
