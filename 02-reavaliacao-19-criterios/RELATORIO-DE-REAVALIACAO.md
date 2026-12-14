# Relatório de reavaliação empírica

Reavaliação dos **19 critérios revisados** contra as evidências já coletadas nas quatro
rodadas da investigação original. Nenhum teste novo foi executado; nenhum ambiente,
código, dado ou critério foi alterado.

**Todos os julgamentos são propostas**, sujeitas a revisão crítica independente e à
deliberação do pesquisador.

---

## 1. Verificação das entradas

| Entrada | Estado |
|---|---|
| `MATRIZ-REVISADA.csv` | disponível, 19 linhas, 16 campos; `sha256 8b191a96…` |
| `MATRIZ-REVISADA.xlsx` | disponível, 4 abas; `sha256 cdb3ce01…` |
| `HISTORICO-DA-AUDITORIA.md` | disponível; `sha256 89a6e6f4…` |
| `PROTOCOLO-DE-REAVALIACAO.md` | disponível; `sha256 20b3b32d…` |
| `MATRIZ-FINAL.csv` original | **não constava dos anexos**; recuperada de `pacote6/`, com integridade verificada por manifesto |

**Conferência de versão.** A aba *Leia me* declara, para a matriz original, o
`sha256 d30f87a39c766a7a886c4274e901ee95697a89260c01b2704665d69df62c67af`. A cópia
preservada em `pacote6/MATRIZ-FINAL.csv` tem **exatamente** esse resumo: é a versão
auditada. A aba *Original 27* confere com ela nos campos decisivos — descrição,
resultado esperado, veredito definitivo e classe —, e foi usada apenas para consulta,
conforme o protocolo.

**Rastreabilidade dos 27 originais.** Todos os 27 estão mapeados. A matriz revisada
cobre 26; o restante, PB-03 original, consta da aba *Histórico* como excluído enquanto
critério e retido como evidência auxiliar de PB-02 — o que o protocolo confirma. Não há
divergência entre a matriz revisada e a aba *Histórico*. As naturezas conferem com a
distribuição declarada: RF 5, BP 2, CI 5, RI 6, RA 1.

**Acervo empírico.** Todos os caminhos antigos persistem: `lab/evidencias` (376
arquivos), `lab2/evidencias` (420), `lab3/evidencias` (420), `lab4-evidencias` (52),
além de `oficial/tainacan`, `tainacan-1.5.0/src` e `tema-2.9.0/src`. Os seis pacotes
anteriores estão preservados.

---

## 2. Distribuição dos julgamentos propostos

| Natureza | n | Atendido | Parcialmente | Não atendido | Inconclusivo |
|---|---:|---:|---:|---:|---:|
| RF — fundamentais | 5 | 2 | 1 | 2 | 0 |
| RI — informacionais | 6 | 2 | 4 | 0 | 0 |
| BP — boas práticas | 2 | 0 | 1 | 1 | 0 |
| RA — abertura | 1 | 1 | 0 | 0 | 0 |
| CI — capacidades | 5 | 3 | 2 | 0 | 0 |
| **Total** | **19** | **8** | **8** | **3** | **0** |

Nenhuma pontuação ou índice de conformidade é atribuído, conforme o protocolo.

**Sobre a ausência de inconclusivos.** Não decorre de otimismo, e sim do efeito das
ressalvas aprovadas, que em três casos converteram perguntas antes irrespondíveis em
perguntas respondíveis — ver §4. Duas propostas, porém, repousam sobre questões
conceituais e não empíricas (RP-05 e PB-04), e qualquer delas poderia tornar-se
inconclusiva por decisão do pesquisador; ambas estão encaminhadas em
`DELIBERACOES-PENDENTES.md`.

---

## 3. Síntese por dimensão

### 3.1 Identificação (ID-01 a ID-04)

**Observação.** Item, coleção, termo de topo e termo filho respondem 200 com a
representação do recurso identificado, e o canal OAI-PMH publica a URI HTTP do item em
`dc:identifier`. A alteração de **título** não muda a URI; a de **slug** muda, e a URI
anterior devolve 404 sem `Location`, com `wp_old_slug` registrado como arranjo vazio.
Identificadores externos são registráveis e recuperáveis para **itens**, por metadado do
tipo URL; para **termos**, o formulário oferece três campos e nenhum de identificador
externo, e a API devolve dezessete campos e nenhum de URI.

**Interpretação.** A dimensão atende ao que é de nomeação (ID-01, ID-02) e falha no que
é de durabilidade (ID-03). ID-04 parte-se exatamente na distinção que sua ressalva
manda fazer: atende para itens, não atende para termos.

