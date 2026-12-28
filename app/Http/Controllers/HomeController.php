<?php

namespace App\Http\Controllers;

use App\Services\ConsoleCatalogService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(
        Request $request,
        ConsoleCatalogService $catalog
    ): Response {
        return Inertia::render(
            'welcome',
            $catalog->search($request)
        );
    }
}
