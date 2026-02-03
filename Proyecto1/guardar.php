<?php
include 'conexion.php'; 

if (isset($_POST['usuario']) && isset($_POST['puntuacion'])) {
    $usuario = $_POST['usuario'];
    $puntuacion = $_POST['puntuacion'];


    $sql = "INSERT INTO resultados (usuario, puntuacion) VALUES ('$usuario', '$puntuacion')";

    if (mysqli_query($conexion, $sql)) {
        echo "Éxito: Puntaje guardado";
    } else {
        echo "Error de SQL: " . mysqli_error($conexion);
    }
} else {
    echo "Error: No se recibieron datos del formulario";
}
?>