</main>
<footer class="rodape">
  <div class="envolvente rodape-grelha">
    <div>
      <p class="rodape-nome">Biblioteca Central Universitária</p>
      <p>Campus IMETRO</p>
    </div>
    <div>
      <p class="rotulo">Horário</p>
      <p>Segunda a sexta, 08:00–20:00<br>Sábado, 08:00–13:00<br>Domingo, encerrada</p>
    </div>
    <div>
      <p class="rotulo">Contactos</p>
      <p>
        <a href="mailto:biblioteca@exemplo.ao">biblioteca@exemplo.ao</a><br>
        <a href="tel:+244000000000">+244 000 000 000</a>
      </p>
      <?php if (!empty($_SESSION['autenticado'])): ?>
        <p><a href="<?= e(url_backoffice('index.php')) ?>">Área reservada</a></p>
      <?php else: ?>
        <p><a href="<?= e(url_backoffice('login.php')) ?>">Área reservada</a></p>
      <?php endif; ?>
    </div>
  </div>
</footer>
<script src="<?= e(asset('js/jquery.min.js')) ?>"></script>
<script src="<?= e(asset('js/validacao.js')) ?>"></script>
</body>
</html>
