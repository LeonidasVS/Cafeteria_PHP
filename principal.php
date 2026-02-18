<?php include("productos.php"); ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Menú Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/style/estilos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <span class="logo ms-3">☕ | Cafetería UNAB</span>
            <div class="ms-auto me-3">
                <a href="index.php" class="btn btn-outline-light desarrolladores">Desarrolladores</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="text-center mb-5 fw-bold">Nuestro Menú</h2>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 justify-content-center">

            <?php foreach ($productos as $producto): ?>
            <div class="col">
                <div class="card menu-card shadow h-100">
                    <img 
                        src="<?= htmlspecialchars($producto['imagen']) ?>" 
                        class="card-img-top " 
                        alt="<?= htmlspecialchars($producto['nombre']) ?>"
                    >
                    <div class="card-body text-center">
                        <span class="badge bg-secondary mb-2">
                            <?= htmlspecialchars($producto['categoria']) ?>
                        </span>
                        <h5 class="card-title mb-2 fw-bold">
                            <?= htmlspecialchars($producto['nombre']) ?>
                        </h5>
                        <p class="card-text text-muted mb-3 small">
                            <?= htmlspecialchars($producto['descripcion']) ?>
                        </p>
                        <h6 class="text-success fw-bold mb-3">
                            $<?= number_format($producto['precio'], 2) ?>
                        </h6>
                        <a 
                            href="detalle.php?id=<?= $producto['id'] ?>" 
                            class="btn btn-primary mt-auto w-100"
                        >
                            Ver Detalle
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>

</body>

</html>