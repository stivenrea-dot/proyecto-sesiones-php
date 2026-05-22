<?php
session_start();
include("conexion.php");

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$consulta = "SELECT * FROM usuarios 
WHERE usuario='$usuario' 
AND clave='$clave'";

$resultado = mysqli_query($conexion, $consulta);

if(mysqli_num_rows($resultado) > 0){

    $_SESSION['usuario'] = $usuario;
    $_SESSION['acceso'] = "SI";

    header("Location: dashboard.php");

}else{

    echo "Usuario o contraseña incorrectos";

}
?>