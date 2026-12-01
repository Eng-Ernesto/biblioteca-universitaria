<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

define('RAIZ', dirname(__DIR__));
define('PASTA_DADOS', RAIZ . '/dados');

function e(mixed $valor): string
{
    if (!is_scalar($valor)) {
        return '';
    }
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function em_backoffice(): bool
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    return str_contains($script, '/backoffice/');
}

function asset(string $caminho): string
{
    return (em_backoffice() ? '../' : '') . ltrim($caminho, '/');
}

function url_publica(string $pagina): string
{
    return (em_backoffice() ? '../' : '') . $pagina;
}

function url_backoffice(string $pagina): string
{
    return (em_backoffice() ? '' : 'backoffice/') . $pagina;
}

function redirecionar(string $destino): void
{
    header('Location: ' . $destino);
    exit;
}

function iniciar_sessao(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443');
    session_name('biblioteca');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function preparar(): void
{
    date_default_timezone_set(FUSO);
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: same-origin');
    header('Content-Type: text/html; charset=utf-8');
    if (em_backoffice()) {
        header('Cache-Control: no-store');
    }
    iniciar_sessao();
}

function exigir_sessao(): void
{
    if (empty($_SESSION['autenticado'])) {
        redirecionar('login.php');
    }
}

function terminar_sessao(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $parametros = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $parametros['path'] ?: '/',
            'domain' => $parametros['domain'] ?? '',
            'secure' => (bool) $parametros['secure'],
            'httponly' => (bool) $parametros['httponly'],
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();
    session_start();
    session_regenerate_id(true);
}

function flash(?string $mensagem = null): ?string
{
    if ($mensagem !== null) {
        $_SESSION['flash'] = $mensagem;
        return null;
    }
    if (!isset($_SESSION['flash']) || !is_string($_SESSION['flash'])) {
        return null;
    }
    $texto = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $texto;
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf']) || $_SESSION['csrf'] === '') {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function exigir_csrf(): void
{
    $enviado = $_POST['csrf'] ?? '';
    $guardado = $_SESSION['csrf'] ?? '';
    if (!is_string($enviado) || !is_string($guardado) || $guardado === '' || !hash_equals($guardado, $enviado)) {
        http_response_code(400);
        echo '<!DOCTYPE html><html lang="pt"><head><meta charset="utf-8"><title>Pedido recusado</title></head><body><p>Pedido recusado. Volte a abrir o formulário e tente de novo.</p></body></html>';
        exit;
    }
}

function comprimento(string $texto): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($texto, 'UTF-8');
    }
    return preg_match_all('/./u', $texto) ?: 0;
}

function limpar_linha(string $valor): string
{
    $valor = str_replace("\0", '', $valor);
    $valor = str_replace(["\r", "\n"], ' ', $valor);
    $valor = trim($valor);
    $limpo = preg_replace('/\s+/u', ' ', $valor);
    return $limpo ?? '';
}

function limpar_texto(string $valor): string
{
    $valor = str_replace("\0", '', $valor);
    $valor = str_replace("\r\n", "\n", $valor);
    $valor = str_replace("\r", "\n", $valor);
    return trim($valor);
}

function valor_texto(array $entrada, string $chave, bool $multilinha = false): string
{
    $valor = $entrada[$chave] ?? '';
    if (!is_string($valor)) {
        return '';
    }
    return $multilinha ? limpar_texto($valor) : limpar_linha($valor);
}

function texto_post(string $chave, bool $multilinha = false): string
{
    return valor_texto($_POST, $chave, $multilinha);
}

function texto_get(string $chave): string
{
    return valor_texto($_GET, $chave);
}

function ler_json(string $ficheiro): array
{
    if (!preg_match('/^(noticias|eventos|cursos|candidaturas)\.json$/', $ficheiro)) {
        return [];
    }
    $caminho = PASTA_DADOS . '/' . $ficheiro;
    if (!is_file($caminho)) {
        return [];
    }
    $raw = file_get_contents($caminho);
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $dados = json_decode($raw, true);
    return is_array($dados) ? $dados : [];
}

