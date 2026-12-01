<?php
require_once "../conexao.php";
require_once "../proteger.php";

if (!isset($_GET['id'])) {
    header("Location: list_quarto.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM quarto WHERE idquarto = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$quarto = mysqli_fetch_assoc($res);

if (!$quarto) {
    header("Location: list_quarto.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Quarto</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="container" style="width: 300px;">
        <h2>Editar Quarto</h2>
        <form action="save_edit_quarto.php" method="post">
            <input type="hidden" name="idquarto" value="<?php echo $quarto['idquarto']; ?>">

            Número:<br>
            <input type="number" name="numero" value="<?php echo $quarto['numero']; ?>" required><br>

            Tipo:<br>
            <input type="text" name="tipo" value="<?php echo $quarto['tipo']; ?>" required><br>

            Capacidade:<br>
            <input type="number" name="capacidade" value="<?php echo $quarto['capacidade']; ?>" required><br>

            Status:<br>
            <select name="status" required>
                <option value="Disponível" <?php if($quarto['status'] == 'Disponível') echo 'selected'; ?>>Disponível</option>
                <option value="Ocupado" <?php if($quarto['status'] == 'Ocupado') echo 'selected'; ?>>Ocupado</option>
                <option value="Manutenção" <?php if($quarto['status'] == 'Manutenção') echo 'selected'; ?>>Manutenção</option>
            </select><br><br>

            <input type="submit" value="Atualizar">
        </form>
        <br>
        <a href="list_quarto.php">Cancelar</a>
    </div>
</body>

</html>