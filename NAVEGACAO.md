# NAVEGACAO.md — TechPath

Mapa de telas, fluxo de navegação e estados de interface do MVP.
Complementa `PRODUCT.md` (escopo) e `PLANO.md` (tarefas). As regras visuais
estão em `DESIGN.md`.

> **Princípio:** toda tela precisa responder a quatro perguntas: o que a
> usuária vê ao abrir, o que ela pode fazer, o que acontece enquanto algo
> carrega e o que aparece quando dá certo ou errado.

---

## 1. Mapa de telas

| # | Tela | Arquivo | Acesso | Objetivo |
|---|------|---------|--------|----------|
| T1 | Login | `login.php` | Visitante | Entrar na conta |
| T1.1 | Recuperar senha | `recuperar-senha.php` | Visitante | Solicitar link de redefinição |
| T1.2 | Redefinir senha | `redefinir-senha.php?token=` | Visitante | Definir nova senha |
| T2 | Cadastro | `cadastro.php` | Visitante | Criar conta |
| T3 | Áreas | `areas/index.php` | Público | Descobrir áreas da tecnologia |
| T4 | Detalhe da área | `areas/ver.php?id=` | Público | Conhecer uma área |
| T5 | Painel | `painel.php` | Logada | Ver resumo e atalhos |
| T6 | Minhas trilhas | `trilhas/index.php` | Logada | Listar trilhas e modelos |
| T7 | Detalhe da trilha | `trilhas/ver.php?id=` | Dona da trilha | Ver atividades e progresso |
| T8 | Criar trilha | `trilhas/criar.php` | Logada | Criar trilha do zero |
| T9 | Editar trilha | `trilhas/editar.php?id=` | Dona da trilha | Alterar dados da trilha |
| T10 | Personalizar modelo | `trilhas/personalizar.php?modelo=` | Logada | Copiar trilha modelo |
| T11 | Criar atividade | `atividades/criar.php?trilha=` | Dona da trilha | Adicionar atividade |
| T12 | Editar atividade | `atividades/editar.php?id=` | Dona da trilha | Alterar atividade |
| T13 | Assistente acadêmico | `ia/chat.php?trilha=` | Dona da trilha | Conversar e gerar sugestões |
| T14 | Revisar sugestões | `ia/revisar.php?trilha=` | Dona da trilha | Aprovar o que entra |
| T15 | Página de erro | `erro.php?codigo=` | Público | Explicar 403/404/500 |
| — | Ações (sem tela) | `logout.php`, `atividades/concluir.php`, `atividades/excluir.php`, `trilhas/excluir.php` | Logada | Ações via POST |

**Telas fora do MVP:** perfil, configurações, rede social, cursos e
histórico de conversas. Não criar.

### Guarnições de acesso

- Rotas protegidas exigem sessão válida; visitante é enviado para
  `login.php?proximo=<caminho>`.
- `proximo` só aceita caminho interno (começa com `/` e não com `//`), para
  evitar redirecionamento para sites externos.
- Logada que abre `login.php` ou `cadastro.php` vai para `painel.php`.
- Dado de outra usuária responde como **404** (não revela que existe).

---

## 2. Fluxo principal de navegação

```text
                        ┌──────────────┐
                        │  Visitante    │
                        └──────┬───────┘
             ┌─────────────────┼──────────────────┐
             ▼                 ▼                  ▼
        ┌─────────┐      ┌───────────┐      ┌────────────┐
        │ T1 Login│◄────►│ T2 Cadastro│      │ T3 Áreas   │
        └────┬────┘      └───────────┘      └─────┬──────┘
             │ login ok                           │
             ▼                                    ▼
        ┌─────────┐                        ┌────────────┐
        │ T5 Painel│◄──────────────────────│ T4 Detalhe │
        └────┬────┘                        └────────────┘
             │
     ┌───────┼─────────────────┐
     ▼       ▼                 ▼
┌─────────┐ ┌──────────────┐ ┌───────────────┐
│ T6      │ │ Áreas (T3)   │ │ T8 Criar      │
│ Trilhas │ └──────────────┘ │ trilha        │
└────┬────┘                  └───────┬───────┘
     │                               │
     ▼                               ▼
┌──────────────┐  modelo      ┌──────────────┐
│ T7 Trilha    │◄─────────────│ T10 Copiar   │
│ (atividades) │              │ modelo       │
└──┬────┬───┬──┘              └──────────────┘
   │    │   │
   │    │   └──────────────► T13 Assistente acadêmico ──► T14 Revisar ──► T7
   │    └──────────────────► T11/T12 Atividade
   └───────────────────────► T9 Editar trilha

Header (sempre): logo → Painel · Áreas · Trilhas · Sair
```

