<?php
$integrantes = [
    [
        'nombre'     => 'Josué Aarón Castillo',
        'edad'       => 24,
        'carrera'    => 'Ingeniería en Sistemas y computacion',
        'pasatiempo' => 'Programar videojuegos y tocar guitarra'
    ],
    [
        'nombre'     => 'Juan Leonidas Villafranco Sibrian',
        'edad'       => 21,
        'carrera'    => 'Ingeniería en Sistemas y computacion',
        'pasatiempo' => 'Salir de paseo y juegos'
    ],
    [
        'nombre'     => 'Carlos Manuel Salguero Dubon',
        'edad'       => 21,
        'carrera'    => 'Ingeniería en Sistemas y computacion',
        'pasatiempo' => 'Video juegos y escuchar musica'
    ],
    [
        'nombre'     => 'Bryan Edenilson Quintanilla Alberto',
        'edad'       => 25,
        'carrera'    => 'Ingeniería en Sistemas y computacion',
        'pasatiempo' => 'Viajar y jugar video juegos'
    ],
];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafetería UNAB</title>
    <link rel="icon" href="https://www.unab.edu.sv/wp-content/uploads/2024/07/vector-logo-nuevo-3.webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="/style/estilos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <span class="logo ms-3">☕ | Cafetería UNAB</span>
        </div>
    </nav>

    <main class="container my-5">
        <h2 class="text-center mb-5 fw-bold">Equipo de Desarrollo</h2>

        <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">

            <?php foreach ($integrantes as $persona): ?>
                <div class="col">
                    <div class="card team-card shadow h-100">
                        <div class="card-header">
                            <?= htmlspecialchars($persona['nombre']) ?>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3">
                                    <strong>Edad:</strong> <?= $persona['edad'] ?> años
                                </li>
                                <li class="mb-3">
                                    <strong>Carrera:</strong>
                                    <?= htmlspecialchars($persona['carrera']) ?>
                                </li>
                                <li>
                                    <strong>Pasatiempo favorito:</strong>
                                    <?= htmlspecialchars($persona['pasatiempo']) ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>

        <div class="text-center mt-5 pt-4">
            <a href="principal.php" class="btn btn-primary btn-lg px-3 py-2">
                Ir a la Cafetería
            </a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>