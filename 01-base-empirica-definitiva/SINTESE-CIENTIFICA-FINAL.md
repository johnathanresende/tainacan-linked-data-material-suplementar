# Síntese científica final

Base empírica e documental para o artigo *O Tainacan como ferramenta para implementação
de Linked Data: análise de viabilidade*. Esta síntese **não é o artigo**: é o que o
artigo pode afirmar, e com que delimitação.

---

## 1. Conclusão

> O Tainacan apresenta capacidades informacionais e técnicas que favorecem a
> implementação de Linked Data, particularmente no que concerne à identificação dos
> recursos, à estruturação dos metadados e à declaração de propriedades semânticas.
> Entretanto, nas condições examinadas, essas capacidades não se traduzem
> integralmente na representação e na publicação dos recursos segundo os princípios de
> Linked Data.

Há limitação **tanto na representação quanto na publicação**, e não apenas nesta
última. A distinção literal/referência desaparece já na representação de intercâmbio
(RP-05); os tipos de dados perdem-se na exportação (RP-06); a multiplicidade colapsa
numa cadeia separada por barra vertical no `oai_dc` (IL-05). Nenhuma destas é falha de
canal de publicação: são da própria representação.

---

## 2. O eixo analítico: quatro planos distintos

O resultado só é inteligível se não se confundirem quatro coisas que o sistema faz, ou
deixa de fazer, em planos diferentes.

### 2.1 Declaração de propriedades semânticas

**O sistema declara, e declara bem.** Há duas estruturas distintas para isso:

| Estrutura | Onde se configura | Natureza |
|---|---|---|
| `semantic_uri` | formulário do metadado, "Advanced metadata options" | URI da propriedade de vocabulário |
| `exposer_mapping` | aba *Mapping*, quatro mapeadores | correspondência a elemento de um padrão |

Ambas são operáveis na interface administrativa por **usuário com perfil de
administrador**, e ambas foram operadas no navegador e verificadas. Esta foi uma
correção importante: as três primeiras rodadas, feitas sobre a API, subestimaram o que
a interface oferece.

### 2.2 Armazenamento e recuperação

**O sistema armazena e recupera o que declarou.** A API REST devolve, em cada entrada
de metadado do item, tanto `semantic_uri` quanto `mapping`. As URIs externas transitam
intactas, sem truncamento nem reescrita. A hierarquia de termos é recuperável por
`ancestors` e `hierarchy_path`. O tipo de dado preserva-se em `value`.

**Com uma exceção demonstrada.** Um salvamento na aba *Mapping*, tocando apenas
`dc:identifier`, eliminou a declaração `dc:type` de outro metadado. O que foi
armazenado não é, portanto, estável sob operação administrativa ordinária.

### 2.3 Disponibilização dos dados

**O sistema disponibiliza, por vários canais.** API REST em JSON; exposers `csv`,
`json-flat` e `html` na rota de lista; exportadores CSV, Vocabulary CSV e XLSX na
interface; e um controlador OAI-PMH em `/wp-json/tainacan/v2/oai`, cujos seis verbos
devolveram HTTP 200 com XML bem formado — sem que se tenha verificado conformidade
integral ao protocolo.

**Com uma fragilidade de robustez.** A ordem dos campos nas representações de
intercâmbio não é estável entre sistemas de gerenciamento de banco de dados.

### 2.4 Materialização das relações semânticas nas representações publicadas

**É aqui que o sistema não cumpre**, e é este o achado central.

A evidência mais simples de enunciar: dos treze metadados que possuem `semantic_uri`, o
**valor** de dez aparece na página publicada; a **`semantic_uri`** de nenhum aparece.
Nos canais examinados — páginas HTML sob dois temas, exposers `csv`, `json-flat` e
`html`, e o canal OAI-PMH — há zero ocorrências de `purl.org/dc/terms`, `skos/core`,
`foaf/0.1` e `wgs84_pos`. Isto vale inclusive para a URI digitada na própria interface
administrativa. **A afirmação delimita-se a esses canais**; outros não foram
examinados.

E, do lado da interligação: nenhuma tripla cujo objeto seja URI de recurso externo. As
URIs do LCSH, da Wikidata e do Getty são registradas, transitam e são publicadas —
**como literais**. A única tripla de objeto IRI observada em qualquer página é
`https://api.w.org/`, de descoberta de API, emitida pelo **núcleo do WordPress**.

---

## 3. Três resultados que o artigo pode sustentar

### 3.1 Declarar não é materializar

Das duas declarações semânticas do sistema, apenas uma chega à publicação:

| Declaração | É usada pelos mecanismos de publicação examinados? |
|---|---|
| `exposer_mapping` | **sim**: determina presença e nome do elemento no `oai_dc` |
| `semantic_uri` | **não**: por nenhum deles, em nenhum canal examinado |

