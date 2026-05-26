<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'text', 'image', 'categorias_id'];

    // Dizendo que este Post PERTENCE A uma Categoria
    public function categoria() 
    {
        return $this->belongsTo(Categoria::class);
    }

    // Metodo para retornar o caminho completo da imagem
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
