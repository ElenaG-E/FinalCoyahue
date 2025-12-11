<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    // Agregar 'nombre_persona_contacto' al array fillable
    protected $fillable = [
        'nombre', 
        'rut', 
        'direccion', 
        'telefono', 
        'correo',
        'nombre_persona_contacto'  
    ];

    public $timestamps = false;

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}