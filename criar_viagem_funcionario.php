<?php

    session_start();

    include("conexao.php");

    if(isset($_POST['localSaida'])){

        $saida = $_POST['localSaida'];

        $destino = $_POST['localDestino'];

        $data = $_POST['dataSaida'];

        $funcionario = $_SESSION['funcionario'];

        $sql = "INSERT INTO viagem
        (localSaida,
        localDestino, dataSaida,
        criadaPor, idFuncionario)

        VALUES
        ('$saida',
        '$destino','$data',
        'funcionario','$funcionario')";

        mysqli_query($conexao, $sql);

        $idViagem = mysqli_insert_id($conexao);

        $sqlUpdate = "UPDATE viagem SET codigoViagem='$idViagem' WHERE idViagem='$idViagem'";

        mysqli_query($conexao, $sqlUpdate);

        echo "Viagem criada com código: ".$idViagem;
    }
?>

<?php include("header.php"); ?>

    <div class="container">

        <h2>Criar Viagem</h2>

        <form method="POST">

            <select name="localSaida" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:15px;">
                <option value="">Selecione o Local de Saída</option>
                <option value="Curitiba">Curitiba</option>
                <option value="Londrina">Londrina</option>
                <option value="Maringá">Maringá</option>
                <option value="Ponta Grossa">Ponta Grossa</option>
                <option value="Telêmaco Borba">Telêmaco Borba</option>
                <option value="Tibagi">Tibagi</option>
                <option value="Imbaú">Imbaú</option>
                <option value="Ortigueira">Ortigueira</option>
                <option value="Reserva">Reserva</option>
            </select>

            <select name="localDestino" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:15px;">
                <option value="">Selecione o Destino</option>
                <option value="Curitiba">Curitiba</option>
                <option value="Londrina">Londrina</option>
                <option value="Maringá">Maringá</option>
                <option value="Ponta Grossa">Ponta Grossa</option>
                <option value="Telêmaco Borba">Telêmaco Borba</option>
                <option value="Tibagi">Tibagi</option>
                <option value="Imbaú">Imbaú</option>
                <option value="Ortigueira">Ortigueira</option>
                <option value="Reserva">Reserva</option>
            </select>

            <input type="date"
            name="dataSaida"
            required>

            <button type="submit">
            Criar Viagem
            </button>

        </form>

    </div>

    <div style="margin-top:20px;">
        <a href="painel_funcionario.php" style="display:inline-block; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
    </div>

<?php include("footer.php"); ?>