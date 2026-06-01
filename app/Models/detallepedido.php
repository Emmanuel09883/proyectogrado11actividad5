<?php

namespace App\Models;

use CodeIgniter\Model;

class DetallePedidosModel extends Model
{
    protected $table = 'detalle_pedidos';
    protected $primaryKey = 'id_detalle';

    protected $allowedFields = [
        'id_pedido',
        'id_producto',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];

    protected $useTimestamps = false;
}