function alterar_json(string $ficheiro, callable $transformar): bool
{
    if (!preg_match('/^(noticias|eventos|cursos|candidaturas)\.json$/', $ficheiro)) {
        return false;
    }
    $caminho = PASTA_DADOS . '/' . $ficheiro;
    $fp = fopen($caminho, 'c+');
    if ($fp === false) {
        return false;
    }
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }
    $raw = stream_get_contents($fp);
    $dados = json_decode($raw === false || trim((string) $raw) === '' ? '[]' : (string) $raw, true);
    if (!is_array($dados)) {
        $dados = [];
    }
    $novos = $transformar($dados);
    if (!is_array($novos)) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }
    $json = json_encode(array_values($novos), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }
    rewind($fp);
    ftruncate($fp, 0);
    $escrito = fwrite($fp, $json . "\n");
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $escrito !== false;
}

function novo_id(array $lista): string
{
    $maximo = 0;
    foreach ($lista as $item) {
        if (!is_array($item)) {
            continue;
        }
        $id = (string) ($item['id'] ?? '');
        if (preg_match('/^\d+$/', $id)) {
            $maximo = max($maximo, (int) $id);
        }
    }
    return (string) ($maximo + 1);
}

function encontrar_por_id(array $lista, string $id): ?array
{
    foreach ($lista as $item) {
        if (is_array($item) && (string) ($item['id'] ?? '') === $id) {
            return $item;
        }
    }
    return null;
}

function ordenar_por_data(array $lista, bool $descendente = true): array
{
    usort($lista, static function ($a, $b) use ($descendente): int {
        $da = (is_array($a) ? (string) ($a['data'] ?? '') : '') . ' ' . (is_array($a) ? (string) ($a['hora'] ?? '') : '');
        $db = (is_array($b) ? (string) ($b['data'] ?? '') : '') . ' ' . (is_array($b) ? (string) ($b['hora'] ?? '') : '');
        $comparacao = strcmp($da, $db);
        return $descendente ? -$comparacao : $comparacao;
    });
    return $lista;
}

function formatar_data(string $iso): string
{
    $data = DateTime::createFromFormat('!Y-m-d', $iso);
    if ($data instanceof DateTime && $data->format('Y-m-d') === $iso) {
        return $data->format('d.m.Y');
    }
    return $iso;
}

function estado_biblioteca(?DateTimeImmutable $agora = null): array
{
    $agora = $agora ?? new DateTimeImmutable('now');
    $dia = (int) $agora->format('N');
    $minutos = ((int) $agora->format('G') * 60) + (int) $agora->format('i');
    if ($dia === 7) {
        return ['aberta' => false, 'rotulo' => 'Encerrada', 'horas' => 'Encerrada'];
    }
    if ($dia === 6) {
        $abre = 8 * 60;
        $fecha = 13 * 60;
        $horas = '08:00–13:00';
    } else {
        $abre = 8 * 60;
        $fecha = 20 * 60;
        $horas = '08:00–20:00';
    }
    $aberta = $minutos >= $abre && $minutos < $fecha;
    return [
        'aberta' => $aberta,
        'rotulo' => $aberta ? 'Aberta agora' : 'Encerrada',
        'horas' => $horas,
    ];
}

function texto_reserva(string $curso): string
{
    $texto = 'Pedido de reserva';
    if ($curso !== '') {
        $texto .= ' para ' . $curso;
    }
    return $texto . '. Confirme os dados e indique o livro, se já souber qual é.';
}

function formatar_momento(string $iso): string
{
    try {
        $data = new DateTimeImmutable($iso);
    } catch (Exception) {
        return $iso;
    }
    return $data->setTimezone(new DateTimeZone(FUSO))->format('d.m.Y H:i');
}

function data_valida(string $data): bool
{
    $objecto = DateTime::createFromFormat('!Y-m-d', $data);
    return $objecto instanceof DateTime && $objecto->format('Y-m-d') === $data;
}

function hora_valida(string $hora): bool
{
    return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $hora) === 1;
}

function tipos_pedido(): array
{
    return [
        'reserva' => 'Reserva de livro',
        'evento' => 'Inscrição em evento',
        'contacto' => 'Contacto',
    ];
}

function rotulo_tipo(string $tipo): string
{
    $tipos = tipos_pedido();
    return $tipos[$tipo] ?? $tipo;
}

function nomes_cursos(): array
{
    $nomes = [];
    foreach (ler_json('cursos.json') as $curso) {
        if (is_array($curso) && isset($curso['nome']) && is_string($curso['nome']) && $curso['nome'] !== '') {
            $nomes[] = $curso['nome'];
        }
    }
    return $nomes;
}

