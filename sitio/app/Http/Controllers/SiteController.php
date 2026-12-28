<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $featured = Product::query()
            ->with('applications')
            ->where('published', true)
            ->where('featured', true)
            ->orderBy('sort_order')
            ->get();

        $applications = Application::query()
            ->withCount(['products' => fn ($q) => $q->where('published', true)])
            ->where('published', true)
            ->orderBy('sort_order')
            ->get();

        return view('site.home', [
            'featured' => $featured,
            'applications' => $applications,
            'diameters' => Product::query()->where('published', true)->distinct()->orderBy('diameter')->pluck('diameter'),
        ]);
    }

    public function catalog(): View
    {
        return view('site.catalog', [
            'catalog' => $this->catalogPayload(),
            'applicationsMap' => $this->applicationsMap(),
        ]);
    }

    public function applications(): View
    {
        $applications = Application::query()
            ->withCount(['products' => fn ($q) => $q->where('published', true)])
            ->where('published', true)
            ->orderBy('sort_order')
            ->get();

        return view('site.applications', compact('applications'));
    }

    public function application(string $slug): View
    {
        $application = Application::query()->where('published', true)->where('slug', $slug)->firstOrFail();

        return view('site.application', [
            'application' => $application,
            'catalog' => $this->catalogPayload($application->slug),
            'applicationsMap' => $this->applicationsMap(),
        ]);
    }

    public function product(string $slug): View
    {
        $product = Product::query()
            ->with('applications')
            ->where('published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Product::query()
            ->with('applications')
            ->where('published', true)
            ->where('id', '!=', $product->id)
            ->whereHas('applications', fn ($q) => $q->whereIn('applications.id', $product->applications->pluck('id')))
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $variants = Product::query()
            ->where('published', true)
            ->where('serie', $product->serie)
            ->orderBy('diameter')
            ->orderBy('load_kg')
            ->orderBy('height')
            ->get()
            ->map(fn (Product $item) => [
                'ref' => $item->ref,
                'url' => $item->url(),
                'D' => $item->diameter,
                'kg' => $item->load_kg,
                'H' => $item->height,
                'fij' => $item->fixing,
                'det' => $item->fixing_detail,
                'freno' => $item->freno,
                'cond' => $item->conductive,
                'current' => $item->id === $product->id,
            ])
            ->values();

        return view('site.product', compact('product', 'related', 'variants'));
    }

    public function favorites(): View
    {
        return view('site.favorites', [
            'catalog' => $this->catalogPayload(),
        ]);
    }

    public function about(): View
    {
        return view('site.about');
    }

    public function contact(): View
    {
        return view('site.contact');
    }

    private function catalogPayload(?string $application = null): array
    {
        $query = Product::query()->with('applications')->where('published', true)->orderBy('sort_order');

        if ($application) {
            $query->whereHas('applications', fn ($q) => $q->where('slug', $application));
        }

        return $query->get()->map->catalogPayload()->values()->all();
    }

    private function applicationsMap(): array
    {
        return Application::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->pluck('name', 'slug')
            ->all();
    }
}
