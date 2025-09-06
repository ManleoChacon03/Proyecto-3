<?php
session_start();
require 'backend/db.php';

$categoria_id = filter_input(INPUT_GET, 'categoria_id', FILTER_VALIDATE_INT);
if (!$categoria_id) { header('Location: index.php'); exit(); }

$stmt_cat_nombre = $conexion->prepare("SELECT nombre FROM categorias WHERE id = ?");
$stmt_cat_nombre->bind_param("i", $categoria_id);
$stmt_cat_nombre->execute();
$nombre_categoria = $stmt_cat_nombre->get_result()->fetch_assoc()['nombre'];
$stmt_cat_nombre->close();

$stmt_subcat = $conexion->prepare("SELECT id, nombre FROM categorias WHERE parent_id = ?");
$stmt_subcat->bind_param("i", $categoria_id);
$stmt_subcat->execute();
$subcategorias = $stmt_subcat->get_result();
$stmt_subcat->close();

if ($subcategorias->num_rows === 0) {
    $stmt_prod = $conexion->prepare("SELECT id, nombre, precio, imagen_url FROM productos WHERE categoria_id = ?");
    $stmt_prod->bind_param("i", $categoria_id);
    $stmt_prod->execute();
    $productos = $stmt_prod->get_result();
    $stmt_prod->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($nombre_categoria) ?></title>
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
        <h1 class="mb-4 text-center"><?= htmlspecialchars($nombre_categoria) ?></h1>

        <?php if ($subcategorias->num_rows > 0): ?>
            
            <h3 class="mb-3 text-center">Elige una Sub-categoría:</h3>
            <div class="list-group list-group-flush">
                <?php while ($sub = $subcategorias->fetch_assoc()): ?>
                    <a href="menu.php?categoria_id=<?= $sub['id'] ?>" class="list-group-item list-group-item-action text-center">
                        <?= htmlspecialchars($sub['nombre']) ?>
                    </a>
                <?php endwhile; ?>
            </div>

        <?php else: ?>

            <div class="row">
                <?php if ($productos->num_rows > 0): ?>
                    <?php while($producto = $productos->fetch_assoc()): ?>
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4"> <div class="card text-center">
                            <img src="<?= htmlspecialchars($producto['imagen_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
                                <p class="card-text fs-4 fw-bold">Q<?= number_format($producto['precio'], 2) ?></p>
                                <button class="btn btn-add" onclick="agregarAlPedido(<?= $producto['id'] ?>, '<?= htmlspecialchars($producto['nombre']) ?>')">+</button>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info text-center">No hay productos disponibles en esta sección.</div>
                <?php endif; ?>
            </div>

        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
<?php $conexion->close(); ?>