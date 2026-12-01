<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';
exigir_sessao();

$titulo = 'Painel';
$pagina = 'painel';
$area = 'backoffice';
$noticias = ler_json('noticias.json');
$eventos = ler_json('eventos.json');
$cursos = ler_json('cursos.json');
$candidaturas = ler_json('candidaturas.json');
usort($candidaturas, static function ($a, $b): int {
    $da = is_array($a) ? (string) ($a['criado_em'] ?? '') : '';
    $db = is_array($b) ? (string) ($b['criado_em'] ?? '') : '';
    return strcmp($db, $da);
});
$recentes = array_slice($candidaturas, 0, 5);

require RAIZ . '/includes/cabecalho.php';
?>
  <section class="abertura">
    <h1>Painel</h1>
    <p>A partir daqui gere as notícias, os eventos e os cursos. Os pedidos feitos no portal aparecem em Candidaturas, só para leitura.</p>
  </section>
  <section class="seccao">
    <h2>Resumo</h2>
    <div class="grelha grelha-quatro">
      <article class="cartao cartao-resumo">
        <h3>Notícias</h3>
        <p class="numero"><?= e((string) count($noticias)) ?></p>
        <p class="accoes"><a class="botao botao-secundario" href="noticias.php">Gerir</a></p>
      </article>
      <article class="cartao cartao-resumo">
        <h3>Eventos</h3>
        <p class="numero"><?= e((string) count($eventos)) ?></p>
        <p class="accoes"><a class="botao botao-secundario" href="eventos.php">Gerir</a></p>
      </article>
      <article class="cartao cartao-resumo">
        <h3>Cursos</h3>
        <p class="numero"><?= e((string) count($cursos)) ?></p>
        <p class="accoes"><a class="botao botao-secundario" href="cursos.php">Gerir</a></p>
      </article>
      <article class="cartao cartao-resumo">
        <h3>Candidaturas</h3>
        <p class="numero"><?= e((string) count($candidaturas)) ?></p>
        <p class="accoes"><a class="botao botao-secundario" href="candidaturas.php">Ver</a></p>
      </article>
    </div>
  </section>
  <section class="seccao">
    <h2>Últimos pedidos</h2>
    <?php if ($recentes === []): ?>
      <p>Ainda não há pedidos.</p>
    <?php else: ?>
      <div class="tabela-rolavel">
        <table>
          <caption>Os cinco pedidos mais recentes</caption>
          <thead>
            <tr>
              <th scope="col">Data</th>
              <th scope="col">Nome</th>
              <th scope="col">Tipo</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentes as $pedido): ?>
              <?php if (!is_array($pedido)) { continue; } ?>
              <tr>
                <td><?= e(formatar_momento((string) ($pedido['criado_em'] ?? ''))) ?></td>
                <td><?= e((string) ($pedido['nome'] ?? '')) ?></td>
                <td><?= e(rotulo_tipo((string) ($pedido['tipo'] ?? ''))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
<?php require RAIZ . '/includes/rodape.php'; ?>
