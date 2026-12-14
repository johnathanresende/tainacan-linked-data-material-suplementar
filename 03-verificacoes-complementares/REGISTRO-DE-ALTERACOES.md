# Registro de alterações

Alterações efetuadas nos julgamentos e nas justificativas nesta rodada complementar, em
relação à `MATRIZ-REAVALIADA.csv` da rodada anterior. Numeração da matriz revisada de 19
critérios.

**Nenhum enunciado, classificação, fundamentação ou resultado esperado foi modificado.**

---

## 1. Alterações de julgamento

Duas, ambas decorrentes de verificação complementar autorizada, e ambas **submetidas à
deliberação**.

### ID-03 (origem ID-04) — de «não atendido nas condições testadas» para «parcialmente atendido»

**Fundamento:** VC-02.

**Fato novo.** A operação de alterar o slug de um item **não está disponível na interface
administrativa**: o formulário do Tainacan tem 18 campos visíveis, todos de metadado, e
nenhum de slug; e o editor do WordPress não existe para o tipo de post, registrado com
`show_ui = false`, o que se confirmou pela resposta «Sorry, you are not allowed to edit
posts in this post type».

**Razão da alteração.** O enunciado pergunta se o sistema dispõe de mecanismos que
*favoreçam* a manutenção da resolução. Há um mecanismo demonstrado — a desvinculação
entre título e URI —, e o título é a única informação constitutiva editável pela
interface. A ruptura só ocorre na alteração de slug, alcançável apenas por via
programática. Parte demonstrada, com limitação observada.

**O que não mudou.** A observação de que a URI anterior devolve 404 sem `Location` e que
`_wp_old_slug` permanece vazio, na alteração programática, continua válida e registrada.

### EX-01 — de «parcialmente atendido» para «atendido»

**Fundamento:** VC-03.

**Fato novo.** Um mu-plugin externo registrou, pelo gancho documentado, uma classe de
exposer própria, e o Tainacan passou a servir o formato: HTTP 200, `Content-Type:
text/plain` definido pelo exposer, cabeçalho `X-VC03-Exposer: ativo`, corpo de 171 bytes.
Sem alteração do código-fonte. As funcionalidades originais examinadas mantiveram-se
idênticas byte a byte onde havia linha de base.

**Razão da alteração.** O resultado esperado pede possibilidade **demonstrada** de
incorporar mecanismos adicionais de publicação sem modificar o código-fonte original. A
ressalva adverte que a existência de gancho não prova operacionalidade — e o que antes
faltava era precisamente a operacionalidade, agora demonstrada.

**Ressalva que acompanha o julgamento.** O êxito demonstra a operacionalidade do
mecanismo, e não a viabilidade integral de uma solução de publicação em Linked Data.

---

## 2. Alterações de justificativa, sem alteração de julgamento

### RP-05 (origem RP-06) — parcialmente atendido

**Por deliberação.** A justificativa passa a distinguir o **tipo do elemento** de
metadado, que `metadata_type` declara e que é recuperável, do **tipo de dado do valor**,
que nenhuma representação examinada declara. A recuperação de `metadata_type` é evidência
de preservação de informação sobre a **tipagem**, e não demonstra integralmente a
preservação dos tipos dos **valores**.

**Retirado da justificativa:** o argumento de que a ausência de IRIs de tipos de dados
pesaria contra o atendimento. Conforme deliberado, **IRIs de tipos de dados não
constituem condição necessária** a este critério.

### PB-04 (origem PB-08) — parcialmente atendido

**Por deliberação.** Quatro mudanças na justificativa:

1. Admite-se que **tanto o repositório quanto suas coleções** podem constituir conjuntos
   de dados, conforme a granularidade da publicação. A ambiguidade de escopo que eu havia
   encaminhado está, assim, resolvida por deliberação.
2. Não se exige que todos os metadados transitem por **OAI-PMH ou DCAT**.
3. O atendimento parcial passa a fundar-se na **caracterização incompleta perante as
   condições da matriz**, e não exclusivamente na ausência de `setDescription`.
4. Distingue-se **contato administrativo** de **identificação da entidade responsável**:
   o `adminEmail` do `Identify` é contato do repositório, e não identificação da entidade
   responsável pelo conjunto de dados. Em consequência, essa condição do resultado
   esperado passa a constar como **não atendida**, ao lado da caracterização incompleta.

### RP-03 (origem RP-04 e PB-06) — parcialmente atendido

**Por deliberação.** Mantido, e a justificativa passa a dizer expressamente que a
evidência demonstra a perda em **uma** operação administrativa específica e **não autoriza
generalização** a todos os salvamentos nem a todos os mapeadores. Conforme determinado,
nenhuma verificação adicional sobre o mecanismo da perda foi realizada.

