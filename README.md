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

### Via Docker (recomendado para continuar o desenvolvimento em outra máquina)

Requisitos: Docker Desktop (ou Docker + Docker Compose no Linux/WSL2) e Composer instalado localmente só para o primeiro `composer install` (que baixa o Laravel Sail).

```bash
composer install
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

O `.env.example` já vem configurado para usar o serviço `pgsql` definido no `compose.yaml`. O painel administrativo fica disponível em `http://localhost/admin`.

Para o dia a dia, use `./vendor/bin/sail` no lugar de `php artisan`/`composer`/`npm` (ex: `./vendor/bin/sail artisan migrate`, `./vendor/bin/sail composer require ...`).

### Sem Docker (PHP local)

Requisitos: PHP 8.2+, Composer, Node.js, e um Postgres acessível (ajuste as variáveis `DB_*` no `.env` para apontar para ele).

```bash
composer install
cp .env.example .env
php artisan key:generate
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
