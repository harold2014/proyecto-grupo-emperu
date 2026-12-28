<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->orderBy('sort_order')->orderBy('serie')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['published' => true, 'photos' => [], 'specs' => [], 'features' => []]),
            'applications' => Application::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::query()->create($this->validated($request));
        $product->applications()->sync($request->input('applications', []));
        $this->storePhotos($request, $product);

        return redirect()->route('admin.products.index')->with('ok', 'Producto creado.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product->load('applications'),
            'applications' => Application::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));
        $product->applications()->sync($request->input('applications', []));
        $this->storePhotos($request, $product);

        return redirect()->route('admin.products.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('ok', 'Producto eliminado.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'ref' => ['required', 'string', 'max:40', Rule::unique('products', 'ref')->ignore($product)],
            'serie' => ['required', 'string', 'max:20'],
            'slug' => ['nullable', 'string', 'max:80', Rule::unique('products', 'slug')->ignore($product)],
            'modelo' => ['required', 'string', 'max:80'],
            'freno' => ['required', 'string', 'max:80'],
            'freno_key' => ['nullable', 'string', 'max:40'],
            'diameter' => ['required', 'integer', 'min:1'],
            'load_kg' => ['required', 'integer', 'min:1'],
            'height' => ['required', 'integer', 'min:1'],
            'fixing' => ['required', 'string', 'max:80'],
            'fixing_detail' => ['required', 'string', 'max:40'],
            'material' => ['required', 'string', 'max:40'],
            'hardness' => ['required', 'string', 'max:40'],
            'width' => ['nullable', 'integer', 'min:1'],
            'housing' => ['required', 'string', 'max:40'],
            'gtin' => ['nullable', 'string', 'max:20'],
            'description' => ['required', 'string'],
            'specs_text' => ['nullable', 'string'],
            'features_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'applications' => ['nullable', 'array'],
            'applications.*' => ['integer', 'exists:applications,id'],
            'photo_1' => ['nullable', 'image', 'max:4096'],
            'photo_2' => ['nullable', 'image', 'max:4096'],
            'photo_3' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug('serie-'.$data['serie'].'-'.$data['ref']);
        $data['freno_key'] = $data['freno_key'] ?? '';
        $data['conductive'] = $request->boolean('conductive');
        $data['featured'] = $request->boolean('featured');
        $data['published'] = $request->boolean('published');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['specs'] = $this->parseSpecs($data['specs_text'] ?? '');
        $data['features'] = $this->parseFeatures($data['features_text'] ?? '');
        unset($data['specs_text'], $data['features_text'], $data['applications'], $data['photo_1'], $data['photo_2'], $data['photo_3']);

        return $data;
    }

    private function storePhotos(Request $request, Product $product): void
    {
        $photos = $product->photos ?: [];
        $dir = public_path('uploads/productos');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        for ($i = 1; $i <= 3; $i++) {
            if (! $request->hasFile('photo_'.$i)) {
                continue;
            }
            $file = $request->file('photo_'.$i);
            $name = $product->slug.'-'.$i.'-'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $name);
            $photos[$i - 1] = 'uploads/productos/'.$name;
        }

        $product->update(['photos' => array_values($photos)]);
    }

    private function parseSpecs(string $text): array
    {
        $groups = [];
        $current = 'Datos';
        foreach (preg_split('/\R/', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (str_starts_with($line, '#')) {
                $current = trim(substr($line, 1));
                $groups[$current] ??= [];
                continue;
            }
            [$label, $value] = array_pad(explode('|', $line, 2), 2, '');
            $groups[$current][] = ['label' => trim($label), 'value' => trim($value)];
        }

        return collect($groups)->map(fn ($rows, $title) => ['title' => $title, 'rows' => $rows])->values()->all();
    }

    private function parseFeatures(string $text): array
    {
        return collect(preg_split('/\R/', $text))->map(fn ($line) => trim($line))->filter()->values()->all();
    }
}
