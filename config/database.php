<?php

// Dentro de Docker usamos el nombre del servicio y el puerto interno de MySQL.
$host = 'db';
$puerto = 3306;
$baseDatos = 'reciclaje_cartago';
$usuario = 'reciclaje_user';
$contrasena = 'reciclaje_local';

// Indicamos la base de datos y la codificación para admitir tildes y ñ.
$dsn = "mysql:host={$host};port={$puerto};dbname={$baseDatos};charset=utf8mb4";

// Creamos la conexión y configuramos cómo recibiremos los resultados.
$conexion = new PDO($dsn, $usuario, $contrasena, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);