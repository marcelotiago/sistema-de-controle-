<?php
    session_start();
    include("conexao.php");

    if(!isset($_SESSION['funcionario'])){
        header("Location: login.php");
        exit();
    }

    $idFuncionario = $_SESSION['funcionario'];

    $sqlViagens = "SELECT v.*,
        COALESCE(SUM(g.valor), 0) AS totalGasto,
        COUNT(g.idGasto) AS quantidadeGastos
        FROM viagem v
        LEFT JOIN gasto g ON g.idViagem = v.idViagem
        WHERE v.idFuncionario = '$idFuncionario'
        AND v.statusViagem = 'Finalizado'
        GROUP BY v.idViagem
        ORDER BY v.dataSaida DESC";

    $resultadoViagens = mysqli_query($conexao, $sqlViagens);
?>

<?php include("header.php"); ?>

<div class="container">
    <h2>Minhas Viagens Finalizadas</h2>

    <?php if(mysqli_num_rows($resultadoViagens) > 0){ ?>

        <?php while($viagem = mysqli_fetch_assoc($resultadoViagens)){ ?>
            <div style="border: none; border-radius: 12px; padding: 25px; margin-bottom: 30px; background: linear-gradient(135deg, #f9f9ff 0%, #f0f4ff 100%); box-shadow: 0 4px 15px rgba(102, 126, 234, 0.12); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(102, 126, 234, 0.18)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.12)';">
                
                <!-- Cabeçalho da Viagem -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e0e7ff;">
                    <div>
                        <h3 style="margin: 0 0 5px 0; color: #667eea; font-size: 1.4em;">Viagem #<?php echo $viagem['codigoViagem']; ?></h3>
                        <span style="color: #9ca3af; font-size: 0.9em;">Finalizado em <?php echo date('d/m/Y', strtotime($viagem['dataSaida'])); ?></span>
                    </div>
                    <div style="text-align: right;">
                        <p style="margin: 0; font-size: 1.3em; color: #667eea; font-weight: bold;">R$ <?php echo number_format($viagem['totalGasto'], 2, ',', '.'); ?></p>
                        <p style="margin: 5px 0 0 0; font-size: 0.85em; color: #9ca3af;">Total gasto</p>
                    </div>
                </div>

                <!-- Informações da Viagem em Grid -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div style="background: white; padding: 15px; border-radius: 8px; border-left: 4px solid #667eea;">
                        <p style="margin: 0 0 8px 0; font-size: 0.85em; color: #9ca3af; text-transform: uppercase; font-weight: 600;">Local de Saída</p>
                        <p style="margin: 0; color: #1f2937; font-size: 1.1em; font-weight: 500;"><?php echo $viagem['localSaida']; ?></p>
                    </div>
                    <div style="background: white; padding: 15px; border-radius: 8px; border-left: 4px solid #764ba2;">
                        <p style="margin: 0 0 8px 0; font-size: 0.85em; color: #9ca3af; text-transform: uppercase; font-weight: 600;">Destino</p>
                        <p style="margin: 0; color: #1f2937; font-size: 1.1em; font-weight: 500;"><?php echo $viagem['localDestino']; ?></p>
                    </div>
                </div>

                <?php
                    $idViagem = $viagem['idViagem'];
                    $sqlGastos = "SELECT * FROM gasto WHERE idViagem = '$idViagem' ORDER BY dataGasto DESC";
                    $resultadoGastos = mysqli_query($conexao, $sqlGastos);
                ?>

                <!-- Gastos Relatados -->
                <div style="background: white; padding: 20px; border-radius: 8px;">
                    <h4 style="margin: 0 0 15px 0; color: #667eea; font-size: 1.1em; display: flex; align-items: center; gap: 8px;">
                        Gastos Relatados
                        <span style="background: #667eea; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 0.8em; font-weight: bold;">
                            <?php echo mysqli_num_rows($resultadoGastos); ?>
                        </span>
                    </h4>

                    <?php if(mysqli_num_rows($resultadoGastos) > 0){ ?>
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <th style="padding: 12px; background: #f3f4f6; color: #667eea; text-align: left; font-weight: 600; border-bottom: 2px solid #e5e7eb;">Descrição</th>
                                    <th style="padding: 12px; background: #f3f4f6; color: #667eea; text-align: center; font-weight: 600; border-bottom: 2px solid #e5e7eb; width: 120px;">Valor</th>
                                    <th style="padding: 12px; background: #f3f4f6; color: #667eea; text-align: center; font-weight: 600; border-bottom: 2px solid #e5e7eb; width: 120px;">Data</th>
                                </tr>

                                <?php 
                                $contador = 0;
                                while($gasto = mysqli_fetch_assoc($resultadoGastos)){ 
                                    $contador++;
                                    $bgColor = $contador % 2 == 0 ? '#f9fafb' : 'white';
                                ?>
                                    <tr style="background: <?php echo $bgColor; ?>; transition: background 0.2s ease;" onmouseover="this.style.background='#f0f4ff';" onmouseout="this.style.background='<?php echo $bgColor; ?>';">
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #374151;"><?php echo $gasto['descricao']; ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #667eea; font-weight: 600; text-align: center;">R$ <?php echo number_format($gasto['valor'], 2, ',', '.'); ?></td>
                                        <td style="padding: 12px; border-bottom: 1px solid #e5e7eb; color: #6b7280; text-align: center;"><?php echo date('d/m/Y', strtotime($gasto['dataGasto'])); ?></td>
                                    </tr>
                                <?php } ?>
                            </table>
                        </div>
                    <?php } else { ?>
                        <div style="padding: 20px; text-align: center; background: #fef3c7; border-radius: 6px; color: #92400e;">
                            Nenhum gasto foi registrado nessa viagem.
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>

    <?php } else { ?>
        <p>Você ainda não finalizou nenhuma viagem.</p>
    <?php } ?>

    <div style="display:flex; gap:10px; margin-top: 25px;">
        <a href="painel_funcionario.php" style="flex:1; display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
    </div>
</div>

<?php include("footer.php"); ?>
