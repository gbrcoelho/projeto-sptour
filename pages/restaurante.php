<?php
require_once '../db_config.php';

// --- CAPTURA DE VARIÁVEIS ---
$filtros_cozinha = $_GET['cozinha'] ?? [];
$filtros_bairro = $_GET['bairro'] ?? [];
$filtro_preco = $_GET['preco'] ?? '';
$categoria_clicada = $_GET['categoria'] ?? '';

// --- LÓGICA DE CONEXÃO ---
if (!empty($categoria_clicada) && empty($filtros_cozinha)) {
    $filtros_cozinha[] = $categoria_clicada;
    $_GET['cozinha'] = $filtros_cozinha;
}

// --- INICIALIZAÇÃO ---
$sql = "SELECT * FROM tb_restaurantes";
$where_clauses = [];
$parametros = [];
$titulo_pagina = "Todos os Restaurantes";

// --- PROCESSAMENTO DOS FILTROS ---

// 1. Filtro de BUSCA
if (!empty($_GET['busca'])) {
    $termo_busca = '%' . $_GET['busca'] . '%';
    $where_clauses[] = "(nome LIKE ? OR tipo_cozinha LIKE ?)";
    $parametros[] = $termo_busca;
    $parametros[] = $termo_busca;
    $titulo_pagina = 'Resultados para "' . htmlspecialchars($_GET['busca']) . '"';
}

// 2. Filtro de BAIRRO
if (!empty($_GET['bairro']) && is_array($_GET['bairro'])) {
    $placeholders = implode(',', array_fill(0, count($_GET['bairro']), '?'));
    $where_clauses[] = "bairro IN (" . $placeholders . ")";
    foreach ($_GET['bairro'] as $bairro) {
        $parametros[] = $bairro;
    }
}

// 3. Filtro de TIPO DE COZINHA
if (!empty($_GET['cozinha']) && is_array($_GET['cozinha'])) {
    $placeholders = implode(',', array_fill(0, count($_GET['cozinha']), '?'));
    $where_clauses[] = "tipo_cozinha IN (" . $placeholders . ")";
    foreach ($_GET['cozinha'] as $cozinha) {
        $parametros[] = $cozinha;
    }
}

// 4. Filtro de PREÇO
if (!empty($_GET['preco'])) {
    $where_clauses[] = "faixa_preco = ?";
    $parametros[] = $_GET['preco'];
}

// --- MONTAGEM DA CONSULTA FINAL ---
if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(' AND ', $where_clauses);
}
$sql .= " ORDER BY nome ASC";

// --- EXECUÇÃO DA CONSULTA ---
$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurantes em Praia Grande - SPTour</title>
    <link rel="stylesheet" href="/sptour/css/pages/restaurante.css">
    <link rel="stylesheet" href="/sptour/css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <?php require_once '../includes/header.php'; ?>

    <main class="container-restaurantes">
        
        <aside class="filtros">
            <form action="restaurante.php" method="GET">
                <h2>Filtros</h2>

                <div class="filtro-grupo">
                    <h3>Por Bairro</h3>
                    <label><input type="checkbox" name="bairro[]" value="boqueirao" <?php echo in_array('boqueirao', $filtros_bairro) ? 'checked' : ''; ?>> República</label>
                    <label><input type="checkbox" name="bairro[]" value="canto-do-forte" <?php echo in_array('canto-do-forte', $filtros_bairro) ? 'checked' : ''; ?>> pinheiros</label>
                    <label><input type="checkbox" name="bairro[]" value="guilhermina" <?php echo in_array('guilhermina', $filtros_bairro) ? 'checked' : ''; ?>> Vila Nova Conceição</label>
                    <label><input type="checkbox" name="bairro[]" value="aviacao" <?php echo in_array('aviacao', $filtros_bairro) ? 'checked' : ''; ?>> Jardim Paulista</label>
                    <label><input type="checkbox" name="bairro[]" value="tupi" <?php echo in_array('tupi', $filtros_bairro) ? 'checked' : ''; ?>> Centro</label>
                    <label><input type="checkbox" name="bairro[]" value="ocian" <?php echo in_array('ocian', $filtros_bairro) ? 'checked' : ''; ?>> Vila Madalena</label>
                    <label><input type="checkbox" name="bairro[]" value="mirim" <?php echo in_array('mirim', $filtros_bairro) ? 'checked' : ''; ?>> Itaim Bibi</label>
                </div>

                <div class="filtro-grupo">
                    <h3>Por Tipo de Cozinha</h3>
                    <label>
                        <input type="checkbox" name="cozinha[]" value="pizzaria" <?php echo in_array('pizzaria', $filtros_cozinha) ? 'checked' : ''; ?>>
                        Pizzaria
                    </label>
                    <label>
                        <input type="checkbox" name="cozinha[]" value="japonesa" <?php echo in_array('japonesa', $filtros_cozinha) ? 'checked' : ''; ?>>
                        Japonesa
                    </label>
                    <label>
                        <input type="checkbox" name="cozinha[]" value="frutosdomar" <?php echo in_array('frutosdomar', $filtros_cozinha) ? 'checked' : ''; ?>>
                        Frutos do Mar
                    </label>
                    <label>
                        <input type="checkbox" name="cozinha[]" value="lanches" <?php echo in_array('lanches', $filtros_cozinha) ? 'checked' : ''; ?>>
                        Lanchonete
                    </label>
                    
                    <label>
                        <input type="checkbox" name="cozinha[]" value="baresbotecos" <?php echo in_array('baresbotecos', $filtros_cozinha) ? 'checked' : ''; ?>>
                        Bares & Botecos
                    </label>
                </div>

                <div class="filtro-grupo">
                    <h3>Por Preço</h3>
                    <label><input type="radio" name="preco" value="barato" <?php echo ($filtro_preco == 'barato') ? 'checked' : ''; ?>> Barato ($)</label>
                    <label><input type="radio" name="preco" value="medio" <?php echo ($filtro_preco == 'medio') ? 'checked' : ''; ?>> Médio ($$)</label>
                    <label><input type="radio" name="preco" value="caro" <?php echo ($filtro_preco == 'caro') ? 'checked' : ''; ?>> Caro ($$$)</label>
                </div>

                <button class="btn-aplicar-filtros">Aplicar Filtros</button>
            </form>
        </aside>

        <section class="lista-resultados">
            <h1><?php echo $titulo_pagina; ?></h1>
            <div class="grid-restaurantes">
                <?php
                while ($restaurante = $stmt->fetch(PDO::FETCH_ASSOC)) {
                ?>

                <article class="restaurant-card">
                    <a href="detalhes-restaurante.php?id=<?php echo $restaurante['id']; ?>">
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($restaurante['nome']); ?></h3>
                            
                            <img src="../assets/img/<?php echo htmlspecialchars($restaurante['foto_principal']); ?>" alt="Foto de <?php echo htmlspecialchars($restaurante['nome']); ?>">
                            <div class="card-info">
                                <span class="rating">⭐ <?php echo htmlspecialchars($restaurante['nota_avaliacao']); ?></span>
                                <span class="cuisine"><?php echo htmlspecialchars($restaurante['tipo_cozinha']); ?></span>
                                <span class="location"><?php echo htmlspecialchars($restaurante['bairro']); ?></span>
                                </div>
                        </div>
                    </a>
                </article>
                <?php
                } 
                ?>

            </div>
        </section>
    </main>
    <script src="/sptour/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>