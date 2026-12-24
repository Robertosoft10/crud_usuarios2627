<?php
session_start();
include_once __DIR__. '/../Config/protege.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Admin Usuários</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="../Bootstrap/css/styles.css" rel="stylesheet" />
        <link href="../Bootstrap/style.css" rel="stylesheet" />

        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.html">Admin Usuários</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0" action="pesquisa.php" method="post">
                <div class="input-group">
                    <input class="form-control" type="text" name="pesquisa" placeholder="Buscar nome ou ID" aria-label="Search for..." aria-describedby="btnNavbarSearch" required=""/>
                    <button  class="btn btn-primary" id="btnNavbarSearch"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link " id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i> Usuário: <?= htmlspecialchars($_SESSION['nome_usuario']); ?></a>
                </li>
                 <li class="nav-item dropdown">
                    <a class="nav-link  btn btn-danger" id="navbarDropdown" href="../Config/logout.php" > Sair <i class="fas fa-sign-out fa-fw"></i></a>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <hr>
                              <a class="nav-link" href="usuarios.php" id="link-pagina">
                                <div class="sb-nav-link-icon"><i class="fas fa-user" id="link-pagina"></i></div>
                                Usuários
                            </a>
                            <a class="nav-link" href="../Database/backup.php" id="link-pagina">
                                <div class="sb-nav-link-icon"><i class="fas fa-database" id="link-pagina"></i></div>
                                Backup
                            </a>
                </nav>
            </div>