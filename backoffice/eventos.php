<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';
exigir_sessao();

$erros = [];
$item = ['id' => '', 'titulo' => '', 'data' => date('Y-m-d'), 'hora' => '10:00', 'local' => '', 'descricao' => ''];
$accao = texto_get('accao');
if (!in_array($accao, ['listar', 'adicionar', 'editar'], true)) {
    $accao = 'listar';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    exigir_csrf();
    $pedido = texto_post('accao');
    if ($pedido === 'remover') {
        $id = texto_post('id');
        $removeu = false;
        $ok = alterar_json('eventos.json', static function (array $lista) use ($id, &$removeu): array {
            $nova = [];
            foreach ($lista as $actual) {
                if (is_array($actual) && (string) ($actual['id'] ?? '') === $id) {
                    $removeu = true;
                    continue;
                }
                $nova[] = $actual;
            }
            return $nova;
        });
        if (!$ok) {
            flash('Não foi possível actualizar os dados. Verifique a pasta dados/.');
        } elseif (!$removeu) {
            flash('Evento não encontrado.');
        } else {
            flash('Evento removido.');
        }
        redirecionar('eventos.php');
    }

    if ($pedido === 'guardar') {
        $resultado = validar_evento($_POST);
        $erros = $resultado['erros'];
        $item = $resultado['dados'];
        if ($erros === []) {
            $eraNovo = $item['id'] === '';
            $estado = 'ok';
            $ok = alterar_json('eventos.json', static function (array $lista) use (&$item, &$estado): array {
                if ($item['id'] === '') {
                    $item['id'] = novo_id($lista);
                    $lista[] = $item;
                    return $lista;
                }
                foreach ($lista as $indice => $actual) {
                    if (is_array($actual) && (string) ($actual['id'] ?? '') === $item['id']) {
                        $lista[$indice] = $item;
                        return $lista;
                    }
                }
                $estado = 'ausente';
                return $lista;
            });
            if (!$ok) {
                $erros['formulario'] = 'Não foi possível guardar. Verifique a pasta dados/.';
            } elseif ($estado === 'ausente') {
                $erros['formulario'] = 'Evento não encontrado.';
            } else {
                flash($eraNovo ? 'Evento adicionado.' : 'Evento actualizado.');
                redirecionar('eventos.php');
            }
        }
        $accao = $item['id'] === '' ? 'adicionar' : 'editar';
    }
}

if ($accao === 'editar' && (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')) {
    $encontrado = encontrar_por_id(ler_json('eventos.json'), texto_get('id'));
    if ($encontrado === null) {
        flash('Evento não encontrado.');
        redirecionar('eventos.php');
    }
    $item = [
        'id' => (string) ($encontrado['id'] ?? ''),
        'titulo' => (string) ($encontrado['titulo'] ?? ''),
        'data' => (string) ($encontrado['data'] ?? ''),
        'hora' => (string) ($encontrado['hora'] ?? ''),
        'local' => (string) ($encontrado['local'] ?? ''),
        'descricao' => (string) ($encontrado['descricao'] ?? ''),
    ];
}

$titulo = $accao === 'adicionar' ? 'Adicionar evento' : ($accao === 'editar' ? 'Editar evento' : 'Eventos');
$pagina = 'eventos';
$area = 'backoffice';
$lista = ordenar_por_data(ler_json('eventos.json'), false);

require RAIZ . '/includes/cabecalho.php';
?>
<?php if ($accao === 'listar'): ?>
  <div class="barra">
    <h1>Eventos</h1>
    <a class="botao" href="eventos.php?accao=adicionar">Adicionar</a>
  </div>
  <section class="seccao">
    <h2>Lista</h2>
    <?php if ($lista === []): ?>
      <p>Ainda não há eventos. Use Adicionar para criar o primeiro.</p>
    <?php else: ?>
      <div class="tabela-rolavel">
        <table>
          <caption>Eventos do portal</caption>
          <thead>
            <tr>
              <th scope="col">Quando</th>
              <th scope="col">Título</th>
              <th scope="col">Local</th>
              <th scope="col">Acções</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lista as $evento): ?>
              <?php if (!is_array($evento)) { continue; } ?>
              <tr>
                <td><?= e(formatar_data((string) ($evento['data'] ?? ''))) ?>, <?= e((string) ($evento['hora'] ?? '')) ?></td>
                <td><?= e((string) ($evento['titulo'] ?? '')) ?></td>
                <td><?= e((string) ($evento['local'] ?? '')) ?></td>
                <td>
                  <div class="accoes">
                    <a class="botao botao-secundario" href="eventos.php?accao=editar&amp;id=<?= e((string) ($evento['id'] ?? '')) ?>">Editar</a>
                    <form method="post" action="eventos.php" data-confirmar="Remover este evento? Esta acção não pode ser anulada.">
                      <?= csrf_campo() ?>
                      <input type="hidden" name="accao" value="remover">
                      <input type="hidden" name="id" value="<?= e((string) ($evento['id'] ?? '')) ?>">
                      <button type="submit" class="botao botao-perigo">Remover</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
<?php else: ?>
  <section class="abertura">
    <h1><?= $accao === 'editar' ? 'Editar evento' : 'Adicionar evento' ?></h1>
    <p>Os eventos com data de hoje ou futura aparecem na página inicial.</p>
  </section>
  <section class="seccao">
    <h2>Dados</h2>
    <form class="formulario" method="post" action="eventos.php?accao=<?= e($accao) ?>">
      <?= csrf_campo() ?>
      <input type="hidden" name="accao" value="guardar">
      <input type="hidden" name="id" value="<?= e($item['id']) ?>">
      <?php resumo_erros($erros); ?>
      <?php
        campo('titulo', 'Título', $item['titulo'], $erros, 'text', ['max' => 140]);
        campo('data', 'Data', $item['data'], $erros, 'date');
        campo('hora', 'Hora', $item['hora'], $erros, 'time');
        campo('local', 'Local', $item['local'], $erros, 'text', ['max' => 80]);
        campo('descricao', 'Descrição', $item['descricao'], $erros, 'textarea', ['max' => 1000, 'rows' => 5]);
      ?>
      <p class="accoes">
        <button type="submit" class="botao">Guardar</button>
        <a class="botao botao-secundario" href="eventos.php">Cancelar</a>
      </p>
    </form>
  </section>
<?php endif; ?>
<?php require RAIZ . '/includes/rodape.php'; ?>
