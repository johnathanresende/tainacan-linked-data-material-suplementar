# Deliberações pendentes

Somente os casos de **mudança**, **conflito** ou **insuficiência**. Cada item traz as
alternativas, sem que eu reformule critério algum unilateralmente.

---

## 1. RP-05 — uma classe PHP satisfaz «tipo de dado»?

**Natureza:** questão conceitual, não lacuna empírica. **Afeta uma mudança de
julgamento.**

**O que está estabelecido.** A rota de metadados declara `metadata_type` por metadado:
`Relationship`, `Taxonomy`, `Text`, `Date`, `Numeric`, `GeoCoordinate`, `URL`. São
nomes de classe PHP do Tainacan. A entrada de metadado na representação do item **não**
carrega esse campo: o tipo obtém-se por segunda requisição, com junção pelo `id`. Os
canais de exportação não têm mecanismo algum de expressão de tipo.

**A questão.** O critério funda-se em RDF 1.1 Concepts §§3.3 e 5, que tratam de
literais com **IRI de tipo de dado**. Uma classe PHP identifica o tipo sem ambiguidade
dentro do vocabulário do Tainacan, mas não é um IRI de tipo e não circula em nenhuma
representação como tal.

**Alternativas.**

| | Julgamento | Fundamento |
|---|---|---|
| **A** (proposto) | Parcialmente atendido | o tipo é recuperável inequivocamente, como o resultado esperado admite, mas não na própria representação, não como IRI e não nos canais de exportação |
| **B** | Inconclusivo | a evidência disponível não foi colhida para responder se o tipo é recuperável *no sentido do critério*; o julgamento repousa numa leitura e não num teste |
| **C** | Não atendido nas condições testadas | manter o julgamento original, entendendo que «tipo» exige IRI de tipo de dado, ausente de toda representação |

**Observação minha.** Inclino-me a **A** porque o resultado esperado diz «preservados
**ou** recuperáveis inequivocamente», e a recuperação por junção é inequívoca. Mas **C**
é defensável sem esforço, e a ressalva sobre forma lexical, que me levou a rever o
julgamento, não decide a questão do IRI.

---

## 2. RP-06 — a concatenação é decodificável sem ambiguidade?

**Natureza:** insuficiência de evidência, com verificação mínima disponível.

**O que está estabelecido.** No `oai_dc`, a multiplicidade **dentro** de um metadado
concatena-se com ` | ` (`<dc:creator>Mestre Ciriaco | Dona Tereza</dc:creator>`),
enquanto a multiplicidade **entre** metadados distintos usa repetição de elemento (dois
`<dc:type>`). O formato, portanto, admite a expressão. Em `dc:subject` dois separadores
coexistem na mesma cadeia: ` > ` para hierarquia e ` | ` para multiplicidade.

**A questão.** A ressalva estabelece que *concatenação não implica perda se a
decodificação for inequívoca*. Não se observou mecanismo de escape. Se um valor contiver
o próprio separador, a cadeia torna-se ambígua — e isso decide entre *parcialmente
atendido* e *atendido*.

**Verificação complementar proposta.**

| | |
|---|---|
| **Finalidade** | decidir a inequivocidade da decodificação |
| **Procedimento** | criar um item com valor de criador contendo ` \| ` e um termo cujo nome contenha ` > `, e observar o `oai_dc` |
| **Evidência esperada** | se houver escape, a cadeia preserva a separabilidade e o critério tende a *atendido*; se não houver, a ambiguidade está demonstrada e o parcial se confirma |
| **Custo** | baixo: dois valores de fixture e uma requisição `GetRecord`, na instância 4, sem alterar as instâncias 1 a 3 |

**Aguardo autorização.** Julgamento proposto na ausência dela: **parcialmente
atendido**, por não se poder presumir o escape.

---

## 3. ID-03 — o redirecionamento se popula pela interface?

**Natureza:** insuficiência quanto à condição, com verificação mínima disponível.

**O que está estabelecido.** `lab3/i4i5.json` registra `uri_mudou_titulo: false`,
`uri_mudou_slug: true` e `wp_old_slug: []`. As observações `I5a` e `I5b` devolvem 404
sem `Location`. A alteração do slug foi feita **por via programática**.

