# Procedimentos empíricos finais

Como a base empírica foi constituída, em quatro rodadas, e o que cada uma pode e não
pode sustentar.

---

## 1. As quatro instâncias

| Instância | Rodada | Código do plugin | Banco | Painel administrativo | Papel |
|---|---|---|---|---|---|
| `lab` | 1 | **árvore Git**, etiqueta 1.5.0 | SQLite 3.45.1 | **indisponível** | exploração e condições contrafactuais |
| `lab2` | 2 | **pacote oficial** 1.5.0 | SQLite 3.45.1 | disponível | identidade do que se distribui |
| `lab3` | 3 | pacote oficial 1.5.0 | **MariaDB 10.11.14** | disponível | **funcionamento nativo de referência** |
| `lab4` | 4 | pacote oficial 1.5.0 | MariaDB, banco próprio | disponível | interface e tema; escritas |

**As instâncias 1 a 3 permanecem intactas.** Todas as operações de escrita da rodada 4
ocorreram na instância 4, cópia isolada da terceira, com banco e porta próprios — e foi
por existir essa testemunha intacta que a perda de mapeamento pôde ser medida por
diferença.

**A instância 1 não dispunha de painel administrativo funcional**, porque a árvore Git
não contém os pacotes JavaScript compilados: `assets/js/` tem 175 arquivos presentes
apenas no pacote oficial, e a árvore traz 446 `.vue` de código-fonte em seu lugar.
Nenhuma afirmação sobre a interface se apoia na rodada 1.

---

## 2. As três condições experimentais

| Condição | O que é | Onde é estabelecível |
|---|---|---|
| **0** | distribuição intocada | todas as instâncias |
| **A** | exposers registrados pela ação documentada `tainacan-register-exposers` | **só na árvore Git** |
| **B** | correção contrafactual de uma linha no exposer JSON-LD | **só na árvore Git** |

As condições A e B **não são estabelecíveis no pacote oficial**, porque quatro dos
arquivos de exposer não são distribuídos. Nas rodadas 2 e 3, as onze observações que
delas dependem foram **executadas e registradas** para rastreabilidade, e **não
contabilizadas como reprodução**: executar uma requisição cuja condição não pode ser
estabelecida não é reproduzir um resultado.

Das 229 evidências indexadas, 196 são de condição 0, 15 de condição A e 18 de condição
B.

---

## 3. O que cada rodada estabeleceu

**Rodada 1 — exploração.** 60 observações sobre a árvore Git com SQLite. Construiu a
matriz de 27 critérios, as avaliações perante Berners-Lee e o esquema de cinco
estrelas, e as oito rotas propositivas. Única rodada em que as condições A e B foram
exercitadas, e única em que se obteve saída com `@context` — na condição B, portanto
contrafactual.

**Rodada 2 — identidade do que se distribui.** Comparação arquivo a arquivo entre o
pacote oficial e a árvore. Dos PHP não-vendor: 179 byte-idênticos, 1 divergente
(apenas a constante de versão) e **5 presentes só na árvore**. Descoberta decisiva: as
condições A e B são impossíveis sobre o pacote oficial.

**Rodada 3 — robustez quanto ao banco.** As 60 observações reexecutadas sobre MariaDB.
Nenhuma divergência de estado HTTP; 49 corroboradas, 11 não aplicáveis, **zero
divergentes**. Única divergência real: a **ordem** dos campos nas representações de
intercâmbio, estável dentro de cada motor e divergente entre eles.

**Rodada 4 — interface e tema.** Chrome 153 conduzido por Playwright 1.63 dentro do
ambiente, 33 capturas de tela, operações efetivas nos formulários. Estabeleceu que
`semantic_uri`, mapeamento, hierarquia e licenciamento são capacidades **nativas da
interface**; que a aba *Mapping* **destrói** o mapeamento muitos-para-um; e que o tema
oficial nada acrescenta à representação semântica dos recursos.

---

## 4. Disciplina de atribuição

Três estados foram mantidos distintos ao longo de toda a consolidação:

- **Reprodução** — a condição experimental foi restabelecida e produziu o mesmo
  resultado. Exige que a condição seja estabelecível.
- **Corroboração** — evidência **nova**, obtida em condição diferente, concorda com o
  julgamento.
- **Ausência de evidência nova** — nada se acrescentou nem se subtraiu. **Não é
  corroboração**, e não foi contada como tal em critério algum.

E, nas inferências causais, três níveis: **fato observado**, **inferência** com as
alternativas que foram eliminadas, e **hipótese não estabelecida**. A divergência de
ordem da rodada 3 e a perda de mapeamento da rodada 4 estão ambas decompostas assim nos
seus relatórios.

