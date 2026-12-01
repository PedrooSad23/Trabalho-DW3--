<?php
require_once "../conexao.php";
require_once "../proteger.php";

$idquarto = $_POST['idquarto'];
$numero = $_POST['numero'];
$tipo = $_POST['tipo'];
$capacidade = $_POST['capacidade'];
$status = $_POST['status'];

$sql = "UPDATE quarto SET numero = ?, tipo = ?, capacidade = ?, status = ? WHERE idquarto = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "isisi", $numero, $tipo, $capacidade, $status, $idquarto);
mysqli_stmt_execute($stmt);

header("Location: list_quarto.php");
exit;
?>