**A questão.** O `_wp_old_slug` é o mecanismo do próprio WordPress para manter a
resolução da URI anterior. Ele não se populou. Não se estabeleceu **por que**: pode ser
característica do tipo de post do Tainacan, pode decorrer do caminho de atualização
usado pelo script, ou pode ser comportamento geral. O enunciado revisado pergunta se o
sistema **dispõe de mecanismos que favoreçam** a manutenção da resolução — e a resposta
muda conforme o mecanismo exista e não se popule, ou não exista.

**Verificação complementar proposta.**

| | |
|---|---|
| **Finalidade** | decidir se o mecanismo opera por outra via de alteração |
| **Procedimento** | alterar o slug de um item **pelo formulário da interface administrativa**, na instância 4, e requisitar a URI anterior sem seguir redirecionamento |
| **Evidência esperada** | 301 com `Location` e `_wp_old_slug` populado indicariam que o mecanismo existe e opera, deslocando o critério para *parcialmente atendido*; 404 confirmaria o não atendimento como geral |
| **Custo** | baixo: uma operação de navegador e duas requisições, na instância 4 |

**Aguardo autorização.** Julgamento proposto na ausência dela: **não atendido nas
condições testadas** — com a condição explicitada no próprio julgamento.

---

## 4. RP-03 — o mecanismo da perda de mapeamento

**Natureza:** insuficiência quanto ao mecanismo, sem efeito sobre o julgamento.

**O que está estabelecido.** Um salvamento na aba *Mapping* que tocou apenas o seletor
de `dc:identifier` eliminou a chave `dublin-core` do metadado 39, preservando a chave
`inbcm-museologico`; a página publicada passou de duas metatags `dc.type` para uma; não
há advertência na tela capturada.

**A questão.** Não se estabeleceu se a perda ocorre em **todo** salvamento da aba ou
somente quando o formulário é submetido após renderizar um estado muitos-para-um que não
consegue representar. Tampouco se os três mapeadores INBCM se comportam do mesmo modo.

**Verificação complementar proposta.**

| | |
|---|---|
| **Finalidade** | isolar o mecanismo e delimitar o alcance da limitação |
| **Procedimento** | na instância 4, reconstituir o estado muitos-para-um por API; abrir a aba e salvar **sem tocar em campo algum**; repetir editando um mapeador INBCM |
| **Evidência esperada** | perda no salvamento intocado indicaria reescrita incondicional; ausência de perda indicaria que a condição é a renderização prévia |
| **Custo** | baixo: três operações de navegador e leituras de API, na instância 4 |

**Não afeta o julgamento proposto** (*parcialmente atendido*): a perda está demonstrada,
e o que falta é a sua explicação.

---

## 5. PB-04 — o que é «conjunto de dados»?

**Natureza:** ambiguidade de escopo do critério. **Encaminhada, não resolvida.**

**O que está estabelecido.** O `Identify` traz `repositoryName`, `baseURL`,
`adminEmail`, `protocolVersion`, `granularity`, `deletedRecord` e o bloco
`oai-identifier`. O `ListSets` traz `setSpec` e `setName` por conjunto — «Objetos
museologicos», «Pessoas», «Instituicoes», «Lugares» — e **não** traz `setDescription`.
A rota REST da coleção devolve `name` e `description`.

**A questão.** Se «conjunto de dados» designa o **repositório**, a caracterização está
atendida pelo `Identify` e o julgamento tenderia a *atendido*. Se designa **cada
coleção**, a caracterização depende de onde se procure: o canal que publica os conjuntos
como *sets* não traz descrição; a rota REST da coleção traz. O resultado esperado pede
«identificação, caracterização, entidade responsável e informações de acesso» sem
nomear o nível.

**Alternativas.**

| | Julgamento | Leitura |
|---|---|---|
| **A** (proposto) | Parcialmente atendido | o conjunto é a coleção, e o canal que a publica não a caracteriza |
| **B** | Atendido | o conjunto é o repositório, e o `Identify` o caracteriza |
| **C** | Atendido | o conjunto é a coleção, e basta que a caracterização esteja recuperável em **algum** canal, como está na rota REST |

**Observação minha.** Proponho **A** porque o critério trata de favorecer descoberta,
compreensão e reutilização, e quem descobre pelo protocolo de colheita encontra nome sem
descrição. Mas a escolha é de leitura do critério, e é sua.

---

## 6. EX-01 — a operacionalidade do gancho no pacote oficial

**Natureza:** insuficiência reconhecida, com verificação de custo médio.

