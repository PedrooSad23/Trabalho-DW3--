<?php
require_once "../conexao.php";
require_once "../proteger.php";

if (isset($_GET['id'])) {
    $idusuario = $_GET['id'];

    $sql = "DELETE FROM usuario WHERE idusuario = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idusuario);
    mysqli_stmt_execute($stmt);
}

header("Location: list_cadastro.php");
exit;
?>