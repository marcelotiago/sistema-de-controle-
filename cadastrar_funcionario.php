<?php

    session_start();

    include("conexao.php");

        if(!isset($_SESSION['empresa'])){
            header("Location: login.php");
            exit;
        }

        if(isset($_POST['nomeFuncionario'])){

                $nome = mysqli_real_escape_string($conexao, $_POST['nomeFuncionario']);
                $cpf = mysqli_real_escape_string($conexao, $_POST['cpf']);
                $email = mysqli_real_escape_string($conexao, $_POST['email']);
                $senha = mysqli_real_escape_string($conexao, $_POST['senha']);
                $empresa = $_SESSION['empresa'];
                $nomeEmpresa = $_POST['nomeEmpresa'];

                if($nomeEmpresa !== $_SESSION['nomeEmpresa']){
                    echo "Nome da empresa inválido.";
                } else {
                $sql = "INSERT INTO funcionario
                (nomeFuncionario, cpf, email,
                senha, idEmpresa)

                VALUES
                ('$nome','$cpf','$email',
                '$senha','$empresa')";

                if(mysqli_query($conexao, $sql)){
                        echo "Funcionário cadastrado com sucesso.";
                } else {
                        echo "Erro ao cadastrar funcionário: " . mysqli_error($conexao);
                }
            }
        }
?>

<?php include("header.php"); ?>

    <div class="container">

                <h2>Cadastrar Funcionário</h2>

            <form method="POST">

                <input type="text"
                name="nomeEmpresa"
                value="<?php echo htmlspecialchars($_SESSION['nomeEmpresa']); ?>"
                readonly
                placeholder="Empresa"
                required>

                <input type="text"
                name="nomeFuncionario"
                placeholder="Nome"
                required>

                <input type="text"
                name="cpf"
                placeholder="CPF (XXX.XXX.XXX-XX)"
                maxlength="14"
                onkeyup="mascaraCPF(this)"
                required>

                <input type="email"
                name="email"
                placeholder="Email"
                required>

                <input type="password"
                name="senha"
                placeholder="Senha"
                required>

                    <div style="display:flex; gap:10px;">
                        <button type="submit" style="flex:1; background-color:#007bff; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                        Cadastrar
                        </button>
                        <a href="painel_empresa.php" style="flex:1; display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
                    </div>

            </form>

    </div>

<?php include("footer.php"); ?>