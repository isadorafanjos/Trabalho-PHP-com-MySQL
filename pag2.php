<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pedidos</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f3e8ff;
    color: #333;
    margin: 0;
    padding: 0;
}
header {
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
h2 
{ 
    color: #6a0dad; 
}
input, select 
{
    width: 95%;
    padding: 10px;
    margin: 6px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
}
input[type="submit"], 
.btn-navegar {
    background: #6a0dad;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    margin: 5px;
    cursor: pointer;
}
input[type="submit"]:hover, .btn-navegar:hover
{
background: #530b9e; 
}
</style>
</head>
<body>
<header>
<h1>Cadastro de Pedidos</h1>
</header>

<form method="POST">
<h2>Novo Pedido</h2>
Data: <input type="date" name="CampoData" ><br>
ID Cliente: <input type="number" name="CampoCliente" ><br>
ID Produto: <input type="number" name="CampoProduto" ><br>
Quantidade: <input type="number" name="CampoQuantidade" ><br>
<input type="submit" name="btnInserirPedido" value="Inserir Pedido">
<input type="submit" name="btnConsultarPedido" value="Consultar Pedidos">
</form>

<div style="text-align:center; margin:20px;">
<a href="pag1.php" class="btn-navegar">Voltar</a>
</div>

<?php
$banco = "mysql:host=localhost;dbname=store";
$usuario = "root";
$senha = "";

try {
$pdo = new PDO($banco, $usuario, $senha);


if(isset($_POST['btnInserirPedido'])){
    $data = $_POST['CampoData'];
    $idCliente = $_POST['CampoCliente'];
    $idProduto = $_POST['CampoProduto'];
    $quantidade = $_POST['CampoQuantidade'];

    
    $queryProduto = "SELECT descricao, valor, quantidade FROM produtos WHERE id=$idProduto";
    $stmt = $pdo->query($queryProduto);
    $produto = $stmt -> fetch(PDO::FETCH_ASSOC);

    if(!$produto)
    {
        echo "<p style='text-align:center;color:red;'>Esse produto não foi encontrado.</p>";
    } 
    elseif($produto['quantidade'] < $quantidade)
    {
        echo "<p style='text-align:center;color:red;'>Estoque insuficiente.</p>";
    }
    else 
    {
        $valorTotal = $produto['valor'] * $quantidade;

        
        $query = "INSERT INTO pedidos(data,id_cliente,id_produto,quantidade) 
                  VALUES('$data','$idCliente','$idProduto','$quantidade')";
        $pdo->exec($query);

        
        $queryUpdate = "UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id=$idProduto"; //aqui atualiza o estoque
        $pdo->exec($queryUpdate);

        echo "<p style='text-align:center;color:green;'>Pedido inserido com sucesso!! Valor total: R$ $valorTotal</p>";
    }
}


if(isset($_POST['btnConsultarPedido'])){
    $query = "SELECT
    pedidos.id,
    pedidos.data,
    clientes.nome AS cliente,
    produtos.descricao AS produto,
    pedidos.quantidade,
    produtos.valor AS valor,
    (pedidos.quantidade * produtos.valor) AS total
    FROM pedidos
    INNER JOIN clientes ON pedidos.id_cliente = clientes.id
    INNER JOIN produtos ON pedidos.id_produto = produtos.id";


    $resultado = $pdo->query($query);

    echo "<h2 style='text-align:center;'>Lista de Pedidos</h2>";
    echo "<table border='1' align='center' cellpadding='8'>
            <tr>  <th>ID</th>  <th>Data</th>  <th>Cliente</th>  <th>Produto</th>  <th>Quantidade</th>  <th>Valor Unitário</th>  <th>Total</th>  </tr>";

    foreach($resultado as $registro){
        echo "<tr>
                <td>{$registro['id']}</td>
                <td>{$registro['data']}</td>
                <td>{$registro['cliente']}</td>
                <td>{$registro['produto']}</td>
                <td>{$registro['quantidade']}</td>
                <td>R$ {$registro['valor']}</td>
                <td>R$ {$registro['total']}</td>
              </tr>";
    }
    echo "</table>";
}

} catch(PDOException $erro){
    echo "Erro: ".$erro->getMessage();
}
?>
</body>
</html>
