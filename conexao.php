<?php

    $host = "localhost";
    $user = "root";
    $pass = "";
    $banco = "sistema_viagens";

    $conexao = mysqli_connect($host, $user, $pass, $banco);

        if(!$conexao){
            die("Erro de conexão");
        }

?>