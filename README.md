# Valhalla Backend

Backend desenvolvido em Laravel para dar suporte ao aplicativo mobile do projeto Valhalla, um SaaS em desenvolvimento para gerenciamento de barbearias.

O sistema é responsável por lidar com regras de negócio, persistência de dados e comunicação com o frontend em React Native.

## Funcionalidades (em desenvolvimento)
- API REST
- Estrutura de autenticação
- Modelagem de dados
- Regras de negócio
- Integração com frontend mobile

## Tecnologias Utilizadas
- PHP
- Laravel
- PostgreSQL (planejado)
- API REST

## Objetivo do Projeto
Aplicar conceitos de desenvolvimento backend em um cenário real, trabalhando com regras de negócio, organização de código e integração entre sistemas.

## Status do Projeto
🚧 Em desenvolvimento

## Autor
Carlos Henrique Noetzold Negri

## Como Instalar

Pré-requisitos: PHP, Composer, Node.js

1. Clone o repositório 

    `git clone https://github.com/carlos-negri/valhalla_back.git`

2. Acesse o diretório do projeto

    `cd valhalla_back`

3. Instale as dependências do projeto

    `composer install`
    `npm install`

4. Copie o arquivo .env 

    `cp .env.example .env (Linux/Git Bash)`
    `copy .env.example .env (Windows)`

5. Ajuste as configurações do banco de dados no arquivo .env

    No momento de desenvolvimento atual, os testes locais estão sendo feitos utilizando sqlite.
    Portanto, no arquivo .env recomenda-se o seguinte ajuste:
    
    `DB_CONNECTION=sqlite`

6. Execute as migrações do banco de dados

    `php artisan migrate`

7. Execute as seeds

    `php artisan db:seed`

8. Inicie o servidor de desenvolvimento

    `php artisan serve`
