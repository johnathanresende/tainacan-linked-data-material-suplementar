# Relatório das verificações complementares

Rodada complementar, estritamente delimitada às **quatro verificações autorizadas**.
Numeração da **matriz revisada de 19 critérios**, com os códigos originais explicitados
para rastreabilidade.

Os julgamentos permanecem **propositivos**, sujeitos a auditoria independente e à
deliberação do pesquisador.

---

## 1. Ambiente e preservação

As verificações correram na **instância 5** (`lab5`), cópia isolada da instância 4,
constituída nesta rodada: mesmos arquivos e mesmos dados, banco próprio
(`wp_tainacan5`), porta **8082**.

| Componente | Valor |
|---|---|
| Plugin | pacote oficial Tainacan 1.5.0 |
| WordPress | 7.1.5 |
| PHP | 8.3.6 |
| Banco | MariaDB 10.11.14 |
| Tema ativo | `tainacan-interface` 2.9.0, **árvore Git** |
| Perfil de usuário | administrador |

**Preservação.** O estado inicial da instância 4 foi catalogado com somas SHA-256 dos
seus 52 registros **antes de qualquer ação**, em
`EVIDENCIAS-COMPLEMENTARES/00-estado-inicial-instancia4.txt`. As instâncias 1, 2 e 3
não foram tocadas. Nenhuma evidência ou arquivo de rodada anterior foi sobrescrito.

**Uma dificuldade de preservação, encontrada e corrigida.** A instância 5 herdou, da 4,
a diretiva `WP_DEBUG_LOG` apontando para `/home/claude/lab3/debug.log` — isto é, o log
de erros das instâncias 4 e 5 escrevia **no diretório da instância 3**. Isso não foi
introduzido nesta rodada: vem da construção da instância 4, que copiou o `wp-config` da
3. Redirecionei o log de ambas para os seus próprios diretórios
(`lab4/wp-errors.log` e `lab5/wp-errors.log`). O arquivo afetado é um registro de erros
de execução, não evidência indexada, e nenhuma evidência da instância 3 foi alterada.

---

## 2. VC-01 — RP-06 (origem IL-05): multiplicidade dos valores

### Procedimento

Constituí, na instância 5, um metadado de **texto múltiplo** (id 62, «VC01
Colaboradores»), mapeado a `dc:contributor`, que não tinha declarante algum na coleção.
Nele, **dois conjuntos distintos de valores escolhidos para produzir, se não houver
escape, a mesma cadeia concatenada**:

| Item | Valores gravados |
|---|---|
| 63 | `["Ana | Bruno", "Carlos"]` |
| 64 | `["Ana", "Bruno | Carlos"]` |

E um termo de taxonomia cujo **nome** contém o separador de hierarquia:
`Vaso > cerimonial`.

Recuperação pelos dois canais: API REST e OAI-PMH (`GetRecord`, `oai_dc`).

### Observação

**Na API REST**, os dois conjuntos são devolvidos distintamente em `get_value`:
`["Ana | Bruno", "Carlos"]` e `["Ana", "Bruno | Carlos"]`. Mas `value_as_string` é,
nos dois, a cadeia `Ana | Bruno | Carlos`.

**No OAI-PMH**, ambos os itens publicam:

```xml
<dc:contributor>Ana | Bruno | Carlos</dc:contributor>
```

Cadeias **idênticas**, a partir de entradas diferentes. Busca por mecanismos de escape
nas duas saídas: **zero** contra-barras, **zero** entidades `&#124;`.

**Quanto ao separador de hierarquia**, o nome `Vaso > cerimonial` foi escapado já na
gravação (`Vaso &gt; cerimonial`) e reescapado na publicação, saindo no `dc:subject`
como `Vaso &amp;gt; cerimonial`.

### Interpretação

No canal OAI-PMH, a decodificação dos valores múltiplos é **provadamente ambígua**: a
mesma cadeia publicada corresponde a dois conjuntos distintos de valores originais, e
nada na representação permite distingui-los. Não é hipótese: é demonstração por
contraexemplo construído.

Na API REST a recuperação é inequívoca, porque o arranjo é preservado.

Quanto ao separador de hierarquia, o escape na gravação **impede** que um nome de termo
forje hierarquia falsa — o que é favorável —, mas ao custo de o valor publicado não ser
o nome original, o que é uma perda de fidelidade distinta.

Conforme determinado, **não se presume atendimento integral pela existência de um
mecanismo de escape**: há escape no separador de hierarquia e **nenhum** no de
multiplicidade, que é o que o critério mede.

