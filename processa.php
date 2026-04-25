<?php
include 'conexao.php';

$codigo = $_POST['codigo'];
$codigo_valido = "Awshg3871";

if ($codigo !== $codigo_valido) {
  die("Código inválido! Cadastro não permitido.");
}

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$cpf = $_POST['cpf'] ?? '';
$cargo = $_POST['cargo'] ?? '';
$tem_experiencia = $_POST['tem_experiencia'];
$empresa = $_POST['empresa'] ?? '';
$cargo_anterior = $_POST['cargo_anterior'] ?? '';
$periodo = $_POST['periodo'] ?? '';
$atividades = $_POST['atividades'] ?? '';
$nivel = $_POST['nivel'] ?? '';
$habilidades = $_POST['habilidades'] ?? '';
$trabalhando = $_POST['trabalhando'] ?? '';
$problema = $_POST['problema'] ?? '';
$disponibilidade = $_POST['disponibilidade'] ?? '';

$sql = "INSERT INTO funcionarios (
  nome, email, cpf, cargo, tem_experiencia,
  empresa, cargo_anterior, periodo, atividades,
  nivel, habilidades, trabalhando,
  problema, disponibilidade
) VALUES (
  '$nome', '$email', '$cpf', '$cargo', '$tem_experiencia',
  '$empresa', '$cargo_anterior', '$periodo', '$atividades',
  '$nivel', '$habilidades', '$trabalhando',
  '$problema', '$disponibilidade'
)";

header("Location: sucesso.html");
exit();
$conn->close();
?>