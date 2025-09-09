<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Entrada extends Model
{   
    use HasFactory;
    //protected $table = 'entradas'; esta linea es de ejemplo, porque en este proyecto no es necesario porque se sigue las convenciones de nombres
    //protected $primaryKey = 'id'; esta linea es igual, pero la dejo de ejemplo por si conectamos una base de datos externa
    protected $fillable = ['user_id', 'titulo', 'tag', 'contenido'];

    public function comentarios(){
        return $this->hasMany(Comentario::class);
    }

    public function usuario(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
