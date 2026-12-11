# Estudos de desenvolvimento web

Exercícios e projetos menores dos meus estudos de PHP e front-end, junto com as anotações que fiz ao longo dos cursos. Os projetos maiores estão em repositórios próprios.

> Projetos desenvolvidos durante os cursos da Alura.

## PHP

| Pasta | O que é |
| --- | --- |
| [`php/contato-inicial`](php/contato-inicial) | primeiros scripts: variáveis, condicionais, laços, funções e as primeiras classes |
| [`php/screen-match`](php/screen-match) | catálogo de filmes e séries no terminal, com herança, interfaces, traits, enums, exceções e leitura e escrita de JSON |
| [`php/pdo-alunos`](php/pdo-alunos) | cadastro de alunos, turmas e telefones com PDO e SQLite, organizado em camadas de domínio e infraestrutura com o padrão Repository |
| [`php/composer-buscador`](php/composer-buscador) | buscador de cursos que lê o site da Alura com Guzzle e DomCrawler, com testes no PHPUnit, PHP_CodeSniffer (PSR-12) e Phan. O pacote foi publicado no Packagist |
| [`php/anotacoes.md`](php/anotacoes.md) | anotações de PHP |

## Front-end

| Pasta | O que é |
| --- | --- |
| [`front-end/alura-books`](front-end/alura-books) | página de livraria em HTML e CSS, feita primeiro para celular e adaptada para tablet e desktop, com carrossel Swiper |
| [`front-end/anotacoes.md`](front-end/anotacoes.md) | anotações de HTML, CSS, JavaScript e Bootstrap |

![Página da Alura Books no celular](docs/alura-books.png)

## Outros repositórios

- AluraPlay: gerenciador de vídeos com MVC e PSRs (`aluraplay-mvc-php`)
- Serenatto: CRUD de cardápio com relatório em PDF (`serenatto-crud-php`)
- ContaBanco: simulador de conta bancária (`conta-banco-php`)
- Insight Places: banco MySQL com procedures, funções e views (`insight-places-sql`)
- Doguito: validação de formulário com JavaScript (`doguito-validacao-formulario`)
- Meteora e Serenatto: landing pages com Bootstrap (`meteora-bootstrap` e `serenatto-landing-page`)

## Como rodar os projetos PHP

Os scripts de terminal rodam com `php arquivo.php`. Nas pastas com `composer.json`, instale as dependências antes:

```bash
composer install
```
