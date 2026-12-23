# DESIGN.md — TechPath

Sistema visual do MVP: cores, tipografia, espaçamento, componentes e regras
de responsividade. Deve ser lido junto com `NAVEGACAO.md` (telas e estados)
e seguido na implementação do `assets/css/style.css`.

> **Objetivo do desenho:** transmitir acolhimento e clareza para quem está
> começando, sem parecer infantil. Interface calma, legível e previsível —
> a tecnologia é o assunto, não o obstáculo.

---

## 1. Princípios

1. **Clareza antes de beleza.** Uma ação principal por tela, texto direto.
2. **Acolhimento sem infantilizar.** Cores vivas em detalhes, muito espaço
   em branco e linguagem respeitosa.
3. **Previsível.** Mesmo botão, mesma cor, mesmo lugar em todas as telas.
4. **Mobile-first.** Desenhar para 360px e ampliar; nunca o contrário.
5. **Acessível por padrão.** Contraste, foco visível, rótulos e teclado não
   são etapa final.
6. **Leve.** Sem CDN. Fontes self-hosted (arquivo no projeto, licença OFL)
   são permitidas. Sem ícones decorativos pesados, sem animações que
   distraiam.

---

## 2. Identidade

- **Nome:** TechPath
- **Assinatura visual:** caminho/trilha. Usar a metáfora em detalhes
  discretos (linha de progresso, marcadores de etapa), não em ilustrações
  grandes.
- **Tom:** "você" direto, encorajador, sem jargão. Ex.: "Você ainda não tem
  trilhas" em vez de "Nenhum registro encontrado".
