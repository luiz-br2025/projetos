<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "login_db";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

$nome = $_POST['nome'];
$marca = $_POST['marca'];
$acessorio = $_POST['acessorio'];
$horario = $_POST['horario'];

$sql = "INSERT INTO fashionshow (nome, marca, acessorios, horario) VALUES (?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("ssss", $nome, $marca, $acessorio, $horario);

if ($stmt->execute()) {
    echo "<h2>Lembre marcado com sucesso, os modelos serão avisados.</h2>";
    echo "<p>Nome: " . htmlspecialchars($nome) . "</p>";
    echo "<p>Marca: " . htmlspecialchars($marca) . "</p>";
    echo "<p>Acessório: " . htmlspecialchars($acessorio) . "</p>";
    echo "<p>Horário: " . htmlspecialchars($horario) . "</p>";
    echo "<p><a href='index.html'>Voltar ao formulário</a></p>";
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}
$stmt->close();
$conexao->close();
?>