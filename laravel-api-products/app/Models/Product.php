<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // 1. Sobreescribe la clave primaria a id_product [cite: 16]
    protected $primaryKey = 'id_product';

    // 2. Define los campos que se pueden asignar masivamente (\$fillable) [cite: 6]
    protected $fillable = [
        'product_name',
        'product_description',
        'product_price',
        'product_stock',
        'product_status',
    ];

    // Opcional: Conversión de tipos de datos para asegurar el formato correcto [cite: 18, 25, 29, 33, 37]
    protected $casts = [
        'product_price' => 'double',
        'product_stock' => 'integer',
        'product_status' => 'boolean',
    ];
}