### Passo a passo do fluxo principal

1. **Chegada:** visitante vê `login.php`; pode ir para `cadastro.php` ou
   explorar `areas/index.php` sem conta.
2. **Entrada:** após login ou cadastro, cai no **Painel**.
3. **Exploração:** Painel → Áreas → Detalhe da área.
4. **Primeira trilha:** do detalhe da área, botão "Criar trilha nesta área"
   abre o formulário com a área pré-selecionada; alternativa é usar um
   **modelo** em Minhas trilhas.
5. **Organização:** na trilha, adiciona atividades, edita, conclui.
6. **Acompanhamento:** o progresso atualiza na trilha e no Painel.
7. **Assistente acadêmico (opcional):** na trilha, "Sugerir com IA" →
   Assistente acadêmico (chat local, até 6 mensagens) → gerar sugestões →
   revisão → só entra o que for aprovado. A conversa fica apenas na sessão
   e é limpa ao sair ou gerar.
8. **Saída:** "Sair" no header encerra a sessão e volta ao login.

### Fluxos secundários

- **Cadastro:** formulário → sucesso → login com mensagem "Conta criada!".
- **Recuperação de senha:** login → "Esqueci minha senha" → link exibido
  na tela (caráter acadêmico, sem e-mail) → nova senha → login.
- **Personalizar modelo:** modelo → confirmação → cópia editável.
- **Excluir:** sempre pede confirmação e nunca é link GET.
- **Sessão expirada:** qualquer rota protegida → login com aviso.
- **Erro:** página amigável com caminho de volta.

---

## 3. Padrões globais de estado

### 3.1 Carregamento

O PHP renderiza a página pronta, então **não há spinner de página**. O
carregamento aparece apenas em ações:

| Situação | Comportamento |
|----------|---------------|
| Envio de formulário | Botão fica `disabled`, texto vira "Salvando…" / "Entrando…" e `aria-busy="true"` no formulário |
| Concluir atividade | Controle desabilitado + "Atualizando…" |
| Assistente acadêmico (chat local) | Envio normal do formulário; a conversa é recarregada com a resposta local e mostra o indicador breve "Assistente está pensando..." (sem esqueleto) |
| Exclusão | Botão "Excluindo…" |
| Navegação normal | Sem estado artificial; o navegador mostra o carregamento padrão |

> Não usar tela de loading global, overlay bloqueante nem atraso artificial.

### 3.2 Lista vazia

Toda lista tem um estado vazio com: título curto, uma frase de orientação e
**uma ação principal**. Nunca deixar apenas "Nenhum registro".

### 3.3 Sucesso

Mensagem temporária no topo do conteúdo (flash), com `role="status"`,
fechável e tom positivo. Depois de POST bem-sucedido, sempre redirecionar
(POST → Redirect → GET) para evitar reenvio.

### 3.4 Erro

- **Erro de campo:** texto abaixo do campo + borda vermelha + foco no
  primeiro campo inválido.
- **Erro de formulário:** resumo no topo com links para os campos.
- **Erro de ação:** faixa de erro no topo, mantendo os dados digitados.
- **Erro de página:** tela T15 com código, explicação e botão "Voltar".
- Mensagens de erro nunca expõem detalhes técnicos, SQL ou dados de outra
  conta.

### 3.5 Mensagens flash padronizadas

