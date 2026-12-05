<?php
// Formulário compartilhado de professor (cadastro e edição).
// Espera: $valores, $disciplinas, $erros, $acao (destino do POST) e $edicao (bool).
?>
<?php if ($erros): ?>
    <div class="alerta erro">
        <strong>Corrija os pontos abaixo:</strong>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= e($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($acao) ?>" class="formulario" novalidate>
    <?= campo_csrf() ?>

    <label>Nome completo
        <input type="text" name="nome" maxlength="100" value="<?= e($valores['nome'] ?? '') ?>">
    </label>

    <label>E-mail
        <input type="email" name="email" maxlength="120" value="<?= e($valores['email'] ?? '') ?>">
    </label>

    <label>Disciplina
        <select name="disciplina_id">
            <option value="">Escolha a disciplina</option>
            <?php foreach ($disciplinas as $d): ?>
                <option value="<?= (int) $d['id'] ?>"
                    <?= ((string) ($valores['disciplina_id'] ?? '')) === (string) $d['id'] ? 'selected' : '' ?>>
                    <?= e($d['nome']) ?> (<?= e($d['departamento']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Anos de magistério
        <input type="number" name="anos_magisterio" min="0" max="200" value="<?= e($valores['anos_magisterio'] ?? '0') ?>">
    </label>

    <button class="botao" type="submit"><?= $edicao ? 'Salvar alterações' : 'Contratar' ?></button>
</form>
