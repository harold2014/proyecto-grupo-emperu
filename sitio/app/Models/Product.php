<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'ref', 'serie', 'slug', 'modelo', 'freno', 'freno_key', 'diameter', 'load_kg', 'height',
    'fixing', 'fixing_detail', 'conductive', 'material', 'hardness', 'width', 'housing',
    'gtin', 'description', 'photos', 'specs', 'features', 'featured', 'published', 'sort_order',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'conductive' => 'boolean',
            'featured' => 'boolean',
            'published' => 'boolean',
            'photos' => 'array',
            'specs' => 'array',
            'features' => 'array',
        ];
    }

    public function applications(): BelongsToMany
    {
        return $this->belongsToMany(Application::class);
    }

    public function photo(?int $index = 0): string
    {
        $photos = $this->photos ?: [];
        $path = $photos[$index] ?? $photos[0] ?? 'img/productos/'.$this->slug.'-1.webp';

        return str_starts_with($path, 'http') ? $path : asset($path);
    }

    public function url(): string
    {
        return route('producto', $this->slug);
    }

    public function fixingLabel(): string
    {
        return match ($this->fixing) {
            'Perno' => 'perno '.$this->fixing_detail,
            'Agujero pasante' => 'agujero pasante '.$this->fixing_detail,
            'Placa de atornillado' => 'placa '.$this->fixing_detail,
            default => 'perno '.$this->fixing_detail.' para cierre centralizado',
        };
    }

    public function cardDescription(): string
    {
        $text = $this->modelo.', '.mb_strtolower($this->freno).', '.$this->fixingLabel()
            .', diámetro '.$this->diameter.' mm, capacidad de carga '.$this->load_kg
            .' kg, banda gris que no deja huella ('.$this->material.') / '.$this->hardness;

        return $this->conductive ? $text.', conductora' : $text;
    }

    public function catalogPayload(): array
    {
        return [
            'ref' => $this->ref,
            'serie' => $this->serie,
            'slug' => $this->slug,
            'modelo' => $this->modelo,
            'freno' => $this->freno,
            'frenoKey' => $this->freno_key,
            'D' => $this->diameter,
            'kg' => $this->load_kg,
            'H' => $this->height,
            'fij' => $this->fixing,
            'det' => $this->fixing_detail,
            'cond' => $this->conductive,
            'mat' => $this->material,
            'dur' => $this->hardness,
            'w' => $this->width,
            'casa' => $this->housing,
            'app' => $this->applications->pluck('slug')->values()->all(),
            'foto' => $this->photo(),
            'url' => $this->url(),
        ];
    }
}
