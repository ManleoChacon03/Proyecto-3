<?php
session_start();
$pedido = $_SESSION['pedido'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🍕 Pizzería Deliciosa</a>
        <a href="pedido.php" class="btn btn-warning position-relative">
            🛒 Carrito <span id="contador-carrito" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Mi Pedido 🛒</h1>
        <a href="index.php" class="btn btn-outline-secondary">Seguir Comprando</a>
    </div>

    <?php if (empty($pedido)): ?>
        <div class="alert alert-info text-center animate__animated animate__fadeIn">
            Tu carrito está vacío. ¡Añade algo delicioso!
        </div>
    <?php else: ?>
        <ul class="list-group shadow-sm mb-4 animate__animated animate__fadeInUp">
            <?php $total = 0; foreach ($pedido as $item): 
                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;
            ?>
            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div>
                    <h5 class="mb-1 fw-bold"><?= htmlspecialchars($item['nombre']) ?></h5>
                    <small class="text-muted">Cantidad: <?= $item['cantidad'] ?> x Q<?= number_format($item['precio'], 2) ?></small>
                </div>
                <span class="badge bg-primary rounded-pill fs-6 py-2 px-3">Q<?= number_format($subtotal, 2) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
        <div class="text-end mt-4">
            <h3 class="fw-bold">Total a Pagar: <span class="text-success">Q<?= number_format($total, 2) ?></span></h3>
            <button class="btn btn-danger btn-lg mt-3 me-2" onclick="limpiarPedido()">Vaciar Carrito</button>
            <button class="btn btn-success btn-lg mt-3">Confirmar Pedido</button>
        </div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>