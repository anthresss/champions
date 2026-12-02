<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = $_ENV["MYSQLHOST"] ?? getenv("MYSQLHOST");
$user = $_ENV["MYSQLUSER"] ?? getenv("MYSQLUSER");
$password = $_ENV["MYSQLPASSWORD"] ?? getenv("MYSQLPASSWORD");
$db = $_ENV["MYSQLDATABASE"] ?? getenv("MYSQLDATABASE");
$port = (int)($_ENV["MYSQLPORT"] ?? getenv("MYSQLPORT"));

$con = mysqli_connect($host, $user, $password, $db, $port) or die("Problemas al conectar");
mysqli_select_db($con, $db);

// trabajando con las variables

$nombres = $_POST["nombres"];
$direction = $_POST["direction"];
$correo = $_POST["correo"];
$comentarios = $_POST["comentarios"];

$sql = "INSERT INTO datos (nombre, direction, correo, comentarios) VALUES ('$nombres','$direction','$correo','$comentarios')";
$ejecutar = mysqli_query($con, $sql);

// usamos las condiciones

if (!$ejecutar) {
    echo "<script>alert('Problemas al enviar')</script>";
    echo "<script>window.location.href=('index.html')</script>";
} else {
    echo "<script>alert('Datos enviados correctamente')</script>";
    echo "<script>window.location.href=('index.html')</script>";
}
?>
