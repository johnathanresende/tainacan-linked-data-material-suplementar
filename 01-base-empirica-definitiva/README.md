# Base empírica e documental definitiva — Tainacan e Linked Data

## 1. Identificação da pesquisa

| | |
|---|---|
| **Artigo** | *O Tainacan como ferramenta para implementação de Linked Data: análise de viabilidade* |
| **Área** | Ciência da Informação — Organização da Informação |
| **Inserção** | pesquisa de mestrado em Ciência da Informação, Universidade de Brasília, sobre *Library Linked Data no Sul Global* |
| **Objeto** | Tainacan 1.5.0, distribuição oficial |
| **Natureza** | investigação empírica diagnóstica de viabilidade |
| **Estado** | **encerrada**; coleta de evidências concluída |
| **Data de encerramento** | 28 de novembro de 2026 |

**Este pacote não contém o artigo.** Contém a base empírica e documental que lhe dá
sustentação, com os julgamentos definitivos aprovados.

### Objeto examinado

| Componente | Versão |
|---|---|
| Plugin Tainacan | 1.5.0, pacote oficial (`sha256 ef1e0d94…877f862`) |
| WordPress | 7.1.5 |
| PHP | 8.3.6 |
| Bancos de dados | MariaDB 10.11.14 e SQLite 3.45.1 |
| Temas | Twenty Twenty-Five; Tainacan Interface **2.9.0, árvore Git**, commit `45a9481f…` |
| Perfil de usuário | administrador |
| Mapeador operado | Dublin Core |

---

## 2. Resultado

| Natureza do critério | Atendido | Parcialmente | Não atendido | Inconclusivo |
|---|---:|---:|---:|---:|
| Requisitos fundamentais (RF) | 2 | 2 | 2 | 0 |
| Requisitos informacionais (RI) | 3 | 5 | 1 | 0 |
| Boas práticas (BP) | 1 | 1 | 1 | 0 |
| Requisitos de abertura (RA) | 1 | 0 | 0 | 0 |
| Capacidades de implementação (CI) | 3 | 3 | 1 | 1 |
| **Total** | **10** | **11** | **5** | **1** |

**Esta distribuição não deve ser convertida em índice quantitativo de conformidade.**

### Conclusão

> O Tainacan apresenta capacidades informacionais e técnicas que favorecem a
> implementação de Linked Data, particularmente no que concerne à identificação dos
> recursos, à estruturação dos metadados e à declaração de propriedades semânticas.
> Entretanto, nas condições examinadas, essas capacidades não se traduzem
> integralmente na representação e na publicação dos recursos segundo os princípios de
> Linked Data.

Há limitação tanto na **representação** quanto na **publicação**.

---

## 3. Os documentos

### Por onde começar

1. `QUADRO-FINAL.md` — o resultado por classe, e onde a dificuldade se concentra.
2. `SINTESE-CIENTIFICA-FINAL.md` — a conclusão e os quatro planos do eixo analítico.
3. `REGISTRO-DE-JULGAMENTOS-DEFINITIVOS.csv` — os 27 julgamentos aprovados.
4. `REGISTRO-DE-CORRECOES-FINAL.md` — treze correções, inclusive duas de consequência.

### Descrição

| Arquivo | O que contém |
|---|---|
| `MATRIZ-FINAL.csv` | os 27 critérios: enunciado, fundamentação, procedimento e resultado esperado **preservados**; observação consolidada das quatro rodadas; evidências separadas entre árvore Git e pacote oficial, e entre via de interface e via programática; julgamento definitivo |
| `REGISTRO-DE-JULGAMENTOS-DEFINITIVOS.csv` | julgamento da matriz v2, julgamento definitivo, fundamentação aprovada, proposta da consolidação e se foi acolhida |
| `QUADRO-FINAL.md` | o quadro por classe e dimensão |
| `SINTESE-CIENTIFICA-FINAL.md` | conclusão, eixo analítico em quatro planos, o que o artigo pode e não pode afirmar |
| `AVALIACAO-BERNERS-LEE-FINAL.md` | as quatro regras, harmonizadas com os julgamentos definitivos |
| `AVALIACAO-CINCO-ESTRELAS-FINAL.md` | que graus o software viabiliza; **sem atribuir estrelas ao software** |
| `PROCEDIMENTOS-EMPIRICOS-FINAIS.md` | como a base foi constituída e o que está excluído da sustentação |
| `LIMITACOES-FINAIS.md` | o que não se estabeleceu |
| `MATRIZ-PROPOSITIVA-FINAL.csv` | 26 limitações demonstradas, cada uma com a capacidade existente de que partiria |
| `ROTAS-DE-IMPLEMENTACAO-FINAIS.md` | oito alternativas, **proposições não implementadas nem validadas** |
| `RECOMENDACOES-INFORMACIONAIS-FINAIS.md` | doze eixos, para quem organiza a informação |
| `INDICE-DE-EVIDENCIAS.csv` | 229 evidências, com rastreabilidade individual |
| `REGISTRO-DE-CORRECOES-FINAL.md` | correções factuais e os doze ajustes de precisão |
| `MANIFESTO-sha256.txt` | soma de cada arquivo, excluindo-se a si mesmo |

---

## 4. Organização das evidências

229 evidências indexadas em `INDICE-DE-EVIDENCIAS.csv`, com rodada, instância, origem
do código, ambiente, tipo, caminho, condição experimental, estado HTTP, tamanho e
soma SHA-256 parcial. **Todos os caminhos foram verificados como resolvíveis.**

