<?php include "conexao.php"; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Agenda de Contatos</title>
</head>
<body>

<h2>Cadastro de Contato</h2>

<form action="salvar.php" method="POST">
    <input type="text" name="nome" placeholder="Nome" required><br>
    <input type="email" name="email" placeholder="E-mail" required><br>
    <input type="text" name="telefone" placeholder="Telefone" required><br>
    <button type="submit">Salvar</button>
</form>

<hr>

<h2>Lista de Contatos</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Nome</th>
    <th>E-mail</th>
    <th>Telefone</th>
    <th>Ações</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM contatos ORDER BY id DESC");

while ($row = $result->fetch_assoc()):
?>
<tr>
    <td><?php echo $row['nome']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['telefone']; ?></td>
    <td>
        <a href="editar.php?id=<?php echo $row['id']; ?>">Editar</a> |
        <a href="excluir.php?id=<?php echo $row['id']; ?>" onclick="confirmarExclusao(event)">Excluir</a>

    </td>
</tr>
<?php endwhile; ?>

</table>

<script src="script.js"></script>
</body>
</html>
