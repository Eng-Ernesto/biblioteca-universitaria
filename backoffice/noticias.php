<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';
exigir_sessao();

$erros = [];
$item = ['id' => '', 'titulo' => '', 'data' => date('Y-m-d'), 'resumo' => ''];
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
        $ok = alterar_json('noticias.json', static function (array $lista) use ($id, &$removeu): array {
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
            flash('Notícia não encontrada.');
        } else {
            flash('Notícia removida.');
        }
        redirecionar('noticias.php');
    }

    if ($pedido === 'guardar') {
        $resultado = validar_noticia($_POST);
        $erros = $resultado['erros'];
        $item = $resultado['dados'];
        if ($erros === []) {
            $eraNova = $item['id'] === '';
            $estado = 'ok';
            $ok = alterar_json('noticias.json', static function (array $lista) use (&$item, &$estado): array {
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
                $erros['formulario'] = 'Notícia não encontrada.';
            } else {
                flash($eraNova ? 'Notícia adicionada.' : 'Notícia actualizada.');
                redirecionar('noticias.php');
            }
        }
        $accao = $item['id'] === '' ? 'adicionar' : 'editar';
    }
}

if ($accao === 'editar' && (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')) {
    $encontrado = encontrar_por_id(ler_json('noticias.json'), texto_get('id'));
    if ($encontrado === null) {
        flash('Notícia não encontrada.');
        redirecionar('noticias.php');
    }
    $item = [
        'id' => (string) ($encontrado['id'] ?? ''),
        'titulo' => (string) ($encontrado['titulo'] ?? ''),
        'data' => (string) ($encontrado['data'] ?? ''),
        'resumo' => (string) ($encontrado['resumo'] ?? ''),
    ];
}

$titulo = $accao === 'adicionar' ? 'Adicionar notícia' : ($accao === 'editar' ? 'Editar notícia' : 'Notícias');
$pagina = 'noticias';
$area = 'backoffice';
$lista = ordenar_por_data(ler_json('noticias.json'), true);

require RAIZ . '/includes/cabecalho.php';
?>
<?php if ($accao === 'listar'): ?>
  <div class="barra">
    <h1>Notícias</h1>
    <a class="botao" href="noticias.php?accao=adicionar">Adicionar</a>
  </div>
  <section class="seccao">
    <h2>Lista</h2>
    <?php if ($lista === []): ?>
      <p>Ainda não há notícias. Use Adicionar para criar a primeira.</p>
    <?php else: ?>
      <div class="tabela-rolavel">
        <table>
          <caption>Notícias publicadas no portal</caption>
          <thead>
            <tr>
              <th scope="col">Data</th>
              <th scope="col">Título</th>
              <th scope="col">Acções</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lista as $noticia): ?>
              <?php if (!is_array($noticia)) { continue; } ?>
              <tr>
                <td><?= e(formatar_data((string) ($noticia['data'] ?? ''))) ?></td>
                <td><?= e((string) ($noticia['titulo'] ?? '')) ?></td>
                <td>
                  <div class="accoes">
                    <a class="botao botao-secundario" href="noticias.php?accao=editar&amp;id=<?= e((string) ($noticia['id'] ?? '')) ?>">Editar</a>
                    <form method="post" action="noticias.php" data-confirmar="Remover esta notícia? Esta acção não pode ser anulada.">
                      <?= csrf_campo() ?>
                      <input type="hidden" name="accao" value="remover">
                      <input type="hidden" name="id" value="<?= e((string) ($noticia['id'] ?? '')) ?>">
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
    <h1><?= $accao === 'editar' ? 'Editar notícia' : 'Adicionar notícia' ?></h1>
    <p>O texto fica visível na página inicial depois de guardar.</p>
  </section>
  <section class="seccao">
    <h2>Dados</h2>
    <form class="formulario" method="post" action="noticias.php?accao=<?= e($accao) ?>">
      <?= csrf_campo() ?>
      <input type="hidden" name="accao" value="guardar">
      <input type="hidden" name="id" value="<?= e($item['id']) ?>">
      <?php resumo_erros($erros); ?>
      <?php
        campo('titulo', 'Título', $item['titulo'], $erros, 'text', ['max' => 140]);
        campo('data', 'Data', $item['data'], $erros, 'date');
        campo('resumo', 'Resumo', $item['resumo'], $erros, 'textarea', ['max' => 500, 'rows' => 5]);
      ?>
      <p class="accoes">
        <button type="submit" class="botao">Guardar</button>
        <a class="botao botao-secundario" href="noticias.php">Cancelar</a>
      </p>
    </form>
  </section>
<?php endif; ?>
<?php require RAIZ . '/includes/rodape.php'; ?>
