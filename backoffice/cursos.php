<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';
exigir_sessao();

$erros = [];
$item = ['id' => '', 'nome' => '', 'descricao' => '', 'titulos' => '', 'servicos' => 'Empréstimo, Reserva, Sala de estudo'];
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
        $ok = alterar_json('cursos.json', static function (array $lista) use ($id, &$removeu): array {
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
            flash('Curso não encontrado.');
        } else {
            flash('Curso removido.');
        }
        redirecionar('cursos.php');
    }

    if ($pedido === 'guardar') {
        $listaActual = ler_json('cursos.json');
        $resultado = validar_curso($_POST, $listaActual);
        $erros = $resultado['erros'];
        $dados = $resultado['dados'];
        $item = [
            'id' => $dados['id'],
            'nome' => $dados['nome'],
            'descricao' => $dados['descricao'],
            'titulos' => valor_texto($_POST, 'titulos'),
            'servicos' => $resultado['servicos_texto'],
        ];
        if ($erros === []) {
            $eraNovo = $dados['id'] === '';
            $estado = 'ok';
            $ok = alterar_json('cursos.json', static function (array $lista) use (&$dados, &$estado): array {
                if ($dados['id'] === '') {
                    $dados['id'] = id_unico($lista, slugificar($dados['nome']));
                    $lista[] = $dados;
                    return $lista;
                }
                foreach ($lista as $indice => $actual) {
                    if (is_array($actual) && (string) ($actual['id'] ?? '') === $dados['id']) {
                        $lista[$indice] = $dados;
                        return $lista;
                    }
                }
                $estado = 'ausente';
                return $lista;
            });
            if (!$ok) {
                $erros['formulario'] = 'Não foi possível guardar. Verifique a pasta dados/.';
            } elseif ($estado === 'ausente') {
                $erros['formulario'] = 'Curso não encontrado.';
            } else {
                flash($eraNovo ? 'Curso adicionado.' : 'Curso actualizado.');
                redirecionar('cursos.php');
            }
        }
        $accao = $item['id'] === '' ? 'adicionar' : 'editar';
    }
}

if ($accao === 'editar' && (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')) {
    $encontrado = encontrar_por_id(ler_json('cursos.json'), texto_get('id'));
    if ($encontrado === null) {
        flash('Curso não encontrado.');
        redirecionar('cursos.php');
    }
    $servicos = is_array($encontrado['servicos'] ?? null) ? $encontrado['servicos'] : [];
    $item = [
        'id' => (string) ($encontrado['id'] ?? ''),
        'nome' => (string) ($encontrado['nome'] ?? ''),
        'descricao' => (string) ($encontrado['descricao'] ?? ''),
        'titulos' => (string) ($encontrado['titulos'] ?? ''),
        'servicos' => implode(', ', array_map('strval', $servicos)),
    ];
}

$titulo = $accao === 'adicionar' ? 'Adicionar curso' : ($accao === 'editar' ? 'Editar curso' : 'Cursos');
$pagina = 'cursos';
$area = 'backoffice';
$lista = ler_json('cursos.json');

require RAIZ . '/includes/cabecalho.php';
?>
<?php if ($accao === 'listar'): ?>
  <div class="barra">
    <h1>Cursos</h1>
    <a class="botao" href="cursos.php?accao=adicionar">Adicionar</a>
  </div>
  <section class="seccao">
    <h2>Lista</h2>
    <?php if ($lista === []): ?>
      <p>Ainda não há cursos. Use Adicionar para criar o primeiro.</p>
    <?php else: ?>
      <div class="tabela-rolavel">
        <table>
          <caption>Cursos do acervo</caption>
          <thead>
            <tr>
              <th scope="col">Curso</th>
              <th scope="col">Títulos</th>
              <th scope="col">Acções</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lista as $curso): ?>
              <?php if (!is_array($curso)) { continue; } ?>
              <tr>
                <td><?= e((string) ($curso['nome'] ?? '')) ?></td>
                <td><?= e((string) ($curso['titulos'] ?? '')) ?></td>
                <td>
                  <div class="accoes">
                    <a class="botao botao-secundario" href="cursos.php?accao=editar&amp;id=<?= e((string) ($curso['id'] ?? '')) ?>">Editar</a>
                    <form method="post" action="cursos.php" data-confirmar="Remover este curso? Esta acção não pode ser anulada.">
                      <?= csrf_campo() ?>
                      <input type="hidden" name="accao" value="remover">
                      <input type="hidden" name="id" value="<?= e((string) ($curso['id'] ?? '')) ?>">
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
    <h1><?= $accao === 'editar' ? 'Editar curso' : 'Adicionar curso' ?></h1>
    <p>O curso passa a aparecer no acervo público e na lista do formulário de contacto.</p>
  </section>
  <section class="seccao">
    <h2>Dados</h2>
    <form class="formulario" method="post" action="cursos.php?accao=<?= e($accao) ?>">
      <?= csrf_campo() ?>
      <input type="hidden" name="accao" value="guardar">
      <input type="hidden" name="id" value="<?= e($item['id']) ?>">
      <?php resumo_erros($erros); ?>
      <?php
        campo('nome', 'Nome', $item['nome'], $erros, 'text', ['max' => 120]);
        campo('descricao', 'Descrição', $item['descricao'], $erros, 'textarea', ['max' => 1000, 'rows' => 5]);
        campo('titulos', 'Número de títulos', $item['titulos'], $erros, 'number');
        campo('servicos', 'Serviços, separados por vírgulas', $item['servicos'], $erros, 'text', ['max' => 360]);
      ?>
      <p class="accoes">
        <button type="submit" class="botao">Guardar</button>
        <a class="botao botao-secundario" href="cursos.php">Cancelar</a>
      </p>
    </form>
  </section>
<?php endif; ?>
<?php require RAIZ . '/includes/rodape.php'; ?>
