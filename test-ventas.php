<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());

// Ver pedidos existentes
$pedidos = DB::table('pedidos')->get();
echo "<h2>Pedidos existentes:</h2>";
echo "<pre>".print_r($pedidos, true)."</pre>";

// Ver items en pedido_producto
$items = DB::table('pedido_producto')->get();
echo "<h2>Items en pedido_producto:</h2>";
echo "<pre>".print_r($items, true)."</pre>";

// Probar consulta del reporte
$resultados = DB::table('pedido_producto')
    ->join('productos', 'pedido_producto.producto_id', '=', 'productos.id')
    ->join('pedidos', 'pedido_producto.pedido_id', '=', 'pedidos.id')
    ->select('productos.nombre', 'pedido_producto.cantidad', 'productos.precio')
    ->get();

echo "<h2>Resultados de prueba:</h2>";
echo "<pre>".print_r($resultados, true)."</pre>";