<?php
// config.php : the ONLY file that knows where the database is
date_default_timezone_set('Europe/Istanbul');

$local = ($_SERVER['SERVER_NAME'] ?? '') === 'localhost';

$host = $local ? 'localhost' : 'sqlXXX.infinityfree.com';   // MySQL host name
$name = $local ? 'cafe'      : 'if0_12345678_cafe';         // database name
$user = $local ? 'root'      : 'if0_12345678';              // MySQL username
$pass = $local ? ''          : '***';                       // the real password only on the host

$pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
