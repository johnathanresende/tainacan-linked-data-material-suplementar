# Recomendações informacionais — versão final

Atualização dos doze eixos da rodada 1. As recomendações dirigem-se a **quem organiza a
informação** — curadores, catalogadores, gestores de acervo —, e não a quem programa.

**Mudança de alcance, e é grande.** Na rodada 1, boa parte destas recomendações supunha
intervenção programática. A rodada 4 demonstrou que **quatro capacidades centrais são
operáveis na interface administrativa, por usuário com perfil de administrador**: a declaração de `semantic_uri`, o
mapeamento a padrões, a hierarquia de termos e a declaração de licença. Isto desloca
várias recomendações do plano técnico para o plano da política de catalogação.

---

## 1. Identificação e persistência das URIs

**Capacidade existente.** Itens, coleções e termos têm URIs HTTP que resolvem; e o
canal OAI-PMH publica a URI do item em `dc:identifier`.

**Limitação demonstrada.** A URI quebra sob alteração de *slug*: 404 sem `Location`,
`_wp_old_slug` vazio.

**Recomendação.** Tratar o *slug* como **decisão irreversível de política**, fixada na
catalogação e não revista depois. Onde a revisão for inevitável, registrar
externamente a correspondência entre a URI antiga e a nova, porque o sistema não a
guarda. Note-se que o identificador numérico interno permaneceu estável em todas as
alterações testadas — o que não o torna uma URI, mas o torna uma âncora de
reconciliação.

## 2. Distinção entre entidade e documento

**Limitação.** A rota de dados existe e não é anunciada: não há `Link rel=alternate`
nem negociação de conteúdo.

**Recomendação.** Documentar explicitamente, fora do sistema, que a rota REST é a
representação de dados da mesma entidade, e publicá-la junto com a URI de página em
qualquer comunicação do acervo.

## 3. Reutilização de vocabulários

**Capacidade existente, maior do que se supunha.** A aba *Mapping* oferece quatro
mapeadores e admite acrescentar outros.

**Limitação nova.** Apenas o `dublin-core` tem canal de publicação: o provedor OAI-PMH
não aceita parâmetro `mapper`.

**Recomendação.** Mapear ao Dublin Core **sempre**, por ser o único mapeamento que hoje
chega à publicação. Usar os mapeadores INBCM para documentar a intenção de
catalogação, cientes de que não se publicam.

## 4. Operacionalização da `semantic_uri`

**Capacidade existente.** O campo está no formulário do metadado, em "Advanced metadata
options", com ajuda própria, e grava o que se digita — demonstrado por operação efetiva.

**Limitação, que é a central de toda a investigação.** Nenhum mecanismo de publicação a
consome. Dos treze metadados que a possuem, o valor de dez aparece na página e a URI
de nenhum aparece.

**Recomendação.** Preenchê-la assim mesmo, e sistematicamente. Ela é, hoje, uma
**declaração de intenção semântica legível pela API** — e é a única estrutura do
sistema que registra, de modo recuperável, a que propriedade de vocabulário cada
metadado corresponde. Qualquer rota futura de publicação em RDF partirá dela. Deixá-la
vazia hoje é criar um passivo de catalogação.

## 5. Mapeamento de metadados

**Limitação nova e grave.** A aba *Mapping* não representa o mapeamento de **dois**
metadados a um mesmo elemento Dublin Core, e **o elimina ao salvar**, sem advertência,
em operação sobre campo não relacionado. A perda alcança a representação publicada.

**Recomendação.** Evitar, na política de catalogação, mapear dois metadados ao mesmo
elemento. Onde for inevitável — dois tipos de objeto, dois criadores de natureza
distinta —, registrar a configuração fora do sistema e **reconferi-la após qualquer
edição na aba *Mapping***. A interface desabilita as opções já usadas, de modo que ela
própria sinaliza a restrição, embora não advirta sobre a destruição.

## 6. Representação de relacionamentos

**Limitação, agora discriminada por canal.** O mesmo relacionamento sai como **nomes
resolvidos** no OAI-PMH (`Mestre Ciriaco | Dona Tereza`) e como **identificador interno
bruto** nas metatags da página (`46`, `47`).

**Recomendação.** Ao divulgar o acervo, **indicar o canal OAI-PMH** como o de melhor
qualidade semântica, e não a página. E manter rótulos de itens relacionados que sejam
informativos e desambiguados, pois é deles que depende a legibilidade da saída.

## 7. Controle de autoridades

**Limitação agravada pela rodada 4.** Não há campo de identificador externo no
formulário do termo — ele tem três campos — nem na API do termo, que devolve dezessete
e nenhum de URI.

