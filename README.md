# Estudos de desenvolvimento web

Exercícios e projetos menores dos meus estudos de PHP e front-end, junto com as anotações que fiz ao longo dos cursos. Os projetos maiores estão em repositórios próprios.

> Projetos desenvolvidos entre abril e julho de 2026, durante os cursos da Alura.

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

- [AluraPlay](https://github.com/mariaglx/aluraplay-mvc): gerenciador de vídeos com MVC e PSRs
- [Serenatto CRUD](https://github.com/mariaglx/serenatto-crud): CRUD de cardápio com relatório em PDF
- [ContaBanco](https://github.com/mariaglx/conta-banco): simulador de conta bancária
- [Insight Places](https://github.com/mariaglx/insight-places): banco MySQL com procedures, funções e views
- [Doguito](https://github.com/mariaglx/doguito-validacao-formulario): validação de formulário com JavaScript
- [Meteora](https://github.com/mariaglx/meteora) e [Serenatto](https://github.com/mariaglx/serenatto-landing-page): landing pages com Bootstrap

## Como rodar os projetos PHP

Os scripts de terminal rodam com `php arquivo.php`. Nas pastas com `composer.json`, instale as dependências antes:

```bash
composer install
```
