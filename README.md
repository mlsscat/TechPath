# TechPath

Plataforma web para meninas e mulheres iniciantes em tecnologia conhecerem
áreas, organizarem trilhas de estudo e acompanharem o próprio progresso.

## Autoria

- **Autora:** Melyssa Pereira Reis Galdino (GU3077993)
- **Instituição:** IFSP Campus Guarulhos
- **Curso:** Técnico em Desenvolvimento de Sistemas (2026)
- **Repositório:** https://github.com/mlsscat/TechPath

## Sobre o projeto

Muitas pessoas que estão começando em tecnologia têm interesse em aprender,
mas não sabem por onde começar, quais áreas existem ou como organizar os
estudos. O TechPath nasceu para ajudar nesse primeiro passo: apresenta um
catálogo de áreas, permite montar trilhas de aprendizagem com atividades e
mostra o progresso de forma simples e acolhedora.

O público-alvo são meninas e mulheres iniciantes em tecnologia, mas a
plataforma é aberta a qualquer gênero. O uso é individual, com cadastro e
login, e cada usuária acessa somente os próprios dados.

A pesquisa exploratória que motivou o projeto teve 12 respostas, das quais
66,7% indicaram que já pensaram em desistir de aprender ou seguir na área de
tecnologia. Os dados vieram de outro projeto e servem apenas como indício do
problema, não como prova ou conclusão estatística.

## Funcionalidades

| Funcionalidade | O que faz |
|---|---|
| Cadastro e login | Cria a conta com nome, e-mail e senha, autentica com `password_hash()`/`password_verify()`, permite logout e protege as páginas internas. |
| Recuperação de senha | Solicita um link de redefinição pelo e-mail cadastrado; como o projeto não tem servidor de e-mail, o link é exibido na própria tela (caráter acadêmico), vale por 1 hora e só pode ser usado uma vez. |
| Catálogo de áreas | Lista áreas da tecnologia e abre o detalhe de cada uma com o que é, onde atuar, conhecimentos, exemplos práticos e por onde começar. |
| Trilhas | Exibe trilhas modelo (somente leitura), permite personalizar um modelo sem alterar o original e criar, editar e excluir trilhas próprias. |
| Atividades | Permite adicionar, editar, excluir e concluir/reabrir atividades vinculadas a uma trilha, com link opcional de material. |
| Progresso e painel | Calcula o progresso pela fórmula `(atividades concluídas / total de atividades) × 100`, com 0% quando não há atividades, e resume no painel as trilhas em andamento, concluídas e atividades pendentes. |
| Assistente acadêmico | Chat curto com gerador local (`ia/chat.php`, até 6 mensagens da usuária, sem histórico) e tela de revisão (`ia/revisar.php`) que grava apenas as sugestões aprovadas como atividades. A integração com IA real permanece como pendência técnica da Fase 6 do `PLANO.md`. |

## Stack

| Camada | Tecnologia |
|---|---|
| Servidor | PHP 7.3, sem framework PHP e sem Composer |
| Banco de dados | MariaDB 10.3 via PDO com prepared statements |
| Frontend | HTML5, CSS3 e JavaScript puro |
| Estilo | Tailwind CSS + FlyonUI instalados via npm; CSS próprio complementar em `assets/css/style.css` |
| Versionamento | Git |

O ambiente usa PHP 7.3. Por isso, o código não pode usar recursos de PHP 8
como `match`, `str_contains()`, `str_starts_with()`, propriedades tipadas,
`?->`, argumentos nomeados ou `??=`. Use recursos disponíveis na 7.3, como
`password_hash()`, `password_verify()`, `random_bytes()` e `filter_var()`.

## Requisitos

- PHP 7.3 ou superior com as extensões `pdo` e `pdo_mysql`
- MariaDB 10.3 ou superior
- Node.js com npm (para instalar Tailwind CSS e FlyonUI)
- Git

## Instalação passo a passo

