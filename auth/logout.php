<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';

unset($_SESSION['aluno']);
session_regenerate_id(true);
mensagem('aviso', 'Você saiu da sua sessão. Até o próximo feitiço!');
redirecionar('../index.php');
