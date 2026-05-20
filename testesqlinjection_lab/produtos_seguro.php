<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Pesquisa de Produtos - Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<form method="GET">
    <input type="text" name="busca" placeholder="Digite o nome do produto">
    <button type="submit">Pesquisar</button>
</form>

<?php
if (isset($_GET["busca"])) {
    $busca = trim($_GET["busca"]);

    if ($busca === '') {
        echo "<div class='resultado erro'>Digite um termo para buscar.</div>";
    } else {
        $sql = "SELECT id, nome, categoria, preco FROM produtos WHERE nome LIKE ?";

        echo "<h3>SQL seguro (com placeholder):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";

        $term = "%{$busca}%";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('s', $term);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado && $resultado->num_rows > 0) {
                echo "<table><tr><th>ID</th><th>Produto</th><th>Categoria</th><th>Preço</th></tr>";
                while ($linha = $resultado->fetch_assoc()) {
                    echo "<tr><td>" . htmlspecialchars($linha['id']) . "</td><td>" . htmlspecialchars($linha['nome']) . "</td><td>" . htmlspecialchars($linha['categoria']) . "</td><td>R$ " . htmlspecialchars($linha['preco']) . "</td></tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='resultado erro'>Nenhum produto encontrado.</div>";
            }

            $stmt->close();
        } else {
            echo "<div class='resultado erro'>Erro ao preparar a consulta.</div>";
        }
    }
}
?>

</div>
</body>
</html>
