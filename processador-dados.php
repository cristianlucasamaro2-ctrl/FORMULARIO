<?php

$nome = $_POST['nome'];

$email = $_POST['email'];
$mensagem = $_POST['mensagem'];
$data_atual = date('d/m/Y');
$hora_atual = date('H:i:s');

$server = 'localhost';
$usuario = 'root'
$senha = '';
$banco = 'aula_formulario';

$conn = new mysqli ($server, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("falha ao se comunicar com o banco de dados"
    $conn->connerct_erro);
}
$smtp = $conn->prepare("INSERT INTO mensagens (nome, email, mensagem, daty, hora) VALUES(?, ?, ?, ?, ?,) ");

$smtp->bind_param("sssss", $nome, $email, $mensagem, $data_atual, 
$hora_atual);

if ($smtp->execute()) {
    echo "mensagem enviada com sucesso!";

} else {
    echo "Erro no envio da mensagem ".$smtp->error;
}
$smtp->close();
$conn->close();
?>