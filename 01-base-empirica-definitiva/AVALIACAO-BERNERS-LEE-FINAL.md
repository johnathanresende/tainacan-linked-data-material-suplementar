# Avaliação final perante os quatro princípios de Berners-Lee

Avaliação harmonizada com os julgamentos definitivos, com prioridade às evidências da
**distribuição oficial do plugin sobre MariaDB**, que caracterizam o funcionamento
nativo nas condições examinadas.

---

## 1. O que o documento é, e o que não é

O texto de referência é *Linked Data*, nas **Design Issues** de Tim Berners-Lee, com
três camadas datáveis: o texto de 27/07/2006, a última alteração de 18/06/2009 e a
seção de cinco estrelas marcada "(Added 2010)". **Não é especificação normativa do
W3C.** As quatro regras são formuladas como expectativas de comportamento.

Em consequência: não se tratam SPARQL, a negociação de conteúdo nem uma estratégia
particular de construção de URIs como requisitos universalmente obrigatórios; e não se
força a correspondência de todos os critérios da matriz com as quatro regras.

---

## 2. Regra 1 — Usar URIs como nomes para as coisas

**ATENDIDA**, nas condições examinadas. Corresponde a ID-01, *atendido*.

**As coisas.** `Collection`, `Item` e `Term` têm acessor de URL e URI HTTP que resolve.
`Taxonomy` e `Metadatum` não têm acessor próprio — mas são elementos de esquema local,
e a regra não exige URI para cada um deles.

**As propriedades da representação.** No canal OAI-PMH da distribuição oficial,
`xmlns:dc` declara `http://purl.org/dc/elements/1.1/` e os elementos saem como
`dc:title`, `dc:creator`, `dc:type`, `dc:source`, `dc:coverage`: propriedades de
vocabulário publicado e reutilizado, resolvíveis a URIs.

Acrescente-se que o sistema permite declarar, **pela interface administrativa e por
usuário com perfil de administrador**, a URI semântica de cada metadado, em campo
próprio. A capacidade de nomear propriedades por URI não é apenas presente: é oferecida
na interface.

---

## 3. Regra 2 — Usar URIs HTTP, para que se possam consultar

**ATENDIDA, com ressalva de persistência.** Corresponde a ID-02, *atendido*, e à
ressalva registrada em ID-04, *não atendido nas condições testadas*.

Item, coleção, termo de topo e termo filho responderam 200. A URI do termo filho é
plana (`/conceitos/ceramica-ritual/`), o que a regra não proíbe.

**A ressalva.** Resolver não é persistir. Alterado o *slug*, a URI anterior devolveu
404 **sem `Location`**, o `_wp_old_slug` ficou vazio, e o `dc:identifier` publicado
passou a ser a URI nova. A regra 2 pede que a URI seja consultável e nada diz sobre
durabilidade — mas a durabilidade é pressuposto de toda a construção.

---

## 4. Regra 3 — Quando alguém consultar a URI, oferecer informação útil, usando os padrões

**NÃO ATENDIDA**, nas condições examinadas. Corresponde a PB-02, *não atendido nas
condições testadas*, e a PB-03, idem.

**Esta regra exige distinguir duas coisas que não se equivalem.**

### 4.1 Fornecimento de informação útil sobre os recursos: sim

O sistema **fornece informação útil**, e por mais de um canal:

- A URI do item devolve HTML com o conteúdo descritivo, oito metatags `dc.*` e cinco
  de OpenGraph.
- A rota REST devolve JSON completo, com `semantic_uri` e `mapping` em cada entrada de
  metadado.
- O controlador OAI-PMH devolve `oai_dc` bem formado, com `dc:identifier` trazendo a
  URI HTTP do item, `dc:source` preservando a URI da LCSH e `dc:creator` resolvendo os
  relacionamentos em nomes.

Nada disso é pouco, e seria erro descrevê-lo como ausência de informação.

### 4.2 Ausência de representação RDF descritiva: também sim

A regra nomeia RDF. E **nenhum mecanismo examinado produz serialização RDF dos
metadados descritivos dos recursos**:

