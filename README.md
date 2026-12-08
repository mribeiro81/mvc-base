# Estrutura MVC Base em PHP

Estrutura MVC base em PHP puro com autoload próprio, sem uso de frameworks nem Composer, desenvolvida com foco em estudo, organização de código e boas práticas de arquitetura.

## Objetivo

Este projeto foi criado exclusivamente para fins de estudo, com o objetivo de praticar os fundamentos da arquitetura Model-View-Controller (MVC) em PHP — compreendendo desde o roteamento de URLs amigáveis via .htaccess e o carregamento automático de classes até a separação de responsabilidades entre camadas e a construção de interfaces responsivas com Bootstrap 5. 

A proposta não é substituir o uso de frameworks (que continuam sendo a melhor escolha para o desenvolvimento de aplicações em PHP) nem o autoload do Composer, mas sim entender como esses mecanismos funcionam por baixo dos panos.

Alguns arquivos principais do projeto, como o Core/Router.php, contam com comentários explicativos para facilitar o entendimento.

---

## Tecnologias Utilizadas

- **PHP 8+** (sem frameworks externos)
- **Apache (`mod_rewrite`)** para URLs amigáveis
- **HTML5 & CSS3** (com variáveis CSS customizadas)
- **Bootstrap 5** para layout e componentes de interface

---

## Estrutura de Pastas

```text
mvc-base/
├── .gitignore
├── .htaccess
├── autoload.php
├── App/
│   ├── Controllers/
│   │   └── HomeController.php
│   │   └── NotFoundController.php
│   ├── Models/
│   │   └── Pessoa.php
│   └── Views/
│   │   └── template.php
│   │    └── template.php
├── Core/
│   ├── Core.php
│   ├── Controller.php
│   └── Database.php
└── public/
    ├── index.php
    └── assets/
        ├── css/
        │   └── style.css
        ├── js/
        │   └── script.js
        └── img/
