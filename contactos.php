<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/funcoes.php';

$titulo = 'Contactos';
$pagina = 'contactos';
$valores = [
    'nome' => '',
    'numero' => '',
    'email' => '',
    'telefone' => '',
    'curso' => '',
    'tipo' => '',
    'livro' => '',
    'mensagem' => '',
];
$erros = [];
$nomes = nomes_cursos();
$opcoesCursos = [];
foreach ($nomes as $nomeCurso) {
    $opcoesCursos[$nomeCurso] = $nomeCurso;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    exigir_csrf();
    $resultado = validar_candidatura($_POST, nomes_cursos());
    $erros = $resultado['erros'];
    $valores = $resultado['dados'];
    if ($erros === []) {
        $registo = $valores;
        $registo['criado_em'] = (new DateTimeImmutable('now'))->format(DateTimeInterface::ATOM);
        $ok = alterar_json('candidaturas.json', static function (array $lista) use ($registo): array {
            $registo['id'] = novo_id($lista);
            $lista[] = $registo;
            return $lista;
        });
        if ($ok) {
            flash('Pedido registado. A biblioteca responde pelo contacto indicado.');
            redirecionar('contactos.php');
        }
        $erros['formulario'] = 'Não foi possível guardar o pedido. Tente de novo dentro de momentos.';
    }
} else {
    $tipoPedido = texto_get('tipo');
    if (isset(tipos_pedido()[$tipoPedido])) {
        $valores['tipo'] = $tipoPedido;
    }
    $cursoPedido = texto_get('curso');
    if (in_array($cursoPedido, $nomes, true)) {
        $valores['curso'] = $cursoPedido;
    }
}

require __DIR__ . '/includes/cabecalho.php';
?>
  <section class="abertura">
    <p class="olho">Contactos</p>
    <h1>Inscrição e contacto</h1>
    <p>Use o formulário para reservar um livro, inscrever-se num evento ou deixar uma mensagem.</p>
    <div class="contactos-rapidos">
      <div>
        <p class="rotulo">Email</p>
        <p><a href="mailto:biblioteca@exemplo.ao">biblioteca@exemplo.ao</a></p>
      </div>
      <div>
        <p class="rotulo">Telefone</p>
        <p><a href="tel:+244000000000">+244 000 000 000</a></p>
      </div>
    </div>
  </section>
  <section class="seccao">
    <h2>Formulário</h2>
    <p class="nota-pedido" id="nota-pedido"<?= $valores['tipo'] === 'reserva' ? '' : ' hidden' ?>>
      <span id="nota-pedido-texto"><?= e(texto_reserva($valores['curso'])) ?></span>
    </p>
    <p>Todos os campos são obrigatórios, excepto os marcados como opcionais.</p>
    <noscript>
      <p class="aviso">Active o JavaScript para ver os erros antes de enviar. O pedido continua a ser validado no servidor.</p>
    </noscript>
    <form id="formulario-contacto" class="formulario" method="post" action="contactos.php" novalidate>
      <?= csrf_campo() ?>
      <div id="zona-erros"><?php resumo_erros($erros); ?></div>
      <?php
        campo('nome', 'Nome completo', $valores['nome'], $erros, 'text', ['max' => 120]);
        campo('numero', 'Número de estudante', $valores['numero'], $erros, 'text', ['max' => 20]);
        campo('email', 'Email', $valores['email'], $erros, 'email', ['max' => 120]);
        campo('telefone', 'Telefone', $valores['telefone'], $erros, 'tel', ['max' => 22]);
        campo('curso', 'Curso', $valores['curso'], $erros, 'select', ['opcoes' => $opcoesCursos]);
        campo('tipo', 'Tipo de pedido', $valores['tipo'], $erros, 'select', ['opcoes' => tipos_pedido()]);
      ?>
      <?php $erroLivro = isset($erros['livro']) && is_string($erros['livro']) ? $erros['livro'] : ''; ?>
      <div class="campo<?= $erroLivro !== '' ? ' invalido' : '' ?>" id="campo-livro"<?= $valores['tipo'] === 'reserva' ? '' : ' hidden' ?>>
        <label for="livro">Título e autor do livro <span class="opcional">(opcional)</span></label>
        <p class="dica" id="dica-livro">Para reservas. Por exemplo: Introdução à Programação Web, J. Silva.</p>
        <input id="livro" name="livro" type="text" value="<?= e($valores['livro']) ?>" maxlength="160" aria-describedby="dica-livro erro-livro"<?= $erroLivro !== '' ? ' aria-invalid="true"' : '' ?>>
        <p class="erro" id="erro-livro"<?= $erroLivro === '' ? ' hidden' : '' ?>><?= e($erroLivro) ?></p>
      </div>
      <?php campo('mensagem', 'Mensagem', $valores['mensagem'], $erros, 'textarea', ['max' => 1000, 'rows' => 6]); ?>
      <p class="accoes"><button type="submit" class="botao">Enviar pedido</button></p>
    </form>
  </section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
