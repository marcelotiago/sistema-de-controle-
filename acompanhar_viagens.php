<?php

    include("conexao.php");

        $sql = "SELECT viagem.*,
        funcionario.nomeFuncionario,
        COALESCE(SUM(gasto.valor), 0) as totalGasto
        FROM viagem
        LEFT JOIN funcionario
        ON viagem.idFuncionario =funcionario.idFuncionario
        LEFT JOIN gasto
        ON viagem.idViagem = gasto.idViagem
        GROUP BY viagem.idViagem";
        $resultado = mysqli_query($conexao, $sql);
?>

<?php include("header.php"); ?>

    <div class="container">

            <h2>Acompanhar Viagens</h2>

            <table border="1" width="100%">

                <tr>

                    <th>Código</th>

                    <th>Funcionário</th>

                    <th>Saída</th>

                    <th>Destino</th>

                    <th>Total Gasto</th>

                    <th>Status</th>

                    <th>Ação</th>

                </tr>

            <?php while($dados = mysqli_fetch_assoc($resultado)){ ?>

                <tr>

                    <td>
                    <?php echo $dados['codigoViagem']; ?>
                    </td>

                    <td>
                    <?php echo $dados['nomeFuncionario']; ?>
                    </td>

                    <td>
                    <?php echo $dados['localSaida']; ?>
                    </td>

                    <td>
                    <?php echo $dados['localDestino']; ?>
                    </td>

                    <td>
                    R$ <?php echo number_format($dados['totalGasto'], 2, ',', '.'); ?>
                    </td>

                    <td>
                    <?php echo $dados['statusViagem']; ?>
                    </td>

                    <td>
                    <button onclick="verDetalhes(<?php echo $dados['idViagem']; ?>)">Ver Detalhes</button>
                    </td>

                </tr>

        <?php } ?>

        </table>

            <div id="detalhesModal" class="modal-overlay">

                    <div class="modal-content">

                        <span class="modal-close" onclick="fecharDetalhes()">&times;</span>

                        <h2>Detalhes da Viagem</h2>

                        <div id="conteudoDetalhes"></div>

                    </div>

            </div>

            <script>
                function verDetalhes(idViagem){
                    fetch('detalhes_viagem.php?idViagem=' + idViagem)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('conteudoDetalhes').innerHTML = data;
                        const modal = document.getElementById('detalhesModal');
                        modal.style.display = 'flex';
                    });
                }

                function fecharDetalhes(){
                    document.getElementById('detalhesModal').style.display = 'none';
                }

                window.onclick = function(event) {
                    const modal = document.getElementById('detalhesModal');
                    if (event.target === modal) {
                        modal.style.display = 'none';
                    }
                }
            </script>

        <div style="margin-top:20px;">
            <a href="painel_empresa.php" style="display:inline-block; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
        </div>

    </div>

<?php include("footer.php"); ?>