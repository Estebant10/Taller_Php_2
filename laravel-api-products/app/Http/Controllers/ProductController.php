<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest; // Necesitas esta clase
use App\Http\Requests\UpdateProductRequest; // Necesitas esta clase
use Illuminate\Http\Response;

class ProductController extends Controller
{
    // index: Listar todos
    public function index()
    {
        return response()->json(Product::all());
    }

    // store: Crear nuevo (usa StoreProductRequest para la validación)
    public function store(StoreProductRequest $request) 
    {
        // El método validated() contiene solo los datos que pasaron la validación
        $product = Product::create($request->validated());
        return response()->json($product, Response::HTTP_CREATED); // 201 Created
    }

    // show: Mostrar uno
    public function show(Product $product)
    {
        return response()->json($product);
    }

    // update: Actualizar (usa UpdateProductRequest para la validación)
    public function update(UpdateProductRequest $request, Product $product) 
    {
        $product->update($request->validated());
        return response()->json($product);
    }

    // destroy: Eliminar
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204 No Content
    }
}