function slugificar(string $texto): string
{
    $mapa = [
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
        'Á' => 'a', 'À' => 'a', 'Â' => 'a', 'Ã' => 'a', 'Ä' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'É' => 'e', 'È' => 'e', 'Ê' => 'e', 'Ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'Í' => 'i', 'Ì' => 'i', 'Î' => 'i', 'Ï' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'Ó' => 'o', 'Ò' => 'o', 'Ô' => 'o', 'Õ' => 'o', 'Ö' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'Ú' => 'u', 'Ù' => 'u', 'Û' => 'u', 'Ü' => 'u',
        'ç' => 'c', 'Ç' => 'c', 'ñ' => 'n', 'Ñ' => 'n',
    ];
    $texto = strtr($texto, $mapa);
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto) ?? '';
    $texto = trim($texto, '-');
    return $texto !== '' ? $texto : 'curso';
}

function id_unico(array $lista, string $base): string
{
    $ids = [];
    foreach ($lista as $item) {
        if (is_array($item)) {
            $ids[] = (string) ($item['id'] ?? '');
        }
    }
    $id = $base;
    $numero = 2;
    while (in_array($id, $ids, true)) {
        $id = $base . '-' . $numero;
        $numero++;
    }
    return $id;
}

function lista_servicos(string $texto): array
{
    $partes = preg_split('/\s*,\s*/', $texto) ?: [];
    $saida = [];
    foreach ($partes as $parte) {
        $parte = limpar_linha((string) $parte);
        if ($parte !== '' && !in_array($parte, $saida, true)) {
            $saida[] = $parte;
        }
    }
    return $saida;
}

function telefone_valido(string $telefone): bool
{
    if (preg_match('/^\+?[0-9][0-9 \-]{7,20}$/', $telefone) !== 1) {
        return false;
    }
    $digitos = preg_replace('/\D/', '', $telefone) ?? '';
    $quantidade = strlen($digitos);
    return $quantidade >= 9 && $quantidade <= 15;
}

function validar_candidatura(array $entrada, array $nomesCursos): array
{
    $erros = [];
    $nome = valor_texto($entrada, 'nome');
    $numero = valor_texto($entrada, 'numero');
    $email = valor_texto($entrada, 'email');
    $telefone = valor_texto($entrada, 'telefone');
    $curso = valor_texto($entrada, 'curso');
    $tipo = valor_texto($entrada, 'tipo');
    $livro = valor_texto($entrada, 'livro');
    $mensagem = valor_texto($entrada, 'mensagem', true);

    if (comprimento($nome) < 3) {
        $erros['nome'] = 'Indique o nome completo (pelo menos 3 caracteres).';
    } elseif (comprimento($nome) > 120) {
        $erros['nome'] = 'O nome pode ter no máximo 120 caracteres.';
    } elseif (preg_match("/^[\\p{L}\\s'.-]+$/u", $nome) !== 1) {
        $erros['nome'] = 'Use letras no nome. Pode incluir espaços, apóstrofo ou hífen.';
    }

    if (preg_match('/^[A-Za-z0-9\/-]{4,20}$/', $numero) !== 1) {
        $erros['numero'] = 'O número de estudante deve ter 4 a 20 letras ou dígitos.';
    }

    if (comprimento($email) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erros['email'] = 'Indique um email válido.';
    }

    if (!telefone_valido($telefone)) {
        $erros['telefone'] = 'Indique um telefone com o indicativo, por exemplo +244 923 000 000.';
    }

    if (!in_array($curso, $nomesCursos, true)) {
        $erros['curso'] = 'Escolha um curso da lista.';
    }

    if (!isset(tipos_pedido()[$tipo])) {
        $erros['tipo'] = 'Escolha o tipo de pedido.';
    }

    if ($tipo !== 'reserva') {
        $livro = '';
    } elseif ($livro !== '' && comprimento($livro) < 3) {
        $erros['livro'] = 'Se indicar o livro, escreva pelo menos o título (3 caracteres).';
    } elseif (comprimento($livro) > 160) {
        $erros['livro'] = 'O título pode ter no máximo 160 caracteres.';
    }

    if (comprimento($mensagem) < 10) {
        $erros['mensagem'] = 'Escreva a mensagem (pelo menos 10 caracteres).';
    } elseif (comprimento($mensagem) > 1000) {
        $erros['mensagem'] = 'A mensagem pode ter no máximo 1000 caracteres.';
    }

    return [
        'erros' => $erros,
        'dados' => [
            'nome' => $nome,
            'numero' => $numero,
            'email' => $email,
            'telefone' => $telefone,
            'curso' => $curso,
            'tipo' => $tipo,
            'livro' => $livro,
            'mensagem' => $mensagem,
        ],
    ];
}

