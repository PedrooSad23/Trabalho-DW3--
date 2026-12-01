<?php
require_once "../conexao.php";
require_once "../proteger.php";

$numero = $_POST['numero'];
$tipo = $_POST['tipo'];
$capacidade = $_POST['capacidade'];
$status = $_POST['status'];

$sql = "INSERT INTO quarto (numero, tipo, capacidade, status) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "isis", $numero, $tipo, $capacidade, $status);
mysqli_stmt_execute($stmt);

header("Location: list_quarto.php");
exit;
?>