### RP-06 (origem IL-05) — parcialmente atendido

**Por verificação.** A justificativa deixa de apoiar-se numa hipótese e passa a apoiar-se
em **demonstração**: dois conjuntos distintos de valores produzem a mesma cadeia
publicada, sem mecanismo de escape. Acrescenta-se o comportamento do separador de
hierarquia, escapado na gravação.

### ID-04 (origem ID-05) — parcialmente atendido

**Por verificação.** A justificativa deixa de registrar uma lacuna de rastreabilidade e
passa a apoiar-se em evidência direta, obtida por **verificação posterior** e assim
identificada: `add_term_meta` e `get_term_meta` operam, e nada do que gravam alcança a
rota de termos da API, a página publicada ou o OAI-PMH. Acrescentam-se duas observações
que explicam o resultado: a entidade `Term` não tem campo próprio, e a taxonomia tem
`show_in_rest = false`.

---

## 3. Julgamentos acolhidos sem alteração

| Critério | Julgamento | Registro |
|---|---|---|
| PB-02 | Não atendido nas condições testadas | proposta acolhida |
| EX-02 | Atendido | proposta acolhida, sem pressupor implementação ou validação de solução externa completa de publicação em Linked Data |

---

## 4. Julgamentos mantidos sem intervenção

ID-01, ID-02, RP-01, RP-02, RP-04, IL-01, IL-02, IL-03, PB-01 e PB-03 permanecem como
na rodada anterior, com as justificativas e evidências inalteradas.

---

## 5. Correção de um problema de preservação

A instância 5 herdou da 4 a diretiva `WP_DEBUG_LOG` apontando para
`/home/claude/lab3/debug.log`, de modo que o log de erros das instâncias 4 e 5 escrevia
no diretório da **instância 3**. A condição vem da construção da instância 4, na rodada
4, e não foi introduzida agora.

**Correção aplicada:** o log de cada instância foi redirecionado para o seu próprio
diretório (`lab4/wp-errors.log` e `lab5/wp-errors.log`).

O arquivo afetado é registro de erros de execução, não evidência indexada, e **nenhuma
evidência da instância 3 foi alterada**. O catálogo com somas SHA-256 dos 52 registros da
instância 4, tomado antes de qualquer ação, está em
`EVIDENCIAS-COMPLEMENTARES/00-estado-inicial-instancia4.txt`.

---

## 6. Um defeito de instrumentação, e a restauração da instância 4

O módulo `bin4/navegador.py`, herdado da rodada 4, **fixa no código** o diretório de
saída das capturas de tela e do estado de sessão do navegador:

```python
ESTADO = "/home/claude/lab4-evidencias/estado-sessao-{}.json".format(PORTA)
TELAS  = "/home/claude/lab4-evidencias/telas"
```

Em consequência, VC-02 — que opera o navegador contra a instância 5 — escreveu **três
arquivos novos** dentro do acervo da **instância 4**:
`estado-sessao-8082.json`, `telas/vc02-02-formulario-item.png` e
`telas/vc02-08-editor-wordpress.png`.

**Nenhum registro anterior foi modificado ou apagado**: foram acréscimos, como o
confronto com o catálogo inicial demonstrou. Mesmo assim, movi os três para o acervo
desta rodada e removi-os da instância 4, cujo estado foi então **reconfirmado idêntico
ao inicial**: 52 registros, somas SHA-256 coincidentes com
`EVIDENCIAS-COMPLEMENTARES/00-estado-inicial-instancia4.txt`.

Os arquivos estão preservados aqui como `vc02-02-formulario-item.png`,
`vc02-08-editor-wordpress.png` e `vc02-00-estado-sessao-navegador.json`.

Não alterei `bin4/navegador.py`, por ser artefato de rodada anterior; registro o defeito
para que qualquer reexecução futura redirecione esses caminhos antes de correr.

---

## 7. Alterações no acervo da instância 5, declaradas

Para constituir as verificações, a instância 5 — e **somente** ela — recebeu:

| Alteração | Verificação | Permanente? |
|---|---|---|
| metadado 62 «VC01 Colaboradores», texto múltiplo, mapeado a `dc:contributor` | VC-01 | sim |
| itens 63 e 64, com os conjuntos de valores experimentais | VC-01 | sim |
| termo «Vaso > cerimonial» na taxonomia 30 | VC-01 | sim |
| mu-plugin `vc03-exposer-trivial.php` e a classe em `vc03/` | VC-03 | sim |
| chave de meta experimental em termo | VC-04 | **não: removida ao fim** |
| `WP_DEBUG_LOG` redirecionado | correção | sim |

Nada disso toca as instâncias 1 a 4.
