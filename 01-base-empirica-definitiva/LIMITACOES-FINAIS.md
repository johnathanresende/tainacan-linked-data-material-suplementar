# Limitações finais da investigação

O que a base empírica **não** estabelece, encerrada a coleta. Organizado pelo que
depende do ambiente, do desenho experimental, e do que simplesmente não foi
investigado.

---

## 1. Limites do ambiente

### 1.1 Os pacotes distribuídos nunca foram confrontados com seus manifestos

`downloads.wordpress.org` e `api.wordpress.org` respondem **403 do proxy no CONNECT**,
em todas as quatro rodadas e após autorização de domínio. Em consequência:

- O **manifesto de somas de verificação** do repositório oficial nunca foi obtido, nem
  para o plugin nem para o tema. A identidade do pacote do plugin está estabelecida por
  SHA-256 e por comparação arquivo a arquivo com a árvore Git, **não** por confronto
  com o manifesto do distribuidor.
- O **pacote distribuído do tema** não foi obtido nem examinado. Testou-se a árvore
  Git na etiqueta 2.9.0. **Nenhuma equivalência foi verificada**, e a lição da rodada 2
  — cinco PHP presentes na árvore e ausentes do pacote do plugin — recomenda não
  presumi-la. Nada se afirma sobre o conteúdo do pacote do tema, documentação inclusive.

### 1.2 Condições experimentais impossíveis sobre a distribuição

As condições A e B dependem de arquivos que o pacote oficial não distribui. Dois
critérios — **PB-02** e **EX-01** — têm base probatória restrita à condição 0, e a
rodada 4 confirmou que a interface não oferece tela alguma para registrar exposers.

---

## 2. Limites do desenho experimental

### 2.1 Uma versão, um perfil, um mapeador, um tema de comparação

- **Uma versão** do plugin (1.5.0) e **uma** do tema (2.9.0).
- **Um perfil de usuário**: administrador. A tela *Capabilities* existe no menu e não
  foi aberta; não se sabe que capacidades estão disponíveis a usuários de menor
  privilégio.
- **Um mapeador operado**: o Dublin Core. Os três mapeadores INBCM, configuráveis na
  interface, não foram operados — e, o que mais importa, **não se sabe se a destruição
  do mapeamento muitos-para-um ocorre também neles**. Observou-se apenas que a chave
  `inbcm-museologico` sobreviveu à edição do mapeador Dublin Core.
- **Quatro páginas** na comparação de temas: item, coleção, termo e início. Não se
  examinaram busca facetada, outros modos de visualização nem os modelos de
  `page-templates/`.

### 2.2 O mecanismo da perda de mapeamento não foi isolado

Estabeleceu-se **que** a perda ocorre e **qual** o seu alcance. Não se estabeleceu se
ela ocorre em todo salvamento da aba *Mapping* ou somente quando o formulário é
submetido depois de ter renderizado um estado que não consegue representar. Distinguir
os dois casos exigiria repetir a operação a partir de estados diferentes.

Afirma-se que **na captura do salvamento não há advertência**; não se varreram
exaustivamente todas as telas e notificações em busca de aviso que pudesse existir
alhures.

### 2.3 A estabilidade da ordem não foi testada contra reorganização

Verificou-se que a ordem é estável em repetições da mesma consulta na mesma instância —
5 em 5 ao vivo em MariaDB. **Não se testou** se sobrevive a `OPTIMIZE TABLE`, a um
histórico de inserção diferente, a outra versão do mesmo motor, a outro motor de
armazenamento, ou a uma coleção com `menu_order` efetivamente distinto. Esta última é
a hipótese mais informativa e a mais barata de testar.

### 2.4 Não se afirma equivalência entre sistemas de banco de dados

Testaram-se SQLite 3.45.1 e MariaDB 10.11.14. **MySQL propriamente não foi testado**;
MariaDB é dele derivada, mas as duas divergiram. As conclusões restringem-se às
funcionalidades exercitadas pelas sessenta observações.

### 2.5 Duas variações alheias ao objeto, nas comparações entre rodadas

O título do sítio e a correção da instrumentação de licenciamento variaram entre as
instâncias 2 e 3 por ato meu. Ambas estão isoladas e documentadas, e a segunda explica
três das quatro diferenças residuais entre aquelas rodadas. Um desenho mais estrito as
teria evitado.

---

## 3. O que não foi investigado

### 3.0 A qualidade dos metadados dos acervos

