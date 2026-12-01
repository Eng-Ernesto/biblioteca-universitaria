# Biblioteca universitária — direcção do projecto
Projecto Final de Programação Web I (IMETRO), tema: Biblioteca universitária.
Entrega: pen drive, ZIP, até 01.12.2026. Defesa oral a partir de 07.12.2026.
Este pacote é só a direcção. O código (HTML, CSS, JS/jQuery, PHP) é do grupo.

## Decisão do grupo (01.12.2026)
Seguimos o enunciado do professor. Não é obrigatório MVC nem MySQL.

- Tema: Biblioteca universitária (não «Portal Académico» genérico).
- Dados: ficheiros JSON em `dados/`. Sem MySQL e sem PDO.
- PHP simples com `includes/`. Sem MVC, Router nem Controllers.
- Validação do formulário com JavaScript/jQuery, e de novo no servidor em PHP.
- Docker só para correr na máquina local.
- Um rascunho de relatório com Portal Académico + MVC + MySQL não é a versão a entregar, a menos que seja reescrito para biblioteca + JSON + jQuery + tabela de horários + comprovativos W3C reais.

Outros ficheiros: `arquitetura.md`, `conteudo.md`, `indice-relatorio.md`, `checklist-pen.md`, `Dockerfile.exemplo`, `docker-compose.exemplo.yml`.

## O que o professor pede (obrigatório)
1. Pelo menos 3 páginas públicas: início, cursos/detalhes, contactos/inscrições.
2. HTML5 semântico: `header`, `nav`, `main`, `section`, `article`, `footer`.
3. Tabelas semânticas para horários. Formulários com `<label>` associado a cada campo.
4. CSS3 externo, Flexbox e CSS Grid, mobile-first com media queries.
5. Validação dinâmica no cliente com JavaScript/jQuery e mensagens de erro acessíveis.
6. Backoffice em PHP, área restrita, controlo de acesso.
7. Ver as candidaturas feitas no portal.
8. Adicionar, editar e remover notícias, eventos e cursos.
9. HTML e CSS validados no W3C, sem erros críticos.
10. Testes de navegador, verificação de ligações, acessibilidade (foco visível e contraste).

## Pastas a criar
```
biblioteca-universitaria/
  index.php
  cursos.php
  curso.php
  contactos.php
  css/estilo.css
  js/validacao.js
  js/jquery.min.js          (ou CDN, e cópia local na pen)
  imagens/
  dados/noticias.json eventos.json cursos.json candidaturas.json
  includes/cabecalho.php menu.php rodape.php
  backoffice/login.php logout.php index.php noticias.php eventos.php cursos.php candidaturas.php
  Dockerfile
  docker-compose.yml
  README.md
  relatorio.pdf
```

## Portal público
- index.php: boas-vindas, horário em `<table>`, notícias e eventos lidos dos JSON.
- cursos.php e curso.php?id=: acervo ou serviços por curso.
- contactos.php: formulário com `<label>` em cada campo, validação JS/jQuery, o PHP valida outra vez e acrescenta a dados/candidaturas.json.
- includes/ partilhados.

## Visual (css/estilo.css)
- Fundo #f7f4ef, texto #1f2933, destaque #0f6e6b, acento #b45309.
- Títulos serifados (Source Serif ou Georgia), texto sans (Source Sans ou system-ui).
- Contraste alto; `:focus-visible` com contorno.
- Cabeçalho + menu; no telemóvel o menu empilha.
- Cartões em CSS Grid: 3 colunas, depois 2, no telemóvel 1.
- Mobile-first e media queries. Flexbox onde fizer sentido.
- Formulário: label por cima, erro em texto sob o campo, não só em cor.
- Backoffice sóbrio: tabela, Adicionar/Editar/Remover, confirmação ao remover.

## Backoffice PHP
- login.php com sessão. As restantes páginas exigem sessão.
- Notícias, eventos e cursos: listar, adicionar, editar, remover, nos JSON. Sem MySQL.
- candidaturas.php: só leitura.
- Utilizador e senha de teste, escolhidos pelo grupo. Não usar uma senha real, e não a pôr no relatório se o repositório for público.

## Docker
Dockerfile:
```
FROM php:8.3-apache
COPY . /var/www/html/
```

docker-compose.yml:
```
services:
  web:
    build: .
    ports: ["8080:80"]
    volumes: [".:/var/www/html"]
```

Correr: `docker compose up --build`
Abrir: http://localhost:8080

A pasta `dados/` precisa de permissão de escrita pelo Apache. Se a gravação falhar, ajustar permissões dessa pasta.

## W3C e qualidade
Validar HTML e CSS em validator.w3.org e jigsaw.w3.org/css-validator. Sem erros críticos. Guardar as capturas para o relatório.
Testar ligações, Chrome/Firefox/Edge, teclado e contraste. Não escrever no relatório que está validado sem os comprovativos.

## Relatório PDF
Ver `indice-relatorio.md`. Obrigatório: sitemap (`arquitetura.md`), comprovativos W3C, descrição funcional do backoffice.
Capa com turma, período e nome completo de cada estudante.

## Pen
ZIP desta pasta, com `css/`, `js/`, `imagens/` e as `.php` do portal e do backoffice, mais o `relatorio.pdf`.
Nome do ZIP ou raiz da pen: Turma, Período, nome completo de cada estudante.

## Como executar
Na pasta do projecto:

```
docker compose up --build
```

Abrir http://localhost:8080

O contentor dá permissão de escrita à pasta `dados/` ao arrancar. Sem Docker, com PHP 8.3:

```
php -S localhost:8080
```

Credenciais de demonstração do backoffice, também visíveis em `backoffice/login.php`: utilizador `biblioteca`, senha `Estudo2026`. Não são uma senha real. Não as copiar para o `relatorio.pdf` enquanto o repositório for público.

Antes de gravar a pen, preencher na capa do relatório a turma, o período e o nome completo de cada estudante, e dar ao ZIP esse mesmo nome.
