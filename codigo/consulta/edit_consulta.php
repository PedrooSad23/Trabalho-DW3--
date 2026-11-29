<?php
require_once "../conexao.php";
require_once "../proteger.php";

if (!isset($_GET['id'])) {
    header("Location: list_consulta.php");
    exit;
}

$id = $_GET['id'];

$sql_consulta = "SELECT * FROM consulta WHERE idconsulta = ?";
$stmt = mysqli_prepare($conexao, $sql_consulta);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$consulta = mysqli_fetch_assoc($resultado);

if (!$consulta) {
    header("Location: list_consulta.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Consulta</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container">
        <h2>Editar Consulta</h2>
        <form action="save_edit_consulta.php" method="post">
            <input type="hidden" name="idconsulta" value="<?php echo $consulta['idconsulta']; ?>">

            Médico:<br>
            <select name="idmedico" required>
                <option value="">Selecione o Médico</option>
                <?php

                $resultado_medico = mysqli_query($conexao, "SELECT idusuario, nome FROM usuario WHERE tipo = 'medico'");
                while ($medico = mysqli_fetch_assoc($resultado_medico)) {
                    $selected = ($medico['idusuario'] == $consulta['idmedico']) ? "selected" : "";
                    echo "<option value='{$medico['idusuario']}' $selected>{$medico['nome']}</option>";
                }
                ?>
            </select><br><br>

            Quarto:<br>
            <select name="idquarto" required>
                <option value="">Selecione o Quarto</option>
                <?php
                $resultado_quarto = mysqli_query($conexao, "SELECT idquarto, numero FROM quarto");
                while ($quarto = mysqli_fetch_assoc($resultado_quarto)) {
                    $selected = ($quarto['idquarto'] == $consulta['idquarto']) ? "selected" : "";
                    echo "<option value='{$quarto['idquarto']}' $selected>Quarto {$quarto['numero']}</option>";
                }
                ?>
            </select><br><br>

            Paciente:<br>
            <select name="idpaciente" required>
                <option value="">Selecione o Paciente</option>
                <?php
                // Busca pacientes na tabela unificada 'usuario'
                $resultado_paciente = mysqli_query($conexao, "SELECT idusuario, nome FROM usuario WHERE tipo = 'paciente'");
                while ($paciente = mysqli_fetch_assoc($resultado_paciente)) {
                    $selected = ($paciente['idusuario'] == $consulta['idpaciente']) ? "selected" : "";
                    echo "<option value='{$paciente['idusuario']}' $selected>{$paciente['nome']}</option>";
                }
                ?>
            </select><br><br>

            Data:<br>
            <input type="date" name="data_consulta" value="<?php echo $consulta['data_consulta']; ?>" required><br><br>

            Horário:<br>
            <input type="time" name="horario" value="<?php echo $consulta['horario']; ?>" required><br><br>

            <input type="submit" value="Atualizar">
        </form>
        <br>
        <a href="list_consulta.php">Voltar</a>
    </div>
</body>

</html>