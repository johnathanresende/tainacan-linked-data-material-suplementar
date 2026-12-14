# Avaliação final perante o modelo de cinco estrelas

**Não se atribui classificação de estrelas ao software.** O modelo classifica
**conjuntos de dados publicados**, não ferramentas. Um mesmo software pode servir a
publicações de graus diferentes conforme o que se faça com ele. A pergunta pertinente é
outra: **que graus do modelo as capacidades do Tainacan viabilizam, e em que
condições?**

---

## 1. De que modelo se trata

O esquema de cinco estrelas é a seção marcada **"(Added 2010)"** no mesmo documento
*Design Issues*, posterior às quatro regras de 2006. Trata de **Linked Open Data**, não
de Linked Data: a primeira estrela é condição de **licença**, que nada tem que ver com
os quatro princípios.

A exposição corrente em `5stardata.info` é **interpretação posterior**, de
`mhausenblas`, e não do autor do documento original. Registre-se, porque importa: o
exemplo de **quatro estrelas** dessa exposição **é RDF** — vocabulário Meteo, RDFa,
URIs por previsão —, e o de cinco estrelas liga à DBpedia. Não é correto supor que a
quarta estrela dispense RDF.

Distinguem-se dois eixos: **abertura** (estrela 1) e **estrutura e interligação**
(estrelas 2 a 5).

---

## 2. Grau a grau

### ★ — Disponível na web sob licença aberta

**CAPACIDADE DE DECLARAÇÃO VIABILIZADA, por composição.** Corresponde a PB-07,
*atendido*.

Não há campo dedicado a licenciamento. Há composição de duas capacidades, ambas
operáveis na interface por **usuário com perfil de administrador**: um metadado do tipo
URL recebe a URI da licença, e a aba *Mapping* o associa a `dc:rights`. A declaração
chega aos canais: `dc:rights` com a URI Creative Commons apareceu no `oai_dc`
(observação `LIC1`) e nas metatags da página, idêntica sob os dois temas examinados.

**Duas distinções obrigatórias.**

*Primeira.* O que se demonstrou é a capacidade de **declarar e publicar uma
declaração** de licença. **Declarar não é conceder.** A concessão efetiva de direitos
sobre os dados é ato jurídico do detentor do acervo, depende da titularidade que ele
tenha sobre os conteúdos, e não é função do software nem foi objeto desta
investigação.

*Segunda.* A licença assim declarada é **do item**, não do conjunto. O `Identify` do
OAI-PMH não traz licença do repositório. Declarar a abertura do **conjunto de dados**
como tal, que é o que a primeira estrela pede, não tem via nativa demonstrada — é o que
registra PB-08, *parcialmente atendido*.

### ★★ — Dados estruturados, legíveis por máquina

**VIABILIZADO.** Corresponde a PB-01, *atendido*.

A API REST devolve JSON completo. Os exposers `csv` e `json-flat` operam na rota de
lista. O controlador OAI-PMH devolve `oai_dc` bem formado. A interface oferece
exportadores CSV, Vocabulary CSV e XLSX.

**Ressalva de robustez.** A ordem das colunas do CSV e das chaves do JSON **não é
estável entre sistemas de gerenciamento de banco de dados**, por ausência de desempate
determinístico sobre `menu_order`, integralmente empatado em zero. Um consumidor que
leia por posição de coluna, e não por cabeçalho, obtém resultado correto numa
instalação e incorreto noutra.

### ★★★ — Formato não proprietário

**VIABILIZADO.**

CSV, JSON e XML são formatos abertos. O XLSX da interface é formato proprietário
padronizado; os demais canais não levantam a questão.

### ★★★★ — URIs para denotar as coisas, de modo que se possa apontar para elas

**NÃO VIABILIZADO na distribuição oficial, nas condições examinadas.** Corresponde a
PB-02, *não atendido nas condições testadas*.

**O que existe.** As coisas têm URIs HTTP que resolvem. E o canal OAI-PMH **publica a
URI do item** em `dc:identifier` — a URI da coisa, não um identificador interno,
colhível por qualquer agregador que fale o protocolo.

**O que falta.** A quarta estrela pede que se usem URIs **numa serialização RDF**, de
modo que terceiros possam apontar para as asserções. E nenhum mecanismo examinado
produz serialização RDF dos metadados descritivos. O `oai_dc` é XML. Os exposers
`json-ld` e `xml` não são distribuídos. As triplas RDFa das páginas tratam de atributos
do documento e de papéis ARIA de regiões, não dos recursos.

Registre-se a condição em que o grau **seria** viabilizado: restituído o arquivo do
exposer JSON-LD, a instância 1 produziu saída com `@context`. Isso ocorreu **apenas na
árvore Git, em condição contrafactual**, e não é capacidade da distribuição.

### ★★★★★ — Ligar os dados a outros dados

**NÃO VIABILIZADO, nas condições examinadas.** Corresponde a IL-06, *não atendido nas
condições testadas*.

Nenhuma tripla cujo objeto seja URI de recurso externo. As URIs do LCSH, da Wikidata e
do Getty são registradas, transitam intactas e são publicadas — **como literais**.

A matéria-prima está presente: metadados do tipo URL que guardam URIs de autoridade,
relacionamentos entre recursos, vocabulário controlado com hierarquia. O que não há é o
ato de publicar qualquer dessas coisas **como referência** em lugar de **como texto**.

---

## 3. Quadro

| Grau | Viabilizado? | Critério correspondente | Onde se decide |
|---|---|---|---|
| ★ licença aberta | **sim**, quanto à declaração | PB-07 *atendido* | `dc:rights` no `oai_dc` e nas metatags |
| ★★ estruturado | **sim** | PB-01 *atendido* | API REST, exposers, OAI-PMH, exportadores |
| ★★★ não proprietário | **sim** | — | CSV, JSON, XML |
| ★★★★ URIs em RDF | **não** | PB-02 *não atendido* | nenhuma serialização RDF descritiva |
| ★★★★★ ligação externa | **não** | IL-06 *não atendido* | URIs externas publicadas como literais |

Nas condições examinadas, **as capacidades do Tainacan viabilizam publicação de até
três estrelas**. Os dois graus superiores não são viabilizados sem extensão do
software — e a extensão necessária não foi implementada, prototipada nem validada
nesta investigação.

---

## 4. Duas observações de método

**Primeira.** A descontinuidade entre a terceira e a quarta estrela não se explica por
ausência de identificadores, de vocabulários ou de declaração semântica: os três
existem, e são declaráveis na interface por usuário com perfil de administrador.
Explica-se por ausência de **serialização RDF** e de **expressão dos identificadores
externos como referências**.

Convém não extrair daí, porém, a conclusão de que a adequação se reduziria a
acrescentar um canal de saída. A qualidade do que um canal RDF publicaria depende da
qualidade dos metadados que o alimentassem — do preenchimento sistemático da
`semantic_uri`, da consistência dos mapeamentos, do alinhamento dos termos a
autoridades externas. **Essa questão depende das características e da qualidade dos
metadados de cada acervo e não foi investigada.**

**Segunda.** Não se estimam custo, prazo nem complexidade da extensão que viabilizaria
os dois graus superiores. As alternativas em `ROTAS-DE-IMPLEMENTACAO-FINAIS.md` são
**proposições não implementadas nem validadas**.