| Chave | Texto | Tipo |
|-------|-------|------|
| `cadastro_ok` | "Conta criada! Entre para começar." | sucesso |
| `login_erro` | "E-mail ou senha incorretos." | erro |
| `sessao_expirada` | "Sua sessão expirou. Entre novamente." | aviso |
| `sem_permissao` | "Você não tem acesso a esta página." | erro |
| `trilha_criada` | "Trilha criada! Agora adicione suas atividades." | sucesso |
| `trilha_editada` | "Alterações salvas." | sucesso |
| `trilha_excluida` | "Trilha excluída." | sucesso |
| `modelo_copiado` | "Trilha criada a partir do modelo. Personalize como quiser." | sucesso |
| `atividade_criada` | "Atividade adicionada à trilha." | sucesso |
| `atividade_editada` | "Atividade atualizada." | sucesso |
| `atividade_excluida` | "Atividade excluída." | sucesso |
| `status_ok` | "Progresso atualizado." | sucesso |
| `ia_adicionada` | "Sugestões adicionadas à trilha." | sucesso |
| `ia_vazia` | "Selecione ao menos uma sugestão." | aviso |
| `erro_generico` | "Não foi possível concluir a ação. Tente novamente." | erro |

---

## 4. Especificação das telas

### T1 — Login (`login.php`)

**Quando aparece:** visitante, sessão expirada ou após logout.

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| E-mail | `email`, `autocomplete="username"` | obrigatório, formato válido |
| Senha | `password`, `autocomplete="current-password"` | obrigatório |

**Botões:** "Entrar" (primário, largura total no celular); link "Criar
conta"; link "Esqueci minha senha"; link "Voltar para o início"
(opcional).

**Mensagens:** erro genérico de credenciais; aviso de sessão expirada;
sucesso de cadastro; sucesso de redefinição de senha.

**Estados**

- **Carregando:** botão "Entrando…" desabilitado.
- **Lista vazia:** não se aplica.
- **Sucesso:** redireciona para o Painel (ou `proximo` validado).
- **Erro:** faixa "E-mail ou senha incorretos."; campos preservados, senha
  limpa; foco no e-mail.
- **Erro de validação:** "Informe um e-mail válido." / "Informe sua senha."

**Wireframe (celular)**

```text
┌──────────────────────────┐
│ TechPath                 │
│                          │
│ Entrar                   │
│ Entre para continuar     │
│                          │
│ E-mail                   │
│ [______________________] │
│ Senha                    │
│ [______________________] │
│                          │
│ [       Entrar       ]   │
│                          │
│ Não tem conta? Criar     │
└──────────────────────────┘
```

### T1.1 — Recuperar senha (`recuperar-senha.php`)

**Quando aparece:** ao clicar em "Esqueci minha senha" em T1.

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| E-mail | `email`, `autocomplete="email"` | obrigatório, formato válido |

**Botões:** "Gerar link de redefinição" (primário); links "Pedir outro
link" (após gerar) e "Voltar para o login".

**Mensagens:** link gerado com aviso "Ambiente acadêmico: o TechPath não
envia e-mails. Este link é exibido apenas nesta tela, vale por 1 hora e
só pode ser usado uma vez."; e-mail inexistente mostra mensagem genérica
"Se o e-mail estiver cadastrado, geramos um link de redefinição de senha."
sem exibir link; "Informe um e-mail válido.".

**Estados**

- **Carregando:** não se aplica.
- **Lista vazia:** não se aplica.
- **Sucesso:** e-mail cadastrado gera token de 1 hora e exibe o link na
  própria tela (limitação acadêmica: o projeto não tem SMTP nem serviço
  externo de e-mail).
- **E-mail inexistente:** mensagem genérica sem link.
- **Erro:** CSRF inválido mostra "Sessão expirada. Tente novamente.".

### T1.2 — Redefinir senha (`redefinir-senha.php?token=`)