### 1. Clonar o repositório

```bash
git clone https://github.com/mlsscat/TechPath.git
cd TechPath
```

### 2. Instalar as dependências do frontend

```bash
npm install
```

O `package.json` e o `package-lock.json` são versionados. A pasta
`node_modules/` é gerada pelo `npm install` e não é versionada.

### 3. Compilar o Tailwind CSS e o FlyonUI

Os scripts estão definidos em `package.json`:

```bash
npm run build
```

O comando compila `assets/css/tailwind.css` para
`assets/css/tailwind.build.css` (arquivo gerado, ignorado pelo Git). Para
acompanhar alterações durante o desenvolvimento:

```bash
npm run dev
```

O estilo próprio do layout continua em `assets/css/style.css`.

### 4. Configurar o arquivo `.env`

```bash
cp .env.example .env
```

Depois leia o `.env.example` e preencha o `.env` criado:

| Variável | Obrigatória | Descrição |
|---|---|---|
| `APP_ENV` | Não | Ambiente da aplicação (ex.: `development` ou `production`). |
| `DB_HOST` | Sim | Host do MariaDB (ex.: `localhost`). |
| `DB_PORT` | Sim | Porta do MariaDB (ex.: `3306`). |
| `DB_NAME` | Sim | Nome do banco (padrão do projeto: `techpath`). |
| `DB_USER` | Sim | Usuário de aplicação do banco (padrão: `techpath`, não usar `root`). |
| `DB_PASS` | Sim | Senha do usuário de aplicação; fica somente no `.env`. |

O `.env` contém segredos e nunca deve ser versionado nem enviado para o
Git. O `includes/config.php` valida as variáveis obrigatórias ao iniciar.

### 5. Criar o banco e o usuário de aplicação

Com o MariaDB rodando, crie o banco `techpath` em `utf8mb4` com collation
`utf8mb4_unicode_ci` e um usuário de aplicação com permissão apenas nesse
banco (troque a senha de exemplo):

```sql
CREATE DATABASE techpath
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER 'techpath'@'localhost' IDENTIFIED BY 'troque_esta_senha';
GRANT ALL PRIVILEGES ON techpath.* TO 'techpath'@'localhost';
FLUSH PRIVILEGES;
```

Exemplo de execução pelo cliente do MariaDB, pedindo a senha administrativa
no terminal:

```bash
mariadb -u root -p
```

Use a mesma senha escolhida para o usuário no `DB_PASS` do `.env`.

### 6. Aplicar as migrations

```bash
php database/migrate.php
```

O script cria a tabela `migrations` se ainda não existir, executa apenas os
arquivos SQL pendentes de `database/migrations/` em ordem e registra cada um.
Rodar o comando duas vezes seguidas não reaplica migrations já registradas.

### 7. Iniciar o servidor local

```bash
php -S localhost:8000
```

Depois acesse <http://localhost:8000>.

O servidor embutido do PHP serve apenas para desenvolvimento local e não
aplica as regras do `.htaccess`. Para testar o bloqueio de `includes/`,
`database/` e arquivos sensíveis, use o Apache com o projeto configurado
como no deploy.

## Estrutura de pastas

