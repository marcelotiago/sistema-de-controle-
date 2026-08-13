<?php

    session_start();
    include("conexao.php");

    if(!isset($_SESSION['empresa'])){
        header("Location: login.php");
        exit;
    }

    if(!isset($_GET['id'])){
        header("Location: listar_funcionarios_empresa.php");
        exit;
    }

    $idFuncionario = $_GET['id'];
    $idEmpresa = $_SESSION['empresa'];

    // Buscar dados do funcionário
    $sql = "SELECT * FROM funcionario WHERE idFuncionario='$idFuncionario' AND idEmpresa='$idEmpresa'";
    $resultado = mysqli_query($conexao, $sql);

    if(!$resultado || mysqli_num_rows($resultado) == 0){
        header("Location: listar_funcionarios_empresa.php");
        exit;
    }

    $funcionario = mysqli_fetch_assoc($resultado);

    // Atualizar funcionário
    if(isset($_POST['nomeFuncionario'])){
        $nome = mysqli_real_escape_string($conexao, $_POST['nomeFuncionario']);
        $cpf = mysqli_real_escape_string($conexao, $_POST['cpf']);
        $email = mysqli_real_escape_string($conexao, $_POST['email']);
        
        $sqlUpdate = "UPDATE funcionario SET nomeFuncionario='$nome', cpf='$cpf', email='$email' WHERE idFuncionario='$idFuncionario' AND idEmpresa='$idEmpresa'";
        
        if(mysqli_query($conexao, $sqlUpdate)){
            echo "<script>alert('Funcionário atualizado com sucesso!'); window.location.href='listar_funcionarios_empresa.php';</script>";
        } else {
            echo "Erro ao atualizar: " . mysqli_error($conexao);
        }
    }

?>

<?php include("header.php"); ?>

<div class="container">

    <h2>Editar Funcionário</h2>

    <form method="POST">

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">ID (não pode ser alterado)</label>
            <input type="text"
            value="<?php echo htmlspecialchars($funcionario['idFuncionario']); ?>"
            readonly
            style="background-color: #f0f0f0; padding:10px; border:1px solid #ccc; border-radius:5px; width:100%; box-sizing:border-box;">
        </div>

        <input type="text"
        name="nomeFuncionario"
        placeholder="Nome"
        value="<?php echo htmlspecialchars($funcionario['nomeFuncionario']); ?>"
        required
        style="display:block; margin-bottom:15px; padding:10px; border:1px solid #ccc; border-radius:5px; width:100%; box-sizing:border-box;">

        <input type="text"
        name="cpf"
        placeholder="CPF (XXX.XXX.XXX-XX)"
        value="<?php echo htmlspecialchars($funcionario['cpf']); ?>"
        maxlength="14"
        onkeyup="mascaraCPF(this)"
        required
        style="display:block; margin-bottom:15px; padding:10px; border:1px solid #ccc; border-radius:5px; width:100%; box-sizing:border-box;">

        <input type="email"
        name="email"
        placeholder="Email"
        value="<?php echo htmlspecialchars($funcionario['email']); ?>"
        required
        style="display:block; margin-bottom:15px; padding:10px; border:1px solid #ccc; border-radius:5px; width:100%; box-sizing:border-box;">

        <div style="margin-bottom:15px;">
            <button type="submit" style="background-color:#007bff; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; margin-right:10px;">
                Salvar Alterações
            </button>
            <a href="listar_funcionarios_empresa.php" style="display:inline-block; text-decoration:none; color:#fff; background:#6c757d; padding:10px 20px; border-radius:5px;">
                Cancelar
            </a>
        </div>

    </form>

    <div style="margin-top:20px;">
        <a href="painel_empresa.php" style="display:inline-block; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
    </div>

</div>

<?php include("footer.php"); ?>
