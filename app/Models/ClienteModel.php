<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'id_cliente';

    protected $allowedFields = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'direccion',
        'fecha_registro'
    ];
}