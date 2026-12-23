# PLANO.md — TechPath (MVP)

Plano de execução do MVP descrito em `PRODUCT.md`, pensado para quem está
começando. Cada tarefa é pequena, tem um resultado visível e uma forma
clara de verificar se funcionou.

> **Regra geral:** uma tarefa por vez. Só marque `[x]` depois de executar a
> verificação e fazer o commit. Nenhuma tarefa deve durar mais que ~1 hora.

---

## 1. Estrutura de arquivos proposta

Estrutura simples, sem framework PHP e sem Composer. No frontend, o estilo usa
Tailwind + FlyonUI instalados via npm (dependências versionadas em
`package.json`/`package-lock.json`; `node_modules/` é gerado e não versionado).
As pastas são criadas aos poucos, conforme as tarefas avançam (não é preciso
criar tudo de uma vez).

```text
meu_projeto_LabD/
├── index.php               # redireciona para login ou painel
├── login.php               # formulário + processamento do login
├── logout.php              # encerra a sessão
├── cadastro.php            # criação de conta
├── recuperar-senha.php     # solicita link de redefinição de senha
├── redefinir-senha.php     # redefine a senha usando token do link
├── painel.php              # resumo de trilhas e progresso
├── erro.php                # página de erro (T15: 403/404/500)
│
├── areas/                  # F2 — catálogo de áreas
│   ├── index.php           # lista de áreas
│   └── ver.php             # detalhe de uma área
│
├── trilhas/                # F3 — trilhas
│   ├── index.php           # minhas trilhas + trilhas modelo
│   ├── ver.php             # trilha + atividades + progresso
│   ├── criar.php
│   ├── editar.php
│   ├── excluir.php         # exclusão via POST
│   └── personalizar.php    # copiar trilha modelo para a usuária
│
├── atividades/             # F4 — atividades
│   ├── criar.php
│   ├── editar.php
│   ├── excluir.php         # exclusão via POST
│   └── concluir.php        # alternar status via POST
│
├── ia/                     # F6 — sugestões com IA
│   ├── chat.php            # Assistente acadêmico local (conversa na sessão)
│   └── revisar.php         # revisão das sugestões (aprovação na Fase 6)
│
├── includes/               # código compartilhado (não acessível direto)
│   ├── config.php          # carrega .env
│   ├── db.php              # conexão PDO
│   ├── auth.php            # sessão e exigir_login()
│   ├── functions.php       # helpers: e(), redirecionar(), csrf_token()
│   ├── ia_exemplos.php     # gerador local de respostas e sugestões
│   ├── header.php          # topo + menu
│   └── footer.php          # rodapé + scripts
│
├── assets/
│   ├── css/style.css
│   ├── css/tailwind.css       # entrada do build Tailwind + FlyonUI
│   └── js/app.js           # JS só onde realmente precisar
│
├── database/
│   ├── migrations/         # alterações versionadas do banco
│   │   ├── 001_criar_users.sql
│   │   ├── 002_criar_areas.sql
│   │   ├── 003_criar_trails.sql
│   │   ├── 004_criar_activities.sql
│   │   ├── 005_seed_areas_e_modelo.sql
│   │   ├── 006_adicionar_secoes_areas.sql
│   │   └── 007_criar_password_resets.sql
│   └── migrate.php         # aplica migrations pendentes
│
├── .env                    # NÃO versionado (segredos)
├── .env.example            # modelo sem valores reais
├── .gitignore
├── .htaccess               # bloqueia includes/, database/ e arquivos sensíveis
├── package.json            # dependências do framework (versionado)
├── package-lock.json       # lockfile do npm (versionado)
├── README.md
├── PRODUCT.md
├── PLANO.md
├── AGENTS.md
├── DESIGN.md
└── NAVEGACAO.md
```

**Por que assim?** Cada funcionalidade fica numa pasta com o nome que a
usuária vê na URL (ex.: `/trilhas/ver.php?id=3`). O código repetido fica em
`includes/`. Nada de URL amigável, roteador ou MVC completo nesta fase:
isso adicionaria complexidade sem necessidade para o MVP.

