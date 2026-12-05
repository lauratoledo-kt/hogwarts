<?php
declare(strict_types=1);

require_once __DIR__ . '/funcoes.php';

/**
 * Cores de cada casa (metade superior e inferior do escudo).
 * Os brasões são escudos chapados em SVG, no mesmo estilo do castelo da tela principal.
 */
function casa_info(string $nome, string $cor_padrao): array
{
    $casas = [
        'Grifinória' => ['topo' => '#7f0909', 'base' => '#c9a227'],
        'Sonserina'  => ['topo' => '#1a6b3c', 'base' => '#c0c0c0'],
        'Corvinal'   => ['topo' => '#0e4d92', 'base' => '#cd7f32'],
        'Lufa-Lufa'  => ['topo' => '#ecb939', 'base' => '#1a1a1a'],
    ];

    return $casas[$nome] ?? ['topo' => $cor_padrao, 'base' => '#c9a227'];
}

/**
 * Animal símbolo de cada casa (emoji), centralizado no escudo.
 */
function brasao_animal(string $casa): string
{
    $animais = [
        'Grifinória' => '🦁',
        'Sonserina'  => '🐍',
        'Corvinal'   => '🦅',
        'Lufa-Lufa'  => '🦡',
    ];

    return '<text x="50" y="72" text-anchor="middle" font-size="40">' . e($animais[$casa] ?? '🛡️') . '</text>';
}

/**
 * Conteúdo do brasão (escudo com animal), para ser usado dentro de um <svg viewBox="0 0 100 120">.
 * $uid deve ser único em cada página, porque identifica o recorte (clipPath).
 */
function brasao_grupo(string $casa, string $cor, string $uid): string
{
    $info  = casa_info($casa, $cor);
    $forma = 'M5 5 H95 V70 Q95 105 50 118 Q5 105 5 70 Z';
    $clip  = 'clip-brasao-' . $uid;

    return '<defs><clipPath id="' . e($clip) . '"><path d="' . $forma . '"/></clipPath></defs>'
        . '<g clip-path="url(#' . e($clip) . ')">'
        .   '<rect x="0" y="0" width="100" height="60" fill="' . e($info['topo']) . '"/>'
        .   '<rect x="0" y="60" width="100" height="70" fill="' . e($info['base']) . '"/>'
        . '</g>'
        . brasao_animal($casa)
        . '<path d="' . $forma . '" fill="none" stroke="#c9a227" stroke-width="4" stroke-linejoin="round"/>';
}
