<?php
session_start();
require 'backend/db.php';
$resultado = $conexion->query("SELECT id, nombre, imagen_url FROM categorias WHERE parent_id IS NULL");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzería Deliciosa - Menú Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🍕 Pizzería</a>
            <a href="pedido.php" class="btn btn-warning position-relative">
                🛒 Carrito <span id="contador-carrito" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
            </a>
        </div>
    </nav>

    <div id="promoCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button> </div>
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image: url('assets/images/promo_2x1_pizzas.jpg');">
                <div class="carousel-caption d-none d-md-block">
                    <h5 class="animate__animated animate__fadeInDown">¡Jueves 2x1 en Pizzas!</h5>
                    <p class="animate__animated animate__fadeInUp animate__delay-1s">Aplica en Pizzas de Especialidad. ¡No te lo pierdas!</p>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('assets/images/promo_envio_gratis.jpg');">
                <div class="carousel-caption d-none d-md-block">
                    <h5 class="animate__animated animate__fadeInDown">Envío Gratis los Lunes</h5>
                    <p class="animate__animated animate__fadeInUp animate__delay-1s">¡Tus pedidos llegan sin costo adicional cada Lunes!</p>
                </div>
            </div>
            </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Explora Nuestro Menú</h1>
        <div class="row">
            <?php while($categoria = $resultado->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <a href="menu.php?categoria_id=<?= $categoria['id'] ?>" class="text-decoration-none">
                    <div class="card category-card text-white text-center" style="background-image: url('<?= htmlspecialchars($categoria['imagen_url']) ?>');">
                        <div class="card-body">
                            <h3 class="card-title mb-0"><?= htmlspecialchars($categoria['nombre']) ?></h3>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
<?php $conexion->close(); ?>