<?php
session_start();

if($_SESSION['acceso'] != "SI"){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel</title>
</head>
<body>

<h1>Bienvenido <?php echo $_SESSION['usuario']; ?></h1>

<a href="logout.php">Cerrar Sesión</a>

</body>
</html>