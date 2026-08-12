<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

if($_SERVER ["REQUEST_METHOD"] === "POST"){
require("conexao.php");
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$filme = $_POST['filme'];

$sql = "INSERT INTO emprestimos (nome, telefone, filme) VALUES (?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sss", $nome, $telefone, $filme);
$stmt->execute();
}

header("Location: index.php");
?>
    
</body>
</html>