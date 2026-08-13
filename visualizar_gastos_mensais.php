<?php

    include("conexao.php");
    $mesesPT = array(1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho',
                    7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro');

    $sql = "SELECT
    MONTH(dataGasto) AS mes,
    SUM(valor) AS total
    FROM gasto
    GROUP BY MONTH(dataGasto)
    ORDER BY mes";
    $resultado = mysqli_query($conexao, $sql);
    $meses = array();
    $totais = array();
    while($row = mysqli_fetch_assoc($resultado)){
        $meses[] = $mesesPT[$row['mes']];
        $totais[] = floatval($row['total']);
    }

?>

<?php include("header.php"); ?>

<div class="container">

    <h2>Gastos Mensais</h2>

    <div class="chart-container">
        <canvas id="graficoGastos"></canvas>
    </div>

    <div style="margin-top:20px;">
        <a href="painel_empresa.php" style="display:inline-block; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
    </div>

</div>

<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('graficoGastos').getContext('2d');
    const graficoGastos = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($meses); ?>,
            datasets: [{
                label: 'Gastos (R$)',
                data: <?php echo json_encode($totais); ?>,
                backgroundColor: [
                    'rgba(102, 126, 234, 0.7)',
                    'rgba(118, 75, 162, 0.7)',
                    'rgba(237, 100, 166, 0.7)',
                    'rgba(255, 154, 158, 0.7)',
                    'rgba(250, 180, 86, 0.7)',
                    'rgba(144, 202, 249, 0.7)',
                    'rgba(165, 214, 167, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(255, 99, 132, 0.7)'
                ],
                borderColor: [
                    'rgba(102, 126, 234, 1)',
                    'rgba(118, 75, 162, 1)',
                    'rgba(237, 100, 166, 1)',
                    'rgba(255, 154, 158, 1)',
                    'rgba(250, 180, 86, 1)',
                    'rgba(144, 202, 249, 1)',
                    'rgba(165, 214, 167, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        color: '#667eea',
                        padding: 15
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.7)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            return 'R$ ' + context.parsed.y.toLocaleString('pt-BR', {minimumFractionDigits: 2});
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR');
                        },
                        font: {
                            size: 12
                        },
                        color: '#666'
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 12
                        },
                        color: '#666'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>