# Registro de correções — versão final

Correções factuais e ajustes de precisão aplicados até o encerramento. Cada correção
nomeia o que se afirmou, onde, o que de fato é o caso, e como se estabeleceu.
**Nenhum registro original foi sobrescrito**: os pacotes 1 a 5 permanecem como estão, e
as correções valem para os documentos finais deste pacote.

---

## C-01. A licença GPL do software

**Afirmei**, na rodada 1, que o cabeçalho do plugin não declarava licença GPL.

**É o caso** que `tainacan.php` declara, na linha 14, `License: GPLv3 or later`, e na
linha 15 `License URI`. A afirmação nasceu de eu ter consultado `get_plugin_data()`,
que devolve quinze campos entre os quais **não está** `License`, e de ter tomado a
ausência no retorno da função por ausência no arquivo.

**Corrigido já na rodada 2** (`pacote2/CORRECOES-FACTUAIS-v2.md`); repetido aqui para
que o registro consolidado seja completo. O tema Tainacan Interface declara igualmente
`License: GPLv3 or later` em `style.css`.

---

## C-02. Documentação do repositório e documentação distribuída

**Afirmei**, na rodada 1, que a documentação oficial "vem na distribuição".

**É o caso** que `docs/` é irmão de `src/` na raiz do repositório, e que o pacote
oficial tem **zero** entradas de `docs/`. O que a distribuição traz é o `readme.txt`.

**Decorrência para EX-03**: o `readme.txt` distribuído declara API REST com mapeamento
a padrões como Dublin Core, e exposição em JSON, CSV e HTML. Tem **zero** menções a
`OAI`, `RDF`, `JSON-LD`, `semantic` e `Linked`.

---

## C-03. Os cinco arquivos PHP ausentes do pacote oficial

**Afirmei**, nas rodadas 3 e 4, "os cinco arquivos PHP dos exposers não são
distribuídos". **A formulação está errada.**

**É o caso** que são **quatro exposers** mais **um arquivo de outra natureza**:

| Arquivo ausente | Natureza |
|---|---|
| `classes/exposers/class-tainacan-json-ld.php` | exposer |
| `classes/exposers/class-tainacan-oai-pmh.php` | exposer |
| `classes/exposers/class-tainacan-txt.php` | exposer |
| `classes/exposers/class-tainacan-xml.php` | exposer |
| `classes/class-tainacan-bulk-edit.php` | **edição em massa**, não exposer |

O pacote oficial distribui **três** exposers operantes — `csv`, `html`, `json-flat` —,
mais a classe-base e o manipulador.

---

## C-04. O controlador OAI-PMH operacional e o exposer OAI-PMH ausente

**Esta é a correção de maior consequência.** Os relatórios narrativos das rodadas 3 e
4 falam da "ausência do OAI-PMH" de modo que induz a erro.

**É o caso** que o pacote oficial distribui um **subsistema OAI-PMH completo**:

```
classes/api/endpoints/class-tainacan-rest-oaipmh-controller.php   (rest_base = 'oai')
classes/oaipmh/class-tainacan-oaipmh-xml-generator.php
classes/oaipmh/class-tainacan-oaipmh-data-provider.php
classes/oaipmh/class-tainacan-oaipmh-token-manager.php
classes/background-process/importer/class-tainacan-oaipmh-importer.php
```

E que esse controlador **é operante na distribuição oficial sobre MariaDB**: dez
observações das instâncias 2 e 3 — `P1`, `P2`, `P3`, `E1a`, `E1b`, `E1c`, `LIC1`,
`LIC3`, `R5b`, `I5e` — devolvem XML OAI-PMH 2.0 em `/wp-json/tainacan/v2/oai`, com os
verbos `Identify`, `ListSets`, `ListIdentifiers`, `ListMetadataFormats`, `ListRecords`
e `GetRecord`.

**O que está ausente é somente o *exposer*** `class-tainacan-oai-pmh.php`, que serve o
parâmetro `?exposer=oai-pmh` nas rotas ordinárias. São dois mecanismos distintos.

**A matriz original já registrava isto corretamente**, em PB-04. O erro esteve nos
relatórios narrativos, não no julgamento.

**Origem do erro**: minha busca por evidências de OAI-PMH procurou a cadeia `oaipmh`
nos comandos registrados, quando a rota é `/oai`. A busca nada encontrou e eu tomei o
silêncio por ausência.

---

## C-05. Os testes "OAI" da rodada 3 foram vacuamente idênticos

**Afirmei**, no relatório da rodada 3, que "43 testes estruturais dirigidos, 41
idênticos e 2 divergentes".

**É o caso** que quinze desses testes — os rotulados `oai_dc:` e `OAI ...` — apontavam
para as observações `O1`, `O5` e `O6`, que são observações de **JSON-LD**, não de
OAI-PMH, e que contêm **zero** ocorrências de `<dc:creator>`, `<setSpec>`,
`<metadataPrefix>` e `<responseDate>`. Esses quinze testes compararam **lista vazia com
lista vazia** e passaram vacuamente.

