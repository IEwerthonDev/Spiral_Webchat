# Spiral Webchat

> **Projeto de estudo de novembro de 2020.** Foi assim que eu aprendi eventos, broadcast e WebSockets no Laravel, ainda júnior. Em dezembro de 2026 eu voltei nele só pra deixar rodando de novo: dependências atualizadas pra PHP 8.3, validação de verdade no envio, testes e um passo a passo que funciona. A ideia e a interface continuam as de 2020.

Chat em tempo real entre usuários cadastrados. Quem recebe vê a mensagem na hora, sem atualizar a página.

![Duas sessões conversando em tempo real](docs/preview.gif)

## Como funciona

1. O front (Vue 2 + Inertia) manda `POST /api/mensagens/store`.
2. O `EnviarMensagemRequest` valida: destinatário existe, não é você, mensagem com até 2.000 caracteres.
3. A mensagem é salva e o evento `EnviarMensagem` é transmitido no canal privado `user.{id}` do destinatário.
4. O Laravel Echo do outro lado escuta esse canal (servidor `laravel-websockets` na porta 6001, compatível com o protocolo do Pusher) e coloca a mensagem na conversa.

Canais privados só autorizam o próprio dono (`routes/channels.php`).

## Stack

Laravel 8, Jetstream + Inertia, Vue 2, Vuex, Laravel Echo, laravel-websockets, TailwindCSS, SQLite (ou MySQL).

## Rodando localmente

Precisa de PHP 8.1+, Composer e Node 18+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # e aponte DB_DATABASE pro caminho absoluto dele no .env
php artisan migrate --seed
npm run production
```

Em dois terminais:

```bash
php artisan serve
php artisan websockets:serve
```

Abra http://127.0.0.1:8000 em duas janelas (uma anônima) e entre com `ana@spiral.test` e `bruno@spiral.test`, senha `password`.

## Testes

```bash
php artisan test
```

Cobrem o envio (com o evento indo pro canal certo), as validações e a listagem que traz só a conversa entre as duas pessoas.
