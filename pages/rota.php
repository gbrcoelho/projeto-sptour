<?php
// Inicia a sessão para que o header funcione corretamente
session_start();

// Proteção de página: se o usuário não estiver logado, não faz sentido ver uma rota "personalizada"
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?erro=login_necessario");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título Atualizado -->
    <title>Sua Rota Gastronômica - SPTour</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/main.css">
    
    <style>
        .container-rota {
            width: 90%;
            max-width: 900px;
            margin: 2rem auto;
            padding-bottom: 3rem;
        }
        .container-rota .titulo-principal {
            text-align: center;
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
        .container-rota .subtitulo {
            text-align: center;
            color: #666;
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }
        .rota-dia {
            background-color: #fff;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-left: 5px solid var(--primary-color);
        }
        .rota-dia h2 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .rota-dia h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }
        .rota-dia p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        .rota-dia .btn-detalhes {
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .rota-dia .btn-detalhes:hover {
            background-color: #1a2530;
        }
    </style>
</head>
<body>

    <?php require_once '../includes/header.php'; ?>

    <main class="container-rota">
        <h1 class="titulo-principal">Sua Rota Gastronômica Sugerida</h1>
        <p class="subtitulo">Baseado nas suas preferências, preparamos um roteiro especial para você explorar os sabores de São Paulo!</p>

        <div class="rota-dia">
            <h2><i class="bi bi-calendar-check"></i> Dia 1: Alta Gastronomia Brasileira</h2>
            <h3>D.O.M.</h3>
            <p>Comece o tour com uma experiência sofisticada que valoriza ingredientes brasileiros raros. Um jantar marcante no coração dos Jardins, ideal para quem busca alta gastronomia..</p>
            <a href="#" class="btn-detalhes">Ver Detalhes</a>
        </div>

        <div class="rota-dia">
            <h2><i class="bi bi-calendar-check"></i> Dia 2: Criatividade e Autenticidade</h2>
            <h3>A Casa do Porco</h3>
            <p>Conhecido mundialmente, o restaurante apresenta pratos surpreendentes e cheios de personalidade. Uma parada indispensável para quem quer provar criatividade e sabor no Centro de SP.</p>
            <a href="#" class="btn-detalhes">Ver Detalhes</a>
        </div>

        <div class="rota-dia">
            <h2><i class="bi bi-calendar-check"></i> Dia 3: Tradição Paulistana</h2>
            <h3>Mercado Municipal (Mercadão)</h3>
            <p>Explore os sabores tradicionais da cidade com o icônico sanduíche de mortadela e o famoso pastel de bacalhau. Uma experiência cultural e gastronômica no Centro Histórico.</p>
            <a href="#" class="btn-detalhes">Ver Detalhes</a>
        </div>
        
        <div class="rota-dia">
            <h2><i class="bi bi-calendar-check"></i> Dia 4: Sabores do Japão</h2>
            <h3>Kinoshita</h3>
            <p>Um japonês premium que oferece omakase impecável e técnicas refinadas. Perfeito para um jantar especial em um ambiente elegante na Vila Nova Conceição.</p>
            <a href="#" class="btn-detalhes">Ver Detalhes</a>
        </div>

        <div class="rota-dia">
            <h2><i class="bi bi-calendar-check"></i> Dia 5: Noite Italiana</h2>
            <h3>Nino Cucina</h3>
            <p>Um dos italianos mais desejados da cidade, com massas artesanais e ambiente aconchegante. Ideal para uma noite charmosa no Itaim Bibi.</p>
            <a href="#" class="btn-detalhes">Ver Detalhes</a>
        </div>

        <div class="rota-dia">
            <h2><i class="bi bi-calendar-check"></i> Dia 6: Lanche Caprichado</h2>
            <h3>Holy Burger</h3>
            <p>Hambúrguer artesanal de respeito, muito querido pelos paulistanos. Uma parada descontraída na Santa Cecília para quem ama smash burger bem feito.</p>
            <a href="#" class="btn-detalhes">Ver Detalhes</a>
        </div>

        <div>
            
        </div>

        

    </main>

    <?php require_once '../includes/scripts.php'; ?>

</body>
</html>