```text
meu_projeto_LabD/
├── index.php                # redireciona para login ou painel
├── login.php                # login da usuária
├── logout.php               # encerra a sessão via POST
├── cadastro.php             # cria a conta
├── recuperar-senha.php      # solicita link de redefinição de senha
├── redefinir-senha.php      # redefine a senha usando token do link
├── painel.php               # resumo de trilhas e progresso
├── erro.php                 # página de erro (no momento, 404)
│
├── areas/                   # catálogo de áreas da tecnologia
│   ├── index.php            # lista de áreas
│   └── ver.php              # detalhe de uma área
│
├── trilhas/                 # trilhas de estudo
│   ├── index.php            # minhas trilhas e modelos
│   ├── ver.php              # detalhe da trilha e atividades
│   ├── criar.php            # criação de trilha
│   ├── editar.php           # edição de trilha
│   ├── excluir.php          # exclusão via POST
│   └── personalizar.php     # copia uma trilha modelo
│
├── atividades/              # atividades das trilhas
│   ├── criar.php            # cria atividade
│   ├── editar.php           # edita atividade
│   ├── excluir.php          # exclui atividade via POST
│   └── concluir.php         # alterna pendente/concluída via POST
│
├── ia/                      # fluxo de sugestões com IA
│   ├── chat.php             # Assistente acadêmico local (conversa na sessão)
│   └── revisar.php          # revisão e aprovação das sugestões
│
├── includes/                # código compartilhado, não acessível diretamente
│   ├── config.php           # leitura e validação do .env
│   ├── db.php               # wrapper da conexão PDO
│   ├── auth.php             # sessão e controle de acesso
│   ├── functions.php        # apoio compartilhado (domínio nas classes)
│   ├── ia_exemplos.php      # gerador local de respostas e sugestões
│   ├── header.php           # topo, menu e abertura do main
│   ├── footer.php           # rodapé, scripts e fechamento do HTML
│   └── classes/             # classes Database, Usuario, Area, Trilha, Atividade e RecuperacaoSenha
│
├── assets/
│   ├── css/style.css        # estilo próprio do TechPath
│   ├── css/tailwind.css     # entrada do build Tailwind + FlyonUI
│   ├── js/app.js            # interações complementares
│   ├── fonts/               # arquivos de fonte do projeto
│   └── img/                 # favicons, logotipo e ilustrações
│
├── database/
│   ├── migrations/          # migrations SQL numeradas (001 a 007)
│   └── migrate.php          # executor de migrations pendentes
│
├── .env.example             # modelo do .env, sem valores reais
├── .gitignore               # ignora .env, node_modules/, dumps e temporários
├── .htaccess                # bloqueios e Options -Indexes no Apache
├── package.json             # dependências e scripts do frontend
├── package-lock.json        # versões travadas do npm
├── README.md                # este documento
├── PRODUCT.md               # escopo e regras do MVP
├── PLANO.md                 # fases e tarefas do projeto
├── AGENTS.md                # convenções e regras para alterações
├── DESIGN.md                # sistema visual e acessibilidade
└── NAVEGACAO.md             # mapa de telas e fluxos
```

`node_modules/` é gerado pelo `npm install` e não faz parte da árvore
versionada.

## Banco de dados

O banco usa engine InnoDB, charset `utf8mb4` e collation
`utf8mb4_unicode_ci`. As tabelas são:

| Tabela | Conteúdo |
|---|---|
| `users` | Contas das usuárias: nome, e-mail único e `senha_hash`. |
| `areas` | Catálogo de áreas de tecnologia, com slug, descrição, conteúdo e as cinco seções de detalhe (`o_que_e`, `onde_atuar`, `conhecimentos`, `exemplos_praticos`, `por_onde_comecar`). |
| `trails` | Trilhas das usuárias e trilhas modelo (`is_template`), com área opcional. |
| `activities` | Atividades de cada trilha, com status `pendente`/`concluida`, link opcional, ordem e origem IA. |
| `password_resets` | Tokens de recuperação de senha: `user_id`, `token_hash` (SHA-256), `expira_em`, `usado_em` e `created_at`. |
| `migrations` | Controle interno do executor: nome do arquivo aplicado e data. |

As chaves estrangeiras são explícitas: trilhas de uma usuária usam
`ON DELETE CASCADE`; activities de uma trilha usam `ON DELETE CASCADE`; a
área de uma trilha usa `ON DELETE SET NULL`; tokens de recuperação usam
`ON DELETE CASCADE` com `users`. Senhas nunca são gravadas em texto puro:
apenas o hash gerado por `password_hash()`. Tokens de recuperação também
não são gravados em texto puro: apenas o hash SHA-256.

