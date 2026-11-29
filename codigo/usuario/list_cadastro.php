<?php
require_once "../conexao.php";
require_once "../verificar_login.php";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Utilizadores</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container">
        <h2>Utilizadores Registados</h2>

        <table>
            <tr>
                <th>Foto</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Ações</th>
            </tr>
            <?php
            $sql = "SELECT idusuario, nome, email, foto FROM usuario";
            $resultado = mysqli_query($conexao, $sql);

            while ($u = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td><img src='{$u['foto']}' width='50' height='50' style='object-fit: cover; border-radius: 50%;'></td>";
                echo "<td>{$u['nome']}</td>";
                echo "<td>{$u['email']}</td>";
                echo "<td>
                        <a href='edit_cadastro.php?id={$u['idusuario']}'>Editar</a> | 
                        <a href='delete_cadastro.php?id={$u['idusuario']}' onclick='return confirm(\"Tens a certeza que queres apagar este utilizador?\")'>Excluir</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
        <br>
        <a href="cadastro.php">Novo Registo</a> |
        <a href="../principal.php">Voltar</a>
    </div>
</body>

</html>