**Consequência**: o número "41 de 43" deve ser lido como **26 testes com conteúdo e 15
vacuamente idênticos**. As duas divergências de ordem permanecem válidas, por
repousarem em observações com conteúdo (`R4a` e `P7`).

**O que não é afetado**: a comparação observação a observação da rodada 3
(`COMPARACAO-OBSERVACOES-v3.csv`), que confrontou os corpos efetivos das sessenta
observações, inclusive as dez que têm XML OAI-PMH. A corroboração sobre MariaDB
**não** depende dos testes vacuados.

---

## C-06. Ausência dos componentes JavaScript compilados na primeira instância

A instância 1 foi construída sobre a **árvore Git**, cuja `src/` **não contém** os
pacotes JavaScript compilados: `assets/js/` tem 175 arquivos presentes **apenas no
pacote oficial**, e a árvore traz, em seu lugar, 446 arquivos `.vue` de código-fonte.

**Decorrência**: a instância 1 **não dispunha do painel administrativo funcional**.
Toda a investigação da interface administrativa (rodada 4) só foi possível sobre o
pacote oficial. Nenhuma afirmação sobre a interface pode apoiar-se na instância 1.

---

## C-07. Correção da instrumentação de licenciamento na terceira rodada

O script `teste-i4i5-licenca.php` da rodada 2 gravava o valor de licença em itens de
**ID fixo** (`array( 78, 81 )`), inexistentes naquela instância. Na rodada 3 passou a
ler os IDs do `ids.json` da própria instância.

**Decorrência**: três das quatro diferenças residuais entre as rodadas 2 e 3 —
observações `I5c`, `I5d`, `I5e` — decorrem de o `<dc:rights>` estar presente na rodada
3 e ausente na 2, porque na rodada 2 essas observações foram capturadas **antes** da
correção. São efeito do procedimento, **não** do sistema de gerenciamento de banco de
dados.

---

## C-08. Reprodução, corroboração e ausência de novas evidências

Três estados distintos, que os relatórios anteriores por vezes confundiram:

| Estado | Significado | Como se estabelece |
|---|---|---|
| **Reprodução** | a mesma condição experimental foi restabelecida e produziu o mesmo resultado | exige que a condição seja estabelecível |
| **Corroboração** | evidência nova, obtida em condição diferente, concorda com o julgamento | exige evidência nova |
| **Ausência de novas evidências** | nada se acrescentou nem se subtraiu | **não é corroboração** |

**Aplicações**:

- As onze observações de condição A e B na rodada 3 **não são reprodução**: as
  condições não eram estabelecíveis no pacote oficial. Foram registradas e **não
  contabilizadas**.
- Os quinze testes vacuados de C-05 são **ausência de evidência**, não corroboração.
- Na matriz consolidada, os critérios sobre os quais a rodada 4 nada acrescentou
  trazem a menção explícita de que a ausência de evidência nova não foi contada como
  corroboração. **ID-04** está marcado como *não investigado* na rodada 4, e não como
  corroborado.

---

## C-09. O tema foi testado em árvore Git, sem verificação de equivalência

O tema Tainacan Interface foi testado na **árvore Git, etiqueta 2.9.0**, commit
`45a9481f747a03a3b74a6b5ee6854bb28e516f09`, do repositório `tainacan/tainacan-theme` —
e não `tainacan-interface`, que não existe sob esse nome.

O pacote distribuído pelo `wordpress.org` **não foi obtido nem examinado**:
`downloads.wordpress.org` e `api.wordpress.org` respondem **403 do proxy no CONNECT**.

**Em consequência**:

1. Nenhuma equivalência entre a árvore e o pacote distribuído do tema foi verificada.
   A lição da rodada 2 — cinco PHP presentes na árvore e ausentes do pacote do plugin —
   recomenda não presumi-la.
2. **Retira-se** a afirmação, feita em `COMPARACAO-CRITERIOS-v4.csv`, de que "`docs/`
   do tema também não é distribuído no pacote do wordpress.org". Esse pacote não foi
   examinado e nada se pode dizer de seu conteúdo.

A única diferença conhecida entre a árvore e o que o `build.sh` produziria é a remoção
de 110 arquivos `.scss` e de fontes do Bootstrap, todos **inertes em tempo de
execução**: nenhum PHP do tema os referencia. Isto autoriza a dizer que o
**comportamento observado** provavelmente se reproduz no pacote; não autoriza a dizer
que os pacotes são equivalentes.

---

## C-10. O erro de instrumentação da rodada 4, registrado

Duas falhas minhas na rodada 4, ambas detectadas antes de contaminarem conclusões:

1. A primeira tentativa de operar a `semantic_uri` recaiu sobre um metadado que **já
   tinha** o valor que eu digitaria. O teste nada provaria. A conclusão repousa apenas
   sobre o segundo teste, em campo comprovadamente vazio.
