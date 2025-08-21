<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'usuarios';

    // Clave primaria
    protected $primaryKey = 'id_usuario';

    // Permitir asignación masiva
    protected $fillable = [
        'nombre_empresa',
        'correo',
        'contrasena_hash',
        'id_rol',
        'id_sector',
        'configuracion',
        'estado_verificacion_correo',
        'ultima_actividad',
    ];

    // Ocultar campos sensibles
    protected $hidden = [
        'contrasena_hash',
    ];

    // Casts para tipos de datos
    protected $casts = [
        'configuracion' => 'array',
        'estado_verificacion_correo' => 'boolean',
        'ultima_actividad' => 'datetime',
        'fecha_registro' => 'datetime',
    ];

    // Relaciones

    // Relación con Rol
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    // Relación con Sector
    public function sector()
    {
        return $this->belongsTo(Sector::class, 'id_sector', 'id_sector');
    }

    // Formularios

}
