<?php

    session_start();

    include("conexao.php");

    if(isset($_POST['localSaida'])){

            $saida = $_POST['localSaida'];

            $destino = $_POST['localDestino'];

            $data = $_POST['dataSaida'];

            $funcionario = $_POST['idFuncionario'];

            $sql = "INSERT INTO viagem
            (localSaida,
            localDestino, dataSaida,
            criadaPor, idFuncionario)

            VALUES
            ('$saida',
            '$destino','$data',
            'empresa','$funcionario')";

            mysqli_query($conexao, $sql);

            $idViagem = mysqli_insert_id($conexao);

            $sqlUpdate = "UPDATE viagem SET codigoViagem='$idViagem' WHERE idViagem='$idViagem'";

            mysqli_query($conexao, $sqlUpdate);

            $_SESSION['codigoGerado'] = $idViagem;

    }
?>

<?php include("header.php"); ?>

    <div class="container">

            <h2>Criar Viagem</h2>

            <?php if(isset($_SESSION['codigoGerado'])){ ?>

            <div style="background-color: #d4edda; border: 2px solid #28a745; padding: 20px; margin: 20px 0; border-radius: 5px; text-align: center;">

            <h3 style="color: #155724;">✓ Viagem Criada com Sucesso!</h3>

            <p style="font-size: 18px; color: #155724;"><strong>Código da Viagem:</strong></p>

            <p style="font-size: 32px; font-weight: bold; color: #28a745;"><?php echo $_SESSION['codigoGerado']; ?></p>

            <p style="color: #155724;">Compartilhe este código com o funcionário para que ele possa acessar a viagem</p>

        </div>

        <?php unset($_SESSION['codigoGerado']); ?>

        <?php } ?>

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

                <input type="number"
                name="idFuncionario"
                placeholder="ID Funcionário"
                required>

                    <div style="display:flex; gap:10px;">
                        <button type="submit" style="flex:1; background-color:#007bff; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                        Criar Viagem
                        </button>
                        <a href="painel_empresa.php" style="flex:1; display:flex; align-items:center; justify-content:center; text-decoration:none; color:#fff; background:#007bff; padding:10px 20px; border-radius:5px;">Voltar ao Painel</a>
                    </div>

            </form>

    </div>

<?php include("footer.php"); ?>