**Não se investigou** se, e em que medida, a adequação do Tainacan a Linked Data
exigiria trabalho sobre os metadados já existentes num acervo real: preenchimento
sistemático da `semantic_uri`, consistência dos mapeamentos, alinhamento dos termos a
autoridades externas, desambiguação de rótulos. Essa questão **depende das
características e da qualidade dos metadados de cada acervo**, e nada nesta
investigação autoriza a afirmar que a adequação dispensaria reestruturar acervos.

### 3.1 Os importadores

A interface oferece seis importadores, entre eles **OAI-PMH (Experimental)**. **Nenhum
foi executado.** É a lacuna mais relevante que resta, porque um importador de OAI-PMH
é, em princípio, um ponto de entrada de dados externos identificados por URI, e seu
comportamento quanto à preservação desses identificadores é questão diretamente
pertinente ao tema — e inteiramente em aberto.

### 3.2 Questões do empacotamento

- **Por que** os quatro exposers e a classe de edição em massa ficam fora do pacote
  distribuído: não investigado; a documentação do repositório não está no pacote para
  consultar.
- **Se o `vendor/` do pacote corresponde** à resolução do Composer para as dependências
  declaradas: não verificado.
- **O commit em que `Exposers_Handler` perdeu o método**: não localizado.

### 3.3 O que o modelo não alcança

A investigação responde a perguntas de **viabilidade diagnóstica**. Não responde, e não
poderia:

- se o resultado depende da **versão** do Tainacan;
- se a adequação é **remediável a que custo** — as rotas em
  `ROTAS-DE-IMPLEMENTACAO-ATUALIZADAS.md` são possibilidades arquiteturais demonstradas
  e **viabilidade técnica não validada**, sem estimativa de custo, prazo ou
  complexidade, e **nenhuma foi implementada**;
- como o sistema se comporta em acervo de porte real, com milhares de itens;
- o que acontece sob configuração de produção do banco, com `sql_mode` estrito e
  outros `collation`.

---

### 3.4 Conformidade ao protocolo OAI-PMH

Verificou-se a resposta dos seis verbos com XML bem formado. **Não se verificou**
retomada por `resumptionToken`, filtros `from` e `until`, tratamento de registros
excluídos nem os códigos de erro da especificação. A conformidade integral permanece
não estabelecida.

### 3.5 A documentação, além do `readme.txt`

A ausência de menções a OAI, RDF, JSON-LD, *semantic* e *Linked* é afirmada **do
`readme.txt` distribuído**. Não se examinaram a documentação do repositório (`docs/`),
a documentação em linha do projeto, nem a documentação do tema em seu pacote
distribuído. **A ausência num arquivo não se generaliza como ausência em todas as
fontes** — e é por isso que EX-03 permanece *inconclusivo*.

## 4. Uma limitação da investigação, e não do objeto

Convém distingui-las. Três afirmações das três primeiras rodadas estavam erradas sobre
o objeto, e o erro era meu:

1. que a licença GPL não constasse do cabeçalho do plugin;
2. que a documentação oficial viesse na distribuição;
3. que a declaração semântica fosse acessível **apenas** programaticamente.

A terceira é a mais consequente, e só a quarta rodada a desfez. Ela ilustra um risco de
método que o artigo pode registrar: **investigar um sistema apenas por sua API tende a
subestimar o que ele oferece ao usuário**, e o inverso também vale — a rodada 4 mostrou
que a interface, por sua vez, não representa tudo o que a API expressa, e pode destruí-lo.

Nenhuma das duas vias, isoladamente, caracteriza o sistema.

---

## 5. Formulação delimitada, para uso no artigo

> Na versão 1.5.0 do plugin, em sua distribuição oficial, sobre WordPress 7.1.5, PHP
> 8.3.6 e MariaDB 10.11.14, com o tema Twenty Twenty-Five e com o tema Tainacan
> Interface 2.9.0 obtido da árvore Git: o Tainacan identifica recursos por URIs HTTP
> resolvíveis, declara semântica por meios operáveis na interface administrativa,
> respondeu aos seis verbos OAI-PMH com XML bem formado, sem que se tenha verificado
> conformidade integral ao protocolo, e permite declarar e publicar uma declaração de
> licença aberta — o que não equivale a conceder direitos sobre os dados. Não publica serialização RDF dos metadados descritivos em nenhuma
> URI, não exprime como referência nenhuma das URIs externas que registra e transporta,
> e não materializa em canal algum a `semantic_uri` que declara.
