# FastCall

Sistema web de chamados e gestão de filas para restaurantes e outros estabelecimentos. Clientes fazem solicitações pelo QR Code ou NFC da mesa; a equipe acompanha e atende a fila em tempo real.

**Demonstração:** [fastcall.page.gd](https://fastcall.page.gd)

**Hospedagem de estudos:** [instruções para InfinityFree](DEPLOY-INFINITYFREE.md)

## Funcionalidades

- Solicitação de atendimento ou pedido de conta por uma página responsiva vinculada à mesa.
- Acesso à página da mesa por QR Code ou por NFC programado com a URL correspondente.
- Posição do cliente na fila, atualizada automaticamente; o cliente também pode cancelar o chamado.
- Fila da equipe atualizada em tempo real, com alerta visual para chamados aguardando há mais de cinco minutos.
- Ações para assumir e encerrar chamados, encerrar vários de uma vez e limpar a fila da empresa com confirmação.
- Cadastro e gerenciamento de empresas, usuários, funcionários e mesas.
- Relatórios por empresa, atendente, serviço e situação, com exportação CSV.
- Temas escuro, claro e personalizado, com preferências individuais de tema.
- Controle de acesso por perfil e escopo da empresa, validado no servidor.

O pedido de conta é registrado como um tipo de atendimento. O sistema não calcula valores nem processa pagamentos.

## Perfis de acesso

| Perfil | Acesso |
|---|---|
| Administrador | Gerencia empresas e usuários e consulta relatórios de todas as empresas. |
| Gerente | Gerencia mesas e funcionários da própria empresa e consulta seus relatórios. |
| Atendente | Acompanha e atende chamados da empresa à qual está vinculado. |

## Tecnologias

- PHP 8.2+ e Laravel 12
- Livewire 4 para atualização da fila
- Eloquent ORM
- SQLite por padrão; MySQL/MariaDB também podem ser configurados
- Blade, Tailwind CSS 4 e Vite 7
- Simple QrCode para geração de QR Codes
- PHPUnit 11 para testes

## Requisitos

- PHP 8.2+ com extensões requeridas pelo Laravel, incluindo `pdo_sqlite` ou `pdo_mysql` e `gd`
- Composer 2
- Node.js e npm compatíveis com Vite 7

## Executar localmente

Na raiz do projeto:

1. Instale as dependências:

   ```bash
   composer install
   npm ci
   ```

2. Se ainda não existir, crie o arquivo de ambiente:

   ```bash
   cp .env.example .env
   ```

   Não sobrescreva um `.env` já configurado. No PowerShell, use `if (!(Test-Path .env)) { Copy-Item .env.example .env }` para copiar o modelo somente se necessário.

   Gere a chave somente se `APP_KEY` estiver vazia:

   ```bash
   php artisan key:generate
   ```

3. Crie o banco SQLite local e aplique as migrations:

   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

   No PowerShell, crie o arquivo com `New-Item database/database.sqlite -ItemType File`. Para usar MySQL/MariaDB, configure a conexão no `.env` antes de migrar.

4. Crie o primeiro administrador. O comando solicita os dados e não exibe a senha digitada; exige senha de pelo menos 12 caracteres:

   ```bash
   php artisan app:create-admin
   ```

5. Inicie o servidor e o Vite em terminais separados:

   ```bash
   php artisan serve
   npm run dev
   ```

   Acesse `http://127.0.0.1:8000`.

Para compilar os recursos frontend para produção:

```bash
npm run build
```

### Dados de demonstração

`php artisan db:seed` cria contas de demonstração com senhas públicas e deve ser usado somente em um banco local descartável. **Nunca execute esse seeder em produção.** Para um ambiente real, crie o administrador com `php artisan app:create-admin`.

## Testes e qualidade

Os testes usam SQLite em memória, conforme `phpunit.xml`, e não alteram o banco configurado no `.env`.

```bash
php artisan test
./vendor/bin/pint --test
npm run build
```

## Publicação

O projeto inclui um guia para a hospedagem de estudos no InfinityFree: [DEPLOY-INFINITYFREE.md](DEPLOY-INFINITYFREE.md). A hospedagem compartilhada exige preparar localmente as dependências, os recursos frontend e o banco. Confira as limitações e os requisitos atuais do provedor antes de publicar.

Em qualquer hospedagem, configure `APP_ENV=production`, `APP_DEBUG=false`, uma `APP_KEY` segura, credenciais próprias e HTTPS. Não publique nem envie o arquivo `.env` ao GitHub.
