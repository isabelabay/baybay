<?php
include "conexao.php"; // inclui o arquivo de conexão

$result = mysqli_query($conexao, "SELECT * FROM user"); // exemplo de consulta
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<p>cadastro</p>
    <input type="text" placeholder ="email">
    <input type="text" placeholder ="nome">
    <input type="text" placeholder ="senha">
</body>
</html>
