<?php
require_once "../conexao.php";
require_once "../proteger.php";

$idmedico = $_POST['idmedico'];
$quartos = $_POST['idquarto'];
$pacientes = $_POST['idpaciente']; // Vem como string se for um select normal
$data_consulta = $_POST['data_consulta'];
$horario = $_POST['horario'];
$diagnostico = "Rotina";

$idquarto = is_array($quartos) ? $quartos[0] : $quartos;

if (!is_array($pacientes)) {
    $pacientes = [$pacientes];
}

foreach ($pacientes as $idpaciente) {

    $sql_verifica = "SELECT * FROM consulta WHERE idpaciente = ? AND idmedico = ? AND data_consulta = ? AND horario = ?";
    $stmt_v = mysqli_prepare($conexao, $sql_verifica);
    mysqli_stmt_bind_param($stmt_v, "iiss", $idpaciente, $idmedico, $data_consulta, $horario);
    mysqli_stmt_execute($stmt_v);
    $resultado = mysqli_stmt_get_result($stmt_v);

    if (mysqli_num_rows($resultado) > 0) {
        header("Location: erro_duplicado.php");
        exit;
    }
}

$sql_insert = "INSERT INTO consulta (idpaciente, idmedico, idquarto, data_consulta, horario, diagnostico) VALUES (?, ?, ?, ?, ?, ?)";
$stmt_i = mysqli_prepare($conexao, $sql_insert);

foreach ($pacientes as $idpaciente) {
    mysqli_stmt_bind_param($stmt_i, "iiisss", $idpaciente, $idmedico, $idquarto, $data_consulta, $horario, $diagnostico);
    mysqli_stmt_execute($stmt_i);
}

header("Location: ../principal.php");
exit;
?>