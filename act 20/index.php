<?php
require_once 'conexion.php';

// Parámetros de paginación
$por_pagina = isset($_GET['por_pagina']) ? (int)$_GET['por_pagina'] : 5;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;
$inicio = ($pagina - 1) * $por_pagina;

// Contar total de viviendas
$total_sql = "SELECT COUNT(*) as total FROM viviendas";
$total_res = $conn->query($total_sql);
$total_filas = $total_res->fetch_assoc()['total'];
$total_paginas = ceil($total_filas / $por_pagina);

// Obtener viviendas para la página actual
$sql = "SELECT * FROM viviendas LIMIT $inicio, $por_pagina";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Viviendas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Listado de Viviendas</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Zona</th>
            <th>Dirección</th>
            <th>Dormitorios</th>
            <th>Precio</th>
            <th>Tamaño</th>
            <th>Extras</th>
        </tr>
        <?php while($row = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['tipo']) ?></td>
            <td><?= htmlspecialchars($row['zona']) ?></td>
            <td><?= htmlspecialchars($row['direccion']) ?></td>
            <td><?= $row['dormitorios'] ?></td>
            <td><?= number_format($row['precio'], 2) ?></td>
            <td><?= $row['tamano'] ?> m²</td>
            <td><?= htmlspecialchars($row['extras']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <div class="paginacion">
        <?php if($pagina > 1): ?>
            <a href="?pagina=<?= $pagina-1 ?>&por_pagina=<?= $por_pagina ?>">&laquo; Anterior</a>
        <?php endif; ?>
        <?php for($i=1; $i<=$total_paginas; $i++): ?>
            <a class="<?= $i==$pagina ? 'actual' : '' ?>" href="?pagina=<?= $i ?>&por_pagina=<?= $por_pagina ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if($pagina < $total_paginas): ?>
            <a href="?pagina=<?= $pagina+1 ?>&por_pagina=<?= $por_pagina ?>">Siguiente &raquo;</a>
        <?php endif; ?>
    </div>
    <form method="get" style="margin-top:15px;">
        <label>Viviendas por página:
            <select name="por_pagina" onchange="this.form.submit()">
                <option value="5" <?= $por_pagina==5?'selected':'' ?>>5</option>
                <option value="10" <?= $por_pagina==10?'selected':'' ?>>10</option>
                <option value="20" <?= $por_pagina==20?'selected':'' ?>>20</option>
            </select>
        </label>
        <noscript><input type="submit" value="Cambiar"></noscript>
    </form>
    <p>Total de viviendas: <?= $total_filas ?></p>
</body>
</html>
<?php $conn->close(); ?>
