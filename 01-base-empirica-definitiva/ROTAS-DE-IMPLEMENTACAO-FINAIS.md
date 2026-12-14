# Rotas de implementação — versão final

Atualização das oito rotas da rodada 1 à luz do que as rodadas 2, 3 e 4 estabeleceram.

**Advertência que vale para o documento inteiro.** Todas as alternativas aqui
descritas são **proposições não implementadas e não validadas**. Nenhuma foi
implementada, prototipada ou testada. São possibilidades arquiteturais, e a distinção
entre possibilidade arquitetural demonstrada e viabilidade técnica validada é mantida
em cada uma. **Não se estimam custo, prazo nem complexidade**, por não haver base para
estimá-los. Não se presume que sejam as únicas possíveis.

**Advertência adicional.** Nenhuma destas rotas trata da qualidade dos metadados que a
alimentariam. Se a adequação de um acervo concreto exigiria, além da rota técnica,
trabalho sobre os seus metadados — preenchimento sistemático da `semantic_uri`,
consistência dos mapeamentos, alinhamento de termos a autoridades — é questão que
**depende das características e da qualidade de cada acervo e não foi investigada**.

---

## 1. O que mudou no ponto de partida

Quatro constatações das rodadas 2 a 4 alteram o terreno sobre o qual as rotas se
assentavam.

**(a) Quatro exposers não são distribuídos.** `json-ld`, `oai-pmh`, `txt` e `xml` estão
na árvore Git e **não** no pacote oficial; o quinto PHP ausente é a classe de edição em
massa, de outra natureza. Toda rota que pressupunha corrigir ou estender um desses
arquivos passa a pressupor, antes, **criá-lo ou restituí-lo**.

**(b) O controlador OAI-PMH é distribuído e respondeu aos seis verbos.** Distinto do
exposer ausente, o controlador em `/wp-json/tainacan/v2/oai` devolveu HTTP 200 com XML
bem formado nos seis verbos. **Não se verificou conformidade integral ao protocolo.**
Ainda assim, isto **fortalece** a Rota 7 e dá-lhe base verificada.

**(c) A declaração semântica é operável na interface.** `semantic_uri`, mapeamento a
quatro padrões, hierarquia de termos e licenciamento são capacidades **nativas**. Isto
**fortalece** as rotas que se apoiam em configuração e **enfraquece** o argumento de
que a adequação exigiria programação para o curador.

**(d) A interface pode destruir configuração.** A aba *Mapping* não representa o
mapeamento muitos-para-um e o elimina ao salvar. Isto **acrescenta** uma tarefa a
qualquer rota que dependa de configuração persistente pela interface.

---

## 2. As oito rotas, reavaliadas

### Rota 1 — Aperfeiçoamento dos mecanismos no núcleo

*Classe: alteração no núcleo.*

**Capacidade existente.** Os *mappers* distribuídos declaram `prefixes`,
`XML_namespace`, cabeçalho `rdf:RDF` e `XML_append_root rdf:Description`: há andaime de
RDF/XML **já presente** no pacote oficial.

**O que as rodadas acrescentam.** Três tarefas novas, todas demonstradas: fazer o
repositório aplicar desempate determinístico na ordenação de metadados (LIM-21); fazer
a aba *Mapping* representar o mapeamento muitos-para-um em vez de destruí-lo (LIM-22);
e operacionalizar a `semantic_uri`, que nenhum mecanismo consome (LIM-03).

**Estado.** Possibilidade arquitetural demonstrada; viabilidade não validada. A
extensão das modificações necessárias **não foi determinada**.

### Rota 2 — Extensão ou plugin independente, com novo exposer

*Classe: extensão do software.*

**Capacidade existente, e agora verificada no pacote oficial.** O gancho
`do_action('tainacan-register-exposers', $this)` está na **linha 47** do
`class-tainacan-exposers-handler.php`, que é um dos 179 PHP idênticos à árvore. Os três
exposers distribuídos — `csv`, `html`, `json-flat` — são registrados por esse mesmo
mecanismo.

**Ressalva nova e importante.** O ponto de extensão **nunca foi exercitado sobre a
distribuição oficial**. Foi exercitado na árvore Git, onde os arquivos dos exposers
existem. É esta a razão da mudança de julgamento proposta para **EX-01**.

**Estado.** A rota continua a ser a de menor atrito arquitetural, por não exigir
bifurcação do código. Mas o que antes era "ponto de extensão operante" é hoje "gancho
presente, operação não demonstrada na distribuição".

### Rota 3 — Camada externa alimentada pela API REST

*Classe: solução externa.*

**Fortalecida.** A API REST devolve, em cada entrada de metadado do item, tanto
`semantic_uri` quanto `mapping` — isto é, **tudo o que uma camada externa precisaria**
para construir triplas, sem tocar no Tainacan. A rodada 4 confirmou que esses campos
vêm diretamente na entrada, e não aninhados.

**Tarefa nova.** A camada externa teria de ler o mapeamento por via que a aba *Mapping*
não possa destruir, ou tolerar que ele mude sob ela.

**Estado.** Possibilidade arquitetural demonstrada; nenhum protótipo construído.

### Rota 4 — RDFa ou JSON-LD incorporado às páginas

*Classe: extensão do software, ou alteração no núcleo.*

