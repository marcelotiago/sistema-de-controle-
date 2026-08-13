    <?php

        include("conexao.php");

        $idViagem = $_GET['idViagem'];

        $sqlViagem = "SELECT viagem.*, funcionario.nomeFuncionario FROM viagem LEFT JOIN funcionario ON viagem.idFuncionario = funcionario.idFuncionario WHERE viagem.idViagem='$idViagem'";

        $resultadoViagem = mysqli_query($conexao, $sqlViagem);

        $viagem = mysqli_fetch_assoc($resultadoViagem);

        $sqlGastos = "SELECT * FROM gasto WHERE idViagem='$idViagem' ORDER BY dataGasto DESC";

        $resultadoGastos = mysqli_query($conexao, $sqlGastos);

    ?>

    <h3>Informações da Viagem</h3>

    <p><strong>Código:</strong> <?php echo $viagem['codigoViagem']; ?></p>

    <p><strong>Funcionário:</strong> <?php echo $viagem['nomeFuncionario']; ?></p>

    <p><strong>Local de Saída:</strong> <?php echo $viagem['localSaida']; ?></p>

    <p><strong>Destino:</strong> <?php echo $viagem['localDestino']; ?></p>

    <p><strong>Data de Saída:</strong> <?php echo date('d/m/Y', strtotime($viagem['dataSaida'])); ?></p>

    <p><strong>Status:</strong> <?php echo $viagem['statusViagem']; ?></p>

<hr>

<h3>Gastos Reportados</h3>

<?php if(mysqli_num_rows($resultadoGastos) > 0){ ?>

        <table border="1" width="100%">

            <tr>
                <th>Descrição</th>
                <th>Valor</th>
                <th>Data</th>
            </tr>

            <?php $totalGasto = 0; ?>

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
            </tr>

        </table>

    <?php } else { ?>

    <p>Nenhum gasto foi reportado para esta viagem.</p>

    <?php } ?>
