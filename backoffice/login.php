<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/funcoes.php';

if (!empty($_SESSION['autenticado'])) {
    redirecionar('index.php');
}

$titulo = 'Entrar';
$pagina = 'entrar';
$erro = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    exigir_csrf();
    $utilizador = texto_post('utilizador');
    $senha = $_POST['senha'] ?? '';
    if (!is_string($senha)) {
        $senha = '';
    }
    if ($utilizador === '' || $senha === '') {
        $erro = 'Preencha o utilizador e a senha.';
    } else {
        $senhaOk = password_verify($senha, AUTH_SENHA_HASH);
        $utilizadorOk = hash_equals(AUTH_UTILIZADOR, $utilizador);
        if ($utilizadorOk && $senhaOk) {
            session_regenerate_id(true);
            $_SESSION['autenticado'] = true;
            $_SESSION['utilizador'] = AUTH_UTILIZADOR;
            redirecionar('index.php');
        }
        $erro = 'Utilizador ou senha incorrectos.';
    }
}

require RAIZ . '/includes/cabecalho.php';
?>
  <section class="abertura">
    <p class="olho">Área reservada</p>
    <h1>Entrar</h1>
    <p>Esta área é da equipa da biblioteca. A senha de teste não é uma senha real.</p>
  </section>
  <section class="seccao">
    <h2>Credenciais</h2>
    <?php if ($erro !== ''): ?>
      <p class="resumo-erros" role="alert"><?= e($erro) ?></p>
    <?php endif; ?>
    <form class="formulario" method="post" action="login.php">
      <?= csrf_campo() ?>
      <div class="campo">
        <label for="utilizador">Utilizador</label>
        <input id="utilizador" name="utilizador" type="text" autocomplete="username" maxlength="40" required value="<?= e(texto_post('utilizador')) ?>">
      </div>
      <div class="campo">
        <label for="senha">Senha</label>
        <input id="senha" name="senha" type="password" autocomplete="current-password" maxlength="80" required>
      </div>
      <p class="nota">Demonstração: utilizador <code>biblioteca</code>, senha <code>Estudo2026</code>.</p>
      <p class="accoes"><button type="submit" class="botao">Entrar</button></p>
    </form>
  </section>
<?php require RAIZ . '/includes/rodape.php'; ?>
