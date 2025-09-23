<?php
// === CARREGAR VARIÁVEIS DE AMBIENTE ===
require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Carregar o arquivo .env
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Agora use as variáveis de ambiente
$servername = $_ENV['DB_HOST'];
$username = $_ENV['DB_USER'];
$password = $_ENV['DB_PASS'];
$dbname = $_ENV['DB_NAME'];

// Conexão
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// VALIDAÇÃO: Verificar se todos os campos necessários existem
if (!isset($_POST['quantidade_acai']) || !isset($_POST['quantidade_tapioca']) || 
    !isset($_POST['quantidade_dagua']) || !isset($_POST['data_retirada'])) {
    die("Dados do formulário incompletos");
}

// Filtrar e validar os dados
$quantidade_acai = filter_input(INPUT_POST, 'quantidade_acai', FILTER_VALIDATE_INT);
$quantidade_tapioca = filter_input(INPUT_POST, 'quantidade_tapioca', FILTER_VALIDATE_INT);
$quantidade_dagua = filter_input(INPUT_POST, 'quantidade_dagua', FILTER_VALIDATE_INT);
$data_retirada = filter_input(INPUT_POST, 'data_retirada', FILTER_SANITIZE_STRING);

// Verificar se as quantidades são números válidos
if ($quantidade_acai === false || $quantidade_tapioca === false || $quantidade_dagua === false) {
    die("Quantidades inválidas. Por favor, insira números válidos.");
}

// Validar se a data é válida
if (!strtotime($data_retirada)) {
    die("Data de retirada inválida");
}

// Verificar se pelo menos um produto foi selecionado
if ($quantidade_acai <= 0 && $quantidade_tapioca <= 0 && $quantidade_dagua <= 0) {
    die("Por favor, selecione pelo menos um produto.");
}

// Prepara a query
$sql = "INSERT INTO pedidos (quantidade, data_retirada, produto) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da query: " . $conn->error);
}

$stmt->bind_param("iss", $quantidade, $data_retirada, $produto);

// Insere cada produto separadamente
$produtos = [
    'acai' => $quantidade_acai,
    'tapioca' => $quantidade_tapioca,
    'agua' => $quantidade_dagua
];

$sucesso = true;
$pedidos_registrados = 0;

foreach ($produtos as $nome_produto => $quantidade) {
    if ($quantidade > 0) {
        $produto = $nome_produto;
        if ($stmt->execute()) {
            $pedidos_registrados++;
        } else {
            $sucesso = false;
            break;
        }
    }
}

if ($sucesso && $pedidos_registrados > 0) {
    echo "<script>alert('Pedido registrado com sucesso! ($pedidos_registrados produtos)'); window.location.href = 'index.html';</script>";
} else {
    echo "<script>alert('Erro ao registrar pedido'); window.location.href = 'index.html';</script>";
}

$stmt->close();
$conn->close();
?>