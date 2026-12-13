<?php
    include("conexao.php");

    if(!isset($_POST["lgpd"])){
        die("Preencha o formulário e autorize o uso dos dados. <a href='index.php'>Voltar</a>");
    }

        // dados do paciente
    $nome=$_POST["nome"];
    $cpf=$_POST["cpf"];
    $nascimento=$_POST["nascimento"];
    $cns=$_POST["cns"];
    $telefone=$_POST["telefone"];
    $email=$_POST["email"];

    // dados do agendamento
    $tipo=$_POST["tipo"];
    $id_unidade=$_POST["unidade"];
    $data_preferida=$_POST["data"];
    $turno=$_POST["turno"];
    $prioridade=isset($_POST["prioridade"]) ? 1 : 0;
    $observacoes=$_POST["mensagem"];
    $lgpd=1;

    // se o CPF já existe, usa o mesmo paciente; se não, cadastra
    $busca=mysqli_query($conexao,"SELECT id_paciente FROM paciente WHERE cpf='$cpf'");

    if(mysqli_num_rows($busca)>0){
        $linha=mysqli_fetch_assoc($busca);
        $id_paciente=$linha["id_paciente"];
    }
    else{
        $sqli="INSERT INTO paciente(nome, cpf, nascimento, cns, telefone, email)
            VALUES ('$nome','$cpf','$nascimento','$cns','$telefone','$email')";

        if(!mysqli_query($conexao, $sqli)){
            die("Erro: ".mysqli_error($conexao));
        }
        $id_paciente=mysqli_insert_id($conexao);
    }

    // cadastra o agendamento
    $sqli="INSERT INTO agendamento(id_paciente, id_unidade, tipo, data_preferida, turno, prioridade, observacoes, lgpd)
        VALUES ($id_paciente,$id_unidade,'$tipo','$data_preferida','$turno',$prioridade,'$observacoes',$lgpd)";

    if(mysqli_query($conexao, $sqli)){
        echo "agendamento enviado com sucesso.";
    }
    else{
        echo "Erro: ".mysqli_error($conexao);
    }
    echo "<br><a href='index.php'>Voltar</a>";
    mysqli_close($conexao);
    ?>
