<?php
require_once "../conexao.php";

$nome =$_POST['nome'];
$email =$_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
$tipo =$_POST['tipo'];

$foto = "";
if (isset($_FILES['foto']) &&$_FILES['foto']['error'] == 0) {
    $nome_arquivo =$_FILES['foto']['name'];
    $caminho_destino = "fotos_user/" . $nome_arquivo;
    
    if (move_uploaded_file($_FILES['foto']['tmp_name'],$caminho_destino)) {
        $foto = "fotos_user/" . $nome_arquivo;
    } else {
        header("Location: erro_duplicado.php");
        exit;
    }
} else {
    header("Location: erro_duplicado.php");
    exit;
}

$sql_email = "SELECT idusuario FROM usuario WHERE email = ?";
$stmt = mysqli_prepare($conexao,$sql_email);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$resultado_email = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado_email) > 0) {
    header("Location: erro_duplicado.php");
    exit;
}

$sql_user = "INSERT INTO usuario (nome, email, senha, foto, tipo) VALUES (?, ?, ?, ?, ?)";
$stmt_user = mysqli_prepare($conexao,$sql_user);
mysqli_stmt_bind_param($stmt_user, "sssss", $nome, $email,$senha, $foto,$tipo);
mysqli_stmt_execute($stmt_user);

header("Location: ../index.php");
exit;
?>