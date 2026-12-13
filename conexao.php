<?php
mysqli_report(MYSQLI_REPORT_OFF);

$servidor="localhost";
$usuario="root";
$senha="";
$dbname="sus_db";

$conexao=mysqli_connect($servidor,$usuario,$senha,$dbname);
if(!$conexao){
    die("houve um erro: ".mysqli_connect_error());
}
mysqli_set_charset($conexao,"utf8mb4");

?>
