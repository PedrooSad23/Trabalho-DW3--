<?php
require_once "../conexao.php";
require_once "../verificar_login.php";

if (isset($_GET['id'])) {
    $idconsulta = $_GET['id'];

    $sql = "DELETE FROM consulta WHERE idconsulta = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idconsulta);
    mysqli_stmt_execute($stmt);
}

header("Location: list_consulta.php");
exit;
?>