**Proteção básica de pastas:** `includes/` e `database/` não devem ser
abertas pelo navegador. Na Fase 0, criaremos um `.htaccess` simples (ou
configuração equivalente no Apache) para bloquear o acesso direto. Isso não
substitui mover o projeto para uma pasta `public/`, que fica como melhoria
futura.

---

## 2. Fases e tarefas

### Fase 0 — Base do projeto

- [x] **0.1 Criar `.gitignore` cobrindo `node_modules/`, `.env`, `*.log`,
      `*.sql.gz`, `dumps/`, `.geany/`, `.geany_prj`, `*.geany`, `*.docx`,
      `.DS_Store` e `Thumbs.db`.
  - Verificar: `git status` não mostra `.env` nem `node_modules/` mesmo depois
      de criá-los.
- [x] **0.2 Criar `.env.example` com `APP_ENV`, `DB_HOST`, `DB_PORT`,
      `DB_NAME`, `DB_USER`, `DB_PASS` (sem valores reais).
  - Verificar: o arquivo tem apenas nomes de variáveis e valores de exemplo.
- [x] **0.3 Criar o banco `techpath` e um usuário de aplicação com
      permissões apenas nesse banco.
  - Verificar: `mariadb -u techpath -p techpath -e "SELECT 1;"` funciona.
- [x] **0.4 Criar `includes/config.php` que lê o `.env` (parser simples,
      sem dependências) e expõe as configurações.
  - Verificar: `php -l includes/config.php` e um teste rápido via
      `php -r 'require "includes/config.php"; var_dump(DB_NAME);'`.
- [x] **0.5 Criar `includes/db.php` com conexão PDO (`utf8mb4`, erros em
      exceção).
  - Verificar: script curto via `php -r` retorna a versão do MariaDB.
- [x] **0.6 Criar `database/migrations/001_criar_users.sql` com a tabela
      `users`.
  - Verificar: `mariadb ... techpath < database/migrations/001_criar_users.sql`
      roda sem erro e `DESCRIBE users;` mostra as colunas esperadas.
- [x] **0.7 Criar `database/migrations/002_criar_areas.sql` com `areas`
      (nome, slug, descrição, conteúdo).
  - Verificar: aplicar a migration e confirmar que `SHOW TABLES;` lista
      `areas`.
- [x] **0.8 Criar `database/migrations/003_criar_trails.sql` com `trails`
      (dona, área opcional, título, descrição, `is_template`, timestamps) e
      chaves estrangeiras.
  - Verificar: `SHOW CREATE TABLE trails;` mostra as FKs.
- [x] **0.9 Criar `database/migrations/004_criar_activities.sql` com
      `activities` (trilha, título, status, link, ordem) e
      `ON DELETE CASCADE` em relação a `trails`.
  - Verificar: apagar uma trilha de teste remove suas atividades.
- [x] **0.10 Criar `database/migrations/005_seed_areas_e_modelo.sql` com 3
      áreas e 1 trilha modelo **vinculada** a uma das áreas (`area_id`
      preenchido).
  - Verificar: `SELECT id, area_id FROM trails WHERE is_template = 1;`
      retorna 1 linha com `area_id` não nulo.
- [x] **0.10b Criar `database/migrate.php` que aplica as migrations pendentes
      e registra cada uma na tabela `migrations`.
  - Verificar: rodar o script duas vezes seguidas não reaplica nenhuma
      migration.
- [x] **0.11 Criar `includes/header.php`, `includes/footer.php` e
      `assets/css/style.css` com layout base (menu, container, responsivo).
  - Verificar: página de teste temporária abre no navegador em desktop e
      celular sem erros no console.
- [x] **0.12 Criar `.htaccess` bloqueando por extensão (`env`, `md`, `sql`,
      `log`), bloqueando acesso direto a `includes/` e `database/` e
      desligando a listagem de diretórios (`Options -Indexes`).
  - Verificar: acessar `/includes/config.php` no navegador retorna 403.
- [x] **0.13 Criar `erro.php` (T15) e configurar
      `ErrorDocument 404 /erro.php` no `.htaccess`.
  - Verificar: acessar uma URL inexistente exibe a página de erro com status
      404.