**Hipótese não estabelecida.** Que o mecanismo `_wp_old_slug` se popule quando a
alteração do slug ocorre pela interface administrativa — caso em que ID-03 poderia
mudar. A alteração testada foi programática.

### 3.2 Representação (RP-01 a RP-06)

É a dimensão mais densa, com seis critérios, e a que mais ganhou precisão com a
revisão.

**Observação.** O sistema registra, persiste e recupera associações a propriedades de
vocabulário por duas estruturas distintas — `semantic_uri` e `exposer_mapping` —, e um
mesmo elemento pode portar mapeamentos a **dois** vocabulários simultaneamente
(metadado 39). O `exposer_mapping` determina integralmente o que sai no `oai_dc`; a
`semantic_uri` não é empregada por canal algum examinado. Dois metadados mapeados a
`dc:type` produzem **dois** elementos `dc:type`, com valores preservados. A entrada de
metadado do item **não** carrega `metadata_type`; o tipo só se obtém na rota de
metadados, por junção pelo `id`. A multiplicidade é arranjo na API e repetição nas
metatags, mas concatena-se com barra vertical no `oai_dc` — num formato que
demonstradamente admite repetição, como provam os dois `dc:type`.

**Interpretação.** Declaração e armazenamento estão atendidos; a materialização da
`semantic_uri` não ocorre; a distinção entre literal e referência subsiste apenas onde
o valor é objeto estruturado (taxonomia) e desaparece onde é identificador nu
(relacionamento), porque a representação não declara o tipo. Os quatro parciais da
dimensão (RP-02 a RP-06) decorrem todos da mesma raiz: **o que o sistema sabe não vai
inteiro para a representação**.

**Hipótese não estabelecida.** Que a concatenação por barra vertical seja decodificável
sem ambiguidade. Não se testou valor que contenha o próprio separador, e em
`dc:subject` dois separadores coexistem na mesma cadeia.

### 3.3 Interligação (IL-01 a IL-03)

**Observação.** Relacionamentos foram estabelecidos e recuperados tanto **entre**
coleções (alvos 24, 27 e 21) quanto **dentro** da mesma coleção (alvo 18). A hierarquia
de termos é explícita, configurável na interface e recuperável por `parent`, `ancestors`
e `hierarchy_path`. Na busca por triplas RDF com objeto externo, a única com objeto IRI
em qualquer página examinada é `https://api.w.org/`, emitida pelo núcleo do WordPress.

**Interpretação.** As duas capacidades de implementação estão atendidas; o requisito
fundamental não está. Excluída a tripla de infraestrutura, como a ressalva determina,
não resta relação RDF alguma com recurso externo. As URIs externas são publicadas, mas
como conteúdo de elemento — literais.

### 3.4 Publicação (PB-01 a PB-04)

**Observação.** CSV, JSON e XML são recuperados e processados; a interface oferece três
exportadores, todos tabulares. A extração semântica das páginas, sob **dois** temas,
devolve de seis a nove triplas RDFa, **zero** microdata e **zero** JSON-LD; decompostas,
são cinco de OpenGraph, uma de descoberta de API e, com o tema próprio, de duas a quatro
de papel ARIA. As linhas que registrariam os exposers `Xml`, `Txt`, `OAI_PMH` e
`JSON_LD` estão **comentadas** no manipulador, e seus arquivos não são distribuídos. A
URI da licença Creative Commons é publicada no `oai_dc`, dentro do registro do item. O
`Identify` traz nome do repositório, endereço base, responsável e parâmetros de acesso;
o `ListSets` traz `setSpec` e `setName`, **sem** `setDescription`.

**Interpretação.** Há publicação estruturada e aberta (PB-01) e há declaração de licença
associada aos dados (PB-03), mas não há publicação em RDF dos metadados descritivos
(PB-02), e a caracterização dos conjuntos é incompleta (PB-04).

### 3.5 Extensibilidade (EX-01, EX-02)

**Observação.** No pacote oficial, o manipulador de exposers dispara
`do_action('tainacan-register-exposers', $this)` na linha 47 e expõe o método **público**
`register_exposer()` na linha 55; os três exposers distribuídos registram-se por chamada
direta a esse método nas linhas 42, 43 e 46, e **são operantes**. O percurso completo —
plugin externo que recebe o manipulador pelo gancho e registra exposer próprio — foi
exercitado **apenas na árvore Git**. Por outro lado, a API REST devolve, por entrada de
metadado, `semantic_uri`, `mapping`, `multiple`, `value` e `value_as_string`; e o
controlador `/wp-json/tainacan/v2/oai`, distribuído no pacote, responde aos seis verbos
com XML OAI-PMH bem formado, em dez observações das instâncias 2 e 3.