| Tipo | Quantidade |
|---|---:|
| Observações HTTP | 180 |
| Capturas de tela da interface | 33 |
| Páginas HTML publicadas, sob dois temas | 10 |
| Registros estruturados de verificação | 6 |

Por condição experimental: 196 em condição 0, 15 em condição A, 18 em condição B.

As evidências residem nas instâncias preservadas, fora deste pacote:
`/home/claude/lab`, `lab2`, `lab3` e `lab4-evidencias`. Os pacotes das rodadas
anteriores — `../pacote/`, `../pacote2/`, `../pacote3/`, `../pacote4/`, `../pacote5/` —
**permanecem intactos**.

---

## 5. Correspondência entre as quatro rodadas

| Rodada | Instância | Código | Banco | Painel | O que estabeleceu |
|---|---|---|---|---|---|
| **1** | `lab` | árvore Git 1.5.0 | SQLite 3.45.1 | **indisponível** | a matriz de 27 critérios, as avaliações e as oito rotas; única em que as condições A e B foram exercitadas |
| **2** | `lab2` | **pacote oficial** | SQLite 3.45.1 | disponível | identidade do que se distribui: 179 PHP idênticos, 1 divergente só na versão, **5 ausentes**; as condições A e B tornam-se impossíveis |
| **3** | `lab3` | pacote oficial | **MariaDB 10.11.14** | disponível | robustez quanto ao banco: nenhuma divergência de estado HTTP; única divergência real é a **ordem** dos campos |
| **4** | `lab4` | pacote oficial | MariaDB | disponível | a interface administrativa e o tema; `semantic_uri` e mapeamento são **nativos da interface**; a aba *Mapping* **destrói** mapeamento muitos-para-um |

**A instância 1 não dispunha de painel administrativo funcional**: a árvore Git não
contém os 175 arquivos de JavaScript compilado presentes apenas no pacote oficial.
Nenhuma afirmação sobre a interface se apoia nela.

**A instância 3 é a referência do funcionamento nativo.** A instância 4 é cópia isolada
dela, onde ocorreram as escritas; as instâncias 1 a 3 permanecem intactas.

---

## 6. Consulta e reprodução

### Consulta

As duas matrizes em CSV são o ponto de entrada analítico; os `.md` dão o argumento.
Cada linha da `MATRIZ-FINAL.csv` remete a evidências nomeadas, localizáveis pelo
`INDICE-DE-EVIDENCIAS.csv`, que dá o caminho de cada uma.

### Reprodução dos procedimentos

Os scripts estão nos pacotes das rodadas respectivas, não aqui:

| Procedimento | Onde |
|---|---|
| Comparação pacote oficial × árvore Git | `../pacote2/scripts/verificar-pacote-oficial.py` |
| Comparação entre rodadas, observação a observação | `../pacote3/scripts/comparar-rodadas.py` |
| Verificações estruturais dirigidas | `../pacote3/scripts/comparar-estrutura.py` |
| Operação da interface no navegador | `../pacote4/scripts/`, com `LEIAME-SCRIPTS.md` |
| Extração semântica das páginas | `../pacote4/scripts/extrair-semantica-html.py` |

**Advertência.** `comparar-estrutura.py` contém as quinze verificações que passaram
vacuamente; quem o reexecutar deve ler `REGISTRO-DE-CORRECOES-FINAL.md`, C-05, antes de
interpretar o seu resultado. E
`../pacote4/scripts/e2-operacao-mapeamento.py` **altera dados**: demonstra a perda de
um mapeamento, e não deve correr sobre instância cuja configuração se queira preservar.

### Verificação de integridade

```bash
cd <raiz do pacote>
sha256sum -c MANIFESTO-sha256.txt
```

---

## 7. Limitações remanescentes

Detalhe em `LIMITACOES-FINAIS.md`. As principais:

**Do ambiente.** `downloads.wordpress.org` e `api.wordpress.org` responderam 403 do
proxy no CONNECT em todas as rodadas: o **manifesto de somas** do repositório oficial
nunca foi obtido, e o **pacote distribuído do tema** não foi obtido nem examinado —
testou-se a árvore Git na etiqueta de mesma versão, **sem verificação de
equivalência**.

**Do desenho.** Uma versão do plugin e uma do tema; **um perfil de usuário**,
administrador; **um mapeador operado**, o Dublin Core; quatro páginas na comparação de
temas. As condições A e B nunca foram estabelecíveis sobre a distribuição oficial.

**Não investigado.** Os seis importadores, entre eles o de **OAI-PMH**, nunca foram
executados — é a lacuna mais relevante que resta. A **conformidade integral ao
protocolo OAI-PMH** não foi verificada: apenas que os seis verbos respondem com XML bem
formado. A documentação além do `readme.txt` — `docs/` do repositório, documentação em
linha, documentação do tema — não foi examinada, razão pela qual **EX-03 permanece
inconclusivo**. E **não se investigou** se a adequação de um acervo concreto exigiria
trabalho sobre os seus metadados: isso depende das características e da qualidade de
cada acervo.

**Excluído da sustentação empírica.** As quinze verificações estruturais vacuamente
coincidentes da rodada 3; as onze observações de condições não restabelecíveis, que
**não** contam como reproduções; e a ausência de evidência nova, que em critério algum
foi contada como corroboração.

---

## 8. Encerramento

A investigação empírica está formalmente encerrada. Este pacote constitui a base
definitiva, consistente e rastreável para a redação do artigo.
