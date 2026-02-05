<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPTour</title>
    <link rel="stylesheet" href="/sptour/css/pages/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/sptour/css/main.css"> 
</head>
<body>

    <?php require_once 'includes/header.php'; ?>

    <main>
        <section class="hero">
            <h1>Descubra os sabores de São Paulo</h1>
            <p>O seu guia completo para os melhores restaurantes, bares e quiosques da cidade.</p>
            
            <form class="search-form" action="/sptour/pages/restaurante.php" method="GET">
                <input type="text" name="busca" placeholder="O que você quer comer hoje? (Ex: pizza)">
                <input type="text" placeholder="Em qual bairro?" disabled>
                <button type="submit">Buscar</button>
            </form>
        </section>

        <section class="categories">
            <h2>Navegue por Categorias</h2>
            <div class="category-list">

                <a href="/sptour/pages/restaurante.php?categoria=pizzaria" class="category-item">
                    <img src="/sptour/assets/img/pizzarias.jpg" alt="Foto de uma pizza suculenta" width="100px">
                    <span>Pizzarias</span>
                </a>

                <a href="/sptour/pages/restaurante.php?categoria=frutosdomar" class="category-item">
                    <img src="/sptour/assets/img/frutos_do_mar.jpg" alt="Foto de um prato com frutos do mar" width="100px">
                    <span>Frutos do Mar</span>
                </a>

                <a href="/sptour/pages/restaurante.php?categoria=baresbotecos" class="category-item">
                    <img src="/sptour/assets/img/bar.jpg" alt="Foto de um copo de bebida em um bar" width="100px">
                    <span>Bares & Botecos</span>
                </a>

                <a href="/sptour/pages/restaurante.php?categoria=lanches" class="category-item">
                    <img src="/sptour/assets/img/lanches.jpg" alt="Foto de um hambúrguer artesanal" width="100px">
                    <span>Lanches</span>
                </a>

                <a href="/sptour/pages/restaurante.php?categoria=japonesa" class="category-item">
                    <img src="/sptour/assets/img/sushi.png" alt="Foto de um prato de sushi" width="100px">
                    <span>Comida Japonesa</span>
                </a>

            </div>
        </section>

        <section class="gastronomic-route">
            <h2>Crie sua Rota Gastronômica Personalizada!</h2>
            <p>Diga-nos suas preferências e montaremos um roteiro com os melhores lugares da cidade para você explorar.</p>
            <a href="/sptour/pages/rota.php"><button>Monte sua Rota Agora!</button></a>
        </section>
        
        <section class="featured-places">
            <h2>Populares da Semana</h2>
            <div class="places-list">
                
                <a href="#" class="place-card">
                    <img src="/sptour/assets/img/cafe_do_canal.jpg" alt="Fachada do Café do Canal">
                    <h3>Café do Canal</h3>
                    <p>Cafeteria charmosa com vista para o mar. <span>(São Paulo)</span></p>
                </a>
                
                <a href="#" class="place-card">
                    <img src="/sptour/assets/img/kinoshita.jpg" alt="Kinoshita">
                    <h3>Kinoshita</h3>
                    <p>Melhor sushi da cidade, com peças frescas e exclusivas. <span>(Vila Nova Conceição)</span></p>
                </a>
                
                <a href="#" class="place-card">
                    <img src="/sptour/assets/img/hamburgueria_artesanal.jpg" alt="Hambúrguer Artesanal">
                    <h3>Gourmet Burger HQ</h3>
                    <p>Hambúrgueres artesanais com ingredientes selecionados. <span>(Boqueirão)</span></p>
                </a>
                
                <a href="#" class="place-card">
                    <img src="/sptour/assets/img/gelateria_premium.jpg" alt="Gelateria Premium">
                    <h3>Gelato Del Mare</h3>
                    <p>Sorvetes italianos com sabores inovadores e clássicos. <span>(Ocian)</span></p>
                </a>
            </div>
        </section>
    </main>

    <hr>
    <footer>
        <div class="container-footer">
            <div class="footer-column">
                <h3>SPTour</h3>
                <p>O seu guia definitivo para a gastronomia de São Paulo. Encontre, avalie e explore novos sabores.</p>
                <div class="redes-sociais"> 
                    <a href="#"><img src="/sptour/assets/img/icons/facebook.svg" alt="Ícone do Facebook" width="30px"></a>
                    <a href="#"><img src="/sptour/assets/img/icons/instagram.svg" alt="Ícone do Instagram" width="30px"></a>
                    <a href="#"><img src="/sptour/assets/img/icons/twitter.svg" alt="Ícone do Twitter" width="30px"></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Links</h3>
                <ul>
                    <li><a href="/sptour/inicial.php">Início</a></li>
                    <li><a href="/sptour/pages/restaurante.php">Restaurantes</a></li>
                    <li><a href="/sptour/pages/rota.php">Monte sua Rota</a></li>
                    <li><a href="/sptour/pages/sobre.php">Sobre Nós</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Suporte</h3>
                <ul>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Como funciona?</a></li>
                    <li><a href="/sptour/pages/cadastro-local.php">Anuncie seu restaurante</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Contate-nos</h3>
                <ul>
                    <li>(11) 99999-9999</li>
                    <li>contato@sptour.com.br</li>
                    <li>São Paulo - SP</li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>