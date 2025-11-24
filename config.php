<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "tienda_maquillaje";

$conexion = new mysqli($servidor, $usuario, $password, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>