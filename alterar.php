<?php
require("conexao.php");
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $consulta = "SELECT * FROM usuario WHERE id = $id";
    $registros = mysqli_query($conn, $consulta);
    if (mysqli_num_rows($registros) == 0) {
        die("Registro não encontrado.");
    }
    $dados = mysqli_fetch_assoc($registros);
} else {
    echo "ID não Fornecido";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,
    initial-scale=1.0">
    <title>Editar Usuário</title>
</head>
<body>
    <h1>Editar Cadastro</h1>
    <form method="post" action="atualiza.php">
        ID
        <input type="hidden" name="id" value="<?php echo 
        $dados['id']; ?>"><br><br>
        Nome:
        <input type="text" name="nome" value="<?php 
        echo $dados['nome']; ?>"><br><br>
        Email:
        <input type="text" name="email" value="<?php 
        echo $dados['email']; ?>"><br><br>
        Ano:
        <input type="text" name="ano" value="<?php echo 
        $dados['ano']; ?>"><br><br>
        <input type="submit" value="Atualizar">
    </form>
</body>
</html>
