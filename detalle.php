<?php
include("productos.php");
$id = $_GET['id'];
foreach ($productos as $producto) {
    if ($producto['id'] == $id) {
        $detalle = $producto;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Detalle Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="/style/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body>

    <div class="container detalles">
        <div class="card shadow">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="<?php echo $detalle['imagen']; ?>" class="img-fluid rounded-start">
                </div>
                <div class="col-md-7">
                    <div class="card-body">
                        <h2 class="fw-bold py-2">Detalle del Producto</h2>
                        <div class="encabezado-contenido">
                            <h3 class="fw-bold"><?php echo $detalle['nombre']; ?></h3>
                            <span class="badge bg-secondary"><?php echo $detalle['categoria']; ?></span>
                        </div>
                        <p><?php echo $detalle['descripcion']; ?></p>
                        <h4 class="precio">$<?php echo number_format($detalle['precio'], 2); ?></h4>
                        <?php if (!empty($detalle['personalizacion'])) { ?>
                            <h5>Opciones de Personalización</h5>
                            <?php foreach ($detalle['personalizacion'] as $tipo => $opciones) { ?>
                                <div class="mb-3">
                                    <label class="form-label"><?php echo $tipo; ?></label>
                                    <select class="form-select">
                                        <?php foreach ($opciones as $opcion) { ?>
                                            <option><?php echo $opcion; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            <?php } ?>
                        <?php } ?>

                        <div class="d-flex justify-content-center ">
                            <a href="principal.php" class="btn btn-primary">Volver</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>