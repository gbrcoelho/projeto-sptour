<?php
// Inicia a sessão para podermos acessar os dados do usuário logado
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?erro=login_necessario");
    exit();
}

// LÓGICA DA MENSAGEM DE SUCESSO
$mensagem_sucesso = '';
if (isset($_GET['status']) && $_GET['status'] == 'salvo') {
    $mensagem_sucesso = '<div class="alert alert-success">Preferências salvas com sucesso!</div>';
}

require_once '../db_config.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título Atualizado -->
    <title>Meu Perfil - SPTour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/pages/perfil.css">
    </head>
<body>

    <?php require_once '../includes/header.php'; ?>

    <main class="container-perfil">
        <h1>Meu Perfil</h1>

        <section class="perfil-card dados-usuario">
            <h2>Meus Dados</h2>
            <div class="dados-conteudo">
                <i class="bi bi-person-circle perfil-avatar"></i>
                <div class="dados-texto">
                    <h3><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></h3>
                    <p>Email: email.do.usuario@exemplo.com</p>
                    <a href="#" class="btn-editar">Editar Dados</a>
                </div>
            </div>
        </section>

        <section class="perfil-card preferencias-usuario">
            <h2>Minhas Preferências Gastronômicas</h2>
            <?php if ($mensagem_sucesso) echo $mensagem_sucesso; ?>
            <?php if ($mensagem_sucesso): ?>
                <a href="rota.php" class="btn" style="margin-top: 1rem; margin-bottom: 1rem; display: inline-block;">Gerar Minha Rota Sugerida!</a>
            <?php endif; ?>
            <p>Selecione seus gostos para receber as melhores recomendações na sua Rota Gastronômica!</p>
            
            <!-- Action limpa para evitar duplicidade no GET -->
            <form action="perfil.php" method="GET"> 
                <div class="checkbox-group">
                    <label><input type="checkbox" name="preferencia[]" value="pizzaria"> Pizzaria</label>
                    <label><input type="checkbox" name="preferencia[]" value="japonesa"> Comida Japonesa</label>
                    <label><input type="checkbox" name="preferencia[]" value="hamburguer"> Hamburguer Artesanal</label>
                    <label><input type="checkbox" name="preferencia[]" value="frutos-do-mar"> Frutos do Mar</label>
                    <label><input type="checkbox" name="preferencia[]" value="vegetariano"> Vegetariano</label>
                    <label><input type="checkbox" name="preferencia[]" value="ao-ar-livre"> Ambiente ao Ar Livre</label>
                    <label><input type="checkbox" name="preferencia[]" value="familiar"> Ambiente Familiar</label>
                    <label><input type="checkbox" name="preferencia[]" value="drinks"> Bom para Drinks</label>
                </div>
                <input type="hidden" name="status" value="salvo">
                <button type="submit" class="btn">Salvar Preferências</button>
            </form>
        </section>

        <section class="perfil-card minhas-avaliacoes">
            <h2>Minhas Avaliações Recentes</h2>
            <div class="lista-minhas-avaliacoes">
                <article class="avaliacao-item">
                    <p><strong>Primo's Pizzaria:</strong> ⭐⭐⭐⭐⭐ "Perfeito!!"</p>
                </article>
                <article class="avaliacao-item">
                    <p><strong>Point do Gordo:</strong> ⭐⭐⭐⭐ "Lanche muito bom, mas a entrega demorou."</p>
                </article>
            </div>
            <a href="#" class="btn-ver-todas">Ver Todas as Minhas Avaliações</a>
        </section>

    </main>

    <?php require_once '../includes/scripts.php'; ?>

</body>
</html>