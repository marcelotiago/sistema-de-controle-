<?php
    session_start();
    if(!isset($_SESSION['funcionario'])){
        header("Location: login.php");
    }
?>

<?php include("header.php"); ?>

<div class="container">

    <h2>Funcionário: <?php echo $_SESSION['nomeFuncionario']; ?></h2>

    <div class="cards-grid">

        <a href="usar_codigo_viagem.php" class="card">
        <div class="card-icon">🔐</div>
        <div class="card-title">Usar Código da Viagem</div>
        </a>

        <a href="minhas_viagens_finalizadas.php" class="card">
        <div class="card-icon">📋</div>
        <div class="card-title">Minhas Viagens Finalizadas</div>
        </a>

    </div>

</div>


<?php include("footer.php"); ?>