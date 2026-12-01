<?php
require_once "../conexao.php";
require_once "../proteger.php";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Quarto</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container" style="width: 300px;">
        <h2>Registar Quarto</h2>
        <form action="save_quarto.php" method="post">
            Número do Quarto:<br>
            <input type="number" name="numero" required><br>

            Tipo (ex: Enfermaria, UTI):<br>
            <input type="text" name="tipo" required><br>

            Capacidade (Nº de camas):<br>
            <input type="number" name="capacidade" required><br>

            Status:<br>
            <select name="status" required>
                <option value="Disponível">Disponível</option>
                <option value="Ocupado">Ocupado</option>
                <option value="Manutenção">Manutenção</option>
            </select><br><br>

            <input type="submit" value="Salvar Quarto">
        </form>
        <br>
        <a href="list_quarto.php">Voltar</a>
    </div>
</body>

</html>