As alterações de estrutura ficam exclusivamente em
`database/migrations/`, em arquivos SQL numerados (`001_criar_users.sql` a
`007_criar_password_resets.sql`). Não existe `schema.sql` nem `seed.sql`.

Para recriar o banco do zero em um ambiente de teste:

```bash
mariadb -u root -p -e "CREATE DATABASE techpath_teste CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; GRANT ALL PRIVILEGES ON techpath_teste.* TO 'techpath'@'localhost'; FLUSH PRIVILEGES;"
```

Ajuste `DB_NAME=techpath_teste` no `.env` (em um ambiente de teste) e rode:

```bash
php database/migrate.php
```

Depois volte o `DB_NAME` para `techpath` no ambiente principal.

## Testes manuais

Não há suíte automatizada nesta fase. O teste é manual, guiado por
checklist, antes de cada commit que fecha uma tarefa.

### Antes de commitar

```bash
# Sintaxe de todos os arquivos PHP do projeto
find . -name '*.php' -not -path './node_modules/*' -print0 | xargs -0 -n1 php -l

# Conferir o que está no stage e revisar possíveis segredos
git diff --cached | grep -iE 'senha|password|api[_-]?key|secret|token' || true
git status
```

O `grep` é apenas uma pista: ele pode encontrar nomes legítimos como
`csrf_token` ou `senha_hash`. Nenhum valor real de senha, chave de API ou
token pode aparecer no código, no HTML, em logs ou em commits.

### Checklist funcional

- [ ] Abrir a página no navegador e executar o fluxo feliz.
- [ ] Testar os casos de erro previstos: campo vazio, id inexistente, acesso
      sem login e acesso a dado de outra usuária.
- [ ] Recarregar a página (F5) e confirmar que nada foi duplicado.
- [ ] Conferir o console do navegador sem erros e o log do PHP sem warnings.
- [ ] Testar em largura de celular (360px) e desktop (1280px).

### Isolamento entre duas usuárias

Criar duas contas de teste, A e B, e confirmar:

- [ ] B não vê trilhas nem atividades de A no painel.
- [ ] B não abre `trilhas/ver.php?id=<id de A>`.
- [ ] B não edita nem exclui dados de A, inclusive por POST direto.
- [ ] Depois do logout, URLs internas redirecionam para o login.

### Testes de segurança mínimos

- [ ] Nome com `<script>alert(1)</script>` aparece como texto, sem executar.
- [ ] `id` com `' OR 1=1 --` não altera resultado nem gera erro de SQL.
- [ ] POST sem token CSRF é recusado.
- [ ] Senha errada e e-mail inexistente exibem a mesma mensagem.
- [ ] `includes/`, `database/` e `.env` não abrem pelo navegador (403/404 ou
      bloqueio equivalente no Apache).

### Roteiro ponta a ponta

1. Cadastrar uma conta nova e fazer login.
2. Explorar o catálogo de áreas e abrir o detalhe de uma área.
3. Criar uma trilha e adicionar atividades.
4. Concluir e reabrir atividades, conferindo o percentual no detalhe da
   trilha e no painel.
5. Abrir o Assistente acadêmico (`ia/chat.php`), enviar mensagens até o
   limite de 6, gerar sugestões e revisar em `ia/revisar.php`. Confirmar que
   a conversa não persiste ao sair, que aprovar 2 de 3 cria exatamente 2
   atividades e que nenhuma tabela de histórico de IA existe. A integração
   com IA real permanece como pendência técnica da Fase 6.
6. Fazer logout e confirmar que as páginas internas voltam ao login.

## Segurança

- **CSRF:** todo formulário que altera dados é POST e envia token CSRF
  (`csrf_campo()`), validado no servidor com `csrf_validar()` e
  `hash_equals()`.
- **SQL:** todas as consultas usam PDO com prepared statements e parâmetros
  nomeados. Nenhum dado vindo da URL ou de formulário é concatenado em SQL.