- **Logotipo:** ícone do notebook (favicon.svg) + texto "TechPath" em
  system-ui 700, cor vinho (#9d174d). Sem troféu. Favicon: notebook,
  em favicon.svg, icon-192.png, icon-512.png, apple-touch-icon.png.

Faixa horizontal da trilha: assets/img/techpath-faixa-trilha.svg, com ponto
vinho → check teal → código azul → troféu dourado. Aparece no login apenas
em telas menores (< 1024px), acima do formulário; oculta no desktop.

---

## 3. Cores

Paleta **pastel** com acento vinho `#9d174d`, com contraste verificado
para WCAG 2.1 AA (texto normal ≥ 4,5:1).

### 3.1 Conceito

**Fundo neutro (`#f7f7f8`).** A cor entra em detalhes (botões, links,
badges), não no fundo. O vinho `#9d174d` é a cor-assinatura e a única cor
saturada em ação, link e navegação. O teal de conquista (`#0f766e`) é a
única outra cor saturada e fica restrito à conclusão. Os demais tons são
pastéis suaves ou neutros.

- **70%** neutros (branco, `#f7f7f8`, textos).
- **20%** pastéis (fundos de cartões, seções, badges).
- **10%** vinho de destaque (ações, links, progresso).

O pastel é sempre **fundo ou detalhe**, nunca cor de texto. Textos e ícones
informativos usam os neutros escuros ou as versões escuras das cores
semânticas.

**Banco de dados oficial do projeto:** `techpath`. Usuário de aplicação:
`techpath` (não `root`). Credenciais no `.env`, nunca no código.

### 3.2 Tokens

```css
:root {
  /* Acento — cor-assinatura */
  --cor-destaque:        #9d174d;
  --cor-destaque-escura: #831843;  /* hover/active */
  --cor-destaque-clara:  #fce7f3;  /* fundos e badges */
  --cor-destaque-suave:  #fdf2f8;  /* fundo de página/seção */
  --cor-foco:            rgba(157, 23, 77, 0.35);

  /* Primária = acento (mantém os componentes já especificados) */
  --cor-primaria:        var(--cor-destaque);
  --cor-primaria-escura: var(--cor-destaque-escura);
  --cor-primaria-clara:  var(--cor-destaque-clara);

  /* Conquista — usada SOMENTE em conclusão e progresso 100% */
  --cor-conquista:        #0f766e;  /* teal 700 */
  --cor-conquista-escura: #115e59;  /* hover */
  --cor-conquista-clara:  #ccfbf1;  /* fundo de celebração */
  --cor-conquista-suave:  #f0fdfa;

  /* Pastéis de apoio (100 — fundos) */
  --cor-pessego-claro:   #ffedd5;
  --cor-lavanda-clara:   #ede9fe;
  --cor-menta-clara:     #d1fae5;
  --cor-ceu-clara:       #e0f2fe;
  --cor-manteiga-clara:  #fef3c7;

  /* Pastéis de apoio (200 — detalhes, bordas, marcadores) */
  --cor-rosa:            #fbcfe8;
  --cor-pessego:         #fed7aa;
  --cor-lavanda:         #ddd6fe;
  --cor-menta:           #a7f3d0;
  --cor-ceu:             #bae6fd;
  --cor-manteiga:        #fde68a;

  /* Semânticas — fundo pastel + texto escuro */
  --cor-sucesso:         #065f46;
  --cor-sucesso-clara:   #d1fae5;
  --cor-aviso:           #92400e;
  --cor-aviso-clara:     #fef3c7;
  --cor-erro:            #9f1239;
  --cor-erro-clara:      #ffe4e6;
  --cor-info:            #5b21b6;
  --cor-info-clara:      #ede9fe;

  /* Azul — apoio neutro */
  --cor-azul:            #1e3a5f;
  --cor-azul-clara:      #e2e8f0;

  /* IA — lavanda/roxo EXCLUSIVO de sugestões geradas por IA */
  --cor-ia:              var(--cor-info);        /* #5b21b6 — texto */
  --cor-ia-clara:        var(--cor-info-clara);  /* #ede9fe — fundo */
  --cor-ia-borda:        #c4b5fd;                /* borda e marcadores */

  /* Neutros */
  --cor-texto:           #2e1a24;
  --cor-texto-suave:     #6b5563;
  --cor-borda:           #f2e3eb;
  --cor-borda-forte:     #e3c9d6;
  --cor-borda-campo:     #a97e93;  /* 3,45:1 — limite visível de campo */
  --cor-fundo:           #f7f7f8;
  --cor-superficie:      #ffffff;
  --cor-desabilitado:    #b9a3ae;
}
```

```css
/* Nota de uso: --cor-ia-clara (#ede9fe) é a MESMA cor de
   --cor-lavanda-clara. Isso é intencional: lavanda é sinal
   funcional de IA real (ver 3.3), usado na T14 e no badge
   .origem-ia da T7. O aviso do Assistente acadêmico (T13)
   não usa lavanda: fica em --cor-ceu-clara com --cor-texto.
   Fora dos contextos de IA, use --cor-pessego-claro (#ffedd5)
   como pastel de assinatura. */
```

**Regra de conquista:** `--cor-conquista` aparece **somente** em: badge
"Concluída", barra de progresso em 100% e no componente `.momento`. Nunca
em botão de ação, nunca em link, nunca em navegação — essas funções são do
vinho.

#### 3.2.1 Tokens de IA

`--cor-ia` e `--cor-ia-clara` reaproveitam `--cor-info` (`#5b21b6`) e
`--cor-info-clara` (`#ede9fe`) para não introduzir um roxo novo.
`--cor-ia-borda` (`#c4b5fd`) é o único tom extra e serve para bordas e
marcadores.

**Regra de IA:** lavanda/roxo é **exclusivo de contextos de IA real**. Não
usar em botão de ação, navegação ou status. O aviso do **Assistente
acadêmico** (T13) não é IA real e **não usa lavanda**: usa `--cor-ceu-clara`
com texto `--cor-texto`. Em uma mesma tela, no máximo **2 blocos lavanda
visíveis** — na T14, o conjunto de sugestões conta como **um** bloco (o
lavanda é a identidade do conjunto), e o badge/alerta pode ser o segundo.
Nunca usar lavanda em atividade manual.

### 3.3 Combinações recomendadas

O rosa pastel (`#fce7f3`) é a base de quase todo bloco pastel. Os demais
tons entram como apoio, **um por vez**:

| Combinação | Onde usar |
|------------|-----------|
| Rosa + pêssego | **padrão da interface (assinatura)** |
| Rosa + menta | confirmações (mensagens de sucesso) |
| Rosa + céu | dicas, textos informativos e aviso do Assistente acadêmico (T13) |
| Rosa + manteiga | avisos suaves |
| **Rosa + lavanda** | **blocos de IA real (T14 e badge .origem-ia da T7)** — lavanda é sinal funcional de IA, não decoração |
| **Rosa + conquista (teal)** | **progresso concluído, trilha 100%, badge "Concluída"** |

**Regra:** no máximo **dois** pastéis diferentes no mesmo bloco. Nunca
rosa, lavanda e menta juntos na mesma tela.

Menta não é mais usada para progresso concluído — esse papel é da cor de
conquista (teal). Menta fica só em confirmações (flash de sucesso).
Lavanda é exclusiva de IA. Pêssego é a assinatura geral.

### 3.4 Uso

| Cor | Onde usar | Onde **não** usar |
|-----|-----------|-------------------|
| Destaque `#9d174d` | botão principal, links, foco, barra de progresso (até 99%), item ativo | fundos grandes, textos longos |
| Destaque claro `#fce7f3` | badge de área, fundo de destaque, cabeçalho de seção | texto |
| Pastéis 100 | fundos de cartões, seções, estados vazios, ícones de apoio — **exceto lavanda, que é exclusiva de IA** | texto, botões |
| Pastéis 200 | bordas de destaque, marcadores, detalhes gráficos — **exceto lavanda, que é exclusiva de IA** | texto |
| Conquista `#0f766e` | badge "Concluída", progresso 100%, celebração | botões, links, navegação |
| Sucesso | confirmações, mensagens de sucesso | status "concluída" (usa conquista) |
| Aviso | sessão expirada, seleção vazia na IA | erros de validação |
| Erro | mensagens de erro, ação "Excluir" | textos explicativos |
| Neutros | 70% da interface | — |

**Exceção da lavanda:** `--cor-lavanda-clara` / `--cor-ia-clara`
(`#ede9fe`) só pode ser usada como fundo em contexto de IA real (T7
`.origem-ia` e T14). O aviso do Assistente acadêmico (T13) usa
`--cor-ceu-clara` com `--cor-texto`, sem lavanda. Fora dos contextos de IA
real, use `--cor-pessego-claro` como pastel 100 de assinatura.

**Contraste (medido):**

| Combinação | Razão |
|------------|-------|
| Texto `#2e1a24` sobre branco | 16,3:1 |
| Texto `#2e1a24` sobre fundo `#f7f7f8` | 15,2:1 |
| Texto suave `#6b5563` sobre branco | 6,8:1 |
| Texto `#2e1a24` sobre rosa `#fce7f3` | 13,9:1 |
| Texto `#2e1a24` sobre lavanda `#ede9fe` | 13,7:1 |
| Branco sobre destaque `#9d174d` | 7,9:1 (AA) |
| Branco sobre destaque escuro `#831843` | 9,6:1 |
| Sucesso `#065f46` sobre `#d1fae5` | 6,8:1 |
| Erro `#9f1239` sobre `#ffe4e6` | 6,7:1 |
| Aviso `#92400e` sobre `#fef3c7` | 6,4:1 |
| Info `#5b21b6` sobre `#ede9fe` | 7,6:1 |
| Conquista `#0f766e` sobre `#ccfbf1` | 4,9:1 |
| Borda de campo `#a97e93` sobre branco | 3,45:1 |

**Regras de cor:**

1. Texto branco **somente** sobre `#9d174d` ou `#831843`. Nunca sobre
   pastel.
2. Pastel nunca é cor de texto nem de botão; é fundo, borda ou forma.
3. Cor nunca é o único sinal. Status sempre tem texto ("Pendente",
   "Concluída") além da cor; erro sempre tem ícone/texto além da borda.
4. Em uma mesma tela, o vinho de destaque aparece em no máximo 3 elementos
   (ação principal, link ativo e progresso), para não competir consigo.
5. Badges de área usam os pastéis 100 em rotação, sempre com texto escuro.

---

## 4. Tipografia

```css
--fonte-base: system-ui, -apple-system, "Segoe UI", Roboto,
              "Helvetica Neue", Arial, sans-serif;
--fonte-titulo: system-ui, -apple-system, "Segoe UI", Roboto,
                "Helvetica Neue", Arial, sans-serif;
```

Sem Google Fonts (privacidade, desempenho e regra de não usar CDN).
`--fonte-titulo` usa a mesma família, mas peso **800**, reservado para
momentos de destaque (herói, título de trilha, estado vazio grande).

| Papel | Tamanho (celular → desktop) | Peso | Altura de linha | Uso |
|-------|------------------------------|------|-----------------|-----|
| **Herói (h1 de destaque)** | 2rem → 2,5rem | 800 | 1,15 | Painel, título de trilha, estado vazio grande |
| Título de página (h1) | 1,75rem → 2rem | 700 | 1,2 | demais telas |
| Título de seção (h2) | 1,375rem → 1,5rem | 600 | 1,3 | — |
| Título de cartão (h3) | 1,125rem | 600 | 1,4 | — |
| Corpo | 1rem | 400 | 1,6 | — |
| Apoio / legenda | 0,875rem | 400 | 1,5 | — |
| Rótulo de campo | 0,9375rem | 600 | 1,4 | — |

A fonte pixelada Press Start 2P foi removida do projeto. O header e os
títulos usam system-ui (peso 700/800). Não há fonte self-hosted em uso no
momento.

- Largura máxima de leitura: **68ch** (textos de área e descrições).
- Nunca texto em caixa alta para frases inteiras; apenas em badges curtos.
- Números de progresso em **peso 700** e `font-variant-numeric: tabular-nums`.
  O número "3 de 8" é informação de destaque, não legenda.

---

## 5. Espaçamento, forma e sombra

### 5.1 Escala (base 4px)

```css
--esp-1: 0.25rem;  /*  4px */
--esp-2: 0.5rem;   /*  8px */
--esp-3: 0.75rem;  /* 12px */
--esp-4: 1rem;     /* 16px */
--esp-5: 1.5rem;   /* 24px */
--esp-6: 2rem;     /* 32px */
--esp-7: 3rem;     /* 48px */
--esp-8: 4rem;     /* 64px */
```

- Entre elementos relacionados: `--esp-2`.
- Entre blocos de um formulário: `--esp-4`.
- Entre seções: `--esp-6`.
- Respiro lateral no celular: `--esp-4`; no desktop: `--esp-5`.

### 5.2 Raios e sombras

```css
--raio-sm: 6px;    /* badges, inputs pequenos */
--raio-md: 10px;   /* inputs, botões */
--raio-lg: 16px;   /* cartões, painéis */
--raio-xl: 24px;   /* cartão-destaque */
--raio-pill: 999px;

--sombra-1: 0 1px 2px rgba(17, 24, 39, 0.06);
--sombra-2: 0 4px 12px rgba(17, 24, 39, 0.08);
--sombra-3: 0 12px 32px -8px rgba(219, 39, 119, 0.18); /* destaque */
```

Usar sombra só em cartões elevados e no menu aberto. Bordas fazem o resto.
`--sombra-3` é exclusiva do `.cartao--destaque` — no máximo um por tela.

---

## 6. Layout e responsividade

### 6.1 Estrutura de página

```text
┌────────────────────────────────────────────┐
│ Header (sticky, 56px / 64px)               │
├────────────────────────────────────────────┤
│ Conteúdo (container 1080px, padding 16/24) │
│                                            │
│                                            │
├────────────────────────────────────────────┤
│ Rodapé simples (TechPath · ano)            │
└────────────────────────────────────────────┘
```

### 6.2 Breakpoints (mobile-first)

```css
/* Base: 0–639px — celular */
@media (min-width: 640px)  { /* tablet pequeno */ }
@media (min-width: 768px)  { /* tablet */ }
@media (min-width: 1024px) { /* computador */ }
```

### 6.3 Comportamento por tela

| Tela | Celular | Computador |
|------|---------|------------|
| Login/Cadastro | cartão único, 100% da largura menos 32px | cartão central de 400px |
| Painel | cartões empilhados | resumo em 3 colunas + lista |
| Áreas | 1 coluna | 2–3 colunas |
| Trilhas | 1 coluna | 2–3 colunas |
| Detalhe da trilha | atividades empilhadas | conteúdo 2/3 + ações 1/3 |
| Formulários | 1 coluna, botão full-width | 1 coluna, máximo 640px |
| Assistente acadêmico (chat) | mensagens empilhadas, bolhas até 70% | coluna única de 720px |
| Revisão de IA | cartões com checkbox | lista em coluna única de 720px |

### 6.4 Menu (sem JS)

No celular, usar `<details>` nativo:

```text
┌──────────────────────────┐
│ TechPath          Menu ▾ │
├──────────────────────────┤  ← aberto
│ Painel                   │
│ Áreas                    │
│ Minhas trilhas           │
│ Sair                     │
└──────────────────────────┘
```

No desktop, links em linha no header. Item ativo recebe
`aria-current="page"` e uma borda inferior de 2px na cor primária.

---

## 7. Componentes

### 7.1 Botões

| Variante | Aparência | Uso |
|----------|-----------|-----|
| Primário | fundo primário, texto branco | ação principal |
| Secundário | fundo branco, borda, texto primário | ações alternativas |
| Discreto (ghost) | sem fundo, texto suave | "Cancelar", "Voltar" |
| Perigo | fundo erro, texto branco | excluir (só após confirmação) |
| Link | texto primário sublinhado no hover | navegação inline |

- Altura mínima: **44px** (toque). No desktop, 40px é aceitável para ações
  secundárias.
- Padding horizontal: `--esp-4` (16px); primário no celular: largura total.
- Estados: `hover` (escurece 8%), `active` (escurece 12%), `focus-visible`
  (anel de 3px), `disabled` (opacidade 55%, cursor `not-allowed`),
  `carregando` (texto "Salvando…" + `aria-busy`).
- Classe `.btn--carregando`: `opacity` 0.7, `cursor: wait`, `::after` com
  `content: '…'`. Usada na Fase 1 do `PLANO.md` durante o processamento do
  login/cadastro.
- Nunca botão só com ícone sem `aria-label` e texto acessível.

```text
[   Criar trilha   ]   ← primário
[   Cancelar       ]   ← discreto
[   Excluir        ]   ← perigo
```

### 7.2 Campos de formulário

```text
Rótulo *                      ← 0,9375rem, peso 600
┌──────────────────────────┐
│ Placeholder / valor      │  ← 44px, borda 1px
└──────────────────────────┘
Texto de apoio (opcional)     ← 0,875rem, cinza
Mensagem de erro              ← 0,875rem, vermelho, com ícone
```

- Rótulo **acima** do campo, sempre visível (nunca só placeholder).
- Campo obrigatório marcado com `*` e explicação no topo: "* obrigatório".
- Erro: borda erro + mensagem com `id` ligado por `aria-describedby`.
- Validação controlada por JS: `.campo--erro` mostra `.error-message` (cor
  `--cor-erro`) e borda de erro; `.campo--ok` mostra `.success-message` (cor
  `--cor-sucesso`) e borda de sucesso. Nunca os dois juntos. O JS só adiciona
  a classe depois do primeiro submit ou de a usuária corrigir o campo.
- Foco: borda primária + anel suave de 3px.
- Textarea: mínimo 4 linhas, redimensionável na vertical.
- Select nativo estilizado apenas em cores/borda (sem recriar o componente).
- Checkbox/radio: alvo de 44px, caixa de 20px, rótulo clicável.

### 7.3 Cartões

- Fundo branco, borda `--cor-borda`, raio `--raio-lg`, padding `--esp-4/5`.
- Sombra `--sombra-1` apenas quando clicável (hover eleva para `--sombra-2`).
- Estrutura: título → metadados (área, contagem) → progresso → ações.
- Cartão inteiro clicável só quando houver **uma** ação; caso contrário,
  apenas o título é link.
- Cards de área (`.cartao-area`) têm hover com `translateY(-2px) scale(1.02)`
  e sombra `--sombra-2`.
- Cards de trilha (`.cartao`) têm hover apenas com `translateY(-2px)`, sem
  `scale`, porque têm múltiplas ações (Abrir/Editar/Excluir). Em
  `@media (hover: none)`, o `transform` é desligado.

### 7.4 Barra de progresso

```text
3 de 8 concluídas — 38%
▓▓▓▓▓▓░░░░░░░░░░░░
```

- Altura 8px, fundo `--cor-primaria-clara`, preenchimento primário.
- 100%: preenchimento em `--cor-conquista` (variação `.progresso--concluido`).
- Sempre acompanhada de texto com números (não depender da barra).
- Acessível: `role="progressbar"`, `aria-valuemin="0"`,
  `aria-valuemax="100"`, `aria-valuenow`, `aria-label="Progresso da trilha"`.
- Animação de largura de 200ms (respeitar `prefers-reduced-motion`).

### 7.5 Badges de status

| Status | Texto | Estilo |
|--------|-------|--------|
| Pendente | "Pendente" | fundo `--cor-aviso-clara`, texto `--cor-aviso` |
| Concluída | "Concluída" | fundo `--cor-conquista-clara`, texto `--cor-conquista` |
| Área | nome da área | fundo `--cor-primaria-clara`, texto primário |

Badge: `--raio-pill`, padding 4px 10px, 0,8125rem, peso 600. Sempre com
texto; nunca só um ponto colorido.

### 7.6 Mensagens (flash e alertas)

```text
┌────────────────────────────────────────┐
│ ✓  Trilha criada! Agora adicione…      │
└────────────────────────────────────────┘
```

- Barra lateral de 4px na cor semântica, fundo claro, texto escuro.
- Ícone simples (✓, !, i) com `aria-hidden` + texto.
- Sucesso: `role="status"`; erro: `role="alert"`.
- Fechável apenas quando não for erro de formulário.
- Erros de formulário também aparecem em resumo no topo, com links para os
  campos.

Mensagens específicas de IA (chaves de flash):

| Chave | Texto | Tipo |
|-------|-------|------|
| `ia_gerando` | "Desenhando sugestões para você…" | status |
| `ia_timeout` | "A IA demorou mais que o normal. Tente de novo ou continue sem ela." | aviso |
| `ia_vazia` | "Não encontramos sugestões para esse objetivo. Ajuste e tente de novo." | aviso |
| `ia_expirada` | "Estas sugestões ficaram para trás. Gere outras." | aviso |
| `ia_aprovar_ok` | "Sugestões adicionadas à trilha." | sucesso |
| `ia_aprovar_vazio` | "Marque ao menos uma sugestão para adicionar." | aviso |
| `ia_erro` | "Não foi possível gerar sugestões agora. Tente de novo em instantes." | erro |

`status` e `sucesso` usam `role="status"`; `aviso` também usa
`role="status"` (não interrompe); `erro` usa `role="alert"`.

### 7.7 Estados vazios

```text
        ( )        ← forma simples em SVG, aria-hidden
   Nenhuma trilha ainda
   Crie sua primeira trilha ou
   comece por um modelo.
   [ Criar trilha ]  [ Ver modelos ]
```

- Título curto + uma frase + até duas ações.
- Centralizado, largura máxima 360px, padding `--esp-7`.
- Nunca usar apenas "Nenhum resultado".

### 7.8 Carregamento

- **Botão:** mantém a largura, troca texto para gerar/salvar + `disabled`.
- **IA real (Fase 6):** 3 cartões esqueleto com animação suave de opacidade
  (1,2s), desativada em `prefers-reduced-motion`. No Assistente acadêmico
  (T13), o indicador breve é "Assistente está pensando..." durante o envio.
- **Concluir atividade:** o item mostra "Atualizando…" e fica inativo.
- **Sem overlay de página inteira.**

### 7.9 Confirmação de exclusão

Diálogo curto, foco preso nele, `Esc` cancela:

```text
Excluir a trilha "Fundamentos de Web"?
As atividades dela também serão excluídas.
Esta ação não pode ser desfeita.

[ Cancelar ]  [ Excluir ]
```

Implementação simples: `<dialog>` nativo com fallback de página de
confirmação. O POST só acontece após confirmar.

### 7.10 Navegação

- Header fixo no topo, fundo branco, borda inferior.
- Logo à esquerda; links à direita (desktop) ou `<details>` (celular).
- Link ativo: primário + `aria-current="page"`.
- "Sair" em estilo discreto, sempre por último.
- Skip link "Pular para o conteúdo" como primeiro elemento focável.

### 7.11 `.cartao--destaque` (trilha ativa)

- Fundo `--cor-destaque-suave`, borda de 2px `--cor-rosa`, raio `--raio-xl`,
  `--sombra-3`.
- Padding `--esp-5`; título em 1,5rem, peso 700.
- **Um por página, no máximo.** No Painel, é o cartão "Continue de onde
  parou" da trilha mais avançada. Em Trilhas, é a última trilha acessada.
- Destaque é sobre **progresso**, não sobre área: Áreas e Login nunca o usam.

```text
┌─────────────────────────────────────────┐  ← borda rosa 2px
│ Frontend              última há 2 dias  │
│ Fundamentos de Web                      │  ← 1,5rem / 700
│ HTML, CSS e o primeiro JavaScript.      │
│ ▓▓▓▓▓▓░░░░░░░░░░░░                      │
│ 3 de 8 concluídas — 38%                 │
│ [ Continuar ]  [ Ver trilha ]           │
└─────────────────────────────────────────┘
```

### 7.12 `.caminho` (a metáfora materializada)

Usado em **T7 (atividades)** e **T14 (sugestões)**. É o componente que dá
identidade ao TechPath: lista vertical com marcadores conectados.

```text
●━━━ HTML básico                    ← concluída: marcador teal
┃    Concluída · material ↗
┃
○━━━ CSS: layout                    ← pendente: marcador vazio
┃    Pendente · material ↗
┃
◐━━━ JavaScript: DOM                ← próxima a fazer: meio preenchido
┃    Próxima · adicionar material
┃
○━━━ Projeto final
```

Regras:

- Coluna esquerda: marcadores de 20px conectados por linha de 2px
  (`--cor-borda-forte`; use `--cor-conquista` nos trechos concluídos).
- Container com `role="list"`; cada item com `role="listitem"`.
- Marcador concluído: preenchido `--cor-conquista` + texto "Concluída"
  (nunca depende só da cor).
- Marcador "atual": meio preenchido + texto "Próxima".
- O conteúdo à direita é o mesmo `.item-lista` (título, meta, ações).
- Sem ícones coloridos extras: os marcadores já contam a história.

### 7.13 `.item-lista` (linha de atividade/sugestão)

Diferente de um cartão: **sem fundo branco isolado, sem sombra**. Vive
dentro de `.caminho` ou de listas.

- Estrutura: `[controle 44px] [conteúdo] [ações]`.
- Separador de 1px `--cor-borda` entre itens.
- Hover: fundo `--cor-destaque-suave`.
- Título em 1rem/600; meta e descrição em 0,875rem.

### 7.14 `.momento` (celebração)

Banner horizontal que aparece em **apenas 3 contextos**:

| Contexto | Texto | Cor |
|----------|-------|-----|
| Trilha em 100% | "Trilha concluída. Você terminou **{título}**." | fundo `--cor-conquista-clara`, texto `--cor-conquista`, ícone ✓ |
| Primeira trilha criada | "Sua primeira trilha está no ar. Comece por uma atividade." | fundo `--cor-destaque-clara`, texto `--cor-destaque-escura` |
| Todas as atividades do dia | "Tudo concluído por aqui. Bom descanso." | fundo `--cor-menta-clara`, texto `--cor-sucesso` |

Sem confete e sem animação além de `opacity` em 200ms. A celebração é
**texto claro + mudança de cor**, não espetáculo.

### 7.15 `.sugestao` (card de IA — T14)

Estrutura: `[checkbox 44px] [conteúdo] [badge "Sugestão IA"]`.

- Fundo `--cor-ia-clara`, borda esquerda de 3px `--cor-ia`, raio
  `--raio-md`, texto escuro (`--cor-texto`).
- Checkbox à esquerda com alvo de 44px; título em 1rem/600; descrição em
  0,875rem.
- Badge "Sugestão IA" no canto (`--cor-ia` sobre `--cor-ia-clara`).
- **Não selecionada:** borda esquerda `--cor-ia`; sem ✓.
- **Selecionada:** borda esquerda vira `--cor-conquista`; adiciona ícone ✓
  visível e o texto "Selecionada" ao lado do título. A cor nunca é o único
  sinal.
- **Desabilitada (após envio):** opacidade 55%, cursor `not-allowed`.
- **Foco:** anel de 3px `--cor-foco` (mesmo padrão dos campos).
- **Limite de tela:** no máximo **8 sugestões** por vez. Se vierem mais,
  mostrar as 8 primeiras + link "Ver mais" (implementação na Fase 6.4 do
  `PLANO.md`).

```text
┌──────────────────────────────────────────────┐
│ ☐  [Sugestão IA]                             │
│    Introdução ao HTML semântico              │
│    Aprenda a estruturar uma página com …     │
└──────────────────────────────────────────────┘
```

### 7.16 `.sugestoes__barra` (topo da revisão — T14)

```text
0 de 4 selecionadas                  [ Selecionar todas ]
[ Adicionar selecionadas ]  ← disabled quando 0
```

- Contador "N de M selecionadas" em peso 700, `font-variant-numeric:
  tabular-nums`, com `role="status"` e `aria-live="polite"` para anunciar
  cada mudança.
- Botão "Selecionar todas" discreto.
- Com **0** selecionadas, o botão primário "Adicionar selecionadas" fica
  `disabled` com `aria-disabled="true"` — não some da tela.
- No celular, o contador fica acima e os botões empilham; nunca lado a lado
  espremidos.

### 7.17 `.ia-form` (Assistente acadêmico — T13)

No MVP, `.ia-form` é o container do **Assistente acadêmico**, um chat curto
com gerador local (até 6 mensagens da usuária, conversa apenas na sessão
PHP, sem histórico):

- Cabeçalho com ícone simples de "faísca" em SVG inline, `aria-hidden`,
  apenas decorativo. Sem biblioteca de ícones.
- Aviso no topo como badge discreto (`.ia-chat__badge`), **sem lavanda**:
  fundo `--cor-ceu-clara`, borda `--cor-ceu` e texto `--cor-texto`, com
  título "Assistente acadêmico" e linha curta "Respostas geradas localmente
  para fins de estudo." A interface do chat não menciona IA real pendente.
- Aviso de privacidade em `.alerta--info`: "Não envie seu nome, e-mail ou
  outros dados pessoais. Compartilhe apenas a área, o nível e o objetivo de
  estudo."
- Contexto visível em bloco próprio: trilha, área e nível detectado na
  conversa (ou "não informado").
- Lista de mensagens com estilos locais da tela: mensagens da usuária
  alinhadas à direita, fundo rosa claro (`--cor-destaque-clara`); respostas
  do assistente à esquerda, fundo branco com borda neutra; autor sempre
  visível ("Você" / "Assistente"); largura máxima de ~70%. Sem usar lavanda
  como decoração em cada bolha.
- Campo "Sua mensagem" (textarea, 1–500 caracteres) com label, apoio e erro
  ligados por `aria-describedby`.
- Chips de sugestão rápida abaixo do campo ("Frontend", "Dados", "Design",
  "Por onde começar", "Quero praticar") como botões arredondados com alvo de
  44px; clicar preenche o campo e envia pelo formulário principal (JS leve
  no fim da página). Sem JS, o envio manual continua funcionando.
- Indicador "Assistente está pensando..." (`role="status"`) aparece ao
  enviar; o HTML é recarregado com a resposta local logo em seguida.
- Contador de turnos mais claro: "Você já enviou X de 6 mensagens nesta
  conversa." com `role="status"` e `aria-live="polite"`. Ao atingir 6
  mensagens, o campo dá lugar ao aviso de limite.
- Botões sempre visíveis no rodapé do bloco: "Gerar sugestões a partir da
  conversa" (primário) e "Limpar conversa" (discreto, recarrega o chat sem
  conversa).