**Quando aparece:** ao abrir o link gerado em T1.1.

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| Nova senha | `password`, `autocomplete="new-password"` | obrigatório, mínimo 8 caracteres |
| Confirmar nova senha | `password`, `autocomplete="new-password"` | obrigatório, igual à nova senha |

**Token:** vem no link e é preservado em campo oculto; é armazenado
apenas como hash SHA-256, expira em 1 hora e é invalidado após o uso.

**Botões:** "Salvar nova senha" (primário); links "Solicitar novo link" e
"Voltar para o login".

**Mensagens:** "A senha precisa ter pelo menos 8 caracteres."; "As senhas
não coincidem."; "Link inválido ou expirado. Solicite um novo link de
redefinição."; sucesso redireciona ao login com "Senha redefinida! Entre
com a nova senha.".

**Estados**

- **Carregando:** não se aplica.
- **Lista vazia:** não se aplica.
- **Sucesso:** atualiza o hash da senha, invalida o token e redireciona
  para T1.
- **Token inválido, expirado ou usado:** faixa de erro e link para T1.1,
  sem formulário.
- **Erro de validação:** erros inline nos campos, mantendo o token válido
  no formulário.
- **Erro:** CSRF inválido mostra "Sessão expirada. Tente novamente.".

### T2 — Cadastro (`cadastro.php`)

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| Nome | texto | obrigatório, 2–80 caracteres |
| E-mail | `email` | obrigatório, válido, único |
| Senha | `password` | mínimo 8 caracteres |
| Confirmar senha | `password` | igual à senha |

**Botões:** "Criar conta" (primário); "Mostrar senhas" (opcional, JS, com
`aria-pressed`); link "Já tenho conta".

**Mensagens:** erro por campo; "Este e-mail já está cadastrado. Tente
entrar."; sucesso "Conta criada! Entre para começar."

**Estados**

- **Carregando:** "Criando conta…" desabilitado.
- **Sucesso:** redireciona para login com flash.
- **Erro:** erros inline + resumo no topo; dados preservados (menos senhas).
- **E-mail duplicado:** erro no campo e-mail, com link para login.

**Wireframe (celular)**

```text
┌──────────────────────────┐
│ TechPath                 │
│ Criar conta              │
│                          │
│ Nome                     │
│ [______________________] │
│ E-mail                   │
│ [______________________] │
│ Senha                    │
│ [______________________] │
│ Confirmar senha          │
│ [______________________] │
│ [ ] Mostrar senhas       │
│                          │
│ [      Criar conta    ]  │
│ Já tenho conta           │
└──────────────────────────┘
```

### T3 — Áreas (`areas/index.php`)

**Campos:** nenhum (sem busca no MVP).

**Botões:** cada cartão é um link "Ver detalhes" para T4. No topo, link
"Minhas trilhas" se logada.

**Mensagens:** vazio "Ainda não há áreas publicadas. Volte em breve.";
erro "Não foi possível carregar as áreas. Tente novamente."

**Estados**

- **Carregando:** não se aplica (renderização no servidor).
- **Lista vazia:** cartão de estado vazio com ação "Ir para o início".
- **Sucesso:** grade de áreas com nome, resumo curto e "Ver detalhes".
- **Erro:** faixa de erro com botão "Tentar novamente" (recarrega).
- **Público:** não exige login.

### T4 — Detalhe da área (`areas/ver.php?id=`)

**Conteúdo:** nome, resumo, e seções "O que é", "Onde atuar",
"Conhecimentos", "Exemplos práticos", "Por onde começar".

**Botões:** "Criar trilha nesta área" (logada; visitante vai para login com
retorno) e "Voltar para áreas". Opcional: "Ver trilhas desta área".

**Mensagens:** "Área não encontrada." (id inválido ou inexistente).

**Estados**

- **Carregando:** não se aplica.
- **Lista vazia:** se uma seção não tiver conteúdo, ocultar a seção (não
  mostrar título vazio).
- **Sucesso:** conteúdo completo + CTA.
- **Erro:** T15 com 404 e botão "Ver todas as áreas".

### T5 — Painel (`painel.php`)