- **XSS:** toda saída dinâmica passa por `e()` (`htmlspecialchars` com
  `ENT_QUOTES` e UTF-8) ou pelo escape equivalente.
- **Senhas:** são armazenadas apenas com `password_hash()` e verificadas com
  `password_verify()`; nunca em texto puro.
- **Recuperação de senha:** gera token aleatório de 32 bytes (exibido uma
  única vez na tela), guarda apenas o hash SHA-256 em `password_resets`,
  expira em 1 hora, é invalidado após o uso e exige CSRF na redefinição.
  Como o projeto não tem SMTP nem serviço externo, o link aparece na própria
  tela com aviso de ambiente acadêmico; logs não registram token nem senha.
- **Sessão:** o login regenera o id com `session_regenerate_id(true)`; o
  cookie de sessão é `httponly` e `SameSite=Lax`, e o logout limpa a sessão
  e o cookie.
- **Isolamento entre usuárias:** toda consulta de dados da usuária filtra por
  `user_id`/`usuaria_id` da sessão. Dado de outra usuária responde como 404,
  sem revelar que existe.
- **Pastas internas:** o `.htaccess` bloqueia `includes/` e `database/` com
  403, bloqueia arquivos `.env`, `.md`, `.sql` e `.log`, e desliga a
  listagem de diretórios com `Options -Indexes`.
- **Segredos:** `.env` nunca é versionado; o `.env.example` tem apenas
  valores fictícios. A chave de IA, quando a integração for implementada,
  será lida do `.env` somente no servidor; o navegador nunca a recebe.
- **Logs:** mensagens de erro não registram senha, token, e-mail ou outro
  dado pessoal; em produção o detalhe técnico não aparece para a usuária.
- **Erros HTTP:** o `.htaccess` configura `ErrorDocument 404 /erro.php`, e o
  `erro.php` atual responde 404. O tratamento personalizado de 403 e 500 na
  página de erro está registrado como pendente.

## Assistente acadêmico (gerador local)

No MVP, o apoio de estudos é o **Assistente acadêmico**, um chat curto com
gerador local:

- A tela `ia/chat.php` permite até **6 mensagens da usuária**; a conversa
  fica apenas na sessão PHP, sem histórico em banco, e é limpa ao sair ou
  ao gerar sugestões.
