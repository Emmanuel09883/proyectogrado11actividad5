<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidosModel extends Model
{
    protected $table = 'pedidos';
    protected $primaryKey = 'id_pedido';

    protected $allowedFields = [
        'id_cliente',
        'fecha_pedido',
        'total'
    ];

    protected $useTimestamps = false;
}