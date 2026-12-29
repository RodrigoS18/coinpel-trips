<h1 align="center">COINPEL Trips</h1>

<p align="center">
  Gestão de viagens de turismo, veículos, motoristas e usuários<br>
  <sub>Projeto desenvolvido para o teste prático de estágio da COINPEL</sub>
</p>

<p align="center">
  <a href="#execução-local">Como rodar</a> ·
  <a href="#tecnologias">Tecnologias</a> ·
  <a href="#regras-de-negócio">Regras de negócio</a> ·
  <a href="#interface">Interface</a> ·
  <a href="#testes">Testes</a> ·
  <a href="#implementações-futuras">Próximos passos</a>
</p>

---

## Execução local

**Pré-requisitos** · PHP 8.2+ (testado com PHP 8.5.14), extensões `pdo_pgsql`, `mbstring` e `fileinfo`, Composer 2, PostgreSQL e Node.js 22.12+ com npm.

### 1. Clonar o projeto

Use Bash ou Git Bash no Windows.

```bash
git clone https://github.com/RodrigoS18/coinpel-trips.git
cd coinpel-trips
cp .env.example .env
```

### 2. Preparar o PostgreSQL

Crie o banco vazio `coinpel_trips`. No `.env`, ajuste `DB_USERNAME` e `DB_PASSWORD` para uma conta com permissão de criar tabelas nesse banco. O endereço padrão é `127.0.0.1:5432`.

### 3. Instalar e iniciar

```bash
composer run setup
php artisan admin:create-super
php artisan serve
```

Ao criar o primeiro **Administrador Geral**, informe nome, e-mail e senha provisória de 15 a 64 caracteres (até 72 bytes). O painel exige a troca no primeiro acesso.

> **Nas próximas execuções**, use apenas `php artisan serve`. O comando `composer run setup` é destinado à instalação inicial.

**[Abrir painel](http://127.0.0.1:8000/login)** · [Consultar API pública](http://127.0.0.1:8000/api/trips)

`GET /api/trips` lista as viagens em JSON com dados do veículo, sem expor dados pessoais do motorista.

---

## Tecnologias

O painel e a API REST compartilham uma aplicação monolítica em Laravel 12.

| Área | Tecnologias |
| --- | --- |
| Backend | PHP, Laravel 12 e Eloquent ORM |
| Banco de dados | PostgreSQL |
| Interface | Blade, Tailwind CSS 4 e JavaScript |
| Dependências e compilação | Composer, Node.js, npm e Vite 7 |
| Testes e estilo | PHPUnit 11, SQLite em memória e Laravel Pint |
| Versionamento | Git e GitHub |

---

## Regras de negócio

### Agendamento e disponibilidade

- **Horários.** Viagens consecutivas podem compartilhar veículo ou motorista, desde que os horários não se sobreponham.
- **Habilitação e lotação.** A CNH deve ser válida até a chegada. A capacidade de um veículo só pode ser reduzida se ainda comportar os passageiros das viagens agendadas. Veículos e motoristas vinculados a viagens têm sua exclusão bloqueada.
- **Cancelamento.** Somente viagens agendadas podem ser editadas, canceladas ou excluídas. Cancelar libera o veículo e o motorista para o período e mantém a viagem no histórico.

### Administração de usuários

| Perfil | Permissões |
| --- | --- |
| Administrador | Consulta todos os módulos, gerencia viagens, veículos e motoristas e edita o próprio perfil. |
| Administrador Geral | Também cria contas, edita e exclui administradores comuns, promove administradores e rebaixa outros administradores gerais. |

- **Alterações simultâneas.** Ninguém pode excluir ou rebaixar a própria conta. Se dois administradores gerais tentarem rebaixar um ao outro ao mesmo tempo, apenas uma operação é autorizada.
- **Redefinição de senha.** Quando o Administrador Geral redefine a senha de um administrador comum, o sistema encerra as sessões dessa conta e exige uma troca no próximo acesso.
- **Privacidade.** As fotos de usuários e motoristas são opcionais, armazenadas em disco privado e servidas por rotas protegidas. A autenticação exige troca de senha no primeiro acesso e limita tentativas de login.

Veja as [permissões por perfil](app/Policies/UserPolicy.php) e o [controle de alterações simultâneas](app/Http/Controllers/AdminController.php).

---

## Interface

A interface preserva a navegação lateral e a identidade visual do [protótipo da COINPEL no Figma](https://www.figma.com/design/xadx6ycXGn9PnZ4xkUROnZ/Tour_projetos?node-id=2-714). As adaptações incluem decisões de usabilidade e adequações às funcionalidades disponíveis.

| No protótipo | Na aplicação |
| --- | --- |
| Seleção manual do status | Os horários determinam o status automaticamente. Uma viagem cancelada continua cancelada mesmo após a data de partida. |
| Campo “Regra” | O rótulo “Finalidade” identifica o motivo da viagem, como turismo ou negócios. |
| Edição de viagem em página ampla | Um painel lateral mantém a listagem à vista durante a edição no desktop. |
| Clientes na barra lateral | O acesso a Usuários fica na navegação principal. O menu pessoal reúne edição de perfil, alteração de senha e saída. |
| Sino de notificações | O ícone foi removido enquanto a funcionalidade de notificações não estiver disponível. |

As quatro listagens combinam pesquisa instantânea pelo nome e filtros específicos, sem recarregar a página. Os usuários podem personalizar a foto de perfil, e o cadastro de veículos oferece um seletor de tipo de assento. No celular, as listagens se adaptam para cartões.

---

## Testes

Na última execução local com **PHPUnit 11**, os **36 testes** passaram, com 459 asserções.

- **[4 testes unitários](tests/Unit/TripTest.php)** verificam os quatro estados de uma viagem. Datas relativas mantêm os cenários válidos em qualquer dia.
- **[32 testes funcionais](tests/Feature)** verificam autenticação, permissões, fotografias privadas, conflitos de horários, capacidade dos veículos, tipos de assento e exposição indevida de dados na API. Os testes usam dados fictícios e SQLite em memória quando precisam de banco.

Com a extensão `pdo_sqlite` habilitada, execute `php artisan test`.

---

## Implementações futuras

- **Filtros avançados** para localizar viagens por período, destino, motorista ou status.
- **Recuperação de senha por e-mail** com link temporário para o próprio usuário definir uma nova senha.
- **Painel de estatísticas** com ocupação média dos veículos e cancelamentos por período.
