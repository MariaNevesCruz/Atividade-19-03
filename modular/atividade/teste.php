<?php
require "Usuario.class.php";
$usuario = new Usuario();

$conn = $usuario->conexao();

if( $conn ){
    $retorno = $usuario->insertUser("Duda", "maria@gmail.com", 123);
    if($retorno){ 
}else{
    echo "Erro ao cadastrar o Usuario!!!";
}
}else{
    echo "<h1> Banco indisponivel, tente novamente mais tarde.";
}