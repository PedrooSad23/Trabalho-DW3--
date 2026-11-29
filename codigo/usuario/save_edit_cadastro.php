<?php
require_once "../conexao.php";
require_once "../proteger.php";

$idusuario = $_POST['idusuario'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$tipo = $_POST['tipo'];
$foto = $_POST['foto_atual'];

$sql_email = "SELECT idusuario FROM usuario WHERE email = ? AND idusuario != ?";
$stmt_email = mysqli_prepare($conexao, $sql_email);
mysqli_stmt_bind_param($stmt_email, "si", $email, $idusuario);
mysqli_stmt_execute($stmt_email);
$res_email = mysqli_stmt_get_result($stmt_email);

if (mysqli_num_rows($res_email) > 0) {
    header("Location: erro_duplicado.php");
    exit;
}

if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_destino = "../fotos_user/" . $nome_arquivo;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho_destino)) {
        $foto = "fotos_user/" . $nome_arquivo;
    }
}

if (!empty($_POST['senha'])) {
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $sql = "UPDATE usuario SET nome = ?, email = ?, senha = ?, foto = ?, tipo = ? WHERE idusuario = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi", $nome, $email, $senha, $foto, $tipo, $idusuario);
} else {
    $sql = "UPDATE usuario SET nome = ?, email = ?, foto = ?, tipo = ? WHERE idusuario = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $nome, $email, $foto, $tipo, $idusuario);
}

if (!mysqli_stmt_execute($stmt)) {
    die("Erro ao atualizar na base de dados: " . mysqli_stmt_error($stmt));
}

header("Location: list_cadastro.php");
exit;
?>