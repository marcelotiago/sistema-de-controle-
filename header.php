<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $tipoUsuario = null;

    if (isset($_SESSION['empresa'])) {
        $tipoUsuario = 'empresa';
    } elseif (isset($_SESSION['funcionario'])) {
        $tipoUsuario = 'funcionario';
    }
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistema de Viagens</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">

<style>
    .menu-disabled {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>

</head>

<body>

<header class="header">
    <nav class="navbar navbar-expand-lg navbar-dark px-3">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">Sistema de Viagens</a>

            <?php if ($tipoUsuario === 'empresa'): ?>
                <div class="dropdown ms-auto">
                    <button class="btn profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu do usuário">
                        <i class="bi bi-person"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 profile-menu">
                        <li><span class="dropdown-item-text fw-bold text-primary">Logado como empresa</span></li>
                        <li><a class="dropdown-item" href="painel_empresa.php">Voltar ao painel</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Sair</a></li>
                    </ul>
                </div>
            <?php elseif ($tipoUsuario === 'funcionario'): ?>
                <div class="dropdown ms-auto">
                    <button class="btn profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu do usuário">
                        <i class="bi bi-person"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 profile-menu">
                        <li><span class="dropdown-item-text fw-bold text-primary">Logado como funcionário</span></li>
                        <li><a class="dropdown-item" href="painel_funcionario.php">Voltar ao painel</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Sair</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <div class="collapse navbar-collapse" id="menuNavbar">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link" href="painel_empresa.php">Empresa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="painel_funcionario.php">Funcionário</a>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function mascaraCPF(input){

            let value = input.value;

            value = value.replace(/\D/g, '');

            value = value.replace(/(\d{3})(\d)/, '$1.$2');

            value = value.replace(/(\d{3})(\d)/, '$1.$2');

            value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');

            input.value = value;
        }

        function mascaraCNPJ(input){

            let value = input.value;

            value = value.replace(/\D/g, '');

            value = value.replace(/^(\d{2})(\d)/, '$1.$2');

            value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');

            value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');

            value = value.replace(/(\d{4})(\d)/, '$1-$2');

            input.value = value;
        }

        function mascaraMoeda(input){

            let value = input.value;

            value = value.replace(/\D/g, '');

            value = (value/100).toFixed(2);

            value = value.replace('.', ',');

            value = value.replace(/(\d)(?=(\d{3})+,)/g, '$1.');

            input.value = 'R$ ' + value;
        }

    </script>

</header>