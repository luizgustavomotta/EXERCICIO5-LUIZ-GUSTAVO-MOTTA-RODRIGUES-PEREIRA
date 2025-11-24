<?php
include "conexao.php";
$id = $_GET['id'];

$busca = $conn->query("SELECT * FROM contatos WHERE id=$id");
$contato = $busca->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Editar Contato</title>
</head>
<body>

<h2>Editar Contato</h2>

<form action="salvar.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $contato['id']; ?>">

    <input type="text" name="nome" value="<?php echo $contato['nome']; ?>"><br>
    <input type="email" name="email" value="<?php echo $contato['email']; ?>"><br>
    <input type="text" name="telefone" value="<?php echo $contato['telefone']; ?>"><br>

    <button type="submit">Salvar Alterações</button>
</form>

</body>
</html>
