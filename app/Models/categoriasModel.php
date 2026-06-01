<?php

namespace App\Models;

use CodeIgniter\Model;

class productosmodel extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_productos';

    protected $allowedFields = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'id_clientes'
    ];

    protected $useTimestamps = false;
}