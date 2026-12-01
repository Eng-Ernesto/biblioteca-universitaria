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
    'mensagem' => '',
];
$erros = [];
$opcoesCursos = [];
foreach (nomes_cursos() as $nomeCurso) {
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
}

require __DIR__ . '/includes/cabecalho.php';
?>
  <section class="abertura">
    <p class="olho">Contactos</p>
    <h1>Inscrição e contacto</h1>
    <p>Biblioteca Central Universitária, Campus IMETRO. Email <a href="mailto:biblioteca@exemplo.ao">biblioteca@exemplo.ao</a>. Telefone <a href="tel:+244000000000">+244 000 000 000</a>.</p>
    <p>Use o formulário para reservar um livro, inscrever-se num evento ou deixar uma mensagem. Todos os campos são obrigatórios.</p>
  </section>
  <section class="seccao">
    <h2>Formulário</h2>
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
        campo('mensagem', 'Mensagem', $valores['mensagem'], $erros, 'textarea', ['max' => 1000, 'rows' => 6]);
      ?>
      <p class="accoes"><button type="submit" class="botao">Enviar pedido</button></p>
    </form>
  </section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
