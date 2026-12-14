# Quadro final

Resultado definitivo da investigação empírica sobre o Tainacan 1.5.0, sob a
classificação aprovada em cinco classes de requisito, preservadas as cinco dimensões
analíticas e os 27 critérios, com seus enunciados e resultados esperados inalterados.

**Os julgamentos aqui registrados são definitivos e aprovados.**

---

## 1. Distribuição dos resultados

| Natureza do critério | Atendido | Parcialmente atendido | Não atendido | Inconclusivo |
|---|---:|---:|---:|---:|
| Requisitos fundamentais (RF) | 2 | 2 | 2 | 0 |
| Requisitos informacionais (RI) | 3 | 5 | 1 | 0 |
| Boas práticas (BP) | 1 | 1 | 1 | 0 |
| Requisitos de abertura (RA) | 1 | 0 | 0 | 0 |
| Capacidades de implementação (CI) | 3 | 3 | 1 | 1 |
| **Total** | **10** | **11** | **5** | **1** |

**Esta distribuição não deve ser convertida em índice quantitativo de conformidade.**
Os critérios não são comensuráveis entre si, não têm peso definido e não foram
construídos para somar. A contagem serve para localizar onde se concentram as
dificuldades, não para medir um grau.

---

## 2. Os critérios por classe

**Requisitos fundamentais (6).** ID-01 *atendido*; ID-02 *atendido*; IL-03
*parcialmente*; RP-05 *parcialmente*; IL-06 *não atendido*; PB-02 *não atendido nas
condições testadas*.

**Requisitos informacionais (9).** RP-01 *atendido*; RP-03 *atendido*; IL-04
*atendido*; RP-02, RP-04, IL-02, IL-05, PB-06 *parcialmente*; RP-06 *não atendido nas
condições testadas*.

**Boas práticas (3).** PB-01 *atendido*; PB-08 *parcialmente*; ID-04 *não atendido nas
condições testadas*.

**Requisitos de abertura (1).** PB-07 *atendido*.

**Capacidades de implementação (8).** IL-01, PB-04, PB-05 *atendidos*; ID-03, ID-05,
EX-01 *parcialmente*; PB-03 *não atendido nas condições testadas*; EX-03
*inconclusivo*.

---

## 3. Onde a dificuldade se concentra

Os seis requisitos fundamentais repartem-se de modo que mostra a estrutura do
resultado.

| Critério | Resultado | Do que trata |
|---|---|---|
| ID-01 | Atendido | coisas nomeadas por URI; propriedades de vocabulário reutilizado |
| ID-02 | Atendido | os identificadores são URIs HTTP que resolvem |
| IL-03 | Parcialmente | a relação recebe predicado externo; o alvo nunca é publicado como URI |
| RP-05 | Parcialmente | a distinção entre literal e referência existe na API e desaparece nos canais |
| IL-06 | Não atendido | nenhuma tripla cujo objeto seja URI de recurso externo |
| PB-02 | Não atendido | nenhuma serialização RDF dos metadados descritivos |

Os atendidos são de **identificação**. Os não atendidos são de **publicação em RDF** e
de **interligação**. Os parciais estão na dobra entre uma coisa e outra: há limitação
tanto na **representação** quanto na **publicação**, e convém não atribuir toda a
dificuldade a esta última.

---

## 4. Os três julgamentos revistos

| Critério | Matriz v2 | Definitivo | Fundamentação aprovada |
|---|---|---|---|
| **PB-02** | Parcialmente atendido | **Não atendido nas condições testadas** | a existência de triplas RDFa relativas à estrutura e aos atributos das páginas não demonstra a publicação em RDF dos metadados descritivos dos recursos informacionais |
| **EX-01** | Atendido | **Parcialmente atendido** | a existência de mecanismos de extensão na distribuição oficial foi constatada, mas sua operação mediante extensão externa foi demonstrada apenas na instalação baseada na árvore Git |
| **EX-03** | Inconclusivo | **Inconclusivo** (mantido) | a existência de um provedor OAI-PMH operacional não demonstra, por si só, mecanismos **documentados** de integração com ferramentas externas de publicação semântica; consideradas as limitações da investigação documental, mantém-se o inconclusivo |