A assimetria tem paralelo na literatura: é a distinção entre **declarar** e
**implementar** um perfil de aplicação, e entre o *crosswalk* que traduz nomes de
elemento e a identificação por URI que a Web Semântica pressupõe.

### 3.2 RDF de página não é RDF de recurso

As páginas produzem triplas RDFa. É preciso dizer de que tratam:

| Origem | Sujeito | Do que trata |
|---|---|---|
| OpenGraph (`og:*`) | URI da página | atributos do **documento**, para compartilhamento |
| `api.w.org` | URI da página | descoberta de API, do **núcleo do WordPress** |
| `xhtml:role`, só com o tema próprio | nós em branco e fragmentos | papéis ARIA de **regiões da página** |

Nenhuma descreve o recurso informacional. **A ausência de RDF descritivo é coisa
distinta da existência de RDF relativo à estrutura e aos atributos das páginas**, e é
esta distinção que fundamenta o julgamento definitivo de PB-02.

### 3.3 O resultado depende do canal

Um mesmo relacionamento é publicado de modos diferentes conforme o mecanismo:

| Canal | O que publica |
|---|---|
| OAI-PMH (`dc:creator`) | `Mestre Ciriaco \| Dona Tereza` — nomes resolvidos |
| metatags da página (`dc.creator`) | `46`, `47` — identificadores internos brutos |
| CSV e exposer `html` | rótulos dos metadados, ignorando o mapeamento |

Nenhum publica a URI do recurso relacionado. A variação decorre de que campo cada canal
consome. Esta heterogeneidade é, ela própria, um achado sobre interoperabilidade.

---

## 4. O que a investigação acrescentou de inesperado

**Um controlador OAI-PMH operante e não anunciado no `readme.txt`.** O pacote oficial
distribui o subsistema; os seis verbos responderam com XML bem formado. E o
`readme.txt` distribuído tem zero menções a OAI. **Isto é afirmado do `readme.txt`, e
não se generaliza como ausência de documentação em todas as fontes**: a documentação do
repositório, a documentação em linha do projeto e a documentação do tema em seu pacote
distribuído não foram examinadas — razão pela qual EX-03 permanece **inconclusivo**.

**A interface administrativa pode destruir configuração semântica**, sem advertência, e
a perda alcança a representação publicada.

**O resultado não variou com o banco de dados, salvo quanto à ordem.** Nenhuma das
sessenta observações divergiu em estado HTTP entre SQLite e MariaDB; o conteúdo
informacional é idêntico, exceto a ordem dos campos. Não se afirma equivalência
funcional integral entre os dois sistemas.

**O tema não acrescenta à representação semântica dos recursos.** Afirmação delimitada
ao **Tainacan Interface 2.9.0 obtido da árvore Git**, sem pressupor equivalência com o
pacote distribuído, que não foi obtido nem examinado.

---

## 5. O que o artigo não pode afirmar

- Que o Tainacan seja inapto a Linked Data. Afirma-se o que se observou nas condições
  examinadas, não o que o sistema poderia vir a fazer.
- **Que a adequação dispensaria trabalho sobre os acervos.** Essa questão depende das
  características e da qualidade dos metadados de cada acervo e **não foi
  investigada**.
- Que a adequação seja fácil, barata ou rápida: nenhuma estimativa foi feita e nenhuma
  rota foi implementada ou validada.
- Que o controlador OAI-PMH seja integralmente conforme ao protocolo: verificou-se que
  os seis verbos respondem com XML bem formado, não a conformidade integral.
- Que a declaração de licença aberta equivalha à concessão de direitos sobre os dados.
- Que os resultados valham para outras versões, outros temas, outros perfis de usuário,
  outros mapeadores ou o pacote distribuído do tema.

---

## 6. Base de sustentação

229 evidências indexadas com rastreabilidade individual em `INDICE-DE-EVIDENCIAS.csv`:
180 observações HTTP em três instâncias, 33 capturas de tela da interface, 10 páginas
HTML sob dois temas e 6 registros estruturados de verificação. Todos os caminhos foram
verificados como resolvíveis.

As evidências prioritárias para caracterizar o funcionamento nativo são as da
**instância 3** — distribuição oficial sobre MariaDB —, com a instância 4 para a
interface e o tema.

**Excluem-se da sustentação** as quinze verificações estruturais vacuamente
coincidentes da terceira rodada. As **onze observações** de condições não
restabelecíveis **não são contabilizadas como reproduções**. As diferenças decorrentes
da **correção da instrumentação de licenciamento** estão distinguidas das diferenças
potencialmente associadas ao sistema de gerenciamento de banco de dados.
