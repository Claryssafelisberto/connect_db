<?php
echo "sistema de banco de dados <br> ";
$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "exemplos";

$conexao = mysqli_connect( $hostname,$username, $password,$dbname );

if(!$conexao) {
    die ("erro na conexão como banco de dados");

}
$sql = "SELECT * FROM usuarios";

$resultado = mysqli_query( $conexao , $sql);

foreach ($resultado as $usuario) {
    echo $usuario ['nome'] .
    "<br>";
}

?>