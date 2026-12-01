<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/funcoes.php';

$id = texto_get('id');
$curso = $id === '' ? null : encontrar_por_id(ler_json('cursos.json'), $id);
if ($curso === null) {
    http_response_code(404);
}

$titulo = $curso === null ? 'Curso não encontrado' : (string) ($curso['nome'] ?? 'Curso');
$pagina = 'cursos';

require __DIR__ . '/includes/cabecalho.php';
?>
<?php if ($curso === null): ?>
  <section class="abertura">
    <h1>Curso não encontrado</h1>
    <p>O curso pedido não existe no acervo.</p>
    <p><a class="botao" href="cursos.php">Voltar aos cursos</a></p>
  </section>
<?php else: ?>
  <?php
    $nomeCurso = (string) ($curso['nome'] ?? '');
    $ligacaoReserva = 'contactos.php?' . http_build_query(['tipo' => 'reserva', 'curso' => $nomeCurso]);
    $ligacaoContacto = 'contactos.php?' . http_build_query(['tipo' => 'contacto', 'curso' => $nomeCurso]);
  ?>
  <section class="abertura">
    <nav class="migalhas" aria-label="Percurso">
      <a href="cursos.php">Cursos e acervo</a> / <?= e($nomeCurso) ?>
    </nav>
    <h1><?= e($nomeCurso) ?></h1>
    <p><?= e((string) ($curso['descricao'] ?? '')) ?></p>
  </section>
  <section class="seccao">
    <h2>O que este curso oferece</h2>
    <dl class="ficha">
      <div>
        <dt>Títulos</dt>
        <dd>Cerca de <?= e((string) ($curso['titulos'] ?? '0')) ?> títulos disponíveis para consulta e empréstimo.</dd>
      </div>
      <div>
        <dt>Serviços</dt>
        <dd>
          <?php $servicos = is_array($curso['servicos'] ?? null) ? $curso['servicos'] : []; ?>
          <?php if ($servicos === []): ?>
            <p>Serviços a confirmar na biblioteca.</p>
          <?php else: ?>
            <ul>
              <?php foreach ($servicos as $servico): ?>
                <li><?= e((string) $servico) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </dd>
      </div>
    </dl>
    <p class="accoes">
      <a class="botao" href="<?= e($ligacaoReserva) ?>">Reservar um livro</a>
      <a class="botao botao-secundario" href="<?= e($ligacaoContacto) ?>">Outro contacto</a>
      <a class="ligacao-simples" href="cursos.php">← Todos os cursos</a>
    </p>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
