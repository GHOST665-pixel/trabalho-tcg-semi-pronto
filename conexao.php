<?php
$host = 'localhost';
$db   = 'pokemontcg';
$user = 'root';
$pass = ''; // No XAMPP o padrão é vazio; no Laragon também.

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
