<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advisor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdvisorController extends Controller
{
    public function index(): View
    {
        return view('admin.advisors.index', [
            'advisors' => Advisor::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.advisors.form', [
            'advisor' => new Advisor(['active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Advisor::query()->create($this->validated($request));

        return redirect()->route('admin.advisors.index')->with('ok', 'Asesor creado.');
    }

    public function edit(Advisor $advisor): View
    {
        return view('admin.advisors.form', compact('advisor'));
    }

    public function update(Request $request, Advisor $advisor): RedirectResponse
    {
        $advisor->update($this->validated($request, $advisor));

        return redirect()->route('admin.advisors.index')->with('ok', 'Asesor actualizado.');
    }

    public function destroy(Advisor $advisor): RedirectResponse
    {
        $advisor->delete();

        return redirect()->route('admin.advisors.index')->with('ok', 'Asesor eliminado.');
    }

    private function validated(Request $request, ?Advisor $advisor = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:40', Rule::unique('advisors', 'slug')->ignore($advisor)],
            'area' => ['required', 'string', 'max:80'],
            'help' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['area']);
        $data['active'] = $request->boolean('active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
