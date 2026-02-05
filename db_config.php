<?php
// db_config.php - Arquivo de Configuração do Banco de Dados

// Detalhes da conexão
$host = 'localhost';    // Onde o banco de dados está. 'localhost' é o seu próprio computador.

// ALTERADO: Nome do banco atualizado para 'sptour_db'
$db_name = 'sptour_db'; 

$username = 'root';       // O usuário padrão do XAMPP.
$password = '';           // A senha padrão do XAMPP é vazia.

try {
    // A mágica da conexão usando PDO (PHP Data Objects)
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    
    // Configura o PDO para nos avisar sobre qualquer erro de SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Se a conexão falhar, o script para e mostra uma mensagem de erro.
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}
?>