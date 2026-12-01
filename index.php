<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/funcoes.php';

$titulo = 'Início';
$pagina = 'inicio';
$noticias = array_slice(ordenar_por_data(ler_json('noticias.json'), true), 0, 3);
$hoje = date('Y-m-d');
$eventos = array_values(array_filter(
    ler_json('eventos.json'),
    static fn ($evento): bool => is_array($evento) && (string) ($evento['data'] ?? '') >= $hoje
));
$eventos = ordenar_por_data($eventos, false);

require __DIR__ . '/includes/cabecalho.php';
?>
  <section class="abertura">
    <p class="olho">Campus IMETRO</p>
    <h1>Biblioteca Central Universitária</h1>
    <p>A Biblioteca Central Universitária reúne o acervo das licenciaturas, salas de estudo e apoio à pesquisa. O acesso à leitura é livre. O empréstimo pede o cartão de estudante.</p>
    <p class="accoes">
      <a class="botao" href="cursos.php">Ver cursos e acervo</a>
      <a class="botao botao-secundario" href="contactos.php">Falar com a biblioteca</a>
    </p>
  </section>

  <section class="seccao">
    <h2>Horário</h2>
    <div class="tabela-rolavel">
      <table>
        <caption>Horário de funcionamento da biblioteca</caption>
        <thead>
          <tr>
            <th scope="col">Dia</th>
            <th scope="col">Aberto</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">Segunda a sexta</th>
            <td>08:00–20:00</td>
          </tr>
          <tr>
            <th scope="row">Sábado</th>
            <td>08:00–13:00</td>
          </tr>
          <tr>
            <th scope="row">Domingo</th>
            <td>Encerrada</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p>O empréstimo termina 30 minutos antes do fecho.</p>
  </section>

  <section class="seccao">
    <h2>Últimas notícias</h2>
    <?php if ($noticias === []): ?>
      <p>Ainda não há notícias publicadas.</p>
    <?php else: ?>
      <div class="grelha">
        <?php foreach ($noticias as $noticia): ?>
          <?php if (!is_array($noticia)) { continue; } ?>
          <article class="cartao">
            <p class="meta"><time datetime="<?= e((string) ($noticia['data'] ?? '')) ?>"><?= e(formatar_data((string) ($noticia['data'] ?? ''))) ?></time></p>
            <h3><?= e((string) ($noticia['titulo'] ?? '')) ?></h3>
            <p><?= e((string) ($noticia['resumo'] ?? '')) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="seccao">
    <h2>Próximos eventos</h2>
    <?php if ($eventos === []): ?>
      <p>Não há eventos marcados de momento.</p>
    <?php else: ?>
      <div class="grelha">
        <?php foreach ($eventos as $evento): ?>
          <article class="cartao">
            <p class="meta">
              <time datetime="<?= e((string) $evento['data']) ?>T<?= e((string) ($evento['hora'] ?? '00:00')) ?>"><?= e(formatar_data((string) $evento['data'])) ?><?= isset($evento['hora']) ? ', ' . e((string) $evento['hora']) : '' ?></time>
              <?php if (!empty($evento['local'])): ?> · <?= e((string) $evento['local']) ?><?php endif; ?>
            </p>
            <h3><?= e((string) ($evento['titulo'] ?? '')) ?></h3>
            <p><?= e((string) ($evento['descricao'] ?? '')) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