---

## 5. Procedimentos de normalização

Na comparação entre rodadas, normalizaram-se **apenas** diferenças circunstanciais, cada
classe com marca própria registrada no script: datas e horas de execução em qualquer
formato, cabeçalho HTTP `Date`, `responseDate` e `datestamp` do OAI-PMH, nonces e
hashes de versão do WordPress, cadeias `?ver=`, e o título do sítio — que difere por eu
o ter rotulado distintamente em cada instância.

**Identificadores internos não precisaram de normalização**: os 32 identificadores
coincidem entre as instâncias 2 e 3, por terem sido construídas pelos mesmos scripts,
na mesma ordem, a partir de bancos vazios. **Nenhum resíduo artificial foi
introduzido** para forçar coincidência.

A diferença de **ordem** foi tratada em coluna própria, e não escondida na
normalização.

---

## 6. Aparato de operação da interface

A investigação da interface exigia operá-la **em navegador**. O Claude in Chrome não
serve: opera o navegador do pesquisador, que não alcança o endereço local do ambiente.
Usou-se Google Chrome for Testing 153.0.8010.12, já presente no ambiente, conduzido por
Playwright 1.63.0, com captura de página inteira a 1500 × 1100.

Toda operação relatada como de interface foi feita **sobre o formulário**: carregar a
página, clicar, digitar, submeter. A API REST foi usada **apenas para verificar** o que
a interface gravou, e está sempre rotulada como verificação. **Nenhuma requisição à API
é apresentada como operação de interface.**

---

## 7. Limites de procedimento, reconhecidos

- As condições A e B nunca foram estabelecidas sobre a distribuição oficial, e por isso
  dois critérios ficam restritos à condição 0.
- O pacote distribuído do **tema** não foi obtido: testou-se a árvore Git na etiqueta
  de mesma versão, sem verificação de equivalência.
- O manifesto de somas de verificação do repositório oficial nunca foi obtido, nem para
  o plugin nem para o tema: `downloads.wordpress.org` e `api.wordpress.org` respondem
  403 do proxy no CONNECT.
- **Quinze verificações estruturais da rodada 3 passaram vacuamente**, por apontarem a
  observações sem o conteúdo que pretendiam comparar, e estão **excluídas da
  sustentação empírica das conclusões**. Ver `REGISTRO-DE-CORRECOES-FINAL.md`, C-05. A
  comparação observação a observação daquela rodada **não** é afetada.
- A rodada 4 operou sob um único perfil de usuário, **administrador**, e um único
  mapeador, o Dublin Core. Toda afirmação sobre a operabilidade de uma capacidade na
  interface entende-se como **operável por usuário com perfil de administrador**.

---

## 8. O que está excluído da sustentação empírica

Por decisão metodológica registrada, **não sustentam** nenhuma conclusão deste corpo
documental:

1. As **quinze verificações estruturais vacuamente coincidentes** da terceira rodada,
   que compararam lista vazia com lista vazia.
2. As **onze observações** cujas condições experimentais (A e B) não puderam ser
   restabelecidas sobre o pacote oficial. Foram executadas e registradas para
   rastreabilidade, e **não são contabilizadas como reproduções**.
3. A **ausência de evidência nova**, que em critério algum foi contada como
   corroboração. ID-04 está marcado como *não investigado* na rodada 4.

## 9. Diferenças de instrumentação, distinguidas das diferenças de SGBD

Na comparação entre as rodadas 2 e 3, três das quatro diferenças residuais — as
observações `I5c`, `I5d` e `I5e` — decorrem de o elemento `<dc:rights>` estar presente
na rodada 3 e ausente na 2, porque naquela rodada essas observações foram capturadas
**antes** da correção do script de instrumentação de licenciamento, que gravava em
itens de identificador fixo inexistentes.

**São efeito do procedimento, e não do sistema de gerenciamento de banco de dados.**
Atribuí-las ao SGBD seria erro de causalidade. A quarta diferença residual, `P9`, é de
ordenação, e esta sim é atribuível ao SGBD, nos termos de inferência registrados no
relatório daquela rodada.

## 10. Conformidade do controlador OAI-PMH: o que se verificou

Verificou-se que os **seis verbos devolveram HTTP 200 com XML bem formado**, com
namespace e `xsi:schemaLocation` corretos. **Não se verificou conformidade integral ao
protocolo**: não se exercitaram retomada por `resumptionToken`, filtros `from` e
`until`, tratamento de registros excluídos, nem os códigos de erro previstos pela
especificação. A operação dos seis verbos não deve ser apresentada como demonstração de
conformidade integral.
