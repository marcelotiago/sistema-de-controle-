<?php

    include("conexao.php");

        if(isset($_POST['nomeEmpresa'])){

            $nome = $_POST['nomeEmpresa'];

            $cnpj = $_POST['cnpj'];

            $email = $_POST['email'];

            $senha = $_POST['senha'];

            $sql = "INSERT INTO empresa
            (nomeEmpresa, cnpj, email, senha)

            VALUES
            ('$nome','$cnpj','$email','$senha')";

            mysqli_query($conexao, $sql);

            echo "Empresa cadastrada";
        }
?>

<?php include("header.php"); ?>

    <div class="container">

        <h2>Cadastrar Empresa</h2>

        <form method="POST">

            <input type="text"
            name="nomeEmpresa"
            placeholder="Nome da Empresa"
            required>

            <input type="text"
            name="cnpj"
            placeholder="CNPJ (XX.XXX.XXX/XXXX-XX)"
            maxlength="18"
            onkeyup="mascaraCNPJ(this)"
            required>

            <input type="email"
            name="email"
            placeholder="Email"
            required>

            <input type="password"
            name="senha"
            placeholder="Senha"
            required>

            <button type="submit">
            Cadastrar
            </button>

        </form>

    </div>

<?php include("footer.php"); ?>