<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="stylesheet" href="../admin/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">

        
        <a class="navbar-brand d-flex align-items-center" href="../admin/login.php">
            <img src="../categoria/logoconfeitaria.png" alt="Logo Confeitaria" class="logo-nav">
            <span class="nome-navbar ms-2">Confeitaria Sugarcube Corner</span>
        </a>

        
        <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link custom-link btn-inicio" href="/Site/admin/index.php">Início</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link custom-link btn-sabores" href="/Site/admin/bolo/BoloList.php">Sabores</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link custom-link btn-pedidos" href="/Site/admin/pedidos/PedidoList.php">Pedidos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link custom-link btn-contato" href="/Site/admin/usuario/UsuarioList.php">Usuários</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<div class="container mt-4">