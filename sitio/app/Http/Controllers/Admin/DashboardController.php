<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advisor;
use App\Models\Application;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'products' => Product::query()->count(),
            'published' => Product::query()->where('published', true)->count(),
            'applications' => Application::query()->count(),
            'advisors' => Advisor::query()->count(),
        ]);
    }
}
