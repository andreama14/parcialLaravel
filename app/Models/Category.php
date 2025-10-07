<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'categoria_nombre',
        'categoria_descripcion',
        'categoria_calificacion',
        'categoria_estado',
    ];

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'fk_category_book', 'id');
    }
}