- Script local no fim da página: rola até a última mensagem, foca o campo
  ao abrir e liga os chips e o indicador de envio.

```text
✦ Assistente de estudos
Assistente acadêmico
Respostas geradas localmente para fins de estudo.
[i] Não envie seu nome, e-mail ou outros dados pessoais.
Trilha: Fundamentos de Web · Área: Frontend · Nível: não informado

Assistente
Olá! Posso ajudar com ideias de estudo para a área de Frontend...
                              Você
                              quero começar front-end

Assistente
Para Frontend, no nível iniciante, estas são boas próximas atividades:
1. HTML: estrutura semântica — ...
2. CSS: layout e cores — ...
3. JavaScript: primeira interação — ...

Você já enviou 1 de 6 mensagens nesta conversa.
Sua mensagem *  [ ...                              ]
                 Até 500 caracteres. Não inclua dados pessoais.
Sugestões rápidas: ( Frontend ) ( Dados ) ( Design ) ( Por onde começar ) ( Quero praticar )
[ Enviar mensagem ]
Assistente está pensando...

[ Gerar sugestões a partir da conversa ]  Limpar conversa
```

### 7.18 `.esqueleto-ia` (carregamento — reservado para IA real)

Mantido no CSS para a chamada real ao provedor, ainda pendente da Fase 6.
O Assistente acadêmico (gerador local) não usa esqueleto nem atraso
artificial: o formulário recarrega a página com a resposta local.

