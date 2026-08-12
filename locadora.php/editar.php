<?php

if($_SERVER ["REQUEST_METHOD"] === "GET"){
require("conexao.php");
$id = $_GET['id'];
$row = $conexao->query("SELECT * FROM emprestimos WHERE id='$id'")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<div class="edicao">
<h1>Editar o empréstimo</h1>
<form method="POST" action="atualizar.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <input type="text" name="nome" value="<?= $row['nome'] ?>" required><br><br>
    <input type="tel" name="telefone" value="<?= $row['telefone'] ?>" required><br><br>
    <input type="text" name="filme" value="<?= $row['filme'] ?>" required><br><br>
    <button type="submit"><p>Salvar</p></button>
</form>
    </div>
</body>
</html>