<?php
session_start();

if($_SESSION){
    $nombre = $_SESSION['nombre'];
    echo "Hola, $nombre <br/>";
}else{
    echo 'No has iniciado sesion';
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina2</title>
</head>
<body>

    <a href="cerrar.php">Cerrar session</a>

        <a href="pagina2.php">ir a inicio<a/>
</body>
</html>