Três cartões com a **silhueta do resultado real**: checkbox + linha de
título + duas linhas de descrição, em lavanda clara.

- Texto acima: "Desenhando sugestões para você… Isso pode levar alguns
  segundos." com `role="status"`.
- Animação: `opacity` de 0,5 → 1 em 1,2s, em loop.
- Em `prefers-reduced-motion: reduce`, mostrar estático (sem loop).
- Nunca usar overlay de página inteira nem atraso artificial.
- O esqueleto ocupa o mesmo espaço da lista final para evitar salto de
  layout.

### 7.19 `.origem-ia` (badge em T7)

- Pill, fundo `--cor-ia-clara`, texto `--cor-ia`, 0,75rem, peso 600.
- Texto visível: "IA" (nunca só um ícone).
- Aparece ao lado do título da atividade criada via IA.
- `aria-label="Sugerida por IA"` para leitor de tela.
- **Regra:** não usar em atividades manuais e não usar em nenhum outro
  contexto. É o marcador de transparência da origem.

### 7.20 `.auth__ilustracao` — ilustração do login

SVG da segunda coluna do login (notebook + caminho), `aria-hidden="true"`,
oculto no mobile. Usa `assets/img/techpath-login-ilustracao-v2.svg`.

### 7.21 `.auth__faixa`

