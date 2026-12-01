# Arquitectura de informação — Biblioteca universitária

## Sitemap
```
Portal público
├── Início (index.php)
│     ├── Boas-vindas
│     ├── Horário (tabela)
│     ├── Últimas notícias
│     └── Próximos eventos
├── Cursos / Acervo (cursos.php)
│     └── Detalhe do curso (curso.php?id=)
├── Contactos / Inscrições (contactos.php)
│     └── Formulário → candidaturas.json
└── Rodapé (morada, horário, contactos)

Backoffice (sessão obrigatória)
├── Entrar (login.php) / Sair (logout.php)
├── Painel (backoffice/index.php)
├── Notícias (listar, adicionar, editar, remover)
├── Eventos (listar, adicionar, editar, remover)
├── Cursos (listar, adicionar, editar, remover)
└── Candidaturas (só leitura)
```

## Camadas
1. Apresentação: HTML5 semântico + css/estilo.css + js/validacao.js.
2. Servidor: PHP (páginas públicas e backoffice), sessão para o acesso restrito.
3. Dados: ficheiros JSON em dados/. Sem MySQL.

## Fluxo
Visitante preenche o formulário (validação no cliente) → PHP valida outra vez no servidor
→ acrescenta a dados/candidaturas.json → o administrador vê em backoffice/candidaturas.php.
O administrador gere notícias, eventos e cursos → os JSON actualizam → o portal público lê esses JSON.

## Pastas (entrega)
css/, js/, imagens/, páginas .php do frontend e do backoffice, includes/, dados/.
