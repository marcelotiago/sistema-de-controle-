<?php
    session_start();
    include("conexao.php");

    if(isset($_SESSION['idViagemAtiva'])){
        $idViagem = $_SESSION['idViagemAtiva'];
        $sqlStatus = "SELECT statusViagem FROM viagem WHERE idViagem='$idViagem' LIMIT 1";
        $resultadoStatus = mysqli_query($conexao, $sqlStatus);
        $dadosStatus = mysqli_fetch_assoc($resultadoStatus);

        if($dadosStatus && $dadosStatus['statusViagem'] == 'Finalizado'){
            unset($_SESSION['idViagemAtiva']);
            $_SESSION['erroViagem'] = "Esta viagem já foi finalizada e não pode ser acessada novamente.";
            header("Location: usar_codigo_viagem.php");
            exit();
        }
    }

    if(!isset($_SESSION['idViagemAtiva'])){
        header("Location: usar_codigo_viagem.php");
        exit();
    }

    if(isset($_POST['salvar']) && isset($_POST['tipoGasto'])){

        $tipoGasto = $_POST['tipoGasto'];
        $descricao = $tipoGasto;
        
        // Se for "outro", usar a descrição customizada
        if($tipoGasto === 'outro' && !empty($_POST['descricaoCustomizada'])){
            $descricao = mysqli_real_escape_string($conexao, $_POST['descricaoCustomizada']);
        }

        $valor = $_POST['valor'];

        $dataGasto = $_POST['dataGasto'];

        $idViagem = $_SESSION['idViagemAtiva'];

        $valor = str_replace('R$ ', '', $valor);
        $valor = str_replace('.', '', $valor);
        $valor = str_replace(',', '.', $valor);

        $sql = "INSERT INTO gasto
        (descricao, valor,
        dataGasto, idViagem)

        VALUES
        ('$descricao','$valor',
        '$dataGasto','$idViagem')";

        mysqli_query($conexao, $sql);

        echo "Gasto cadastrado com sucesso!";
    }

    if(isset($_POST['finalizarViagem'])){

        $idViagem = $_SESSION['idViagemAtiva'];

        $sqlFinalize = "UPDATE viagem SET statusViagem='Finalizado' WHERE idViagem='$idViagem'";

        mysqli_query($conexao, $sqlFinalize);

        unset($_SESSION['idViagemAtiva']);

        echo "<script>alert('Viagem finalizada com sucesso!'); window.location.href='painel_funcionario.php';</script>";
    }

?>

<?php include("header.php"); ?>

<div class="container">

    <h2>Relatar Gastos - Viagem Código <?php echo $_SESSION['idViagemAtiva']; ?></h2>

    <form method="POST">

        <select name="tipoGasto" id="tipoGasto" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:15px;">
            <option value="">Selecione o Tipo de Gasto</option>
            <option value="combustivel">Combustível</option>
            <option value="alimentacao">Alimentação</option>
            <option value="borracharia">Borracharia</option>
            <option value="outro">Outro</option>
        </select>

        <input type="text"
        id="descricaoCustomizada"
        name="descricaoCustomizada"
        placeholder="Descreva o gasto"
        style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:15px; display:none;">

        <input type="text"
        name="valor"
        placeholder="Valor (R$ 00,00)"
        maxlength="20"
        onkeyup="mascaraMoeda(this)"
        required>

        <input type="date"
        name="dataGasto"
        required>

        <p><strong>Viagem: </strong><?php echo $_SESSION['idViagemAtiva']; ?></p>

        <button type="submit" name="salvar" value="true">
        Salvar
        </button>

    </form>

        <script>
        document.getElementById('tipoGasto').addEventListener('change', function(){
            var descricaoCustomizada = document.getElementById('descricaoCustomizada');
            if(this.value === 'outro'){
                descricaoCustomizada.style.display = 'block';
                descricaoCustomizada.required = true;
            } else {
                descricaoCustomizada.style.display = 'none';
                descricaoCustomizada.required = false;
                descricaoCustomizada.value = '';
            }
        });
        </script>

    <hr style="margin: 30px 0;">
    <h3>Gastos Relatados</h3>
    <?php

        $idViagem = $_SESSION['idViagemAtiva'];
        $sqlGastos = "SELECT * FROM gasto WHERE idViagem='$idViagem' ORDER BY dataGasto DESC";
        $resultadoGastos = mysqli_query($conexao, $sqlGastos);
        $totalGasto = 0;

    ?>

    <?php if(mysqli_num_rows($resultadoGastos) > 0){ ?>

        <table border="1" width="100%" style="margin-top: 20px;">

            <tr>
                <th>Descrição</th>
                <th>Valor</th>
                <th>Data</th>
            </tr>

            <?php while($gasto = mysqli_fetch_assoc($resultadoGastos)){ ?>
            <tr>
                <td><?php echo $gasto['descricao']; ?></td>
                <td>R$ <?php echo number_format($gasto['valor'], 2, ',', '.'); ?></td>
                <td><?php echo date('d/m/Y', strtotime($gasto['dataGasto'])); ?></td>
            </tr>

            <?php $totalGasto += $gasto['valor']; ?>

            <?php } ?>

            <tr style="background-color: #f0f0f0;">
                <td><strong>TOTAL</strong></td>
                <td><strong>R$ <?php echo number_format($totalGasto, 2, ',', '.'); ?></strong></td>
                <td></td>
            </tr>

        </table>

    <?php } else { ?>

    <p>Nenhum gasto relatado ainda.</p>

    <?php } ?>

    <form method="POST" style="margin-top: 30px;">
        <div style="display:flex; gap:10px;">
            <button type="submit" name="finalizarViagem" value="true" style="flex:1; background-color:#dc3545; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;" onclick="return confirm('Tem certeza que deseja finalizar a viagem? Não poderá adicionar mais gastos depois.');">
            Finalizar Viagem
            </button>
            <a href="painel_funcionario.php" style="flex:1; display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
        </div>
    </form>

</div>

<?php include("footer.php"); ?>