Em EX-03, a consolidação havia proposto alterar para *parcialmente atendido*. **A
proposta não foi acolhida**, e o registro conserva a proposta e a recusa.

---

## 5. O que o sistema faz, nas condições examinadas

**Identifica.** Itens, coleções e termos têm URIs HTTP que resolvem. O canal OAI-PMH
publica a URI do item em `dc:identifier`.

**Declara propriedades semânticas, por meios operáveis na interface administrativa.**
O campo `semantic_uri` está no formulário de cada metadado; a aba *Mapping* oferece
quatro mapeadores. Ambos foram operados no navegador, por **usuário com perfil de
administrador**, e verificados.

**Responde às requisições OAI-PMH.** O pacote oficial distribui um controlador REST em
`/wp-json/tainacan/v2/oai`, e os seis verbos devolveram HTTP 200 com XML bem formado.
**Não se verificou conformidade integral ao protocolo**: não se exercitaram retomada
por `resumptionToken`, filtros `from` e `until`, tratamento de registros excluídos nem
os códigos de erro previstos pela especificação. Este controlador é coisa distinta do
*exposer* OAI-PMH, ausente do pacote.

**Publica uma declaração de licença aberta.** Um metadado do tipo URL mapeado a
`dc:rights` publica a URI Creative Commons no `oai_dc` e nas metatags. Distinga-se: o
que se demonstrou é a capacidade de **declarar e publicar a declaração**, não a
efetiva **concessão de direitos** sobre os dados, que é ato jurídico do detentor.

**Modela hierarquia de termos**, recuperável na API por `ancestors` e `hierarchy_path`.

---

## 6. O que não se verificou nas condições examinadas

**Nenhuma serialização RDF dos metadados descritivos**, em nenhuma URI, por nenhum
mecanismo examinado. As triplas que as páginas produzem são de **estrutura e atributos
da página** — OpenGraph, descoberta de API do núcleo do WordPress e, sob o tema
próprio, papéis ARIA de regiões — e nenhuma descreve o recurso informacional.

**Nenhuma URI externa publicada como referência.** São registradas, transitam intactas
e aparecem na saída como literais.

**A `semantic_uri` não se materializa nos canais examinados** — páginas HTML sob dois
temas, exposers `csv`, `json-flat` e `html`, e o canal OAI-PMH. Não se examinaram
outros canais.

**Os tipos de dados perdem-se na exportação**: a API REST preserva `value=1962-03-15`;
o `oai_dc` e o CSV publicam a forma localizada.

**A configuração semântica é frágil sob operação administrativa**: um salvamento na aba
*Mapping* que tocou apenas `dc:identifier` eliminou a declaração `dc:type` de outro
metadado, e a página publicada passou de duas metatags `dc.type` para uma.

**Os termos não podem ser ancorados a autoridades externas** por via nativa alguma.

---

## 7. Alcance

Os resultados restringem-se ao que foi efetivamente examinado: **plugin 1.5.0 em sua
distribuição oficial**, WordPress 7.1.5, PHP 8.3.6, MariaDB 10.11.14 e SQLite 3.45.1,
tema Twenty Twenty-Five e tema Tainacan Interface **2.9.0 obtido da árvore Git**, sob
**perfil de administrador**, com o mapeador Dublin Core, nas rotas e páginas
indicadas em cada critério.

Excluem-se da sustentação empírica as **quinze verificações estruturais vacuamente
coincidentes** da terceira rodada. As **onze observações** cujas condições
experimentais não puderam ser restabelecidas **não são contabilizadas como
reproduções**.
