<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';

unset($_SESSION['admin']);
session_regenerate_id(true);
mensagem('aviso', 'Você saiu da área da diretoria.');
redirecionar('../index.php');
