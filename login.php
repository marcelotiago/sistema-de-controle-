<?php
    session_start();
    include("conexao.php");

    // Se já há uma sessão ativa, redirecionar para o painel apropriado
    if(isset($_SESSION['empresa'])){
        header("Location: painel_empresa.php");
        exit;
    }

    if(isset($_SESSION['funcionario'])){
        header("Location: painel_funcionario.php");
        exit;
    }

    // Verificar se já há uma sessão ativa e impedir login com tipo diferente
    if(isset($_POST['tipoLogin'])){
        $tipo = $_POST['tipoLogin'];
        
        // Se uma empresa já está logada e tenta logar como funcionário
        if(isset($_SESSION['empresa']) && $tipo == "funcionario"){
            $_POST['erroLogin'] = "Você já está logado como empresa. Faça logout para logar como funcionário.";
        }
        // Se um funcionário já está logado e tenta logar como empresa
        else if(isset($_SESSION['funcionario']) && $tipo == "empresa"){
            $_POST['erroLogin'] = "Você já está logado como funcionário. Faça logout para logar como empresa.";
        }
    }

    if(isset($_POST['tipoLogin']) && !isset($_POST['erroLogin'])){

        $tipo = $_POST['tipoLogin'];

        $email = $_POST['email'];

        $senha = $_POST['senha'];

        if($tipo == "empresa"){

            $sql = "SELECT * FROM empresa
            WHERE email='$email'
            AND senha='$senha'";

            $resultado = mysqli_query($conexao, $sql);

            if(mysqli_num_rows($resultado) > 0){

                $dados = mysqli_fetch_assoc($resultado);

                $_SESSION['empresa'] = $dados['idEmpresa'];

                $_SESSION['nomeEmpresa'] =
                $dados['nomeEmpresa'];

                header("Location: painel_empresa.php");
            }

        }else{

            $sql = "SELECT * FROM funcionario
            WHERE email='$email'
            AND senha='$senha'";

            $resultado = mysqli_query($conexao, $sql);

            if(mysqli_num_rows($resultado) > 0){

                $dados = mysqli_fetch_assoc($resultado);

                $_SESSION['funcionario'] =
                $dados['idFuncionario'];

                $_SESSION['nomeFuncionario'] =
                $dados['nomeFuncionario'];

                header("Location: painel_funcionario.php");
            }
        }
    }
?>

<?php include("header.php"); ?>

<div class="container">

    <h2>Login</h2>

    <?php if(isset($_POST['erroLogin'])){ ?>

        <div style="background-color: #f8d7da; border: 2px solid #f5c6cb; padding: 15px; margin: 20px 0; border-radius: 5px; color: #721c24;">

            <?php echo $_POST['erroLogin']; ?>

        </div>

    <?php } ?>

    <form method="POST">

        <select name="tipoLogin" required>

            <option value="">Selecione</option>

            <option value="empresa">Empresa</option>

            <option value="funcionario">Funcionário</option>

        </select>

        <input type="email"
        name="email"
        placeholder="Email"
        required>

        <input type="password"
        name="senha"
        placeholder="Senha"
        required>

        <button type="submit">
        Entrar
        </button>

    </form>

    <br>

    <a href="cadastrar_empresa.php">
    Criar Conta Empresa
    </a>

</div>

<?php include("footer.php"); ?>