**O que está estabelecido.** No pacote oficial: `do_action('tainacan-register-exposers',
$this)` na linha 47; método **público** `register_exposer()` na linha 55; os três
exposers distribuídos registram-se por chamada direta a esse método e **são operantes**;
as linhas que registrariam `Xml`, `Txt`, `OAI_PMH` e `JSON_LD` estão **comentadas** e
seus arquivos não são distribuídos. Na árvore Git, o percurso completo pelo gancho foi
exercitado e funcionou.

**A questão.** A ressalva adverte que *existência de gancho não prova operacionalidade*.
O que se demonstrou na distribuição é mais do que existência — o método que o gancho
expõe é funcional —, mas menos do que o percurso completo.

**Verificação complementar proposta.**

| | |
|---|---|
| **Finalidade** | decidir a operacionalidade do ponto de extensão na distribuição oficial |
| **Procedimento** | escrever um *mu-plugin* mínimo que, no gancho, registre um exposer trivial (um formato de texto sem valor semântico) e requisitar a rota com o novo parâmetro, na instância 4 |
| **Evidência esperada** | resposta no formato registrado demonstraria a operacionalidade e deslocaria o critério para *atendido*; falha a delimitaria |
| **Custo** | médio: exige escrever código novo, o que o mandato desta rodada veda sem autorização |

**Ressalva importante.** Esta verificação **escreve código**. O protocolo veda
implementar soluções, e um exposer trivial sem valor semântico não é solução para
limitação alguma — mas a fronteira é sua para fixar.

**Aguardo autorização.** Julgamento proposto na ausência dela: **parcialmente
atendido**.

---

## 7. Lacuna de rastreabilidade — a saída do bloco «V1»

**Natureza:** falha do registro original, não do objeto. **Não afeta julgamento.**

`bin3/fixture2.php`, linhas 122–135, grava `term_meta` com
`http://vocab.getty.edu/aat/300151343` e `https://www.wikidata.org/entity/Q13464614`,
relê com `get_term_meta` e imprime os retornos. **A saída não foi preservada**, e não
está em nenhum registro.

A afirmação «`add_term_meta` grava e `get_term_meta` recupera», presente nas matrizes
anteriores, repousa, portanto, no script e no enunciado da observação `T3a` — e **não em
evidência direta**. Corrigi a justificativa de ID-04 para não se apoiar nela. O
julgamento (*parcialmente atendido*) não depende dela, porque se sustenta na ausência do
campo na interface e na API.

**Recuperação proposta.** Reexecutar o bloco com captura de saída, na instância 4. Não é
teste novo: é recuperação de evidência que deveria existir. **Custo baixo.**

---

## 8. Conflito de nomenclatura a registrar

Não exige deliberação, mas exige cuidado na redação do artigo.

| Código | Na matriz **original** | Na matriz **revisada** |
|---|---|---|
| `PB-03` | negociação de conteúdo — **excluído** como critério | **licença aberta** (origem: PB-07 original) |
| `PB-04` | provedor OAI-PMH | **metadados do conjunto** (origem: PB-08 original) |
| `ID-03` | distinção entre entidade e documento | **persistência de URI** (origem: ID-04 original) |
| `RP-04` | mapeamento muitos-para-um | **literal e referência** (origem: RP-05 original) |
| `EX-02` | — (não existia) | **integração externa** (origem: EX-03 e PB-04 originais) |

Cinco códigos designam critérios **diferentes** nas duas matrizes. A aba *Leia me* já
adverte sobre a colisão; registro-a aqui porque qualquer citação cruzada entre os
documentos das quatro rodadas e os desta reavaliação precisa dizer **qual** matriz está
em uso.

---

## 9. Observação final sobre a ausência de inconclusivos

Nenhum dos 19 critérios é proposto como inconclusivo, e convém dizer por quê, para que a
ausência não pareça complacência.

Três critérios tiveram o seu obstáculo removido **pela própria revisão**, e não por
evidência nova: EX-02 deixou de ser inconclusivo porque o critério revisado dispensa
integração documentada; RP-05 mudou porque a ressalva sobre forma lexical retirou a base
do julgamento anterior; PB-02 consolidou-se porque a ressalva sobre RDFa de
infraestrutura resolveu a divergência entre os três originais fundidos.

Dois outros (RP-05 e PB-04) repousam sobre **leituras** do critério, e qualquer um deles
poderia tornar-se inconclusivo por sua decisão — alternativas nos itens 1 e 5.