### Resultado proposto

**RP-06: parcialmente atendido**, mantido — e a hipótese da rodada anterior convertida
em demonstração.

### Limitações

A verificação cobre um metadado de texto múltiplo e o separador ` | `. Não se
examinaram outros tipos de metadado múltiplo, nem o comportamento de valores que
contenham sequências próximas do separador sem serem idênticas a ele.

---

## 3. VC-02 — ID-03 (origem ID-04): persistência das URIs

### Procedimento

Registrei a URI original de um item experimental (id 64,
`http://127.0.0.1:8082/objetos-museologicos/vc01-item-b/`), requisitei-a — **HTTP 200**,
339.075 bytes —, e abri o formulário de edição do item na interface administrativa, à
procura do campo de slug.

### Observação

**A operação não está disponível na interface.** Duas constatações independentes:

1. O formulário de item do Tainacan apresenta **18 campos visíveis, todos de
   metadado** — buscas de item relacionado, campos de URL, data, seletores. **Nenhum**
   de slug ou permalink. Nem sob acionador recolhido: testei «Slug», «URL» e
   «Permalink» como possíveis acionadores, sem êxito.
2. O editor do WordPress **não está disponível** para o tipo de post do item. O tipo
   `tnc_col_18_item` é registrado com `show_ui = false`, e a requisição de
   `post.php?post=64&action=edit` devolve **«Sorry, you are not allowed to edit posts in
   this post type»**, com zero campos de permalink.

Conforme determinado, **registro a limitação sem substituir a operação por outra**. O
slug permaneceu inalterado, e as etapas seguintes do procedimento — requisitar a URI
original após a alteração, examinar `Location` e `_wp_old_slug` — **não se aplicam**.

### Interpretação

A hipótese da rodada anterior — que `_wp_old_slug` pudesse ser populado quando a
alteração ocorre pela interface — **não é testável**, porque a interface não oferece a
operação.

Perante o enunciado, que pergunta se o sistema dispõe de **mecanismos que favoreçam** a
manutenção da resolução das URIs quando mudam as informações que as constituem:

- Há **um mecanismo demonstrado**: a desvinculação entre título e URI. Alterado o
  título, a URI não muda (`i4i5.json`: `uri_mudou_titulo = false`). E o título é a
  **única** informação constitutiva editável pela interface.
- **Não há mecanismo algum** quando o slug efetivamente muda — o que só ocorre por via
  programática —, caso em que a URI anterior devolve **404 sem `Location`** e
  `_wp_old_slug` permanece vazio.

### Resultado proposto

**ID-03: de «não atendido nas condições testadas» para «parcialmente atendido»** —
parte demonstrada (desvinculação título/URI, para a única alteração alcançável pela
interface), com limitação observada (a alteração programática de slug rompe a resolução
sem redirecionamento). **Alteração submetida à deliberação.**

### Limitações

Não se generalizam os resultados para outras configurações nem para outros mecanismos de
atualização. Não se examinou se perfis distintos do administrador, ou outros caminhos
(importadores, WP-CLI, edição em massa), expõem o slug.

---

## 4. VC-03 — EX-01: extensibilidade dos mecanismos de publicação

### Procedimento

Elaborei um **mu-plugin experimental mínimo** que, no gancho documentado
`do_action('tainacan-register-exposers', $handler)`, exige uma classe própria e a
registra:

- `vc03-exposer-trivial.php` — o mu-plugin, que escuta o gancho;
- `vc03/classe-exposer-trivial.php` — a classe, em subdiretório que o WordPress **não**
  carrega automaticamente, exigida de dentro do gancho, quando a classe-base do Tainacan
  já existe.

O formato produzido é **texto simples**: uma linha por item, com identificador e
título. **Não é RDF, não é JSON-LD, não é serialização semântica alguma.** Nenhuma linha
do código-fonte do Tainacan foi alterada.

Linha de base tomada **antes** do registro: `csv` 856 bytes `text/csv`, `json-flat`
4.672 `application/json`, `html` 3.479 `text/html`, `Identify` 1.369 bytes, e o nome
`vc03-trivial` devolvendo os 20.155 bytes do JSON padrão — o controle de que um nome não
registrado é ignorado.

### Observação

**Primeira tentativa: HTTP 500.** Causa registrada: passei o nome da classe com barra
invertida inicial, e o manipulador compõe o nome tal como o recebe, produzindo
`\\VC03\Exposer_Trivial`, que o PHP não resolve — `Class "\\VC03\Exposer_Trivial" not
found`, lançado na linha 189 do manipulador. **Erro meu de instrumentação, não defeito
do objeto.** O próprio Tainacan registra os seus sem a barra inicial. Registro a
tentativa falha como evidência.

