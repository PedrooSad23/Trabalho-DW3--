<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['idusuario'])) {
    
    header("Location: ../index.php?erro=login");
    exit();
}
?>