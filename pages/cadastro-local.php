<?php
session_start();
require_once '../db_config.php';

$erros = [];
$sucesso = '';

// Variáveis para o "Sticky Form", incluindo o CNPJ
$nome_proprietario = $nome_estabelecimento = $descricao = $categoria = $telefone = $cnpj = $endereco = '';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Captura os dados de TEXTO do formulário
    $nome_proprietario = trim(htmlspecialchars($_POST['proprietario']));
    $nome_estabelecimento = trim(htmlspecialchars($_POST['nome']));
    $descricao = trim(htmlspecialchars($_POST['descricao']));
    $categoria = $_POST['categoria'];
    $telefone = trim(htmlspecialchars($_POST['telefone']));
    $cnpj = trim(htmlspecialchars($_POST['cnpj']));
    $endereco = trim(htmlspecialchars($_POST['endereco']));

    // 2. Validação dos dados de TEXTO
    if (empty($nome_proprietario)) $erros[] = "O nome do proprietário é obrigatório.";
    if (empty($nome_estabelecimento)) $erros[] = "O nome do estabelecimento é obrigatório.";
    if (empty($descricao)) $erros[] = "A descrição é obrigatória.";
    if (empty($endereco)) $erros[] = "O endereço é obrigatório.";
    
    // --- LÓGICA DE UPLOAD DE IMAGEM ---
    $caminho_imagem_db = ''; 
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        
        $imagem_info = $_FILES['imagem'];
        $nome_imagem = $imagem_info['name'];
        $tamanho_imagem = $imagem_info['size'];
        $tmp_name = $imagem_info['tmp_name'];

        $tamanho_maximo_mb = 2; // Limite de 2MB
        if ($tamanho_imagem > $tamanho_maximo_mb * 1024 * 1024) {
            $erros[] = "O arquivo de imagem é muito grande! O máximo permitido é {$tamanho_maximo_mb}MB.";
        }

        $extensoes_permitidas = ['jpg', 'jpeg', 'png'];
        $extensao_arquivo = strtolower(pathinfo($nome_imagem, PATHINFO_EXTENSION));

        if (!in_array($extensao_arquivo, $extensoes_permitidas)) {
            $erros[] = "Tipo de arquivo não permitido. Por favor, envie uma imagem (JPG, JPEG ou PNG).";
        }

        // Se o arquivo for válido, move para a pasta de uploads
        if (empty($erros)) {
            $novo_nome_imagem = uniqid('', true) . '.' . $extensao_arquivo;
            // O caminho '../uploads/' continua funcionando se a pasta uploads estiver dentro de sptour
            $caminho_destino = '../uploads/' . $novo_nome_imagem;

            if (move_uploaded_file($tmp_name, $caminho_destino)) {
                $caminho_imagem_db = 'uploads/' . $novo_nome_imagem;
            } else {
                $erros[] = "Houve um erro técnico ao mover o arquivo de imagem.";
            }
        }
    } else {
        $erros[] = "A foto principal do local é obrigatória.";
    }

    // --- FIM DA LÓGICA DE UPLOAD ---

    // 3. Se não houver nenhum erro, insere no banco de