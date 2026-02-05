<?php
// ORDEM CORRETA - PASSO 1: Inicia a sessão. É sempre a primeira coisa.
session_start();

// ORDEM CORRETA - PASSO 2: Inclui a conexão com o banco.
require_once '../db_config.php';

// ORDEM CORRETA - PASSO 3: Pega os dados essenciais da URL e inicializa variáveis.
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mensagem_avaliacao = '';
$usuario_ja_avaliou = false;

// Se não houver ID, a página não pode funcionar.
if ($id <= 0) {
    die("Restaurante não encontrado.");
}

// ORDEM CORRETA - PASSO 4: AGORA que temos o $id e a sessão, verificamos se o usuário já avaliou.
if (isset($_SESSION['usuario_id'])) {
    $sql_check = "SELECT id FROM tb_avaliacoes WHERE usuario_id = ? AND restaurante_id = ?";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([$_SESSION['usuario_id'], $id]);
    if ($stmt_check->fetch()) {
        $usuario_ja_avaliou = true;
    }
}

// ORDEM CORRETA - PASSO 5: Processa um NOVO formulário, se ele foi enviado.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nova_avaliacao'])) {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php?erro=login_necessario");
        exit();
    }
    if (!$usuario_ja_avaliou) {
        $usuario_id = $_SESSION['usuario_id'];
        $restaurante_id = $_POST['restaurante_id'];
        $nota = $_POST['nota'];
        $comentario = trim($_POST['comentario']);

        if ($nota >= 1 && $nota <= 5 && !empty($comentario)) {
            $sql_insert = "INSERT INTO tb_avaliacoes (restaurante_id, usuario_id, nota, comentario) VALUES (?, ?, ?, ?)";
            $stmt_insert = $pdo->prepare($sql_insert);
            try {
                $stmt_insert->execute([$restaurante_id, $usuario_id, $nota, $comentario]);
                header("Location: detalhes-restaurante.php?id=" . $id . "&status=sucesso_avaliacao");
                exit();
            } catch (PDOException $e) {
                $mensagem_avaliacao = '<div class="alert alert-danger">Erro ao enviar avaliação.</div>';
            }
        } else {
            $mensagem_avaliacao = '<div class="alert alert-danger">Por favor, preencha uma nota e um comentário válidos.</div>';
        }
    }
}

// ORDEM CORRETA - PASSO 6: Verifica se a página foi recarregada após um sucesso.
if (isset($_GET['status']) && $_GET['status'] == 'sucesso_avaliacao') {
    $mensagem_avaliacao = '<div class="alert alert-success">Avaliação enviada com sucesso!</div>';
}

// ORDEM CORRETA - PASSO 7: AGORA, busca todos os dados para EXIBIR na página.
$sql_restaurante = "SELECT * FROM tb_restaurantes WHERE id = ?";
$stmt_restaurante = $pdo->prepare($sql_restaurante);
$stmt_restaurante->execute([$id]);
$restaurante = $stmt_restaurante->fetch(PDO::FETCH_ASSOC);
if (!$restaurante) { die("Restaurante não encontrado."); }

$sql_avaliacoes = "SELECT ava.id, ava.nota, ava.comentario, ava.data_avaliacao, ava.usuario_id, usu.nome AS nome_usuario FROM tb_avaliacoes AS ava JOIN tb_usuario AS usu ON ava.usuario_id = usu.id WHERE ava.restaurante_id = ? ORDER BY ava.data_avaliacao DESC";
$stmt_avaliacoes = $pdo->prepare($sql_avaliacoes);
$stmt_avaliacoes->execute([$id]);
$avaliacoes = $stmt_avaliacoes->fetchAll(PDO::FETCH_ASSOC);

$sql_stats = "SELECT COUNT(id) AS total_avaliacoes, AVG(nota) AS media_notas FROM tb_avaliacoes WHERE restaurante_id = ?";
$stmt_stats = $pdo->prepare($sql_stats);
$stmt_stats->execute([$id]);
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);
$total_avaliacoes = $stats['total_avaliacoes'] ?? 0;
$media_notas = $stats['media_notas'] ? number_format($stats['media_notas'], 1, ',', '') : "Nenhuma";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($restaurante['nome']); ?> - SPTour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="/sptour/css/pages/detalhes.css">
    <link rel="stylesheet" href="/sptour/css/main.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoXXYow+qfkdE/fdQY6XS/h/wWYdAnFLc0h6jCo=" crossorigin=""/>
