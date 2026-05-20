<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Login Seguro</h1>
    <p><a href="index.php">Voltar</a></p>

    <form method="POST">
        <input type="text" name="email" placeholder="Email">
        <input type="text" name="senha" placeholder="Senha">
        <button type="submit">Entrar</button>
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? '');
    $senha = trim($_POST["senha"] ?? '');

    if ($email === '' || $senha === '') {
        echo "<div class='resultado erro'>Preencha email e senha.</div>";
    } else {
        $sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";

        echo "<h3>SQL seguro (com placeholders):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('ss', $email, $senha);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado && $resultado->num_rows > 0) {
                $usuario = $resultado->fetch_assoc();
                echo "<div class='resultado sucesso'>Login realizado como: <strong>" . htmlspecialchars($usuario['nome']) . "</strong> (" . htmlspecialchars($usuario['perfil']) . ")</div>";
            } else {
                echo "<div class='resultado erro'>Login ou senha inválidos.</div>";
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
