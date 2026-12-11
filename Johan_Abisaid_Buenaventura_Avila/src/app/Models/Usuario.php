<?php

/**
 * Autor: Johan Abisaid Buenaventura Avila (Desarrollador Backend)
 * Módulo: Acceso (CU-01 y CU-02) · Tareas 4.8, Plan 02, y 5.1, Plan 03
 * Proyecto: Sistema Web para Farmacia y Consultorio "Vida"
 */

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Modelo que representa a un usuario del sistema.
class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nombre_completo',
        'username',
        'password_hash',
        'rol',
        'estado',
    ];

    protected $hidden = ['password_hash'];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeMedicos($query)
    {
        return $query->where('rol', 'medico');
    }
}