- [x] **0.14 Criar `database/migrations/006_adicionar_secoes_areas.sql`
      adicionando as cinco seções do detalhe da área e preenchendo as áreas
      do seed; exibir as seções em `areas/ver.php`.
  - Verificar: rodar `php database/migrate.php` duas vezes não reaplica a
      migration; `areas/ver.php?id=1`, `2` e `3` mostram as cinco seções.

### Fase 1 — F1: cadastro e autenticação

- [x] **1.1 Criar `cadastro.php` com formulário (nome, e-mail, senha,
      confirmação) usando o layout base.
  - Verificar: página abre e o HTML é válido.
- [x] **1.2 Processar o cadastro com validação no servidor (campos
      obrigatórios, e-mail válido, senha mínima, senhas iguais, e-mail
      único) usando `password_hash()`.
  - Verificar: cadastro válido cria linha em `users` com hash começando em
      `$2y$`; e-mail repetido mostra mensagem amigável.
- [x] **1.3 Criar `login.php` com verificação via `password_verify()`,
      `session_regenerate_id()` e mensagem genérica de erro.
  - Verificar: login correto redireciona; senha errada não revela se o
      e-mail existe.
- [x] **1.4 Criar `includes/auth.php` com `exigir_login()` e
      `usuaria_logada()`.
  - Verificar: acessar `painel.php` deslogada redireciona para `login.php`.
- [x] **1.5 Criar `logout.php` (via POST) e `index.php` redirecionando
      conforme o estado da sessão.
  - Verificar: após logout, o botão "voltar" não devolve acesso ao painel.
- [x] **1.6 Exibir o nome da usuária no header e esconder menu de visitante.
  - Verificar: header muda entre logada e deslogada.
- [x] **1.7 Implementar token CSRF nos formulários (helper em
      `functions.php`) e validar em todos os POSTs.
  - Verificar: enviar formulário sem token é recusado.
- [x] **1.8 Criar `database/migrations/007_criar_password_resets.sql` e a
      classe `includes/classes/RecuperacaoSenha.php` com token aleatório,
      hash SHA-256, validade de 1 hora, uso único e invalidação após uso.
  - Verificar: rodar `php database/migrate.php` duas vezes não reaplica a
      migration; token expirado e token já usado são recusados.
- [x] **1.9 Criar `recuperar-senha.php` e `redefinir-senha.php`, com link
      "Esqueci minha senha" em `login.php`; sem servidor de e-mail, o link
      é exibido na própria tela com aviso de ambiente acadêmico.
  - Verificar: solicitar link para e-mail cadastrado, redefinir a senha e
      entrar com a nova; e-mail inexistente mostra mensagem genérica sem
      revelar cadastro.

### Fase 2 — F2: catálogo de áreas

- [x] **2.1 Criar `areas/index.php` listando as áreas do banco.
  - Verificar: as 3 áreas do seed aparecem, sem SQL manual na página.
- [x] **2.2 Criar `areas/ver.php` exibindo o conteúdo completo de uma área
      (o que é, atuação, conhecimentos, exemplos, por onde começar).
  - Verificar: cada área do seed abre com conteúdo próprio; `id` inexistente
      mostra "não encontrada".
- [x] **2.3 Adicionar link "Áreas" no menu (logada e visitante, conforme
      decisão de acesso).
  - Verificar: navegação funciona em desktop e celular.
- [x] **2.4 Escapar toda saída dinâmica com `e()` (`htmlspecialchars`).
  - Verificar: cadastrar área de teste com `<script>` no nome e confirmar que
      aparece como texto, não executa.

### Fase 3 — F3: trilhas

- [x] **3.1 Criar `trilhas/index.php` com "Minhas trilhas" e "Trilhas
      modelo" (somente leitura).
  - Verificar: usuária nova vê 1 modelo e nenhuma trilha própria.
- [x] **3.2 Criar `trilhas/criar.php` (título, descrição, área opcional).
  - Verificar: trilha criada aparece na lista e pertence à usuária logada.
- [x] **3.3 Criar `trilhas/editar.php` com verificação de dona no servidor.
  - Verificar: usuária B recebe 403/404 ao tentar editar trilha de A.
- [x] **3.4 Criar `trilhas/excluir.php` via POST com confirmação no JS.
  - Verificar: exclusão remove a trilha e suas atividades.
