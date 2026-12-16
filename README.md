# Estrutura MVC Base em PHP

Estrutura MVC base em PHP puro com autoload próprio, sem uso de frameworks nem Composer, desenvolvida com foco em estudo, organização de código e boas práticas de arquitetura.

Essa estrutura é parecida com estruturas utilizadas em sistemas legado desenvolvidos com PHP puro com os quais já trabalhei.

## Objetivo

Apesar de ser totalmente funcional, este projeto foi criado para fins de estudo, com o objetivo de praticar os fundamentos da arquitetura Model-View-Controller (MVC) em PHP — compreendendo desde o roteamento de URLs amigáveis via .htaccess e o carregamento automático de classes até a separação de responsabilidades entre camadas e a construção de interfaces responsivas com Bootstrap 5. 

A proposta não é substituir o uso de frameworks (que continuam sendo a melhor escolha para o desenvolvimento de aplicações em PHP) nem o autoload do Composer, mas sim entender como esses mecanismos funcionam por baixo dos panos.

Alguns arquivos principais do projeto, como o Core/Router.php, contam com comentários explicativos para facilitar o entendimento.

---

## Tecnologias Utilizadas

- **PHP 8+** (sem frameworks externos)
- **Apache (`mod_rewrite`)** para URLs amigáveis
- **HTML5 & CSS3** 
- **Bootstrap 5.3** via CDN

---

## Estrutura de Pastas

```text
mvc-base/
├── .env.example
├── .gitignore
├── .htaccess
├── .README.md
├── autoload.php
├── App/
│   ├── Controllers/
│   │   └── HomeController.php
│   │   └── NotFoundController.php
│   ├── Models/
│   │   └── Pessoa.php
│   └── Views/
│   │   └── template.php
│   │   └── index.php
├── config/
│   ├── Config.php
├── Core/
│   ├── Controller.php
│   ├── Router.php
│   └── UrlParser.php
├── DataBase/
│   └── Conexao.php
│   └── mvc_base.sql
└── public/
    ├── index.php
    └── assets/
        ├── css/
        │   └── style.css
        ├── js/
        │   └── scripts.js
        └── img/
```

## Banco de dados

Ao clonar o projeto, utilize o arquivo /DataBase/mvc_base.sql para criar o banco de dados em sua máquina.