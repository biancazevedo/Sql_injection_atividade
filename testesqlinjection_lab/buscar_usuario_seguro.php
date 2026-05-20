<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Buscar Usuário Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Busca de Usuário por ID - Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<form method="GET">
    <input type="text" name="id" placeholder="Digite o ID do usuário">
    <button type="submit">Buscar</button>
</form>

<?php
if (isset($_GET["id"])) {
    $id = trim($_GET["id"]);

    if ($id === '' || !ctype_digit($id)) {
        echo "<div class='resultado erro'>ID inválido. Informe apenas números.</div>";
    } else {
        $sql = "SELECT id, nome, email, perfil FROM usuarios WHERE id = ?";

        echo "<h3>SQL seguro (com placeholder):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado && $resultado->num_rows > 0) {
                echo "<table><tr><th>ID</th><th>Nome</th><th>Email</th><th>Perfil</th></tr>";
                while ($linha = $resultado->fetch_assoc()) {
                    echo "<tr><td>" . htmlspecialchars($linha['id']) . "</td><td>" . htmlspecialchars($linha['nome']) . "</td><td>" . htmlspecialchars($linha['email']) . "</td><td>" . htmlspecialchars($linha['perfil']) . "</td></tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='resultado erro'>Nenhum usuário encontrado.</div>";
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
