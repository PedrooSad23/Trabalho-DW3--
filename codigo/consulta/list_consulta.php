<?php
require_once "../conexao.php";
require_once "../verificar_login.php";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Listar Consultas</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container">
        <h2>Lista de Consultas</h2>

        <table>
            <tr>
                <th>Médico</th>
                <th>Paciente</th>
                <th>Quarto</th>
                <th>Data / Hora</th>
                <th>Ações</th>
            </tr>
            <?php

            $sql = "SELECT linha.idconsulta, um.nome as medico, up.nome as paciente, q.idquarto, linha.data_consulta, linha.horario 
                    FROM consulta linha, usuario um, usuario up, quarto q 
                    WHERE linha.idmedico = um.idusuario 
                      AND linha.idpaciente = up.idusuario 
                      AND linha.idquarto = q.idquarto";
            
            $resultado = mysqli_query($conexao, $sql);

            while ($linha = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>{$linha['medico']}</td>";
                echo "<td>{$linha['paciente']}</td>";
                echo "<td>Q. {$linha['idquarto']}</td>";
                echo "<td>{$linha['data_consulta']} {$linha['horario']}</td>";
                echo "<td>
                        <a href='edit_consulta.php?id={$linha['idconsulta']}'>Editar</a> | 
                        <a href='ex_consulta.php?id={$linha['idconsulta']}' onclick='return confirm(\"Tens a certeza que queres apagar?\")'>Excluir</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <a href="form_consulta.php">Nova Consulta</a> |
        <a href="../principal.php">Voltar</a>
    </div>
</body>

</html>