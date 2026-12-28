<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        return view('admin.applications.index', [
            'applications' => Application::query()->withCount('products')->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.applications.form', [
            'application' => new Application(['published' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $application = Application::query()->create($this->validated($request));
        $this->storeImage($request, $application);

        return redirect()->route('admin.applications.index')->with('ok', 'Aplicación creada.');
    }

    public function edit(Application $application): View
    {
        return view('admin.applications.form', compact('application'));
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        $application->update($this->validated($request, $application));
        $this->storeImage($request, $application);

        return redirect()->route('admin.applications.index')->with('ok', 'Aplicación actualizada.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $application->delete();

        return redirect()->route('admin.applications.index')->with('ok', 'Aplicación eliminada.');
    }

    private function validated(Request $request, ?Application $application = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:80', Rule::unique('applications', 'slug')->ignore($application)],
            'title' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'whatsapp_message' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['published'] = $request->boolean('published');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['image'] = $application?->image ?: 'img/aplicaciones/app-medico.webp';
        unset($data['image_file']);

        return $data;
    }

    private function storeImage(Request $request, Application $application): void
    {
        if (! $request->hasFile('image_file')) {
            return;
        }

        $dir = public_path('uploads/aplicaciones');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image_file');
        $name = $application->slug.'-'.time().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $name);
        $application->update(['image' => 'uploads/aplicaciones/'.$name]);
    }
}
