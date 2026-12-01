<?php
declare(strict_types=1);

$titulo = $titulo ?? NOME_SITIO;
$pagina = $pagina ?? '';
$area = $area ?? 'publico';
$aviso = flash();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> — <?= e(NOME_SITIO) ?></title>
  <link rel="icon" href="<?= e(asset('imagens/marca.svg')) ?>" type="image/svg+xml">
  <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
</head>
<body class="area-<?= e($area) ?>">
<a class="saltar" href="#conteudo">Saltar para o conteúdo</a>
<header class="topo">
  <div class="envolvente topo-interno">
    <a class="marca" href="<?= e(url_publica('index.php')) ?>">
      <img src="<?= e(asset('imagens/marca.svg')) ?>" width="44" height="44" alt="">
      <span>
        <span class="marca-nome">Biblioteca Central Universitária</span>
        <span class="marca-campus">Campus IMETRO</span>
      </span>
    </a>
  </div>
</header>
<?php require __DIR__ . '/menu.php'; ?>
<main id="conteudo" tabindex="-1">
<?php if ($aviso !== null): ?>
  <p class="aviso" role="status"><?= e($aviso) ?></p>
<?php endif; ?>
