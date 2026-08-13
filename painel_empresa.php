<?php

    session_start();
    if(!isset($_SESSION['empresa'])){
        header("Location: login.php");
    }
    ?>

    <?php include("header.php"); ?>

    <div class="container">
            <h2>Empresa: <?php echo $_SESSION['nomeEmpresa']; ?></h2>
        <div class="cards-grid">

            <a href="cadastrar_funcionario.php" class="card">
                <div class="card-icon">👤</div>
                <div class="card-title">Cadastrar Funcionário</div>
            </a>

            <a href="listar_funcionarios_empresa.php" class="card">
                <div class="card-icon">👥</div>
                <div class="card-title">Ver Funcionários</div>
            </a>

            <a href="criar_viagem_empresa.php" class="card">
                <div class="card-icon">🚚</div>
                <div class="card-title">Criar Viagem</div>
            </a>

            <a href="acompanhar_viagens.php" class="card">
                <div class="card-icon">📊</div>
                <div class="card-title">Acompanhar Viagens</div>
            </a>

            <a href="visualizar_gastos_mensais.php" class="card">
                <div class="card-icon">💰</div>
                <div class="card-title">Gastos Mensais</div>
            </a>

        </div>

    </div>

<?php include("footer.php"); ?>