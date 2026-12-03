<?php
$host = "sql300.infinityfree.com";
$port = "3306";
$dbname = "if0_43566024_UNT";
$usuario = "if0_43566024";
$password = "D1trPIdMPNw";

try {
    $conexion = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $usuario, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}
?>