**Interpretação.** EX-01 atende em parte: o mecanismo existe na distribuição e o método
que o gancho expõe é demonstradamente funcional — o que é mais do que a mera existência
de gancho, contra a qual a ressalva adverte —, mas a demonstração integral é
contrafactual. EX-02 atende: separados **acesso** e **formato**, como a ressalva
determina, o acesso programático está demonstrado por duas vias padronizadas, e o que
por elas se recupera contém o necessário à transformação.

---

## 4. Justificativas das mudanças

Três propostas divergem dos julgamentos históricos. As duas últimas são fusões, que por
definição não têm julgamento anterior único.

### 4.1 RP-05 (origem RP-06): de *não atendido* para **parcialmente atendido**

**É a única mudança propriamente dita**, e decorre de duas alterações do próprio
critério.

A primeira é o resultado esperado, que admite tipos **preservados *ou* recuperáveis
inequivocamente**. A segunda é a ressalva: *forma lexical normalizada isoladamente não
comprova tipo*. Essa ressalva retira sustentação à base probatória do julgamento
original, que repousava sobre a data aparecer como `March 15, 1962` no `oai_dc` — forma
lexical não prova tipo, **nem a sua preservação nem a sua perda**.

Examinada a questão como o critério revisado a formula: o tipo **é** recuperável de modo
inequívoco, por junção pelo `id` entre a representação do item e a rota de metadados,
que declara `metadata_type` (Relationship, Taxonomy, Text, Date, Numeric, GeoCoordinate,
URL). Não se propõe *atendido* por três limitações observadas: a representação do item
não carrega o tipo; o tipo é expresso como classe do Tainacan e não como IRI de tipo de
dado; e os canais de exportação não possuem mecanismo algum de expressão de tipo.

A questão conceitual residual — se uma classe PHP satisfaz «tipo de dado» no sentido de
RDF 1.1 Concepts — está encaminhada ao pesquisador.

### 4.2 PB-02 (fusão de PB-02, PB-05 e ID-03): **não atendido nas condições testadas**

Os três originais tinham julgamentos divergentes: PB-02 *não atendido*, PB-05
*atendido*, ID-03 *parcialmente*. A fusão resolve-se no sentido do primeiro, e a razão
está na ressalva: *RDFa de infraestrutura não basta*.

PB-05 fora atendido porque há representação semântica embutida e extraível — e há,
factualmente. Mas, aplicada a ressalva e o resultado esperado, que pede **grafo RDF
válido com metadados descritivos do recurso**, nada do que se extrai é metadado
descritivo: são atributos do documento, descoberta de API e papéis de região de página.
A contribuição de ID-03 à fusão é a constatação de que existe rota de dados distinta e
resolvível, sem anúncio; a ressalva, dispensando negociação de conteúdo, impede que a
ausência de anúncio decida o critério — mas a rota distinta devolve JSON, não RDF.

### 4.3 EX-02 (fusão de EX-03 e PB-04): **atendido**

Os originais eram EX-03 *inconclusivo* e PB-04 *atendido*. A fusão resolve-se no sentido
do segundo, e a razão está, de novo, nas ressalvas, que mudam o que o critério pergunta.

EX-03 era inconclusivo **por insuficiência da investigação documental**: havia um
provedor OAI-PMH operante, mas não se demonstrava integração *documentada*. O critério
revisado **dispensa expressamente** integração documentada. Com isso, o motivo do
inconclusivo desaparece — não por evidência nova, mas por mudança da pergunta.

A segunda ressalva, *distinguir acesso de formato*, remove a outra objeção possível: o
`oai_dc` não ser RDF deixa de contar contra um critério que pergunta pela
**recuperabilidade programática em condições de transformação**.

Registre-se a articulação com RP-02, que poderia parecer contraditória e não é: a
`semantic_uri` **não** se materializa nas representações publicadas, e é por isso que
RP-02 é parcial; mas ela **é** recuperável pela API, e é por isso que EX-02 atende. São
planos distintos — materialização e acesso.

---

## 5. Casos sem julgamento inconclusivo, e por quê

O protocolo adverte para não confundir falta de teste com falha. Em três critérios a
distinção foi decisiva e nenhum deles ficou inconclusivo:

- **ID-03.** Não é falta de teste: o teste foi feito e a URI anterior não resolve. É
  evidência suficiente de não atendimento *na condição testada* — e a condição está
  nomeada, porque há uma condição não testada que poderia alterar o resultado.
- **IL-03.** Não é falta de busca: a busca foi automatizada sobre quatro páginas e dois
  temas, e manual sobre todos os canais. A ausência é demonstrada, não presumida.
- **EX-01.** Aqui há genuína falta de teste — o registro de um exposer externo sobre o
  pacote oficial. Mas não se propõe inconclusivo, porque o que **está** demonstrado
  (gancho presente, método público, método funcional) sustenta o atendimento parcial.

---

## 6. Limitações da reavaliação

**Nenhuma evidência nova.** Esta rodada não produziu observação alguma. Tudo o que
sustenta os julgamentos foi coletado antes da revisão da matriz — o que significa que
os procedimentos originais não foram desenhados para os enunciados revisados. Em alguns
casos isso é inconsequente; em outros deixa lacunas, nomeadas critério por critério no
campo `lacunas` da matriz reavaliada.

**Uma lacuna de rastreabilidade encontrada.** O bloco «V1» de `bin3/fixture2.php`
gravava e relia `term_meta` e imprimia os retornos, mas **sua saída não foi capturada
como evidência**. A afirmação «`add_term_meta` grava e `get_term_meta` recupera»,
presente nas matrizes anteriores, repousa no script e no enunciado de T3a, e **não em
registro primário**. A justificativa de ID-04 foi corrigida para não se apoiar nela; o
julgamento não depende dela.

**Duas referências corrigidas.** As matrizes anteriores citavam observações `I4` e `V1`
que **não existem** no acervo. A prova da alteração de título está em `lab3/i4i5.json`,
e a do `term_meta` em `lab/evidencias/T3a`. Os 62 registros do índice têm, agora, 62
caminhos resolvíveis.

**Delimitações herdadas.** Uma versão do plugin; uma do tema, **da árvore Git**, sem
verificação de equivalência com o pacote distribuído, que não foi obtido; **perfil de
administrador** apenas; mapeador **Dublin Core** apenas; quatro páginas na comparação de
temas; conformidade integral ao protocolo OAI-PMH **não verificada**; as condições
experimentais A e B **impossíveis** no pacote oficial, e os resultados nelas obtidos
**não generalizados** à instalação nativa.

**Excluído da sustentação.** As quinze verificações estruturais vacuamente coincidentes
da terceira rodada; as onze observações de condições não restabelecíveis, que não contam
como reproduções; e a ausência de evidência nova, que em critério algum foi contada como
corroboração.

---

## 7. Verificações complementares propostas

Nenhuma foi executada. Detalhe, finalidade, evidência esperada e custo em
`DELIBERACOES-PENDENTES.md`, itens 2, 3, 4 e 6. Em resumo:

| # | Critério | Verificação | Custo |
|---|---|---|---|
| 2 | RP-06 | valor contendo o separador `\|`, para decidir a inequivocidade da decodificação | baixo |
| 3 | ID-03 | alteração de slug **pela interface**, para verificar se `_wp_old_slug` se popula | baixo |
| 4 | RP-03 | repetir o salvamento da aba *Mapping* a partir de estados diferentes, para isolar o mecanismo da perda | baixo |
| 6 | EX-01 | registrar um exposer externo mínimo sobre o **pacote oficial** | médio |

Acrescente-se, como recuperação de rastreabilidade e não como teste novo, a reexecução
do bloco «V1» do fixture com captura de saída — que decidiria se `add_term_meta` e
`get_term_meta` operam sobre termos do Tainacan.

---

## 8. Controle final

| Verificação | Resultado |
|---|---|
| 19 códigos únicos | **sim**, sem duplicação |
| rastreabilidade dos 27 originais | **sim**, 26 na matriz revisada e PB-03 como evidência auxiliar |
| julgamentos sem justificativa | **nenhum**; os 19 têm justificativa e evidências nomeadas |
| nativo distinto de contrafactual | **sim**; as duas entradas de condição A e B estão marcadas no índice |
| ausência de novos testes | **sim**; nenhuma requisição foi emitida nem ambiente alterado |
| preservação dos arquivos originais | **sim**; nada foi sobrescrito, e o manifesto do `pacote6` confere |

Não se declara validação independente nem conformidade universal. A auditoria
bibliográfica não é objeto desta rodada; as dúvidas registradas na matriz revisada
permanecem como estão, sem alteração de referências aprovadas.
