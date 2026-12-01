<?php
require_once "../verificar_login.php";
require_once "../conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Consulta</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container">
        <h2>Agendar Consulta</h2>
        <form action="save_consulta.php" method="post">

            Médico:<br>
            <select name="idmedico" required>
                <option value="">Selecione o Médico</option>
                <?php
                // Filtra apenas utilizadores do tipo 'medico'
                $sql = "SELECT idusuario, nome FROM usuario WHERE tipo = 'medico'";
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_execute($stmt);
                $resultado_medico = mysqli_stmt_get_result($stmt);
                while ($medico = mysqli_fetch_assoc($resultado_medico)) {
                    echo "<option value='{$medico['idusuario']}'>{$medico['nome']}</option>";
                }
                ?>
            </select><br><br>

            Paciente:<br>
            <select name="idpaciente" required>
                <option value="">Selecione o Paciente</option>
                <?php
                // Filtra apenas utilizadores do tipo 'paciente'
                $sql = "SELECT idusuario, nome FROM usuario WHERE tipo = 'paciente'";
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_execute($stmt);
                $resultado_paciente = mysqli_stmt_get_result($stmt);
                while ($paciente = mysqli_fetch_assoc($resultado_paciente)) {
                    echo "<option value='{$paciente['idusuario']}'>{$paciente['nome']}</option>";
                }
                ?>
            </select><br><br>

            Quarto:<br>
            <select name="idquarto" required>
                <option value="">Selecione o Quarto</option>
                <?php
                $sql = "SELECT idquarto, numero FROM quarto";
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_execute($stmt);
                $resultado_quarto = mysqli_stmt_get_result($stmt);
                while ($quarto = mysqli_fetch_assoc($resultado_quarto)) {
                    echo "<option value='{$quarto['idquarto']}'>Quarto {$quarto['numero']}</option>";
                }
                ?>
            </select><br><br>

            Data:<br>
            <input type="date" name="data_consulta" required><br><br>

            Horário:<br>
            <input type="time" name="horario" required><br><br>

            <input type="submit" value="Agendar">
        </form>
        <br>
        <a href="../principal.php">Voltar</a>
    </div>
</body>

</html>