<?php
// header.php
// Sempre inicie a sessão no topo dos arquivos que usarão a sessão
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <div class="container">
        <!-- Link da Logo corrigido para /sptour/ -->
        <a href="/sptour/inicial.php" class="logo">
            <!-- Certifique-se que a imagem existe nesta pasta. Se mudou o nome da imagem, altere aqui também -->
            <img src="/sptour/assets/img/icons/sptourlg.png" alt="Logo SPTour">
        </a> 
        
        <nav>
            <ul>
                <!-- Links do menu corrigidos para /sptour/ -->
                <li><a href="/sptour/inicial.php">Início</a></li>
                <li><a href="/sptour/pages/restaurante.php">Restaurantes</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="/sptour/pages/sobre.php">Sobre</a></li>

                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-icon" href="#" id="user-profile-icon" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>">
                            <i class="bi bi-person-circle"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <!-- Links do Dropdown corrigidos para caminho absoluto -->
                            <li><a class="dropdown-item" href="/sptour/pages/perfil.php">Ver Perfil</a></li>
                            <li><a class="dropdown-item" href="#">Minhas Avaliações</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <!-- Corrigido para apontar para a pasta pages, conforme criamos o logout.php anteriormente -->
                            <li><a class="dropdown-item" href="/sptour/pages/logout.php">Sair</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Link de login corrigido -->
                    <li><a href="/sptour/pages/login.php" class="btn-login">Login/Cadastro</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>