function validar_noticia(array $entrada): array
{
    $erros = [];
    $id = valor_texto($entrada, 'id');
    $titulo = valor_texto($entrada, 'titulo');
    $data = valor_texto($entrada, 'data');
    $resumo = valor_texto($entrada, 'resumo', true);

    if ($id !== '' && preg_match('/^\d+$/', $id) !== 1) {
        $erros['formulario'] = 'Identificador inválido.';
    }
    if (comprimento($titulo) < 3) {
        $erros['titulo'] = 'Indique o título (pelo menos 3 caracteres).';
    } elseif (comprimento($titulo) > 140) {
        $erros['titulo'] = 'O título pode ter no máximo 140 caracteres.';
    }
    if (!data_valida($data)) {
        $erros['data'] = 'Indique uma data válida.';
    }
    if (comprimento($resumo) < 10) {
        $erros['resumo'] = 'Escreva o resumo (pelo menos 10 caracteres).';
    } elseif (comprimento($resumo) > 500) {
        $erros['resumo'] = 'O resumo pode ter no máximo 500 caracteres.';
    }

    return [
        'erros' => $erros,
        'dados' => ['id' => $id, 'titulo' => $titulo, 'data' => $data, 'resumo' => $resumo],
    ];
}

function validar_evento(array $entrada): array
{
    $erros = [];
    $id = valor_texto($entrada, 'id');
    $titulo = valor_texto($entrada, 'titulo');
    $data = valor_texto($entrada, 'data');
    $hora = valor_texto($entrada, 'hora');
    $local = valor_texto($entrada, 'local');
    $descricao = valor_texto($entrada, 'descricao', true);

    if ($id !== '' && preg_match('/^\d+$/', $id) !== 1) {
        $erros['formulario'] = 'Identificador inválido.';
    }
    if (comprimento($titulo) < 3) {
        $erros['titulo'] = 'Indique o título (pelo menos 3 caracteres).';
    } elseif (comprimento($titulo) > 140) {
        $erros['titulo'] = 'O título pode ter no máximo 140 caracteres.';
    }
    if (!data_valida($data)) {
        $erros['data'] = 'Indique uma data válida.';
    }
    if (!hora_valida($hora)) {
        $erros['hora'] = 'Indique a hora no formato HH:MM.';
    }
    if (comprimento($local) < 2) {
        $erros['local'] = 'Indique o local.';
    } elseif (comprimento($local) > 80) {
        $erros['local'] = 'O local pode ter no máximo 80 caracteres.';
    }
    if (comprimento($descricao) < 10) {
        $erros['descricao'] = 'Escreva a descrição (pelo menos 10 caracteres).';
    } elseif (comprimento($descricao) > 1000) {
        $erros['descricao'] = 'A descrição pode ter no máximo 1000 caracteres.';
    }

    return [
        'erros' => $erros,
        'dados' => [
            'id' => $id,
            'titulo' => $titulo,
            'data' => $data,
            'hora' => $hora,
            'local' => $local,
            'descricao' => $descricao,
        ],
    ];
}

function validar_curso(array $entrada, array $lista): array
{
    $erros = [];
    $id = valor_texto($entrada, 'id');
    $nome = valor_texto($entrada, 'nome');
    $descricao = valor_texto($entrada, 'descricao', true);
    $titulos = valor_texto($entrada, 'titulos');
    $servicosTexto = valor_texto($entrada, 'servicos');
    $servicos = lista_servicos($servicosTexto);

    if ($id !== '' && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $id) !== 1) {
        $erros['formulario'] = 'Identificador inválido.';
    }
    if (comprimento($nome) < 3) {
        $erros['nome'] = 'Indique o nome do curso (pelo menos 3 caracteres).';
    } elseif (comprimento($nome) > 120) {
        $erros['nome'] = 'O nome pode ter no máximo 120 caracteres.';
    }
    if (comprimento($descricao) < 10) {
        $erros['descricao'] = 'Escreva a descrição (pelo menos 10 caracteres).';
    } elseif (comprimento($descricao) > 1000) {
        $erros['descricao'] = 'A descrição pode ter no máximo 1000 caracteres.';
    }
    if (preg_match('/^\d{1,6}$/', $titulos) !== 1) {
        $erros['titulos'] = 'Indique o número de títulos, de 0 a 999999.';
    }
    if ($servicos === []) {
        $erros['servicos'] = 'Indique pelo menos um serviço, separado por vírgulas.';
    } elseif (count($servicos) > 8) {
        $erros['servicos'] = 'Indique no máximo 8 serviços.';
    } else {
        foreach ($servicos as $servico) {
            if (comprimento($servico) > 40) {
                $erros['servicos'] = 'Cada serviço pode ter no máximo 40 caracteres.';
                break;
            }
        }
    }

    if (!isset($erros['nome'])) {
        foreach ($lista as $curso) {
            if (!is_array($curso)) {
                continue;
            }
            if ((string) ($curso['id'] ?? '') === $id) {
                continue;
            }
            if (limpar_linha((string) ($curso['nome'] ?? '')) === $nome) {
                $erros['nome'] = 'Já existe um curso com este nome.';
                break;
            }
        }
    }

    return [
        'erros' => $erros,
        'dados' => [
            'id' => $id,
            'nome' => $nome,
            'descricao' => $descricao,
            'titulos' => $titulos === '' ? 0 : (int) $titulos,
            'servicos' => $servicos,
        ],
        'servicos_texto' => $servicosTexto,
    ];
}

