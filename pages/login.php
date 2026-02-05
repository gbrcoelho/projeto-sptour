<?php

session_start();


require_once '../db_config.php';


$erro = '';

if (isset($_GET['erro']) && $_GET['erro'] == 'login_necessario') {
    $erro = "Você precisa estar logado para realizar esta ação!";
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // Validação simples
    if (empty($email) || empty($senha)) {
        $erro = "Por favor, preencha o e-mail e a senha.";
    } else {
        // Busca o usuário no banco de dados pelo e-mail
        $sql = "SELECT id, nome, senha FROM tb_usuario WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica se o usuário foi encontrado E se a senha está correta
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Sucesso no Login!

            // Armazena os dados do usuário na SESSÃO
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];

            // Redireciona o usuário para a página inicial
            // Se quiser garantir o caminho absoluto, use: /sptour/inicial.php
            header("Location: ../inicial.php");
            exit();
        } else {
            // Falha no Login
            $erro = "E-mail ou senha inválidos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título Atualizado -->
    <title>Login - SPTour</title>
    
    <!-- Caminho do CSS atualizado para /sptour/ -->
    <link rel="stylesheet" href="/sptour/css/main.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Caminho relativo mantido -->
    <link rel="stylesheet" href="../css/pages/logi_cadastro.css">
    
    </head>
<body class="login-page">
    <?php require_once '../includes/header.php'; ?>
    <main class="container">
        <div class="form-container">
            <h1>Acesse sua Conta</h1>
            <?php
            // Exibe a mensagem de erro, se houver alguma
            if (!empty($erro)) {
                echo '<div class="alert alert-danger">' . $erro . '</div>';
            }
            // Mostra mensagem de sucesso se veio do cadastro
            if (isset($_GET['cadastro']) && $_GET['cadastro'] == 'sucesso') {
                echo '<div class="alert alert-success">Cadastro realizado com sucesso! Faça seu login.</div>';
            }
            ?>
            <p>Veja suas avaliações e monte sua rota gastronômica!</p>

            <form action="login.php" method="POST">
    <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required class="form-control">
    </div>
    <div class="form-group">
        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required class="form-control">
    </div>
    <button type="submit" class="btn w-100 btn-login-custom">Entrar</button>
</form>
            <p class="form-link">Ainda não tem uma conta? <a href="cadastro.php">Cadastre-se!</a></p>
        </div>
    </main>

</body>
</html>