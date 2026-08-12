<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="registro">
<?php
include("conexao.php");
$result = $conexao->query("SELECT * FROM emprestimos ORDER BY id DESC");

echo "<table>";
echo "<tr> <th>ID</th><th>Nome</th><th>Telefone</th><th>Filme</th></tr>";

while ($row = $result->fetch_assoc()){
echo "<tr>";
echo "<td>" . $row['id'] . "</td>";
echo "<td>" . $row['nome'] . "</td>";
echo "<td>" . $row['telefone'] . "</td>";
echo "<td>" . $row['filme'] . "</td>";
echo "<td> 

    <a href='editar.php?id=".$row['id']."'>Editar</a> |
    <a href='excluir.php?id=".$row['id']."'>Excluir</a>

    </td>";
echo "</tr>";
}
echo "</table>";
?> 
</div>

</body>
</html>