**Após a correção: êxito.**

| | |
|---|---|
| Código HTTP | **200** |
| `Content-Type` | `text/plain; charset=UTF-8` — definido pelo exposer |
| Cabeçalho próprio | `X-VC03-Exposer: ativo` |
| Corpo | **171 bytes** no formato trivial, com os 4 itens da coleção |
| Log | `classe carregada=true | register_exposer devolveu=NULL` |

O `NULL` é o esperado: `register_exposer()` não tem retorno.

**Manutenção das funcionalidades originais**, comparada com a linha de base:

| Funcionalidade | Antes | Depois |
|---|---|---|
| exposer `csv` | 200 `text/csv` 856 | **200 `text/csv` 856** |
| exposer `json-flat` | 200 `application/json` 4.672 | **200 `application/json` 4.672** |
| exposer `html` | 200 `text/html` 3.479 | **200 `text/html` 3.479** |
| OAI `Identify` | 200 1.369 | **200 1.369** |
| OAI `ListSets`, `ListMetadataFormats`, `ListIdentifiers`, `ListRecords` | — | 200 |
| API REST do item | 200 | 200 |
| página publicada do item | 200 | 200 |
| nome de exposer inexistente | 200, JSON padrão 20.155 | **200, 20.155** |

Idênticas byte a byte onde havia medida anterior.

### Interpretação

**O mecanismo de extensão é operacional no pacote oficial.** Um plugin externo recebeu o
manipulador pelo gancho documentado, registrou uma classe de exposer que ele mesmo
fornece, e o Tainacan passou a servir esse formato — sem alteração do código-fonte e sem
prejuízo das funcionalidades examinadas.

Registro ainda um elemento de contexto: a instância já continha, herdado da rodada 1,
um mu-plugin que escuta o mesmo gancho para registrar o exposer JSON-LD. Ele dispara, não
encontra o arquivo — ausente do pacote oficial — e nada registra. O gancho, portanto, já
era disparado com ouvinte nesta instância; o que faltava demonstrar, e VC-03
demonstrou, é um ouvinte que **registre com êxito** uma classe que ele próprio fornece.

### Resultado proposto

**EX-01: de «parcialmente atendido» para «atendido».** O resultado esperado pede
«possibilidade **demonstrada** de incorporar mecanismos adicionais de publicação sem
modificar código-fonte original», e é isso o que se demonstrou. **Alteração submetida à
deliberação.**

### Ressalva expressa

Conforme determinado: o êxito demonstra a **operacionalidade do mecanismo de extensão** e
**não demonstra, por si só, a viabilidade integral de uma solução de publicação em Linked
Data**. O exposer registrado é deliberadamente trivial, produz texto sem valor semântico,
e nada diz sobre a dificuldade de produzir RDF descritivo.

### Limitações

Um único gancho, um único exposer, um único formato trivial. Não se examinou o
comportamento com múltiplos plugins externos concorrentes, nem a interação com os
mapeadores, nem o registro de exposers por outros pontos de extensão.

---

## 5. VC-04 — ID-04 (origem ID-05): lacuna de rastreabilidade do bloco V1

**Natureza desta evidência: verificação complementar posterior, executada em 29/11/2026.
Não é evidência primária recuperada da investigação original.** A saída do bloco V1,
executado nas rodadas anteriores, não foi preservada; esta verificação **reexecuta o
procedimento**, não recupera o registro perdido.

### Procedimento

Reexecutei o registro e a recuperação de identificadores externos associados a um termo
da taxonomia «Conceitos» (termo id 2, «Ceramica»), capturando o código, os valores, os
retornos de gravação e de recuperação, e os registros de erro.

### Observação

**Gravação.** `add_term_meta` devolveu **`false`** para ambas as chaves.

**Recuperação.** `get_term_meta` devolveu **exatamente** as URIs esperadas:
`http://vocab.getty.edu/aat/300151343` e
`https://www.wikidata.org/entity/Q13464614`. E `get_term_meta($id)` lista as cinco metas
do termo, incluindo as duas.

**Verificação suplementar, para distinguir «falhou» de «já existia».** Gravei uma chave
**nova**: `add_term_meta` devolveu o identificador de meta **15**; repetida a mesma
chave, devolveu `false`. A chave experimental foi removida ao fim.

