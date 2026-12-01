<?php
declare(strict_types=1);

$reservada = ($area ?? 'publico') === 'backoffice' && !empty($_SESSION['autenticado']);
if ($reservada) {
    $itens = [
        'painel' => ['index.php', 'Painel'],
        'noticias' => ['noticias.php', 'Notícias'],
        'eventos' => ['eventos.php', 'Eventos'],
        'cursos' => ['cursos.php', 'Cursos'],
        'candidaturas' => ['candidaturas.php', 'Candidaturas'],
    ];
    $rotuloMenu = 'Área reservada';
} else {
    $itens = [
        'inicio' => ['index.php', 'Início'],
        'cursos' => ['cursos.php', 'Cursos e acervo'],
        'contactos' => ['contactos.php', 'Contactos'],
    ];
    $rotuloMenu = 'Principal';
}
?>
<nav class="menu" aria-label="<?= e($rotuloMenu) ?>">
  <div class="envolvente menu-barra">
    <?php if ($reservada): ?>
      <p class="menu-contexto">Área reservada</p>
    <?php endif; ?>
    <ul>
      <?php foreach ($itens as $chave => [$ficheiro, $rotulo]): ?>
        <?php
          $href = $reservada ? $ficheiro : url_publica($ficheiro);
          $activo = ($pagina ?? '') === $chave;
        ?>
        <li>
          <a href="<?= e($href) ?>"<?= $activo ? ' class="activo" aria-current="page"' : '' ?>><?= e($rotulo) ?></a>
        </li>
      <?php endforeach; ?>
      <?php if ($reservada): ?>
        <li><a href="logout.php">Sair</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
