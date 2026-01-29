<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalho</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3e8ff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        header 
        {
            background: #6a0dad;
            color: white;
            padding: 20px;
            text-align: center;
        }
        form {
            background: white;
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        h2 {
            color: #6a0dad;
            margin-bottom: 10px;
        }
        input[type="text"], input[type="number"], input[type="email"] 
        {
            width: 95%;
            padding: 10px;
            margin: 6px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"], 
        .btn-navegar 
        {
            background: #6a0dad;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            margin: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover,
        .btn-navegar:hover
        {
            background: #530b9e;
        }
        .container 
        {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
<header>
    <h1>Cadastro da Loja</h1>
</header>

<div class="container">
  
    <form method="POST">
        <h2>Cadastro de Clientes</h2>
        Nome: <input type="text" name="CampoNome"><br>
        Endereço: <input type="text" name="CampoEndereco"><br>
        Telefone: <input type="text" name="CampoTelefone"><br>
        Email: <input type="email" name="CampoEmail"><br>
        <input type="submit" name="btnInserirCliente" value="Inserir Cliente">
        <input type="submit" name="btnConsultarCliente" value="Consultar Clientes">
    </form>

    <form method="POST">
        <h2>Cadastro de Produtos</h2>
        Descrição: <input type="text" name="CampoDescricao"><br>
        Quantidade: <input type="number" name="CampoQuantidade"><br>
        Valor: <input type="number" step="0.01" name="CampoValor"><br>
        <input type="submit" name="btnInserirProduto" value="Inserir Produto">
        <input type="submit" name="btnConsultarProduto" value="Consultar Produtos">
    </form>
</div>

<div style="text-align: center; margin: 30px;">
    <a href="pag2.php" class="btn-navegar">Fazer Pedido</a>
</div>

<?php
$banco = "mysql:host=localhost;dbname=store";
$usuario = "root";
$senha = "";

try {
    $pdo = new PDO($banco, $usuario, $senha);

    if(isset($_POST['btnInserirCliente']))
    {
        $nome = $_POST['CampoNome'];
        $endereco = $_POST['CampoEndereco'];
        $telefone = $_POST['CampoTelefone'];
        $email = $_POST['CampoEmail'];

        $query = "INSERT INTO clientes(nome,endereco,telefone,email) VALUES('$nome','$endereco','$telefone','$email')";
        $pdo -> exec($query);
        echo "<p style='text-align:center;color:green;'>Cliente inserido com sucesso!</p>";
    }


    if(isset($_POST['btnConsultarCliente']))
    {
        $query = "SELECT * FROM clientes";
        $resultado = $pdo->query($query);

        echo "<h2 style='text-align:center;'>Lista de Clientes</h2>";
        echo "<table border='1' align='center' cellpadding='8'>
                <tr>  <th>ID</th>  <th>Nome</th>  <th>Endereço</th>   <th>Telefone</th>   <th>Email</th>  </tr>";
        foreach($resultado as $registro)
        {
            echo "<tr>
                    <td>{$registro['id']}</td>
                    <td>{$registro['nome']}</td>
                    <td>{$registro['endereco']}</td>
                    <td>{$registro['telefone']}</td>
                    <td>{$registro['email']}</td>
                  </tr>";
        }
        echo "</table>";
    }

    if(isset($_POST['btnInserirProduto']))
    {
        $descricao = $_POST['CampoDescricao'];
        $quantidade = $_POST['CampoQuantidade'];
        $valor = $_POST['CampoValor'];

        $query = "INSERT INTO produtos(descricao,quantidade,valor) VALUES('$descricao','$quantidade','$valor')";
        $pdo->exec($query);
        echo "<p style='text-align:center;color:green;'>Produto inserido com sucesso!</p>";
    }

    if(isset($_POST['btnConsultarProduto']))
    {
        $query = "SELECT * FROM produtos";
        $resultado = $pdo->query($query);

        echo "<h2 style='text-align:center;'>Lista de Produtos</h2>";
        echo "<table border='1' align='center' cellpadding='8'>
                <tr> <th>ID</th>  <th>Descrição</th>  <th>Quantidade</th>  <th>Valor</th> </tr>";
        foreach($resultado as $registro)
        {
            echo "<tr>
                    <td>{$registro['id']}</td>
                    <td>{$registro['descricao']}</td>
                    <td>{$registro['quantidade']}</td>
                    <td>R$ {$registro['valor']}</td>
                  </tr>";
        }
        echo "</table>";
    }

} 

catch(PDOException $erro) 
{
    echo "Erro: ".$erro->getMessage();
}
?>
</body>
</html>