**A entidade e o canal.** A entidade `Term` do Tainacan **não tem método algum** que
mencione `uri`, `semantic`, `external` ou `meta`. A taxonomia é registrada com
`public = true` e **`show_in_rest = false`**.

**Alcance das URIs gravadas.** Zero ocorrências, nas três representações examinadas:

| Representação | Getty | Wikidata |
|---|---|---|
| rota de termos da API do Tainacan (17 campos por termo) | 0 | 0 |
| página publicada do item que usa o termo (339.589 bytes) | 0 | 0 |
| `GetRecord` em `oai_dc` do mesmo item | 0 | 0 |

### Interpretação

O `false` da gravação **não é falha**: é o comportamento documentado de
`add_term_meta` quando a chave única já existe. A verificação suplementar o demonstra. E
as chaves preexistentes, com as URIs do Getty e da Wikidata, estão na base porque foram
gravadas pelo fixture da investigação original e **herdadas pela cadeia de instâncias** —
o que confirma, indiretamente, que a gravação original teve êxito.

Portanto, a afirmação das matrizes anteriores — «`add_term_meta` grava e `get_term_meta`
recupera» — está agora **diretamente evidenciada**, por verificação posterior.

E o resultado negativo fica mais forte, não mais fraco: o mecanismo do WordPress
funciona, e **nada do que ele grava alcança representação alguma**. A explicação é dupla
e observada: a entidade do Tainacan não tem campo próprio, e a taxonomia não é exposta na
API REST do WordPress (`show_in_rest = false`).

### Resultado proposto

**ID-04: parcialmente atendido**, mantido — com a lacuna de rastreabilidade sanada e a
base probatória completa em ambas as pontas.

### Limitações

Verificação posterior, em instância derivada, com chaves de meta preexistentes. Não se
examinou o comportamento em termo recém-criado sem metas, nem se algum outro canal
(importadores, exportadores da interface) consome `term_meta`.

---

## 6. Síntese dos resultados

| Verificação | Critério | Resultado |
|---|---|---|
| VC-01 | RP-06 | ambiguidade da concatenação **demonstrada**; julgamento mantido |
| VC-02 | ID-03 | a operação **não está disponível** na interface; julgamento **alterado** para parcialmente atendido |
| VC-03 | EX-01 | mecanismo de extensão **operacional** no pacote oficial; julgamento **alterado** para atendido |
| VC-04 | ID-04 | lacuna **sanada**; mecanismo opera e nada alcança as representações; julgamento mantido |

### Distribuição consolidada

| Natureza | n | Atendido | Parcialmente | Não atendido | Inconclusivo |
|---|---:|---:|---:|---:|---:|
| RF — fundamentais | 5 | 2 | 1 | 2 | 0 |
| RI — informacionais | 6 | 2 | 4 | 0 | 0 |
| BP — boas práticas | 2 | 0 | 2 | 0 | 0 |
| RA — abertura | 1 | 1 | 0 | 0 | 0 |
| CI — capacidades | 5 | 4 | 1 | 0 | 0 |
| **Total** | **19** | **9** | **8** | **2** | **0** |

Nenhuma pontuação ou índice de conformidade é atribuído.

---

## 7. Limitações gerais da rodada

**Escopo.** Quatro verificações, nenhuma outra. Nenhum teste fora delas foi executado.

**Ambiente.** Uma instância derivada, um perfil de usuário (administrador), um tema
(`tainacan-interface` 2.9.0 da **árvore Git**, sem verificação de equivalência com o
pacote distribuído), um mapeador operado (Dublin Core). Os resultados restringem-se a
estas condições.

**Instrumentação.** Dois erros meus, registrados: o script de VC-01 interrompeu-se na
leitura final pelo repositório, de modo que o seu registro JSON não foi produzido — a
recuperação foi feita pelos canais HTTP, que são o que o procedimento pede; e a primeira
tentativa de VC-03 devolveu 500 por nome de classe malformado.

**Herdado.** Permanecem as limitações das rodadas anteriores: conformidade integral ao
protocolo OAI-PMH não verificada; pacote distribuído do tema não obtido; as quinze
verificações estruturais vacuadas da terceira rodada excluídas da sustentação; as onze
observações de condições não restabelecíveis não contabilizadas como reproduções.

**Não investigado, por não ser necessário aos objetivos do artigo.** Os seis
importadores; os mapeadores INBCM em operação; o mecanismo exato da perda de mapeamentos,
cuja investigação adicional foi expressamente dispensada.
