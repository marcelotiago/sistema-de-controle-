<?php

    session_start();
    include("conexao.php");

    if(isset($_POST['codigo'])){
        $codigo = mysqli_real_escape_string($conexao, trim($_POST['codigo']));
        $funcionario = $_SESSION['funcionario'];
        $sql = "SELECT idViagem, statusViagem FROM viagem WHERE codigoViagem='$codigo' LIMIT 1";
        $resultado = mysqli_query($conexao, $sql);
        $dados = mysqli_fetch_assoc($resultado);

        if($dados){
            if($dados['statusViagem'] == 'Finalizado'){
                $_SESSION['erroViagem'] = "Esta viagem já foi finalizada e não pode ser acessada novamente.";
            } else {
                $_SESSION['idViagemAtiva'] = $dados['idViagem'];
                $sqlUpdate = "UPDATE viagem SET idFuncionario='$funcionario' WHERE codigoViagem='$codigo' AND statusViagem != 'Finalizado'";
                mysqli_query($conexao, $sqlUpdate);
                header("Location: relatar_gastos.php");
                exit();
            }
        } else {
            $_SESSION['erroViagem'] = "Código de viagem inválido!";
        }

    }
?>

<?php include("header.php"); ?>

<div class="container">

    <h2>Usar Código da Viagem</h2>

    <?php if(isset($_SESSION['erroViagem'])){ ?>

    <div style="background-color: #f8d7da; border: 2px solid #f5c6cb; padding: 15px; margin: 20px 0; border-radius: 5px; color: #721c24;">
        <?php echo $_SESSION['erroViagem']; ?>
    </div>

    <?php unset($_SESSION['erroViagem']); ?>

    <?php } ?>

    <form method="POST">

        <input type="text"
        name="codigo"
        placeholder="Código"
        required>

        <div style="display:flex; gap:10px;">
            <button type="submit" style="flex:1; background-color:#007bff; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
            Entrar na Viagem
            </button>
            <a href="painel_funcionario.php" style="flex:1; display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
        </div>

    </form>

</div>

<?php include("footer.php"); ?>