**Precisada pela rodada 4.** As páginas **já** carregam duas camadas emitidas pelo
plugin: cinco metatags `og:*` que um processador RDFa 1.1 converte em triplas, e oito
metatags `dc.*`. Demonstrou-se, por substituição integral de tema, que ambas são do
**plugin** e não do tema.

**O que falta, exatamente.** Nenhuma dessas triplas descreve o recurso: são atributos
do documento. A rota consiste em acrescentar uma camada que descreva o recurso, e o
lugar natural é o mesmo *theme helper* que já emite as outras duas.

**Ressalva.** A camada `dc.*` **não alcança a página de termo**: zero metatags ali, sob
ambos os temas. Qualquer rota por esta via teria de cobrir também os termos.

### Rota 5 — Declarar padrões de mapeamento que preencham o campo `URI`

*Classe: adequação informacional.*

**Muito fortalecida pela rodada 4.** O que antes se supunha exigir programação é
**operável na interface**: a aba *Mapping* oferece quatro mapeadores e o botão "Add
more metadata mappers", e o campo `Semantic Uri` está no formulário do metadado.

**Limite novo, e decisivo.** Dos quatro mapeadores configuráveis, **apenas o
`dublin-core` tem canal de publicação** no pacote oficial: o controlador OAI-PMH não
aceita parâmetro `mapper` e está fixado em Dublin Core (LIM-25). Configurar os
mapeadores INBCM é possível e não tem, hoje, para onde publicar.

### Rota 6 — O exposer IIIF como vetor de JSON-LD

*Classe: extensão do software.*

**Sem elementos novos.** Não foi investigada nas rodadas 2 a 4. Permanece como
possibilidade não examinada; a ausência de investigação **não** é evidência de
inviabilidade.

### Rota 7 — Novo formato de metadados no provedor OAI-PMH existente

*Classe: extensão do software.*

**É a rota que mais ganhou.** O que na rodada 1 se afirmava com base na árvore Git está
hoje verificado na distribuição: o controlador é **distribuído e respondeu aos seis
verbos com XML bem formado**, com `ListMetadataFormats` anunciando um único
`metadataPrefix`, `oai_dc`, e esquema `http://www.openarchives.org/OAI/2.0/oai_dc.xsd`.
A conformidade integral ao protocolo **não foi verificada**, e uma rota por aqui teria
de estabelecê-la antes de acrescentar formatos.

O OAI-PMH admite **vários formatos de metadados** por desenho. Acrescentar um prefixo
que serialize RDF — RDF/XML é o candidato natural, por ser XML — usaria um mecanismo
padronizado e já operante, em vez de criar canal novo.

**O que a rodada 4 acrescenta, e que importa.** O provedor **não é documentado**: o
`readme.txt` distribuído tem zero menções a OAI. Uma rota por aqui teria, antes de
tudo, um componente de **adequação informacional**: documentar o que já existe.

**Estado.** Proposição não implementada e não validada.

### Rota 8 — Operacionalizar o alinhamento de autoridade nos termos

*Classe: extensão do software.*

**Precisada e agravada pela rodada 4.** Sabia-se que `add_term_meta` grava URIs
externas e que a API do termo não as devolve. Agora sabe-se que **o formulário do termo
na interface tem exatamente três campos** — nome, descrição e busca de termo-pai — e
que a API devolve **dezessete** campos para um termo, **nenhum** de URI externa.

A limitação não é, portanto, apenas de recuperação: é de **registro**. Não há via
nativa, por interface alguma, para ancorar um termo a uma autoridade externa.

**Capacidade existente sobre a qual se apoiaria.** A hierarquia de termos é nativa e
recuperável (`ancestors`, `hierarchy_path`), e `add_term_meta` grava.

---

## 3. Quadro de classificação das rotas

| Rota | Classe da solução | Estado | Ganhou ou perdeu nas rodadas 2–4 |
|---|---|---|---|
| 1 — núcleo | alteração no núcleo | não validada | ganhou três tarefas novas |
| 2 — novo exposer | extensão | não validada | **enfraquecida**: ponto nunca exercitado na distribuição |
| 3 — camada externa | solução externa | não validada | **fortalecida**: a API devolve tudo o que seria preciso |
| 4 — RDFa/JSON-LD na página | extensão ou núcleo | não validada | precisada: duas camadas já existem, nenhuma descreve o recurso |
| 5 — padrões de mapeamento | adequação informacional | não validada | **fortalecida**, com limite novo: só o `dublin-core` publica |
| 6 — IIIF | extensão | **não investigada** | sem elementos novos |
| 7 — formato no OAI-PMH | extensão | não validada | **muito fortalecida**: controlador distribuído, seis verbos verificados |
| 8 — autoridade nos termos | extensão | não validada | **agravada**: não há via de registro, nem programática na representação |

---

## 4. O que não se afirma

Não se afirma que alguma destas rotas resolva o problema, nem que seja a melhor, nem
que seja exequível com os recursos de uma equipe qualquer. Não se afirma que sejam as
únicas. Não se apresentam como soluções implementadas ou validadas, porque **nenhuma
foi implementada**.

O que se afirma é mais modesto e mais verificável: que cada uma parte de uma capacidade
que a distribuição oficial **demonstradamente possui nas condições examinadas**, e que
a limitação que cada uma endereça foi **demonstrada empiricamente**, com evidência
indexada e rastreável. Todas são **proposições não implementadas nem validadas**.
