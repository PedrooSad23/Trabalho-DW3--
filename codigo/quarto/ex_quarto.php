<?php
require_once "../conexao.php";
require_once "../proteger.php";

if (isset($_GET['id'])) {
    $idquarto = $_GET['id'];

    $sql = "DELETE FROM quarto WHERE idquarto = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idquarto);
    mysqli_stmt_execute($stmt);
}

header("Location: list_quarto.php");
exit;
?>