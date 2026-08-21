# Training King

Painel de gestão para personal trainers, fisioterapeutas e nutricionistas acompanharem pacientes, vínculos profissionais e treinos — construído em Laravel + Filament.

**Training King** conecta pacientes/alunos a profissionais (personal trainer, fisioterapeuta, nutricionista) através de vínculos, e no módulo de personal permite montar fichas de treino com exercícios, dias de treino e acompanhamento de execução.

Repositório: https://github.com/joaogabrielmonte/trainingking

## Stack

- [Laravel 12](https://laravel.com/docs)
- [Filament 5](https://filamentphp.com) como painel administrativo
- SQLite por padrão em desenvolvimento (`DB_CONNECTION=sqlite`)

## Funcionalidades

- **Usuários** — cadastro de admins, personal trainers, fisioterapeutas, nutricionistas e pacientes, com perfil (`role`) e telefone.
- **Vínculos** — relação entre paciente e profissional, com data de início e encerramento.
- **Módulo de personal** *(em construção)* — biblioteca de exercícios, fichas de treino por aluno, dias de treino e execução dos treinos.

## Como rodar o projeto

Requisitos: PHP 8.2+, Composer, Node.js.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
```

Para desenvolvimento com hot reload, servidor, filas e logs juntos:

```bash
composer run dev
```

O painel administrativo fica disponível em `/admin`.

## Testes

```bash
composer run test
```
