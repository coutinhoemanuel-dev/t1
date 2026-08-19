<?php
$usuario_db = "root";
$senha_db = "";
$database = "login";
$host = "localhost";

$mysqli = new mysqli($host, $usuario_db, $senha_db, $database);

if ($mysqli->connect_error) {
    die("Falha ao conectar ao banco de dados: " . $mysqli->connect_error);
}
?>