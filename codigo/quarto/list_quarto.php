<?php
require_once "../conexao.php";
require_once "../proteger.php";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Listar Quartos</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container">
        <h2>Lista de Quartos</h2>

        <table>
            <tr>
                <th>Número</th>
                <th>Tipo</th>
                <th>Capacidade</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
            <?php
            $sql = "SELECT * FROM quarto";
            $resultado = mysqli_query($conexao, $sql);

            while ($linha = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>{$linha['numero']}</td>";
                echo "<td>{$linha['tipo']}</td>";
                echo "<td>{$linha['capacidade']}</td>";
                echo "<td>{$linha['status']}</td>";
                echo "<td>
                        <a href='editar_quarto.php?id={$linha['idquarto']}'>Editar</a> | 
                        <a href='excluir_quarto.php?id={$linha['idquarto']}'>Excluir</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <a href="form_quarto.php">Novo Quarto</a> |
        <a href="../principal.php">Voltar</a>
    </div>
</body>

</html>