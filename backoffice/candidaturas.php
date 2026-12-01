<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';
exigir_sessao();

$titulo = 'Candidaturas';
$pagina = 'candidaturas';
$area = 'backoffice';
$lista = ler_json('candidaturas.json');
usort($lista, static function ($a, $b): int {
    $da = is_array($a) ? (string) ($a['criado_em'] ?? '') : '';
    $db = is_array($b) ? (string) ($b['criado_em'] ?? '') : '';
    return strcmp($db, $da);
});

require RAIZ . '/includes/cabecalho.php';
?>
  <section class="abertura">
    <h1>Candidaturas</h1>
    <p>Pedidos enviados pelo formulário público. Esta lista é só de leitura.</p>
  </section>
  <section class="seccao">
    <h2>Pedidos recebidos</h2>
    <?php if ($lista === []): ?>
      <p>Ainda não há pedidos.</p>
    <?php else: ?>
      <div class="tabela-rolavel">
        <table>
          <caption>Candidaturas registadas no portal</caption>
          <thead>
            <tr>
              <th scope="col">Data</th>
              <th scope="col">Nome</th>
              <th scope="col">Número</th>
              <th scope="col">Contacto</th>
              <th scope="col">Curso</th>
              <th scope="col">Tipo</th>
              <th scope="col">Livro</th>
              <th scope="col">Mensagem</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lista as $pedido): ?>
              <?php if (!is_array($pedido)) { continue; } ?>
              <tr>
                <td><?= e(formatar_momento((string) ($pedido['criado_em'] ?? ''))) ?></td>
                <td><?= e((string) ($pedido['nome'] ?? '')) ?></td>
                <td><?= e((string) ($pedido['numero'] ?? '')) ?></td>
                <td>
                  <a href="mailto:<?= e((string) ($pedido['email'] ?? '')) ?>"><?= e((string) ($pedido['email'] ?? '')) ?></a><br>
                  <?= e((string) ($pedido['telefone'] ?? '')) ?>
                </td>
                <td><?= e((string) ($pedido['curso'] ?? '')) ?></td>
                <td><?= e(rotulo_tipo((string) ($pedido['tipo'] ?? ''))) ?></td>
                <td><?= e((string) (($pedido['livro'] ?? '') !== '' ? $pedido['livro'] : '—')) ?></td>
                <td class="mensagem"><?= e((string) ($pedido['mensagem'] ?? '')) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
<?php require RAIZ . '/includes/rodape.php'; ?>
