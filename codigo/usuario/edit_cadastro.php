<?php
require_once "../conexao.php";
require_once "../verificar_login.php";

if (!isset($_GET['id'])) {
    header("Location: list_cadastro.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT idusuario, nome, email, foto, tipo FROM usuario WHERE idusuario = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$u = mysqli_fetch_assoc($res);

if (!$u) {
    header("Location: list_cadastro.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Utilizador</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container" style="width: 300px;">
        <h2>Editar Utilizador</h2>
        <form action="save_edit_cadastro.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="idusuario" value="<?php echo $u['idusuario']; ?>">
            <input type="hidden" name="foto_atual" value="<?php echo $u['foto']; ?>">

            Nome:<br>
            <input type="text" name="nome" value="<?php echo $u['nome']; ?>" required><br>

            E-mail:<br>
            <input type="email" name="email" value="<?php echo $u['email']; ?>" required><br>

            Tipo de Utilizador:<br>
            <select name="tipo" required>
                <option value="admin" <?php if($u['tipo'] == 'admin') echo 'selected'; ?>>Administrador</option>
                <option value="medico" <?php if($u['tipo'] == 'medico') echo 'selected'; ?>>Médico</option>
                <option value="paciente" <?php if($u['tipo'] == 'paciente') echo 'selected'; ?>>Paciente</option>
            </select><br><br>

            Nova Senha (deixe em branco para manter):<br>
            <input type="password" name="senha"><br>

            Foto Atual:<br>
            <img src="<?php echo $u['foto']; ?>" width="60" style="margin: 5px 0;"><br>
            Alterar Foto (opcional):<br>
            <input type="file" name="foto" accept="image/*"><br><br>

            <input type="submit" value="Guardar Alterações">
        </form>
        <br>
        <a href="list_cadastro.php">Cancelar</a>
    </div>
</body>

</html>