**Conteúdo:** saudação "Olá, {nome}", três cartões de resumo (trilhas em
andamento, trilhas concluídas, atividades pendentes), lista "Continue de
onde parou" (até 5 trilhas com barra de progresso) e atalhos "Explorar
áreas" / "Criar trilha".

**Campos:** nenhum.

**Botões:** "Criar trilha" (primário), "Explorar áreas" (secundário),
"Abrir" em cada trilha.

**Mensagens:** vazio "Você ainda não tem trilhas. Explore as áreas ou crie
sua primeira trilha."; erro "Não foi possível carregar seu resumo."

**Estados**

- **Carregando:** não se aplica.
- **Lista vazia:** estado vazio com os dois botões acima.
- **Sucesso:** números e lista atualizados.
- **Erro:** faixa de erro + "Tentar novamente".
- **Parcial:** se o resumo falhar, ainda mostrar os atalhos (não quebrar a
  página inteira).

### T6 — Minhas trilhas (`trilhas/index.php`)

**Estrutura:** duas abas — "Minhas trilhas" (padrão) e "Modelos"
(`?aba=modelos`).

**Campos:** nenhum. (Filtro por área fica para depois do MVP.)

**Botões:** "Criar trilha"; por cartão: "Abrir", "Editar", "Excluir" (minhas)
ou "Personalizar", "Ver" (modelos).

**Mensagens:** vazio minhas "Você ainda não criou trilhas."; vazio modelos
"Nenhum modelo disponível."; sucesso de exclusão.

**Estados**

- **Carregando:** não se aplica.
- **Aba vazia:** estado vazio com "Criar trilha" / "Usar um modelo".
- **Sucesso:** cartões com título, área (badge), "3 de 8 atividades" e
  progresso.
- **Erro:** faixa de erro.
- **Confirmação de exclusão:** diálogo "Excluir a trilha '{título}'? As
  atividades dela também serão excluídas. Esta ação não pode ser desfeita."
  com "Cancelar" e "Excluir" (perigo).

**Wireframe (computador)**

```text
┌─────────────── header: logo · Painel · Áreas · Trilhas · Sair ───────────────┐
│ Minhas trilhas                                  [ + Criar trilha ]           │
│ [ Minhas trilhas ] [ Modelos ]                                              │
│ ┌─────────────────────┐ ┌─────────────────────┐ ┌─────────────────────┐     │
│ │ Fundamentos de Web  │ │ Lógica com Python   │ │ …                   │     │
│ │ Frontend · 3 de 8   │ │ Dados · 0 de 5      │ │                     │     │
│ │ ▓▓▓▓▓░░░░░ 38%      │ │ ░░░░░░░░░░ 0%       │ │                     │     │
│ │ Abrir  Editar  Excluir │ │ Abrir  Editar  Excluir │ │                  │     │
│ └─────────────────────┘ └─────────────────────┘ └─────────────────────┘     │
└─────────────────────────────────────────────────────────────────────────────┘
```

### T7 — Detalhe da trilha (`trilhas/ver.php?id=`)

