<?php
    include("conexao.php");

    $codigo=$_POST["codigo"];
    $nome=$_POST["nome"];
    
    $sqli="INSERT INTO cadastro(codigo, nome) 
        VALUES ($codigo,'$nome')"; 
    
    if(mysqli_query($conexao, $sqli)){
        echo "usuário cadastrado com sucesso.";
    }
    else{
        echo "Erro".mysqli_connect_error($conexao);
    }
    mysqli_close($conexao);
    ?>