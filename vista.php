<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tarea 9 DWES - Unidad 9</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <form method="POST" action="index.php">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <div>
                    <h1>Tarea 9 DWES - Unidad 9</h1>
                    <p class="mb-0">Eliminado por privacidad</p>
                </div>
                <button type="submit" name="accion_multiple" class="btn btn-light text-primary fw-bold">
                    Guardar seleccionados (insertMany)
                </button>
            </div>
            
            <div class="card-body">
                <?php if (!empty($mensajeConfirmacion)): ?>
                    <div class="alert alert-success"><?php echo $mensajeConfirmacion; ?></div>
                <?php endif; ?>

                <?php if ($datos !== false): ?>
                    <div class="alert alert-info">
                        <strong>Total de estaciones cargadas:</strong> <?php echo $totalEstaciones; ?>
                    </div>

                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Sel.</th>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Estado</th>
                                <th>Coordenadas (Lon, Lat)</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datos->features as $estacion): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="<?php echo $estacion->id; ?>">
                                    </td>
                                    <td><?php echo $estacion->id; ?></td>
                                    <td><?php echo $estacion->properties->Name; ?></td>
                                    <td><?php echo $estacion->properties->Address; ?></td>
                                    <td>
                                        <span class="badge <?php echo $estacion->properties->State == 'IN_SERVICE' ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo $estacion->properties->State; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        $lon = $estacion->geometry->coordinates[0];
                                        $lat = $estacion->geometry->coordinates[1];
                                        echo "$lon, $lat"; 
                                        ?>
                                    </td>
                                    <td>
                                        <a href="index.php?action=guardar&id=<?php echo $estacion->id; ?>" class="btn btn-sm btn-outline-primary">
                                            Añadir a BD
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-danger">Error: No se pudieron cargar los datos.</div>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

</body>
</html>