<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/funcoes.php';

$titulo = 'Cursos e acervo';
$pagina = 'cursos';
$cursos = ler_json('cursos.json');

require __DIR__ . '/includes/cabecalho.php';
?>
  <section class="abertura">
    <p class="olho">Acervo</p>
    <h1>Cursos e acervo</h1>
    <p>Cada licenciatura tem uma estante própria, com empréstimo, reserva e sala de estudo. Escolha o curso para ver o que a biblioteca oferece.</p>
  </section>
  <section class="seccao">
    <h2>Licenciaturas</h2>
    <?php if ($cursos === []): ?>
      <p>Ainda não há cursos no acervo.</p>
    <?php else: ?>
      <div class="grelha">
        <?php foreach ($cursos as $curso): ?>
          <?php if (!is_array($curso)) { continue; } ?>
          <article class="cartao cartao-curso">
            <h3><?= e((string) ($curso['nome'] ?? '')) ?></h3>
            <p><span class="pilula">Cerca de <?= e((string) ($curso['titulos'] ?? '0')) ?> títulos</span></p>
            <p><?= e((string) ($curso['descricao'] ?? '')) ?></p>
            <p class="accoes"><a class="botao botao-secundario" href="curso.php?id=<?= e(rawurlencode((string) ($curso['id'] ?? ''))) ?>">Ver curso</a></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