</head>
<body>
    
    <?php require_once '../includes/header.php'; ?>

    <main class="container-detalhes">
        <section class="gallery-carousel">
            <div class="carousel-container">
                <div id="restaurantCarousel" class="carousel slide" data-bs-ride="carousel">
                
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#restaurantCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#restaurantCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#restaurantCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>

                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" class="d-block w-100" alt="Foto de <?php echo htmlspecialchars($restaurante['nome']); ?>">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Ambiente Aconchegante</h5>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" class="d-block w-100" alt="Foto de <?php echo htmlspecialchars($restaurante['nome']); ?>">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Nossas Pizzas</h5>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" class="d-block w-100" alt="Foto de <?php echo htmlspecialchars($restaurante['nome']); ?>">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Forno a Lenha</h5>
                        </div>
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#restaurantCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#restaurantCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                </div>
            </div>
        </section>

        <section class="info-principal">
            <div class="info-texto">
                <h1><?php echo htmlspecialchars($restaurante['nome']); ?></h1>
                <p class="descricao"><?php echo htmlspecialchars($restaurante['descricao']); ?></p>
                <ul>
                   <li><strong>🍴 Cozinha:</strong> <?php echo htmlspecialchars($restaurante['tipo_cozinha']); ?></li>
                   <li><strong>💰 Preço:</strong> <?php echo htmlspecialchars($restaurante['faixa_preco']); ?></li>
                   <li><strong>📍 Endereço:</strong> <?php echo htmlspecialchars($restaurante['endereco']); ?></li>
                   <li><strong>🕒 Horário:</strong> <?php echo htmlspecialchars($restaurante['horario']);?></li>
                   <li><strong>📞 Telefone:</strong> <?php echo htmlspecialchars($restaurante['telefone']);?></li>
                </ul>
            </div>
            <div class="info-mapa">
                <h2>Localização</h2>
                <!-- 
                    MAPA DINÂMICO:
                    Aqui nós inserimos o Nome e o Endereço do restaurante dentro da URL do Google Maps.
                    O "urlencode" limpa o texto para funcionar na URL (troca espaços por %20, etc).
                -->
                <iframe 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q=<?php echo urlencode($restaurante['nome'] . ', ' . $restaurante['endereco']); ?>&output=embed">
                </iframe>
            </div> <!-- Faltava este fechamento de DIV no seu código anterior -->
        </section>

        <section class="about-section"> <h2>Nossas especialidades</h2>
            <div class="about-items"> <a href="#" class="about-item"> <img src="../assets/img/pizzarias.jpg" alt="Foto de uma pizza suculenta">
                    <span>Redes sociais</span>
                </a>
                <a href="#" class="about-item"> <img src="../assets/img/frutos_do_mar.jpg" alt="Foto de um prato com frutos do mar">
                    <span>Cardápio</span>
                </a>
            </div>
        </section>

        <section class="avaliacoes">

            <h2>O que nossos clientes dizem</h2>
            <?php echo $mensagem_avaliacao; ?>
            <?php if (isset($_SESSION['usuario_id'])): ?>
            <?php if (!$usuario_ja_avaliou): ?>
            <div class="form-avaliacao-container">
                <h4>Deixe sua avaliação</h4>
                <form action="detalhes-restaurante.php?id=<?php echo $restaurante['id']; ?>" method="POST">
                    <input type="hidden" name="restaurante_id" value="<?php echo $restaurante['id']; ?>">
                        <div class="form-group">
                            <label for="nota">Sua Nota:</label>
                            <select name="nota" id="nota" required>
                                <option value="">-- Escolha uma nota --</option>
                                <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                                <option value="4">⭐⭐⭐⭐ Muito Bom</option>
                                <option value="3">⭐⭐⭐ Bom</option>
                                <option value="2">⭐⭐ Regular</option>
                                <option value="1">⭐ Ruim</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="comentario">Seu Comentário:</label>
                            <textarea name="comentario" id="comentario" rows="4" required></textarea>
                        </div>
                        <input type="hidden" name="nova_avaliacao" value="1">
                        <button type="submit" class="btn">Enviar Avaliação</button>
                </form>
                </div>
            <?php else: ?>
                <div class="aviso-login">
                    <p>Você já avaliou este restaurante. Para alterar sua avaliação, primeiro exclua a anterior.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="aviso-login">
                <p>Você precisa <a href="login.php">fazer login</a> para deixar uma avaliação.</p>
            </div>
        <?php endif; ?>
        <hr>

            <div class="resumo-avaliacoes">
                <span class="nota-geral"><?php echo $media_notas; ?></span>
                
                <span class="estrelas">
                    <?php 
                    // Só mostra as estrelas se a média for um número
                    if (is_numeric(str_replace(',', '.', $media_notas))) {
                        // Arredondamos a média para saber quantas estrelas cheias pintar
                        echo str_repeat('⭐', round(str_replace(',', '.', $media_notas))); 
                    }
                    ?>
                </span>

                <span class="total-avaliacoes">
                    (Baseado em <?php echo $total_avaliacoes; ?> avaliações)
                </span>
            </div>

            <div class="lista-comentarios">
                <?php if (count($avaliacoes) > 0): ?>
                    <?php foreach ($avaliacoes as $avaliacao): ?>
                        <article class="comentario">
                            <h4><?php echo htmlspecialchars($avaliacao['nome_usuario']); ?></h4>
                            
                            <span class="estrelas-comentario">
                                <?php echo str_repeat('⭐', $avaliacao['nota']); ?>
                            </span>
                            
                            <p><?php echo htmlspecialchars($avaliacao['comentario']); ?></p>
                            
                            <small class="data-avaliacao">
                                Avaliado em: <?php echo date('d/m/Y', strtotime($avaliacao['data_avaliacao'])); ?>
                            </small>

                            <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $avaliacao['usuario_id']): ?>
                                <a href="/sptour/pages/processa/delete_avaliacao.php?id=<?php echo $avaliacao['id']; ?>" class="btn-excluir-pequeno" onclick="return confirm('Tem certeza que deseja excluir esta avaliação?');">
                                    Excluir
                                </a>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Este estabelecimento ainda não possui avaliações. Seja o primeiro a comentar!</p>
                <?php endif; ?>
            </div>

        </section>
    </main>


   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjGwZGEkMMpQpYNgFkABY9ekLzJQ7A=" crossorigin=""></script>
    <script src="../js/detalhes-map.js"></script>
    <script src="/sptour/js/script.js"></script>
</body>
</html>