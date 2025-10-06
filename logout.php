<?php
session_start();

// Destrói todas as variáveis de sessão
$_SESSION = [];

// Finaliza a sessão
session_destroy();

// Redireciona para a página inicial
header('Location: index.php');
exit();