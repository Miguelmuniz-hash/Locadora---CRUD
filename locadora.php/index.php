<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<div class="dados">
<h1>Cadastrar empréstimos</h1>
<form method="POST" action="cadastrar.php">
    <input type="text" name="nome" placeholder="Nome" required><br><br>
    <input type="tel" name="telefone" placeholder="Telefone" required><br><br>
    <input type="text" name="filme" placeholder="Filme" required><br><br>
    <button type="submit"><p>Cadastrar</p></button>
    
</form>
</div>



<div class="registro_index">
<h2>Lista de clientes</h2>

<?php include("listar.php")?>
</div>

</body>
</html>