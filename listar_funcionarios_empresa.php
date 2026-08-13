<?php

    session_start();
    include("conexao.php");

    if(!isset($_SESSION['empresa'])){
        header("Location: login.php");
        exit;
    }

    // Excluir funcionário
    if(isset($_GET['deletar'])){
        $idFuncionario = $_GET['deletar'];
        $idEmpresa = $_SESSION['empresa'];
        
        // Verificar se o funcionário pertence a esta empresa
        $sqlVerifica = "SELECT idEmpresa FROM funcionario WHERE idFuncionario='$idFuncionario'";
        $resultadoVerifica = mysqli_query($conexao, $sqlVerifica);
        $funcionarioVerifica = mysqli_fetch_assoc($resultadoVerifica);
        
        if($funcionarioVerifica && $funcionarioVerifica['idEmpresa'] == $idEmpresa){
            $sqlDelete = "DELETE FROM funcionario WHERE idFuncionario='$idFuncionario'";
            if(mysqli_query($conexao, $sqlDelete)){
                echo "<script>alert('Funcionário excluído com sucesso!'); window.location.href='listar_funcionarios_empresa.php';</script>";
            }
        }
    }

    $idEmpresa = $_SESSION['empresa'];
    $sql = "SELECT idFuncionario, nomeFuncionario, cpf, email FROM funcionario WHERE idEmpresa='$idEmpresa' ORDER BY nomeFuncionario";
    $resultado = mysqli_query($conexao, $sql);
?>

<?php include("header.php"); ?>

    <div class="container">

        <h2>Funcionários da Empresa</h2>

        <?php if($resultado && mysqli_num_rows($resultado) > 0): ?>

        <table style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="border: 1px solid #ccc; padding: 10px; text-align:left;">ID</th>
                        <th style="border: 1px solid #ccc; padding: 10px; text-align:left;">Nome</th>
                        <th style="border: 1px solid #ccc; padding: 10px; text-align:left;">CPF</th>
                        <th style="border: 1px solid #ccc; padding: 10px; text-align:left;">Email</th>
                        <th style="border: 1px solid #ccc; padding: 10px; text-align:center;">Ações</th>
                    </tr>
                </thead>
            <tbody>
                <?php while($funcionario = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td style="border: 1px solid #ccc; padding: 10px;"><?php echo htmlspecialchars($funcionario['idFuncionario']); ?></td>
                    <td style="border: 1px solid #ccc; padding: 10px;"><?php echo htmlspecialchars($funcionario['nomeFuncionario']); ?></td>
                    <td style="border: 1px solid #ccc; padding: 10px;"><?php echo htmlspecialchars($funcionario['cpf']); ?></td>
                    <td style="border: 1px solid #ccc; padding: 10px;"><?php echo htmlspecialchars($funcionario['email']); ?></td>
                    <td style="border: 1px solid #ccc; padding: 10px; text-align:center;">
                        <a href="editar_funcionario.php?id=<?php echo $funcionario['idFuncionario']; ?>" style="text-decoration:none; color:#007bff; margin-right:10px;">Editar</a>
                        <a href="listar_funcionarios_empresa.php?deletar=<?php echo $funcionario['idFuncionario']; ?>" onclick="return confirm('Tem certeza que deseja excluir este funcionário?');" style="text-decoration:none; color:#dc3545;">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php else: ?>

        <p>Nenhum funcionário cadastrado para esta empresa ainda.</p>

        <?php endif; ?>

        <div style="margin-top:20px;">
            <a href="painel_empresa.php" style="display:inline-block; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
        </div>

    </div>

<?php include("footer.php"); ?>