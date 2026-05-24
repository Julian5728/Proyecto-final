<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    // Agregamos 'attachment' para permitir guardar archivos
    protected $fillable = ['title', 'description', 'status', 'priority', 'attachment'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación Muchos a Muchos con Categorías
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}