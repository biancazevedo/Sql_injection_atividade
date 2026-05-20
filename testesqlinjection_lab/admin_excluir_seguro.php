<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Admin Exclusão Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Painel Admin - Exclusão Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<div class="alerta">
    Esta tela demonstra a forma segura de preparar uma exclusão usando parâmetros.
</div>

<form method="POST">
    <input type="text" name="id" placeholder="ID do produto para excluir">
    <button type="submit">Simular exclusão</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = trim($_POST["id"] ?? '');

    if ($id === '' || !ctype_digit($id)) {
        echo "<div class='resultado erro'>ID inválido. Use apenas números.</div>";
    } else {
        $sql = "DELETE FROM produtos WHERE id = ?";

        echo "<h3>SQL seguro (com placeholder):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";
        echo "<div class='resultado sucesso'>A exclusão segura usa um prepared statement e evita injeção de SQL.</div>";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('i', $id);
            // Simulação de execução segura:
            // $stmt->execute();
            $stmt->close();
        }
    }
}
?>

<h2>Teste didático</h2>
<pre class="codigo">1
1 OR 1=1</pre>
</div>
</body>
</html>
