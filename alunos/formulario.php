<?php
// Formulário compartilhado de aluno (cadastro e edição).
// Espera: $valores (array), $casas (array), $erros (array), $edicao (bool), $acao (string com o destino do POST).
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

    <label>Casa
        <select name="casa_id">
            <option value="">Escolha sua casa</option>
            <?php foreach ($casas as $casa): ?>
                <option value="<?= (int) $casa['id'] ?>"
                    <?= ((string) ($valores['casa_id'] ?? '')) === (string) $casa['id'] ? 'selected' : '' ?>>
                    <?= e($casa['nome']) ?> (<?= e($casa['animal']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Ano letivo (1 a 7)
        <input type="number" name="ano" min="1" max="7" value="<?= e($valores['ano'] ?? '') ?>">
    </label>

    <label>Varinha (madeira e núcleo)
        <input type="text" name="varinha" maxlength="80" value="<?= e($valores['varinha'] ?? '') ?>"
               placeholder="Ex.: Azevinho, 28 cm, pena de fênix">
    </label>

    <?php if ($edicao): ?>
        <label>Situação da matrícula
            <select name="status">
                <?php foreach (STATUS_ALUNO as $valor => $rotulo): ?>
                    <option value="<?= e($valor) ?>" <?= ($valores['status'] ?? '') === $valor ? 'selected' : '' ?>>
                        <?= e($rotulo) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Nova senha <span class="ajuda">(deixe em branco para manter a atual)</span>
            <input type="password" name="senha" maxlength="255">
        </label>
        <label>Confirme a nova senha
            <input type="password" name="senha_confirmacao" maxlength="255">
        </label>
    <?php else: ?>
        <label>Senha <span class="ajuda">(mínimo de 6 caracteres)</span>
            <input type="password" name="senha" maxlength="255">
        </label>
        <label>Confirme a senha
            <input type="password" name="senha_confirmacao" maxlength="255">
        </label>
    <?php endif; ?>

    <button class="botao" type="submit"><?= $edicao ? 'Salvar alterações' : 'Matricular-se' ?></button>
</form>