Faixa horizontal do caminho (ponto vinho → check teal → código azul →
troféu dourado), em `assets/img/techpath-faixa-trilha.svg`.
Visível apenas em telas < 1024px, acima do formulário de login;
oculta no desktop. `aria-hidden="true"` (decorativa).

---

## 8. Movimento

- Duração: 150ms para hover/foco; 200ms para barras e abertura de menu.
- Curva: `ease-out`.
- Animar apenas `opacity`, `transform` e `width` (progresso).
- Esqueleto-IA: `opacity` 0,5 → 1 em 1,2s, em loop; estático em
  `prefers-reduced-motion: reduce`.
- Seleção de sugestão: 150ms `ease-out` (borda e ✓).
- Nenhuma outra animação nova.
- Respeitar `prefers-reduced-motion: reduce` desativando transições.

---

## 9. Acessibilidade (mínimos obrigatórios)

1. Contraste AA em texto e ícones informativos.
2. Foco visível com anel de 3px e offset de 2px.
3. Hierarquia de títulos correta (um `h1` por página).
4. Landmarks: `header`, `nav`, `main`, `footer`.
5. Todo campo com `<label for>`; erros ligados por `aria-describedby`.
6. Mensagens dinâmicas com `role="status"`/`role="alert"`.
7. Alvos de toque ≥ 44×44px.
8. Zoom de 200% sem perda de conteúdo.
9. Nada de texto dentro de imagem.
10. Tabelas (se surgirem) com `<th scope>`; no MVP preferir cartões.
11. Lavanda/roxo nunca é o único sinal de "conteúdo gerado por IA":
    sempre acompanhado do badge textual "Sugestão IA" ou "IA".
