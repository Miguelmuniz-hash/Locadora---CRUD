<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php

# Dados de conexão (configuração do XAMPP)
$hostname = "localhost"; # Servidor Local
$username = "root"; # Usuário padrão do MySQL no XAMPP
$password = ""; # Senha em branco no XAMPP
$database = "locacao_filmes"; # Nome do banco que criamos

# Criando a conexão
$conexao = new mysqli($hostname, $username, $password, $database);

# Verificando se deu erro
if($conexao->connect_error){
    die("Falha na conexão: " . $conn->connect_error);
}


echo "<div class='conectado'>Conectado com sucesso ao banco de dados!</div>";

    ?>
</body>
</html>