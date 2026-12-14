# Material suplementar — O Tainacan como ferramenta para implementação de Linked Data

Material suplementar do artigo *O Tainacan como ferramenta para implementação de Linked Data: análise de viabilidade*.

Reúne a matriz de avaliação, os registros dos procedimentos de verificação, as evidências empíricas e as justificativas dos julgamentos referidos no artigo. A investigação teve por objeto a **versão 1.5.0 do Tainacan**, avaliada em novembro de 2026.

## Como está organizado

As três pastas correspondem às três camadas sucessivas da investigação, em ordem cronológica. **A camada 03 é a definitiva**: é dela que saem os julgamentos declarados no artigo.

### `01-base-empirica-definitiva/`

Consolidação das quatro rodadas de investigação empírica, sobre 27 critérios.

| Arquivo | Conteúdo |
|---|---|
| `MATRIZ-FINAL.csv` | A matriz consolidada das quatro rodadas |
| `REGISTRO-DE-JULGAMENTOS-DEFINITIVOS.csv` | Julgamento de cada critério, com sua justificativa |
| `PROCEDIMENTOS-EMPIRICOS-FINAIS.md` | Como cada verificação foi executada |
| `INDICE-DE-EVIDENCIAS.csv` | Cada evidência, onde foi observada e seu hash |
| `AVALIACAO-BERNERS-LEE-FINAL.md` | Apreciação perante os quatro princípios |
| `AVALIACAO-CINCO-ESTRELAS-FINAL.md` | Apreciação perante o esquema das cinco estrelas |
| `LIMITACOES-FINAIS.md` | O que não foi verificado, e por quê |
| `REGISTRO-DE-CORRECOES-FINAL.md` | Treze correções de erros cometidos durante a investigação |
| `MATRIZ-PROPOSITIVA-FINAL.csv`, `ROTAS-DE-IMPLEMENTACAO-FINAIS.md`, `RECOMENDACOES-INFORMACIONAIS-FINAIS.md` | As alternativas de implementação, nenhuma delas implementada ou validada |
| `QUADRO-FINAL.md`, `SINTESE-CIENTIFICA-FINAL.md` | Síntese dos resultados |

### `02-reavaliacao-19-criterios/`

Auditoria conceitual, transversal e bibliográfica da matriz, que reduziu os 27 critérios originais a 19 revisados. Nenhum teste novo foi executado nesta camada: os julgamentos foram reatribuídos sobre as evidências já coletadas.

`MATRIZ-REAVALIADA.csv`, `RELATORIO-DE-REAVALIACAO.md`, `INDICE-DE-EVIDENCIAS.csv`, `DELIBERACOES-PENDENTES.md`.

### `03-verificacoes-complementares/` — camada definitiva

Quatro verificações complementares (VC-01 a VC-04), executadas em instância isolada para fechar lacunas da reavaliação.

| Arquivo | Conteúdo |
|---|---|
| `MATRIZ-CONSOLIDADA.csv` | **A matriz do artigo**: 19 critérios, 21 campos, com julgamento e justificativa |
| `RELATORIO-DE-VERIFICACOES-COMPLEMENTARES.md` | As quatro verificações, procedimento e resultado |
| `INDICE-DE-EVIDENCIAS-CONSOLIDADO.csv` | 84 entradas de evidência, com hash |
| `REGISTRO-DE-ALTERACOES.md` | O que mudou em relação à camada anterior |
| `DELIBERACOES-FINAIS-PENDENTES.md` | Decisões ainda em aberto |
| `EVIDENCIAS-COMPLEMENTARES/` | As evidências brutas destas quatro verificações, incluindo o código de instrumentação |

## Onde encontrar o que o artigo promete

| O artigo promete | Arquivo |
|---|---|
| A matriz | `03-verificacoes-complementares/MATRIZ-CONSOLIDADA.csv` |
| Os registros dos procedimentos | `01-base-empirica-definitiva/PROCEDIMENTOS-EMPIRICOS-FINAIS.md` e `03-.../RELATORIO-DE-VERIFICACOES-COMPLEMENTARES.md` |
| As evidências empíricas | `03-verificacoes-complementares/EVIDENCIAS-COMPLEMENTARES/` e os índices de evidências |
| As justificativas dos julgamentos | `03-verificacoes-complementares/MATRIZ-CONSOLIDADA.csv` e `01-.../REGISTRO-DE-JULGAMENTOS-DEFINITIVOS.csv` |

A distribuição declarada no artigo — nove critérios atendidos, oito parcialmente atendidos e dois não atendidos — está em `03-verificacoes-complementares/MATRIZ-CONSOLIDADA.csv`.

## O que não está aqui

As **evidências brutas das rodadas 1 a 4** e as instâncias experimentais em que foram observadas não integram este repositório. Das 84 entradas do índice consolidado, 22 resolvem dentro de `03-verificacoes-complementares/EVIDENCIAS-COMPLEMENTARES/`; as demais 62 referem-se às instâncias `lab`, `lab3`, `lab4-evidencias` e ao pacote oficial, registrando onde cada observação foi feita e o hash SHA-256 do arquivo correspondente. Os hashes permitem conferir essas evidências caso venham a ser publicadas.

## Verificação de integridade

Cada pasta traz um manifesto SHA-256 que exclui a si próprio da listagem. Para conferir:

```sh
cd 03-verificacoes-complementares && sha256sum -c MANIFESTO-SHA256.txt
cd ../01-base-empirica-definitiva && sha256sum -c MANIFESTO-sha256.txt
cd ../02-reavaliacao-19-criterios && sha256sum -c MANIFESTO-sha256.txt
```

O arquivo `.gitattributes` desativa a normalização de fim de linha do Git, para que os hashes continuem conferindo depois do clone.

## Nota sobre a condução da investigação

A investigação empírica foi conduzida com auxílio de ferramentas de inteligência artificial generativa na configuração dos ambientes, na execução dos procedimentos de verificação e na coleta e sistematização das evidências. Couberam ao pesquisador o delineamento metodológico, a orientação da investigação, a apreciação crítica dos resultados e a atribuição definitiva dos julgamentos. `01-base-empirica-definitiva/REGISTRO-DE-CORRECOES-FINAL.md` registra os erros identificados e corrigidos ao longo do processo.
