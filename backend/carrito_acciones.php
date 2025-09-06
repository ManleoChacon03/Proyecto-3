<?php
session_start();
require 'db.php';

if (!isset($_SESSION['pedido'])) {
    $_SESSION['pedido'] = [];
}

$accion = $_POST['accion'] ?? 'obtener_total'; // Por defecto, solo obtener el total si no hay acción POST

switch ($accion) {
    case 'agregar':
        $producto_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($producto_id) {
            // Verificar si el producto ya está en el carrito
            if (isset($_SESSION['pedido'][$producto_id])) {
                $_SESSION['pedido'][$producto_id]['cantidad']++;
            } else {
                // Obtener datos del producto de la BD si es nuevo
                $stmt = $conexion->prepare("SELECT nombre, precio FROM productos WHERE id = ?");
                $stmt->bind_param("i", $producto_id);
                $stmt->execute();
                $resultado = $stmt->get_result();
                if ($producto = $resultado->fetch_assoc()) {
                    $_SESSION['pedido'][$producto_id] = [
                        'nombre' => $producto['nombre'],
                        'precio' => $producto['precio'],
                        'cantidad' => 1
                    ];
                }
                $stmt->close();
            }
        }
        break;

    case 'limpiar':
        $_SESSION['pedido'] = [];
        break;
    
    // Si la acción no es 'agregar' ni 'limpiar', solo obtenemos el total (o si la acción es 'obtener_total')
    case 'obtener_total':
        // No hace falta lógica extra, simplemente se calcula al final
        break;
}

$totalItems = 0;
foreach ($_SESSION['pedido'] as $item) {
    $totalItems += $item['cantidad'];
}

header('Content-Type: application/json');
echo json_encode(['totalItems' => $totalItems]);
$conexion->close();
?>