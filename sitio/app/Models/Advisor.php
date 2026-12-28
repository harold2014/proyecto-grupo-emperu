<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name', 'area', 'help', 'phone', 'sort_order', 'active'])]
class Advisor extends Model
{
    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function payload(): array
    {
        return [
            'id' => $this->slug,
            'nombre' => $this->name,
            'area' => $this->area,
            'ayuda' => $this->help,
            'tel' => $this->phone,
        ];
    }
}
