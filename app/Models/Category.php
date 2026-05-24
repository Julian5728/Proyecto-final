<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // Relación Muchos a Muchos con Tickets
    public function tickets()
    {
        return $this->belongsToMany(Ticket::class);
    }
}