function resumo_erros(array $erros): void
{
    $mensagens = [];
    foreach ($erros as $mensagem) {
        if (is_string($mensagem) && $mensagem !== '') {
            $mensagens[] = $mensagem;
        }
    }
    if ($mensagens === []) {
        return;
    }
    echo '<div class="resumo-erros" role="alert" tabindex="-1"><p>Há campos por corrigir:</p><ul>';
    foreach ($mensagens as $mensagem) {
        echo '<li>' . e($mensagem) . '</li>';
    }
    echo '</ul></div>';
}

function campo(string $id, string $rotulo, string $valor, array $erros, string $tipo = 'text', array $opcoes = []): void
{
    $erro = isset($erros[$id]) && is_string($erros[$id]) ? $erros[$id] : '';
    $classe = 'campo' . ($erro !== '' ? ' invalido' : '');
    $invalido = $erro !== '' ? ' aria-invalid="true"' : '';
    $maximo = (int) ($opcoes['max'] ?? 140);
    echo '<div class="' . $classe . '">';
    echo '<label for="' . e($id) . '">' . e($rotulo) . '</label>';
    if ($tipo === 'textarea') {
        $linhas = (int) ($opcoes['rows'] ?? 5);
        echo '<textarea id="' . e($id) . '" name="' . e($id) . '" maxlength="' . $maximo . '" rows="' . $linhas . '" aria-required="true" aria-describedby="erro-' . e($id) . '"' . $invalido . '>' . e($valor) . '</textarea>';
    } elseif ($tipo === 'select') {
        echo '<select id="' . e($id) . '" name="' . e($id) . '" aria-required="true" aria-describedby="erro-' . e($id) . '"' . $invalido . '>';
        echo '<option value="">Escolher</option>';
        foreach ($opcoes['opcoes'] ?? [] as $chave => $texto) {
            $seleccionado = (string) $chave === $valor ? ' selected' : '';
            echo '<option value="' . e((string) $chave) . '"' . $seleccionado . '>' . e((string) $texto) . '</option>';
        }
        echo '</select>';
    } else {
        $extra = '';
        $maximoHtml = '';
        if ($id === 'nome') {
            $extra = ' autocomplete="name"';
        } elseif ($tipo === 'email') {
            $extra = ' autocomplete="email" autocapitalize="none" spellcheck="false"';
        } elseif ($tipo === 'tel') {
            $extra = ' autocomplete="tel"';
        } elseif ($tipo === 'number') {
            $extra = ' inputmode="numeric" min="0" max="999999" step="1"';
        }
        if (in_array($tipo, ['text', 'email', 'tel', 'password'], true)) {
            $maximoHtml = ' maxlength="' . $maximo . '"';
        }
        echo '<input type="' . e($tipo) . '" id="' . e($id) . '" name="' . e($id) . '" value="' . e($valor) . '"' . $maximoHtml . ' aria-required="true" aria-describedby="erro-' . e($id) . '"' . $invalido . $extra . '>';
    }
    echo '<p class="erro" id="erro-' . e($id) . '"' . ($erro === '' ? ' hidden' : '') . '>' . e($erro) . '</p>';
    echo '</div>';
}

if (PHP_SAPI !== 'cli') {
    preparar();
}
