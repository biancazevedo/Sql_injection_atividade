<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Blind SQL Injection Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Blind SQL Injection - Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<p>Esta tela informa apenas se o usuário foi encontrado ou não, usando consultas preparadas para evitar injeção.</p>

<form method="GET">
    <input type="text" name="id" placeholder="ID do usuário">
    <button type="submit">Verificar existência</button>
</form>

<?php
if (isset($_GET["id"])) {
    $id = trim($_GET["id"]);

    if ($id === '' || !ctype_digit($id)) {
        echo "<div class='resultado erro'>ID inválido. Use apenas dígitos.</div>";
    } else {
        $sql = "SELECT id FROM usuarios WHERE id = ?";

        echo "<h3>SQL seguro (com placeholder):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado && $resultado->num_rows > 0) {
                echo "<div class='resultado sucesso'>Usuário encontrado.</div>";
            } else {
                echo "<div class='resultado erro'>Usuário não encontrado.</div>";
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