- [x] **3.5 Criar `trilhas/personalizar.php` copiando um modelo para a
      usuária, sem alterar o original.
  - Verificar: modelo continua intacto após personalizar; cópia é editável.
- [x] **3.6 Criar `trilhas/ver.php` com dados da trilha e lista de
      atividades (ainda sem progresso).
  - Verificar: trilha sem atividades mostra estado vazio amigável.

### Fase 4 — F4: atividades

- [x] **4.1 Criar `atividades/criar.php` vinculada a uma trilha da usuária.
  - Verificar: atividade criada aparece na trilha correta.
- [x] **4.2 Criar `atividades/editar.php` (título, link de material).
  - Verificar: edição persiste após recarregar; trilha de outra usuária é
      bloqueada.
- [x] **4.3 Criar `atividades/excluir.php` via POST.
  - Verificar: atividade some da lista e do banco.
- [x] **4.4 Criar `atividades/concluir.php` alternando
      `pendente` ↔ `concluida` via POST.
  - Verificar: status muda na lista imediatamente após recarregar.
- [x] **4.5 Validar que o link de material é uma URL http(s) e abrir em
      nova aba com `rel="noopener noreferrer"`.
  - Verificar: `javascript:` e texto comum são recusados.

### Fase 5 — F5: progresso

- [x] **5.1 Criar `calcular_progresso($trailId)` em `includes/functions.php`
      com a fórmula do PRODUCT.md (0% quando não há atividades).
  - Verificar: trilha vazia retorna 0; 1 de 4 concluídas retorna 25.
- [x] **5.2 Exibir progresso em `trilhas/ver.php` (valor + barra visual).
  - Verificar: concluir/desconcluir atividade atualiza o percentual.
- [x] **5.3 Criar `painel.php` com resumo: trilhas em andamento,
      concluídas e atividades pendentes.
  - Verificar: números batem com o banco para uma usuária de teste.
- [x] **5.4 Garantir que painel e progresso mostrem apenas dados da
      usuária logada.
  - Verificar: criar segunda usuária e comparar os painéis.

### Fase 6 — F6: sugestões com IA (dependência externa)

> **Decisão do MVP (fase 6 pendente):** o fluxo de IA foi demonstrável com o
> **Assistente acadêmico** local: um chat curto, sem histórico, com no máximo
> 6 mensagens da usuária (`ia/chat.php`). As respostas e sugestões vêm de um
> gerador local (`includes/ia_exemplos.php`) e ficam apenas na sessão PHP até
> a revisão em `ia/revisar.php`, que já grava somente as sugestões aprovadas.
> Não existe tabela de histórico de IA. A integração com IA real (itens
> abaixo) permanece pendente da aprovação de provedor/modelo/custo.

> Só iniciar quando as fases anteriores estiverem estáveis. A chave da API
> fica no `.env` e nunca no código ou no Git.

- [ ] **6.1** Definir provedor, modelo, custo e formato de resposta (JSON com
      lista de atividades). Registrar a decisão no README.
  - Verificar: uma chamada manual de teste retorna JSON no formato esperado.
- [ ] **6.2** Substituir o Assistente acadêmico local (`ia/chat.php`) pela
      coleta com validação de área, nível e objetivo antes de chamar a API.
  - Verificar: campos inválidos são recusados antes de chamar a API.
- [ ] **6.3** Integrar a chamada no PHP com timeout, tratamento de erro e
      limite de tamanho da resposta.
  - Verificar: desligar a rede/simular erro mostra mensagem amigável, sem
      quebrar a página.
- [ ] **6.4** Exibir sugestões em tela de revisão (nada salvo
      automaticamente).
  - Verificar: recarregar a página não cria atividades.
- [ ] **6.5** Implementar a aprovação em `ia/revisar.php` gravando apenas itens aprovados.
  - Verificar: aprovar 2 de 3 sugestões cria exatamente 2 atividades.
- [ ] **6.6** Revisar privacidade: enviar o mínimo de dados e não registrar
      prompts/respostas com dados pessoais nos logs.
  - Verificar: logs não contêm e-mail, nome ou objetivo da usuária.