2. A verificação dos exposers usou a URL de frente em vez da rota REST, o que dava a
   impressão falsa de que nenhum exposer operava.

E uma falha de aparato herdada da rodada 3: o `router.php` fixava no código
`$root = '/home/claude/lab3/wp'`, de modo que **qualquer** servidor que o usasse
entregaria a instância 3. Não afeta as evidências da rodada 3, todas colhidas na porta
da própria instância 3.

---

## C-11. Ajustes de precisão aplicados no encerramento

Doze ajustes transversais, determinados na revisão final, aplicados a todos os
documentos deste pacote.

| # | Ajuste | Onde incidiu |
|---|---|---|
| 1 | conclusões restritas às versões, configurações, recursos e condições efetivamente examinados | todos |
| 2 | a operação dos seis verbos OAI-PMH e a obtenção de XML bem formado **não** são apresentadas como conformidade integral ao protocolo | PB-04; quadro; síntese; Berners-Lee; rotas; recomendações |
| 3 | a ausência de RDF descritivo distinguida da existência de RDF de estrutura e atributos das páginas | PB-02; Berners-Lee §4 e §6; síntese §3.2 |
| 4 | afirmações sobre `semantic_uri` delimitadas aos canais de publicação examinados | RP-02; síntese §2.4; Berners-Lee §4.3 |
| 5 | as quinze verificações estruturais vacuamente coincidentes **excluídas** da sustentação empírica | procedimentos §8; matriz, coluna `sustentacao_excluida` |
| 6 | as onze observações de condições não restabelecíveis **não** contabilizadas como reproduções | procedimentos §2 e §8 |
| 7 | diferenças da correção da instrumentação de licenciamento distinguidas das associáveis ao SGBD | procedimentos §9 |
| 8 | "usuário comum" substituído por **"usuário com perfil de administrador"** | síntese; Berners-Lee; cinco estrelas; recomendações |
| 9 | avaliação do tema delimitada à **árvore Git da versão 2.9.0**, sem pressupor equivalência com o pacote distribuído | síntese §4; Berners-Lee §6; limitações |
| 10 | a ausência de menções no `readme.txt` **não** generalizada como ausência em todas as fontes | EX-03; síntese §4; recomendações eixo 12; limitações §3.5 |
| 11 | declaração de licença aberta distinguida da **efetiva concessão de direitos** sobre os dados | PB-07; cinco estrelas ★; recomendações eixo 11; quadro §5 |
| 12 | alternativas de implementação apresentadas como **proposições não implementadas nem validadas** | rotas, por inteiro; matriz propositiva, coluna `ressalva_obrigatoria` |

### C-11.1 Uma afirmação retirada

Afirmei, na síntese consolidada, que o resultado "indica que a adequação não exigiria
reestruturar o acervo", e, na avaliação de cinco estrelas, que "o que falta é um canal
de saída, não uma reestruturação dos dados".

**Ambas foram retiradas.** A questão depende das características e da qualidade dos
metadados de cada acervo — preenchimento da `semantic_uri`, consistência dos
mapeamentos, alinhamento dos termos a autoridades — e **não foi investigada**. A
afirmação extrapolava a base empírica.

---

## C-12. Decisões finais sobre os julgamentos

Três julgamentos foram submetidos à aprovação. O desfecho:

| Critério | Proposta da consolidação | Decisão do pesquisador | Acolhida? |
|---|---|---|---|
| PB-02 | Não atendido nas condições testadas | **Não atendido nas condições testadas** | sim |
| EX-01 | Parcialmente atendido | **Parcialmente atendido** | sim |
| EX-03 | Parcialmente atendido | **Inconclusivo** (mantido) | **não** |

A recusa em EX-03 está registrada em `REGISTRO-DE-JULGAMENTOS-DEFINITIVOS.csv`, na
coluna `proposta_acolhida`, com a fundamentação aprovada: a existência de um provedor
OAI-PMH operacional não demonstra, por si só, mecanismos **documentados** de integração
com ferramentas externas de publicação semântica, e as limitações da investigação
documental mantêm o julgamento inconclusivo.

A consolidação havia argumentado que o ramo "ausência registrada" do resultado esperado
se tornara satisfazível. O argumento **não prevaleceu**, e corretamente: a ausência foi
registrada apenas quanto ao `readme.txt`, e não quanto às demais fontes documentais,
que não foram examinadas. Registro a recusa porque ela corrige um excesso meu.

---

## C-13. Pendência bibliográfica encerrada

O trabalho de **Reis e Maricato (2026)** foi examinado pelo pesquisador e incorporado à
fundamentação metodológica do artigo. **Retirado da lista de pendências** da
investigação empírica, onde constava desde a primeira rodada como a sobreposição de
maior risco. Nenhuma investigação bibliográfica nova foi realizada.
