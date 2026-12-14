# Deliberações finais pendentes

Exclusivamente os casos que ainda exigem decisão do pesquisador. Todo o restante está
deliberado ou demonstrado.

São **três** itens: duas alterações de julgamento e uma questão de alcance.

---

## 1. ID-03 — alteração de julgamento proposta

**De «não atendido nas condições testadas» para «parcialmente atendido».**

**O que VC-02 estabeleceu.** A operação de alterar o slug de um item **não está
disponível na interface administrativa**. O formulário do Tainacan tem 18 campos
visíveis, todos de metadado; o editor do WordPress não existe para o tipo de post
(`show_ui = false`), e a requisição direta devolve «Sorry, you are not allowed to edit
posts in this post type». A hipótese anterior, de que `_wp_old_slug` pudesse ser populado
por essa via, é, portanto, **não testável**.

**O que já estava estabelecido.** Alteração de título: a URI **não** muda. Alteração
programática de slug: a URI muda, a anterior devolve **404 sem `Location`**, e
`_wp_old_slug` permanece vazio.

**Alternativas.**

| | Julgamento | Fundamento |
|---|---|---|
| **A** (proposto) | Parcialmente atendido | há mecanismo demonstrado — a desvinculação entre título e URI — e o título é a única informação constitutiva editável pela interface; a ruptura só ocorre por via programática |
| **B** | Não atendido nas condições testadas | manter: o enunciado não se restringe à interface, e quando o slug muda, por qualquer via, a resolução se rompe sem redirecionamento |
| **C** | Inconclusivo | a condição decisiva — alteração pela interface — não pôde ser testada por indisponibilidade da operação |

**Observação minha.** Inclino-me a **A**, porque a desvinculação título/URI é um
mecanismo real e demonstrado, e é o único que a interface pode acionar. Mas **B** tem
força: um sistema cuja URI se rompe sob alteração programática de slug, sem redirecionamento
algum, não oferece ao consumidor garantia de resolução. **C** parece-me o mais fraco: não
houve falta de teste por omissão, e sim demonstração de que a operação não existe nessa
via — o que é um resultado, não uma lacuna.

---

## 2. EX-01 — alteração de julgamento proposta

**De «parcialmente atendido» para «atendido».**

**O que VC-03 estabeleceu.** Um mu-plugin externo recebeu o manipulador pelo gancho
documentado, registrou uma classe de exposer própria, e o Tainacan serviu o formato:
HTTP 200, `Content-Type: text/plain` definido pelo exposer, cabeçalho
`X-VC03-Exposer: ativo`, corpo de 171 bytes contra os 20.155 do JSON padrão. Nenhuma
linha do código-fonte alterada. Funcionalidades originais examinadas idênticas byte a
byte onde havia linha de base.

**Alternativas.**

| | Julgamento | Fundamento |
|---|---|---|
| **A** (proposto) | Atendido | o resultado esperado pede possibilidade *demonstrada* de incorporar mecanismos adicionais de publicação sem modificar o código-fonte, e foi exatamente isso o que se demonstrou |
| **B** | Parcialmente atendido | o exposer registrado é trivial; um mecanismo de publicação *em Linked Data* envolveria exigências que esta verificação não exercitou — negociação de conteúdo, interação com mapeadores, serialização RDF |

**Observação minha.** Inclino-me a **A**, porque o enunciado do critério trata de
**mecanismos de extensão**, não da natureza do que se acrescenta por eles, e a ressalva
que pedia distinguir existência de operacionalidade foi atendida. **B** seria defensável
se o critério exigisse que o mecanismo adicional fosse, ele próprio, de publicação em
Linked Data — e o enunciado diz «funcionalidades de publicação em Linked Data», o que
admite essa leitura mais exigente. É a decisão a tomar.

---

## 3. Alcance do resultado de VC-01 sobre RP-06 — questão de redação, não de julgamento

**O julgamento não está em disputa:** RP-06 permanece *parcialmente atendido*.

**A questão.** VC-01 demonstrou a ambiguidade **no canal OAI-PMH**, com um metadado de
texto múltiplo e o separador ` | `. Na **API REST** a recuperação é inequívoca, porque o
arranjo é preservado. Resta decidir como o artigo deve enunciar o alcance:

| | Formulação | Risco |
|---|---|---|
| **A** (proposta) | «nos canais de intercâmbio examinados, a concatenação é ambígua; na API REST, não» | precisa, e exige nomear os canais |
| **B** | «a concatenação é ambígua» | mais forte, mas generaliza além do verificado |

Proponho **A**. Registro o item porque a diferença afeta uma afirmação central do artigo,
e não apenas a matriz.

---

## 4. O que **não** exige mais deliberação

Para que a lista acima não seja lida como maior do que é:

- **RP-03, RP-05, PB-04, PB-02 e EX-02** estão deliberados; as justificativas foram
  revistas conforme determinado e constam da matriz consolidada.
- **ID-04** está resolvido: a lacuna de rastreabilidade foi sanada por verificação
  posterior, assim identificada, e o julgamento mantém-se.
- **RP-06** está demonstrado quanto ao julgamento; resta apenas a formulação do item 3.
- A **ambiguidade de escopo de PB-04** — se «conjunto de dados» é o repositório ou a
  coleção — foi resolvida por deliberação, e não figura mais como pendência.
- O **conflito de nomenclatura** entre as duas matrizes, que registrei na rodada
  anterior, permanece como advertência de redação e não como deliberação: cinco códigos
  (`PB-03`, `PB-04`, `ID-03`, `RP-04`, `EX-02`) designam critérios diferentes nas matrizes
  de 27 e de 19, e qualquer citação cruzada precisa dizer qual está em uso.