- O gerador local `includes/ia_exemplos.php` normaliza a mensagem (minúsculas,
  sem acentos e com hífen vira espaço, então "front-end" equivale a "front
  end") e detecta área e nível por um dicionário de sinônimos (Frontend,
  Dados, Design, Backend, Segurança e Mobile). Quando reconhece a área,
  responde com 2–3 sugestões específicas de atividades (título e descrição);
  quando não reconhece, pede uma informação que falta ("Qual área te
  interessa: Frontend, Dados ou Design?") e varia a formulação para não
  repetir a mesma frase em mensagens seguidas. A intenção "por onde começar"
  devolve um plano curto em 3 passos.
- A tela tem chips de sugestão rápida ("Frontend", "Dados", "Design", "Por
  onde começar", "Quero praticar"), indicador "Assistente está pensando...",
  auto-scroll para a última mensagem e foco no campo. No topo, um badge em
  azul céu (sem lavanda) exibe "Assistente acadêmico" e "Respostas geradas
  localmente para fins de estudo.", junto do alerta de privacidade.
- As sugestões montadas são guardadas na sessão a cada resposta; o botão
  "Gerar sugestões a partir da conversa" leva para `ia/revisar.php`. A revisão
  mostra no máximo **8 sugestões** por vez (regra de `DESIGN.md` §7.15); só as
  marcadas viram atividades (com origem IA e status pendente). Se
  descartadas, são descartadas. "Limpar conversa" e "Voltar para a trilha"
  apagam a conversa da sessão.
- **Nota técnica:** não existe tabela de histórico de IA (decisão registrada
  em `PLANO.md` 6.7). A aprovação já funciona com as sugestões geradas na
  sessão; a integração com um provedor externo de IA real (chave no `.env`
  lida somente no servidor, chamada real e tratamento de erro) permanece
  pendente da Fase 6.

## Decisões de projeto

- **Migrations em vez de `schema.sql`/`seed.sql`:** toda mudança de estrutura
  fica em `database/migrations/` e é aplicada por `database/migrate.php`.
- **POO sem alterar banco nem telas:** a refatoração da Fase 6.5 criou as
  classes `Database`, `Usuario`, `Area`, `Trilha` e `Atividade` em
  `includes/classes/`, mantendo wrappers e o comportamento das telas.
- **Tailwind CSS + FlyonUI via npm:** decisão do professor/curso; as
  dependências ficam em `package.json`/`package-lock.json` e o build é feito
  por `npm run build`.
- **Assistente acadêmico (gerador local):** conversa curta (até 6
  mensagens), sem histórico, com respostas e sugestões geradas localmente;
  a integração com IA real permanece pendente como nota técnica da Fase 6.
- **Sem histórico de IA:** conversa e sugestões vivem somente na sessão
  até a aprovação; não há tabela de histórico.
- **Bloqueio de pastas sensíveis:** `includes/` e `database/` não são
  acessíveis pelo navegador; arquivos `.env`, `.md`, `.sql` e `.log` também
  são bloqueados.
- **`node_modules/` fora do Git:** é gerado localmente por `npm install`.
- **Sem framework PHP e sem Composer:** apenas PHP 7.3 com PDO, HTML, CSS e
  JavaScript puro.

## Deploy com Apache

Configuração sugerida para produção:

- `DocumentRoot` apontando para a raiz do projeto.
- `AllowOverride All` habilitado para que o `.htaccess` seja aplicado.
- Módulos do Apache necessários ativos; habilite `mod_rewrite` se o servidor
  usar regras de reescrita (o `.htaccess` usa `RewriteCond`/`RewriteRule`,
  `<FilesMatch>` e `Options -Indexes`).
- `.env` no servidor com `APP_ENV=production` e credenciais reais de banco,
  fora do Git e com permissões restritas.
- Rodar `php database/migrate.php` no servidor para aplicar as migrations
  pendentes.
- Instalar dependências e gerar o build no servidor:
  `npm install` e `npm run build`.

### Configuração do servidor (fora do projeto)

O `.htaccess` só tem efeito se o Apache permitir sobrescrita de configuração
no diretório do projeto. Em `/var/www`, o padrão costuma ser
`AllowOverride None`, o que faz o `.htaccess` ser ignorado silenciosamente.
Essa é uma configuração do servidor, não um arquivo versionado do projeto.

Em um servidor Debian/Ubuntu (Apache), adicione ou ajuste no virtual host
(`/etc/apache2/sites-available/...`):

```apache
<Directory /var/www/html/meu_projeto_LabD>
    AllowOverride All
    Require all granted
</Directory>
```

Depois reinicie o Apache:

```bash
sudo systemctl restart apache2
# No CentOS/RHEL o serviço é o httpd:
# sudo systemctl restart httpd
```

Confira também:

- O módulo `mod_rewrite` está habilitado:
  `apache2ctl -M | grep rewrite` (deve listar `rewrite_module`).
- O `.htaccess` está na raiz do projeto (mesma pasta do `index.php`).

Verificação do bloqueio (deve retornar HTTP 403):

```bash
curl -I http://localhost/meu_projeto_LabD/includes/config.php
curl -I http://localhost/meu_projeto_LabD/database/migrate.php
curl -I http://localhost/meu_projeto_LabD/.env
```

**Resultado neste ambiente (23/12/2026):** os três `curl -I` retornaram
`200` porque o Apache local está com `AllowOverride None` em `/var/www` e
ignora o `.htaccess`. O bloqueio 403 fica pendente até aplicar o bloco
`<Directory>` acima e reiniciar o Apache; a regra do `.htaccess` já está
versionada.

Checklist de produção:

- [ ] `display_errors` desligado e erros não exibidos para a usuária.
- [ ] `log_errors` ligado, com logs fora da pasta pública e sem dados
      pessoais.
- [ ] Rotina de backup do banco e dos arquivos configurada.
- [ ] Acesso a `/includes/` e `/database/` retorna 403.
- [ ] Acesso a arquivos `.env`, `.md`, `.sql` e `.log` é bloqueado e
      `Options -Indexes` está ativo.
- [ ] `ErrorDocument 404` aponta para `erro.php` e a página responde com o
      status correto.
- [ ] Tratamento personalizado de 403 e 500 em `erro.php`: **pendente**
      (hoje `erro.php` implementa apenas 404; o 403 vem do Apache).

## Documentação do projeto

| Arquivo | Conteúdo |
|---|---|
| [PRODUCT.md](PRODUCT.md) | Visão do produto, escopo do MVP, regras de negócio, dependências e melhorias futuras. |
| [PLANO.md](PLANO.md) | Estrutura de arquivos, fases e tarefas com critérios de verificação, POO e temas futuros. |
| [AGENTS.md](AGENTS.md) | Convenções de código, tecnologias permitidas, segurança, testes e regras de Git. |
| [DESIGN.md](DESIGN.md) | Sistema visual: cores, tipografia, espaçamento, componentes, acessibilidade e responsividade. |
| [NAVEGACAO.md](NAVEGACAO.md) | Mapa de telas, fluxos de navegação, estados de interface e padrões de mensagens. |

## Estado do projeto

| Fase | Status | Observação |
|---|---|---|
| Fase 0 — Base do projeto | Concluída | Estrutura, configuração, banco, migrations, layout e bloqueios. |
| Fase 1 — Cadastro e autenticação | Concluída | Cadastro, login, logout, sessão, CSRF e recuperação de senha acadêmica. |
| Fase 2 — Catálogo de áreas | Concluída | Lista e detalhe das áreas do seed. |
| Fase 3 — Trilhas | Concluída | Trilhas próprias, modelos, personalização e exclusão. |
| Fase 4 — Atividades | Concluída | CRUD de atividades, link validado e status. |
| Fase 5 — Progresso e painel | Concluída | Cálculo de progresso, detalhe da trilha e painel. |
| Fase 6.5 — Refatoração POO | Concluída | Classes `Database`, `Usuario`, `Area`, `Trilha` e `Atividade`. |
| Fase 6 — IA | Parcial (Assistente acadêmico) | Fluxo demonstrável com o Assistente acadêmico local (chat curto, gerador local, revisão e aprovação na sessão); integração com provedor de IA real pendente. |
| Fase 7 — Qualidade e entrega | Em andamento | 7.4 (README) e 7.6 (revisão final/limpeza) concluídas; 7.1, 7.2, 7.3 e 7.5 pendentes. |
| Tema 13 — Pesquisa, filtros e API JSON | Pendente | Registrado no `PLANO.md` (Fase 8 futura). |
| Tema 17 — Publicação e documentação | Pendente | Registrado no `PLANO.md` (Fase 10 futura; deploy). |
| Tema 18 — Validação e apresentação | Pendente | Registrado no `PLANO.md` (Fase 11 futura). |

## Referências

- Documentos do projeto: `PRODUCT.md`, `PLANO.md`, `AGENTS.md`, `DESIGN.md`
  e `NAVEGACAO.md`.
- Questionário da pesquisa exploratória: https://forms.gle/nL8JsPBTK8HEdWiG8
- PHP 7.3: https://www.php.net/releases/7_3_0.php
- MariaDB 10.3: https://mariadb.org/
- PDO: https://www.php.net/manual/pt_BR/book.pdo.php
- Tailwind CSS: https://tailwindcss.com/
- FlyonUI: https://flyonui.com/
