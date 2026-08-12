<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
if($_SERVER ["REQUEST_METHOD"] === "POST")
require("conexao.php");
$id = $_POST['id'];
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$filme = $_POST['filme'];

$sql = "UPDATE emprestimos SET nome=?, telefone=?, filme=? WHERE id=?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sssi", $nome, $telefone, $filme, $id);
$stmt->execute();

header("Location: index.php");
?>
    
</body>
</html>