<?php
include 'conexion.php';

$sql = "SELECT usuario, puntuacion, fecha FROM resultados ORDER BY puntuacion DESC, fecha DESC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking de Puntajes</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 77, 77, 0.2);
        }
        th {
            background-color: var(--primary-red);
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        tr:hover {
            background: rgba(255, 77, 77, 0.1);
        }
        .btn-volver {
            margin-top: 30px;
            display: inline-block;
            text-decoration: none;
            background: transparent;
            border: 2px solid var(--primary-red);
            color: var(--primary-red);
            padding: 10px 20px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-volver:hover {
            background: var(--primary-red);
            color: white;
        }
    </style>
</head>
<body>

    <div class="quiz-container">
        <h1>Cuadro de Honor</h1>
        
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Puntaje</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($fila['usuario']) . "</td>";
                    echo "<td>" . $fila['puntuacion'] . " / 10</td>";
                    echo "<td>" . $fila['fecha'] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <div style="text-align: center;">
            <a href="formulario.html" class="btn-volver">Volver al Quiz</a>
        </div>
    </div>

</body>
</html>