**Conteúdo:** título, área (se houver), descrição, progresso ("3 de 8
concluídas — 38%"), lista de atividades e ações.

**Campos:** nenhum (edição é em T9/T12).

**Botões:** "Adicionar atividade" (primário), "Editar trilha", "Sugerir com
IA", "Excluir trilha" (perigo, menos destacado). Por atividade:
"Concluir"/"Reabrir", "Editar", "Excluir", link do material.

**Mensagens:** vazio "Esta trilha ainda não tem atividades. Adicione a
primeira para começar a acompanhar seu progresso."; sucesso ao concluir
"Progresso atualizado."; erro "Não foi possível atualizar o status."

**Estados**

- **Carregando:** ao concluir, controle desabilitado com "Atualizando…".
- **Lista vazia:** estado vazio + "Adicionar atividade"; progresso 0%.
- **Sucesso:** item marcado, contadores e barra recalculados.
- **Erro:** faixa de erro e status anterior mantido.
- **Sem permissão:** T15 com 404.
- **100%:** barra completa, badge "Concluída" e mensagem positiva discreta.

**Wireframe (celular)**

```text
┌──────────────────────────┐
│ ← Trilhas       ⋮ Menu   │
├──────────────────────────┤
│ Fundamentos de Web       │
│ Frontend                 │
│ 3 de 8 concluídas — 38%  │
│ ▓▓▓▓▓░░░░░░░░░           │
│ [ Adicionar atividade ]  │
├──────────────────────────┤
│ ☑ HTML básico            │
│   Concluída · material   │
│ ☐ CSS: layout            │
│   Pendente · material    │
│ ☐ JavaScript: DOM        │
├──────────────────────────┤
│ Editar trilha            │
│ Sugerir com IA           │
│ Excluir trilha           │
└──────────────────────────┘
```

### T8 — Criar trilha (`trilhas/criar.php`)

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| Título | texto | obrigatório, 3–100 caracteres |
| Descrição | textarea | opcional, até 500 caracteres |
| Área | select | opcional; pré-selecionada se veio de T4 |

**Botões:** "Criar trilha" (primário), "Cancelar" (volta sem salvar).

**Mensagens:** "Trilha criada! Agora adicione suas atividades."; erros por
campo; "Não foi possível criar a trilha. Tente novamente."

**Estados**

- **Carregando:** "Criando…" desabilitado.
- **Sucesso:** redireciona para T7 da trilha nova.
- **Erro de validação:** mensagens inline + resumo; dados preservados.
- **Erro de servidor:** faixa de erro; dados preservados.
- **Cancelar:** se houver alterações, confirmar "Descartar o que foi
  digitado?".

### T9 — Editar trilha (`trilhas/editar.php?id=`)

**Campos:** mesmos de T8, preenchidos.

**Botões:** "Salvar alterações" (primário), "Cancelar".

**Mensagens:** "Alterações salvas."; "Trilha não encontrada."; erros de
validação.

**Estados**

- **Carregando:** "Salvando…".
- **Sucesso:** redireciona para T7.
- **Erro:** mensagens inline; dados preservados.
- **Sem permissão:** 404 (não 403, para não revelar existência).

### T10 — Personalizar modelo (`trilhas/personalizar.php?modelo=`)

**Conteúdo:** prévia do modelo (título, descrição, quantidade de atividades)
e aviso "O modelo original não será alterado."

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| Nome da minha trilha | texto | obrigatório, pré-preenchido com "{título} — minha versão" |

**Botões:** "Criar minha cópia" (primário), "Cancelar".

**Mensagens:** "Trilha criada a partir do modelo. Personalize como quiser.";
"Modelo não encontrado."

**Estados**

- **Carregando:** "Criando cópia…".
- **Sucesso:** T7 da cópia, com as atividades já copiadas como pendentes.
- **Erro:** mensagem no topo, sem perder o nome digitado.
- **Modelo vazio:** permitir cópia com aviso "Este modelo ainda não tem
  atividades.".

### T11 — Criar atividade (`atividades/criar.php?trilha=`)

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| Título | texto | obrigatório, 3–120 caracteres |
| Link do material | `url` | opcional, deve começar com `http://` ou `https://` |

**Botões:** "Adicionar atividade" (primário), "Cancelar".

**Mensagens:** "Atividade adicionada à trilha."; "Informe um link começando
com http:// ou https://"; "Não foi possível adicionar a atividade."

**Estados**

- **Carregando:** "Adicionando…".
- **Sucesso:** volta para T7 com flash; nova atividade no fim da lista,
  status "Pendente".
- **Erro:** mensagens inline; dados preservados.
- **Sem permissão:** 404.

### T12 — Editar atividade (`atividades/editar.php?id=`)

**Campos:** título e link, preenchidos. (Status muda pelo controle da T7.)

**Botões:** "Salvar alterações", "Cancelar".

**Mensagens:** "Atividade atualizada."; erros de validação.

**Estados**

- **Carregando:** "Salvando…".
- **Sucesso:** volta para T7.
- **Erro:** mensagens inline.
- **Sem permissão:** 404.

### T13 — Assistente acadêmico (`ia/chat.php?trilha=`)

**Conteúdo:** chat curto do **Assistente acadêmico** (gerador local), com no
máximo 6 mensagens da usuária; a conversa fica apenas na sessão PHP e não é
gravada em banco. Aviso no topo como badge discreto, em céu (sem lavanda):
título "Assistente acadêmico" e linha "Respostas geradas localmente para fins
de estudo." Aviso de privacidade: "Não envie seu nome, e-mail ou outros dados
pessoais. Compartilhe apenas a área, o nível e o objetivo de estudo." A tela
mostra trilha, área e nível detectado na
conversa (ou "não informado") como contexto. Balões da usuária ficam à
direita em rosa claro; os do assistente à esquerda em branco com borda,
largura máxima de ~70%.

**Campos**

| Campo | Tipo | Regras |
|-------|------|--------|
| Sua mensagem | textarea | obrigatório, 1–500 caracteres |

Abaixo do campo há chips de sugestão rápida: "Frontend", "Dados", "Design",
"Por onde começar" e "Quero praticar"; clicar preenche e envia a mensagem.
Ao enviar, aparece o indicador "Assistente está pensando...". A página faz
auto-scroll até a última mensagem e foca o campo ao abrir.

**Botões:** "Enviar mensagem" (primário); "Gerar sugestões a partir da
conversa" (primário, sempre visível); "Limpar conversa" (discreto); "←
Voltar para a trilha" (também limpa a conversa).

**Mensagens:** "Escreva uma mensagem para continuar."; "Limite de 6
mensagens atingido. Gere as sugestões a partir da conversa ou limpe a
conversa para começar outra."; "Sessão expirada. Tente novamente."; "Não foi
possível gerar sugestões. Tente novamente."; "Envie ao menos uma mensagem
antes de gerar sugestões."

**Estados**

- **Conversa vazia:** mensagem inicial do assistente de exemplo.
- **Conversa:** turnos da usuária e respostas locais curtas do gerador
  `includes/ia_exemplos.php`. O texto é normalizado (minúsculas, sem acentos,
  hífen vira espaço) e a área/nível são detectados por sinônimos ("front-end"
  reconhece Frontend). Com área reconhecida, responde com 2–3 sugestões
  específicas (título + descrição); com "por onde começar", devolve plano curto
  em 3 passos; sem área, pede uma informação que falta em vez de repetir a
  frase genérica. As sugestões montadas ficam guardadas na sessão para T14.
- **Variação:** respostas seguidas sem área não repetem a mesma frase; o
  gerador avança entre variantes/etapas.
- **Limite:** ao chegar a 6 mensagens, o campo dá lugar ao aviso com os
  botões de gerar sugestões e limpar conversa.
- **Sucesso:** POST → Redirect → GET; recarregar não duplica mensagens.
- **Gerar sugestões:** usa as sugestões guardadas na sessão (ou monta até 3
  específicas da área), limpa a conversa da sessão e redireciona para T14.
- **Limpar ou sair:** "Limpar conversa" ou "Voltar para a trilha" apaga
  conversa e sugestões da sessão.
- **Sem permissão:** 404.

### T14 — Revisar sugestões (`ia/revisar.php?trilha=`)

**Conteúdo:** lista de sugestões geradas pelo Assistente acadêmico (título +
descrição curta), guardadas apenas na sessão PHP, todas **desmarcadas** por
padrão; link "Selecionar todas". Aviso visível de que o assistente é de
exemplo do MVP.

**Campos:** checkbox por sugestão.

**Botões:** "Adicionar selecionadas" (primário), "Descartar sugestões",
"Gerar novamente" (volta para T13 com conversa nova).

**Mensagens:** "Sugestões adicionadas à trilha."; "Selecione ao menos uma
sugestão."; "Estas sugestões expiraram. Gere novamente."

**Estados**

- **Carregando:** "Adicionando…".
- **Lista vazia:** "Nenhuma sugestão disponível. Gere novamente."
- **Sucesso:** volta para T7 com as atividades marcadas como sugestão de
  IA e status pendente; aprovar 2 de 3 cria exatamente 2 atividades.
- **Erro:** faixa de erro; seleção preservada.
- **Expiração:** sugestões ficam só na sessão e somem ao sair da tela, ao
  descartar ou ao gerar novamente.

### T15 — Página de erro (`erro.php?codigo=`)

**Conteúdo:** código (403/404/500), título curto, explicação sem termos
técnicos e ação de saída.

**Botões:** "Voltar ao painel" (logada) ou "Ir para o login" (visitante);
"Ver áreas" (opcional).

**Mensagens por código**

| Código | Título | Texto |
|--------|--------|-------|
| 403 | "Acesso não permitido" | "Você não tem permissão para abrir esta página." |
| 404 | "Página não encontrada" | "O endereço não existe ou o conteúdo foi removido." |
| 500 | "Algo deu errado" | "Tente novamente em instantes. Se continuar, avise o suporte." |

**Estados:** não se aplica carregamento; sempre renderizar com o código
correto no `HTTP` status.

---

## 5. Desenho responsivo (visão geral)

### Celular (até 639px)

- Uma coluna; conteúdo com 16px de margem lateral.
- Header compacto (56px) com logo e menu recolhível (`<details>`).
- Botões de ação principais com largura total e altura ≥ 44px.
- Cada trilha/atividade vira um cartão empilhado (sem tabela).
- Formulários em uma coluna, labels acima dos campos.
- Ações secundárias ("Editar", "Excluir") agrupadas em uma linha discreta.
- Barra de progresso sempre visível no topo da trilha.

### Computador (a partir de 1024px)

- Container central de até 1080px.
- Header em linha única: logo à esquerda, navegação e "Sair" à direita.
- Painel em grade de 3 colunas para os cartões de resumo.
- Listas de trilhas em grade de 2–3 colunas.
- Formulários continuam em coluna única, com largura máxima de 640px
  (legibilidade).
- Área de detalhe com conteúdo principal e coluna lateral opcional para
  ações.

### Tablet (640–1023px)

- Uma ou duas colunas, conforme o componente; nunca espremer três cartões.

---

## 6. Regras de navegação e consistência

1. **Um caminho de volta** em toda tela: link "Voltar" ou migalha simples.
2. **Ação primária única** por tela; o resto é secundário.
3. **Ações destrutivas** sempre em vermelho, com confirmação e nunca como
   link GET.
4. **Sem modais para navegação**; modal só para confirmação curta.
5. **Foco visível** em todos os elementos interativos.
6. **Mensagens no topo** do conteúdo, nunca em alerta do navegador.
7. **Nada de perda silenciosa**: sair de formulário com dados pede
   confirmação.
8. **Mesmo vocabulário** em todas as telas: "trilha", "atividade",
   "concluída", "pendente".
9. **URLs previsíveis**: `?id=` para recurso, `?trilha=` para vínculo,
   `?aba=` para alternância.
10. **Estados testáveis**: toda tela com lista deve ter um dado de teste
    vazio e um preenchido no roteiro de QA.

---

## 7. Checklist de navegação (para validar a implementação)

- [ ] Visitante consegue ver Áreas sem login.
- [ ] Rota protegida sem sessão leva ao login e volta ao destino original.
- [ ] Cadastro bem-sucedido leva ao login com mensagem.
- [ ] Login bem-sucedido leva ao Painel.
- [ ] Toda lista vazia tem texto e ação.
- [ ] Toda ação POST mostra sucesso e redireciona.
- [ ] Erros de formulário mantêm os dados digitados.
- [ ] Nenhuma tela mostra dado de outra usuária.
- [ ] Menu funciona com teclado no celular e no computador.
- [ ] Nenhuma ação destrutiva acontece por GET.
- [ ] Todas as telas têm um caminho de volta.
