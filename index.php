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
$estado = estado_biblioteca();

require __DIR__ . '/includes/cabecalho.php';
?>
  <section class="hero" aria-labelledby="titulo-principal">
    <div class="hero-topo">
      <div class="hero-texto">
        <h1 id="titulo-principal">Leitura, estudo e apoio à pesquisa</h1>
        <p>A Biblioteca Central Universitária reúne o acervo das licenciaturas, salas de estudo e apoio à pesquisa. O acesso à leitura é livre. O empréstimo pede o cartão de estudante.</p>
        <p class="accoes">
          <a class="botao" href="cursos.php">Ver cursos e acervo</a>
          <a class="botao botao-claro" href="contactos.php?tipo=reserva">Reservar um livro</a>
        </p>
      </div>
      <aside class="estado">
        <p class="rotulo">Hoje</p>
        <p class="estado-linha"><span class="ponto<?= $estado['aberta'] ? '' : ' ponto-fechado' ?>" aria-hidden="true"></span><?= e($estado['rotulo']) ?></p>
        <p class="estado-horas"><?= e($estado['horas']) ?></p>
        <p><a href="#horario">Ver horário completo</a></p>
      </aside>
    </div>
    <nav class="atalhos" aria-label="Atalhos">
      <a href="#horario">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/></svg>
        Horário
      </a>
      <a href="cursos.php">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h7v12H4zM13 6h7v12h-7z"/><path d="M12 6v12"/></svg>
        Cursos e acervo
      </a>
      <a href="contactos.php?tipo=reserva">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4h10v16l-5-3-5 3z"/></svg>
        Reservar livro
      </a>
      <a href="contactos.php">
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="6" width="16" height="12" rx="1"/><path d="M4 7l8 6 8-6"/></svg>
        Contactos
      </a>
    </nav>
  </section>

  <section class="seccao" id="horario">
    <h2>Horário</h2>
    <div class="tabela-cartao">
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