- A URI do recurso devolveu HTML com 200, sem negociação de conteúdo e sem
  redirecionamento para representação RDF.
- O `oai_dc` é XML, não RDF, e está em URI distinta da do recurso.
- Os exposers `json-ld` e `xml` **não são distribuídos** no pacote oficial.
- As triplas RDFa extraíveis das páginas não descrevem o recurso: ver §6.

**São duas constatações independentes.** Há informação útil; não há representação RDF
descritiva. A regra 3 pede as duas coisas, e o sistema cumpre a primeira.

### 4.3 A `semantic_uri` não se materializa nos canais examinados

Dos treze metadados que a possuem, o valor de dez apareceu na página publicada e a URI
de nenhum apareceu; e nas saídas OAI-PMH examinadas há zero ocorrências de
`purl.org/dc/terms`, `skos/core`, `foaf/0.1` e `wgs84_pos`. Isto vale inclusive para a
URI digitada na interface administrativa. **A afirmação delimita-se aos canais
examinados** — páginas HTML sob dois temas, exposers `csv`, `json-flat` e `html`, e o
canal OAI-PMH.

---

## 5. Regra 4 — Incluir ligações a outras URIs, para que se descubram mais coisas

**NÃO ATENDIDA**, nas condições examinadas. Corresponde a IL-06, *não atendido nas
condições testadas*, e à parte não cumprida de IL-03 e RP-05, ambos *parcialmente*.

Nenhuma tripla cujo objeto seja URI de recurso externo, em nenhum dos mecanismos
examinados.

As URIs externas **existem, são registradas e transitam intactas**: a URI da LCSH chega
ao `dc:source` sem truncamento nem reescrita. Mas chega como **literal** — uma cadeia
de caracteres com forma de URI, não uma referência.

A única tripla de objeto IRI observada nas páginas é `https://api.w.org/`, emitida pelo
**núcleo do WordPress**, de descoberta de API e não de descrição do acervo.

---

## 6. A distinção que decide a regra 3

| Origem da tripla | Quantidade | Sujeito | Do que trata |
|---|---|---|---|
| OpenGraph (`og:*`) | 5 | URI da página do item | **atributos do documento**, para compartilhamento |
| `api.w.org` | 1 | URI da página | **descoberta de API**, do núcleo do WordPress |
| `xhtml:role`, só com o tema Tainacan Interface 2.9.0 da árvore Git | 2 a 4 | nós em branco e fragmentos | **papéis ARIA de regiões da página** |

**Nenhuma descreve o recurso informacional.** RDF relativo à estrutura e aos atributos
da página **não é** RDF relativo à descrição dos recursos — e é esta distinção que
fundamenta o julgamento definitivo de PB-02.

---

## 7. Síntese

| Regra | Resultado | Critérios correspondentes |
|---|---|---|
| 1 — URIs como nomes | **atendida** | ID-01 |
| 2 — URIs HTTP consultáveis | **atendida**, com ressalva | ID-02; ressalva em ID-04 |
| 3 — informação útil nos padrões | **não atendida** | PB-02, PB-03 |
| 4 — ligações a outras URIs | **não atendida** | IL-06; parte de IL-03 e RP-05 |

O sistema satisfaz as condições de **nomeação** e, nas condições examinadas, não as de
**publicação em RDF** e **interligação**. As duas primeiras regras tratam de
identificar; as duas últimas, de tornar a identificação operante em rede.

Isto **não** equivale a dizer que lhe falte semântica. A semântica está declarada — em
`semantic_uri`, em `exposer_mapping`, nos quatro mapeadores da interface — e é
declarável por usuário com perfil de administrador. O que não se verificou, nos canais
examinados, foi a sua **materialização** em asserção.

Registre-se, por fim, que há limitação **também na representação**, e não apenas na
publicação: a distinção entre literal e referência desaparece nos canais de intercâmbio
(RP-05), os tipos de dados perdem-se na exportação (RP-06) e a multiplicidade colapsa
numa cadeia única no `oai_dc` (IL-05).
