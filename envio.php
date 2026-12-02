<?php
$host = getenv("MYSQLHOST");
$user = getenv("MYSQLUSER");
$password = getenv("MYSQLPASSWORD");
$db = getenv("MYSQLDATABASE");
$port = getenv("MYSQLPORT") ?: 3306;

$con = mysqli_connect($host, $user, $password, $db, $port) or die("Problemas al conectar");

$nombres = $_POST["nombres"];
$direction = $_POST["direction"];
$correo = $_POST["correo"];
$comentarios = $_POST["comentarios"];

$stmt = $con->prepare("INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombres, $direction, $correo, $comentarios);

if (!$stmt->execute()) {
    echo "<script>alert('Problemas al enviar'); window.location.href='index.html';</script>";
} else {
    echo "<script>alert('Datos enviados correctamente'); window.location.href='index.html';</script>";
}

$stmt->close();
$con->close();
?>