**Recomendação.** Manter o alinhamento de autoridade **em registro externo**, com a
correspondência entre termo do Tainacan e URI de autoridade. Onde a URI precisar
circular, usar um **metadado do tipo URL no item**, que guarda, transporta e publica a
URI — ainda que como literal.

## 8. Representação de taxonomias

**Capacidade existente.** A hierarquia é nativa: "Allow terms hierarchy", termo-pai no
formulário, `ancestors` e `hierarchy_path` na API.

**Limitação.** No `oai_dc` a hierarquia é achatada em texto, com `>` como separador,
porque o formato não tem elemento de hierarquia.

**Recomendação.** Nomear os termos de modo que sejam **autossuficientes fora da
hierarquia**, já que o caminho se perde como estrutura e sobra como texto.

## 9. Preservação da multiplicidade e dos tipos de dados

**Limitação.** A API preserva `value=1962-03-15`; o `oai_dc` publica `March 15, 1962`.
A geocoordenada sai como cadeia única; o numérico, como cadeia. No `oai_dc` os valores
múltiplos colapsam numa cadeia separada por barra vertical.

**Recomendação.** Não depender dos canais de exportação para recuperar tipo de dado;
usar a API REST quando o tipo importar. E escolher valores que **não contenham barra
vertical**, pois é o separador de multiplicidade e a sua presença no conteúdo torna a
saída ambígua.

## 10. Interligação com recursos externos

**Limitação, que é o núcleo do obstáculo.** Nenhuma tripla cujo objeto seja URI
externa. As URIs são publicadas como literais.

**Recomendação.** Registrar as URIs externas assim mesmo, em metadados do tipo URL, e
mapeá-las a `dc:source` ou a elemento afim. Elas transitam intactas e são hoje o
**insumo** de qualquer interligação futura. O que falta é o canal, não o dado.

## 11. Licenciamento e metadados do conjunto

**Capacidade existente, demonstrada e integralmente operável na interface.** Metadado
do tipo URL com a URI da licença, mapeado a `dc:rights`, publica a URI no `oai_dc` e
nas metatags.

**Limitação.** A licença é **do item**, não do conjunto. O `Identify` do OAI-PMH não
traz licença do repositório, nem proveniência. E convém distinguir: o que o sistema
permite é **declarar e publicar uma declaração** de licença; a **concessão efetiva de
direitos** sobre os dados é ato jurídico do detentor do acervo, depende da
titularidade que ele tenha sobre os conteúdos, e não é função do software.

**Recomendação.** Declarar a licença item a item, por ser a via que funciona, **e**
publicar a licença do conjunto fora do sistema, em página institucional referida na
divulgação do acervo.

## 12. Descoberta das representações

**Limitação.** Não há negociação de conteúdo nem anúncio da rota de dados; e o
controlador OAI-PMH, que é a capacidade de interoperabilidade mais forte entre as
examinadas, **não é mencionado no `readme.txt` distribuído**, que tem zero ocorrências
de OAI. Registre-se o alcance exato desta afirmação: ela vale **para o `readme.txt`**,
e não se generaliza como ausência de documentação em todas as fontes — a documentação
do repositório, a documentação em linha do projeto e a do tema não foram examinadas.

**Recomendação, e é a de melhor relação entre esforço e efeito.** Publicar, na página
institucional do acervo, o **endereço do provedor OAI-PMH**
(`…/wp-json/tainacan/v2/oai`), o formato oferecido (`oai_dc`) e os conjuntos
disponíveis. É capacidade distribuída, cujos seis verbos responderam com XML bem
formado nas condições examinadas — ainda que a conformidade integral ao protocolo não
tenha sido verificada — e hoje invisível a quem não leia o código. Documentá-la não
exige programação alguma e torna o acervo colhível por qualquer agregador.

---

## Observação final sobre o alcance

Estas recomendações **não tornam o Tainacan uma publicação de Linked Data**, e não é
esse o seu propósito. Elas visam a dois fins mais modestos: aproveitar integralmente as
capacidades que o sistema **demonstradamente possui**, várias das quais estavam
subaproveitadas por não serem conhecidas; e **não criar passivo** — de catalogação, de
alinhamento, de identificadores quebrados — que uma adequação futura teria de desfazer.

Nenhuma delas pressupõe alteração no software. Todas as que envolvem o sistema foram
verificadas empiricamente como operáveis na sua distribuição oficial.

Nenhuma delas pressupõe alteração no software, e todas as que envolvem o sistema foram
verificadas como operáveis na sua distribuição oficial, **por usuário com perfil de
administrador, nas condições examinadas**.

Não se afirma que a adoção destas recomendações dispense trabalho sobre os metadados de
um acervo concreto: a extensão desse trabalho depende das características e da
qualidade dos metadados de cada acervo, e **não foi investigada**.