- [ ] **6.7** Manter as sugestões de IA apenas na sessão PHP entre a tela de
      revisão (T14) e a aprovação: **não** persistir em tabela de histórico.
      Após aprovação, viram atividades normais; após descarte, são
      descartadas.
  - Verificar: `SHOW TABLES;` não lista tabela de histórico de IA.

### Fase 7 — Qualidade e entrega

- [x] **7.1** Revisar segurança: SQL injection, XSS, CSRF, sessão, uploads
      (se houver), mensagens de erro em produção.
  - Verificar: checklist de segurança preenchido no README.
- [x] **7.2** Revisar acessibilidade básica: labels, foco visível, contraste,
      navegação por teclado.
  - Verificar: percorrer o fluxo principal só com o teclado.
- [x] **7.3** Testar responsividade nas larguras 360px, 768px e 1280px.
  - Verificar: sem rolagem horizontal e sem elementos sobrepostos.
- [x] **7.4** Escrever `README.md` com instalação, banco, `.env` e execução.
  - Verificar: seguir o README do zero em uma pasta limpa funciona.
- [x] **7.5** Executar o roteiro de teste ponta a ponta (cadastro → área →
      trilha → atividades → progresso → IA → logout).
  - Verificar: todas as etapas passam sem erro no log do PHP.
- [x] **7.6** Revisão final do código e limpeza de arquivos temporários.
  - Verificar: `git status` limpo, sem arquivos de teste esquecidos.

---

## 3. Definição de pronto (por tarefa)

Uma tarefa só é considerada concluída quando:

1. O comportamento descrito funciona no navegador.
2. `php -l` passa nos arquivos alterados.
3. Não há warnings/notices no log do PHP nem erros no console do navegador.
4. A verificação da própria tarefa foi executada.
5. Foi feito um commit pequeno, com mensagem clara.

## 4. Ordem recomendada

Fase 0 → 1 → 2 → 3 → 4 → 5 → 6.5 (POO) → 6 (IA) → 7 → 8 → 10 → 11.

As fases 2 e 3 podem trocar de ordem, mas a Fase 1 (autenticação) deve vir
primeiro porque todas as demais dependem de saber quem é a usuária.

## 5. Refatoração para POO (executar agora)

> Refatoração incremental: **não altera banco, telas nem comportamento**.
> Cada passo termina com `php -l` passando e o fluxo principal funcionando.

- [x] **6.5.1** Criar `includes/classes/` e mover a conexão PDO de
      `includes/db.php` para uma classe `Database` (singleton ou estática).
      Manter `includes/db.php` como wrapper para não quebrar chamadas.
  - Verificar: `php -l` passa; login e painel continuam funcionando.
- [x] **6.5.2** Criar classe `Usuario` (cadastro, login, sessão,
      `exigir_login`) e substituir as funções equivalentes de
      `includes/auth.php` e `includes/functions.php`, mantendo wrappers
      onde houver muitas chamadas.
  - Verificar: cadastro → login → logout → painel sem regressão.
- [x] **6.5.3** Criar classe `Area` para o catálogo (`areas/index.php`,
      `areas/ver.php`).
  - Verificar: as 3 áreas do seed continuam abrindo com conteúdo próprio.
- [x] **6.5.4** Criar classes `Trilha` e `Atividade` com CRUD e
      `calcular_progresso()`, migrando as funções de `includes/functions.php`.
  - Verificar: painel e detalhe da trilha mostram os mesmos números.
- [x] **6.5.5** Remover de `includes/functions.php` as funções já migradas
      para classes.
  - Verificar: `git grep` não acha chamadas antigas; nenhuma função órfã.
- [x] **6.5.6** Rodar o roteiro ponta a ponta (cadastro → área → trilha →
      atividade → progresso → logout) e confirmar que nada mudou visualmente.
  - Verificar: nenhum erro no log do PHP; `git status` limpo após commit.

## 6. Temas futuros (cronograma do professor)

- **Tema 13 (Pesquisa, filtros e API JSON):** painel já feito na Fase 5.
  Busca por título, filtro por área e endpoint JSON entram como Fase 8.
- **Tema 17 (Publicação e documentação):** deploy e README completo
  (a tarefa 7.4 cobre o README; o deploy entra como Fase 10).
- **Tema 18 (Validação e apresentação):** teste com usuárias reais e
  apresentação final, como Fase 11.