12. `:focus-visible` aplicado globalmente a `a`, `button`, `input`, `select`,
    `textarea`, `summary` e `[tabindex]:not([tabindex='-1'])`, com `outline`
    de 3px `solid var(--cor-foco)`, offset de 2px e `border-radius:
    var(--raio-md)`. Mantido mesmo em `prefers-reduced-motion`.

### 9.1 Acessibilidade da IA

- Assistente acadêmico (T13): campo "Sua mensagem" com `<label>` e erro
  ligado por `aria-describedby`; contador de turnos com `role="status"` e
  `aria-live="polite"`; lista de mensagens com `role="log"`; aviso do
  Assistente acadêmico (badge em céu, sem lavanda) e privacidade em
  `role="note"`; chips em grupo com legenda e alvo ≥ 44px; indicador
  "Assistente está pensando..." com `role="status"`; foco inicial no campo e
  rolagem até a última mensagem.
- Checkbox de sugestão com `<label>` associado e alvo ≥ 44px.
- Contador de selecionadas com `role="status"` e `aria-live="polite"`.
- Esqueleto (reservado à IA real) com `role="status"` e texto oculto
  "Carregando sugestões".
- Botão de gerar com `aria-busy` durante a chamada real (Fase 6).
- Foco movido para o primeiro checkbox ao chegar em T14.
- Mensagem de erro sempre com saída clara ("Tente de novo" ou "Continuar
  sem IA").
- Nunca usar apenas cor para indicar seleção (usar ✓ + texto
  "Selecionada").

---

## 10. Conteúdo e microcopy

| Situação | Escrever assim | Evitar |
|----------|----------------|--------|
| Lista vazia | "Você ainda não criou trilhas." | "Nenhum registro encontrado." |
| Erro de campo | "Informe um e-mail válido." | "Erro 422." |
| Erro de sistema | "Não foi possível salvar. Tente novamente." | "SQLSTATE[HY000]…" |
| Confirmação | "Trilha criada! Agora adicione atividades." | "Operação realizada com sucesso." |
| Assistente acadêmico | "Assistente acadêmico" + "Respostas geradas localmente para fins de estudo." | "IA real pendente", "IA de verdade em breve." |
| IA aguardando (real) | "Gerando sugestões… Isso pode levar alguns segundos." | "Loading…" |
| IA vazia | "Não encontramos sugestões. Ajuste o objetivo e tente novamente." | "Nenhum resultado." |
| Sem permissão | "Você não tem acesso a esta página." | "403 Forbidden." |

Regras: frases curtas, voz ativa, "você", sem culpar a usuária, sem
maiúsculas gritadas, sem emoji na interface.

---

## 11. Organização do CSS

Um único arquivo `assets/css/style.css`, com seções comentadas nesta ordem:

```text
1. Tokens (:root)
2. Reset leve e base (box-sizing, body, tipografia)
3. Layout (container, header, footer, grid)
4. Componentes (botões, campos, cartões, alertas, badges, progresso)
5. Estados vazios e utilitários
6. Responsivo (media queries no fim, mobile-first)
```

Nomenclatura simples, tipo BEM leve e em `kebab-case`:

```text
.btn  .btn--primario  .btn--perigo  .btn--carregando
.campo  .campo__rotulo  .campo__erro
.cartao  .cartao__titulo  .cartao__meta
.alerta  .alerta--sucesso  .alerta--erro
.badge  .badge--pendente  .badge--concluida
.progresso  .progresso__barra  .progresso__texto
.estado-vazio
.auth__ilustracao
.ia-form  .ia-form__cabecalho  .ia-form__icone
.sugestoes  .sugestoes__barra  .sugestoes__contagem
.sugestao  .sugestao--selecionada  .sugestao--enviando
.esqueleto-ia  .esqueleto
.origem-ia
```

- Sem `!important`, sem estilo inline, sem ID para estilo.
- Classes utilitárias apenas para espaçamento e visibilidade
  (`.mt-4`, `.oculto`); não criar mini-framework.

---

## 12. O que evitar

- Gradientes fortes, sombras pesadas e excesso de cor saturada na tela
  inteira.
- Três ou mais pastéis competindo no mesmo bloco.
- Texto branco ou claro sobre fundo pastel.
- Fontes externas, ícones de bibliotecas e CDNs.
- Carrossel, autoplay, parallax e animações decorativas.
- Tabelas em telas pequenas.
- Texto cinza claro sobre branco.
- Botão "Excluir" ao lado do botão principal sem separação visual.
- Modais para navegação ou para formulários longos.
- Placeholder como único rótulo.
- Mensagens técnicas de erro na interface.
- Usar `.cartao--destaque` em mais de um item por tela.
- Usar `--cor-conquista` em botão, link ou navegação.
- Colocar `.momento` em tela que não seja de conclusão.
- "Decorar" o `.caminho` com ícones coloridos — os marcadores bastam.
- Esconder que uma atividade foi sugerida por IA (transparência é regra).
- Fazer chamada de IA sem botão de saída ("continuar sem IA").
- Usar lavanda/roxo como decoração fora de contexto de IA (a cor perdeu
  esse papel quando a IA entrou no produto — ver 3.3).
- Criar um segundo tom de roxo "para decoração" tentando manter a
  assinatura antiga (gera ambiguidade visual; não fazer).
- Usar lavanda em botão de ação, navegação ou status — esses usam vinho
  (ação), teal (conquista) ou neutros.
- Não usar troféu como logotipo, ícone de header ou favicon.
- Não usar gradiente colorido no fundo.
- Não usar fonte pixelada no header nem em títulos.

---

## 13. Referência rápida de telas

Cada tela de `NAVEGACAO.md` usa apenas estes blocos:

| Tela | Blocos principais (novos marcados com ✦) |
|------|-------------------------------------------|
| Login / Cadastro | cartão, campos, botão primário, alerta (sem destaque) |
| Áreas | grade de cartões comuns (sem destaque — áreas não são "progresso") |
| Detalhe da área | seções de texto, badge, CTA |
| Painel | cartão resumo, ✦ cartão--destaque, caminho resumido, atalhos |
| Trilhas | abas, grade com ✦ 1 cartão--destaque + demais comuns, progresso |
| Detalhe da trilha | cabeçalho + progresso, ✦ caminho, ✦ momento (se 100%), ✦ badge .origem-ia (lavanda = IA no badge, ao lado de atividades sugeridas por IA) |
| Formulários | campos, resumo de erros, botões primário/discreto |
| Assistente acadêmico (T13) | ✦ container .ia-form, aviso "Assistente acadêmico" em céu (sem lavanda), alerta de privacidade (.alerta--info), lista de mensagens com estilos locais (bolhas até 70%), chips de sugestão rápida, indicador de envio, campo "Sua mensagem" |
| IA — revisar (T14) | ✦ lista .sugestao, ✦ .sugestoes__barra, alerta de sugestões do MVP (lavanda = IA) |
| Erro | estado vazio grande, botão de saída |

Qualquer componente novo deve ser adicionado a este documento antes de ir
para o CSS.
