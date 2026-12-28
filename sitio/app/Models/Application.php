<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'name', 'title', 'description', 'image', 'whatsapp_message', 'sort_order', 'published'])]
class Application extends Model
{
    protected function casts(): array
    {
        return [
            'published' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function imageUrl(): string
    {
        return str_starts_with($this->image, 'http') ? $this->image : asset($this->image);
    }

    public function url(): string
    {
        return route('aplicacion', $this->slug);
    }
}
