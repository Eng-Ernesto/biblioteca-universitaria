# Biblioteca universitária — direcção do projecto
Projecto Final de Programação Web I (IMETRO), tema: Biblioteca universitária.
Entrega: pen drive, ZIP, até 01.12.2026. Defesa oral a partir de 07.12.2026.
Este pacote é só a direcção. O código (HTML, CSS, JS, PHP) é do grupo.

## Pastas a criar
```
biblioteca-universitaria/
  index.php
  cursos.php
  curso.php
  contactos.php
  css/estilo.css
  js/validacao.js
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
- index.php: boas-vindas, horário em <table>, notícias e eventos.
- cursos.php e curso.php?id=: acervo ou serviços por curso.
- contactos.php: formulário com <label> em cada campo, validação JS/jQuery, grava em dados/candidaturas.json.
- HTML5 semântico: header, nav, main, section, article, footer.
- includes/ partilhados.

## Visual (css/estilo.css)
- Fundo #f7f4ef, texto #1f2933, destaque #0f6e6b, acento #b45309.
- Títulos serifados (Source Serif ou Georgia), texto sans (Source Sans ou system-ui).
- Contraste alto; :focus-visible com contorno.
- Cabeçalho + menu; no telemóvel o menu empilha.
- Cartões em CSS Grid: 3 colunas, depois 2, no telemóvel 1.
- Mobile-first e media queries. Flexbox onde fizer sentido.
- Formulário: label por cima, erro em texto sob o campo, não só em cor.
- Backoffice sóbrio: tabela, Adicionar/Editar/Remover, confirmação ao remover.

## Backoffice PHP
- login.php com sessão. Restantes páginas exigem sessão.
- Notícias, eventos, cursos: listar, adicionar, editar, remover, em JSON. Sem MySQL.
- candidaturas.php: só leitura.

## Docker
Dockerfile:
FROM php:8.3-apache
COPY . /var/www/html/

docker-compose.yml:
services:
  web:
    build: .
    ports: ["8080:80"]
    volumes: [".:/var/www/html"]

Correr: docker compose up --build
Abrir: http://localhost:8080

## W3C e qualidade
Validar HTML e CSS em validator.w3c.org e jigsaw.w3c.org/css-validator. Sem erros críticos.
Testar ligações, Chrome/Firefox/Edge, teclado e contraste.

## Relatório PDF
Sitemap. Comprovativos W3C. Descrição funcional do backoffice.

## Pen
ZIP desta pasta. Nome do ZIP ou raiz da pen: Turma, Período, nome completo de cada estudante.
