# **HTML**
## **Semântica do HTML**
*   Cada parágrafo deve ser envolvido em um elemento `<p>`.
*   Existem seis elementos de título: `<h1>`, `<h2>`, `<h3>`, `<h4>`, `<h5>`, `<h6>`. Cada um representa um nível diferente de conteúdo — h1 representa o título principal, h2 representa subtítulos, h3 sub-subtítulos e assim por diante.
*   Preferencialmente, deve ser usado somente um h1 por página, pois é o título de nível superior e os demais ficam abaixo dele.
*   É importante utilizar os títulos na ordem correta de hierarquia — não use h3 antes de h2, pois isso levará a resultados inesperados.
*   Também é possível fazer com que qualquer elemento se pareça com um título de nível superior; para isso, é utilizado o `<span>`. Ele agrupa o conteúdo para aplicar o CSS sem dar significado extra.

## **Elementos de Block Level**
Ocupam todo o espaço do elemento pai.
*   `<header>` — define o cabeçalho da página, geralmente com a logo.
*   `<main>` — compreende o conteúdo principal do corpo da página.
*   `<footer>` — define o rodapé da página, onde geralmente encontramos contatos, redes sociais e informações institucionais.
*   `<section>` — dentro do conteúdo principal, essa tag compreende uma seção da página.
*   `<article>` — inclui um artigo da página, muito utilizado em blogs e páginas de criação de conteúdo.
*   `<aside>` — representa uma seção que faz referência a outro conteúdo da página, como uma definição ou aviso.
*   `<nav>` — contempla o menu de navegação das páginas do site; dentro inserimos listas e links com a tag `<a href=""></a>`.
*   `<div>` — assim como as outras tags, também funciona como um container, porém a diferença é que a div não tem valor semântico — é apenas uma divisão na página para fins de layout.
    *   Serve apenas para auxiliar no posicionamento com o flexbox. É preciso ter cuidado ao utilizar muitas divs.
*   `<hr>` — constrói uma linha horizontal entre elementos, representando uma quebra de conteúdo.
*   `<img src="caminho da imagem">` — para adicionar imagens.
*   `<input type="search" placeholder="">` — utilizado para quando queremos que um texto apareça na barra de pesquisa.
### **Listas**

#### **Listas não ordenadas**
São usadas para marcar listas de itens para os quais a ordem não importa.
*   Toda lista não ordenada começa com `<ul>`, que envolve todos os itens da lista.
*   Cada item também precisa ser envolvido em um elemento `<li>` (elemento de lista).

#### **Listas ordenadas**
São listas em que a ordem dos itens é importante, ou seja, uma lista enumerada.
*   Toda lista ordenada deve começar com o elemento `<ol>`, que deve conter todos os itens da lista.
*   Cada item também deve ser envolvido em um elemento `<li>`.
É possível também aninhar listas uma dentro da outra — são lidas como sub-instruções.

## **Ênfase e Importância**
*   **Ênfase**: Em HTML usamos o elemento `<em>` para marcar tais instâncias, por exemplo: estou _feliz_ que _você_ chegou.
    *   Os navegadores exibem em itálico por padrão, porém pode ser feita a estilização com CSS — para isso, usaria um elemento `<span>`.
*   **Importância**: Usamos o elemento `<strong>` para marcar tais instâncias, por exemplo: estou contando com **você**.
    *   Os navegadores exibem em negrito por padrão, porém pode ser feita a estilização com CSS, usando o elemento `<span>`.
Também é possível utilizar os dois elementos juntos.

### **Elementos de apresentação**
*   `<i>` — É o itálico do HTML, tradicionalmente usado para palavras estrangeiras, designação taxonômica, termos técnicos, um pensamento...
*   `<b>` — É o negrito, tradicionalmente usado para palavras-chave, nomes de produtos, sentença principal...
*   `<u>` — É o sublinhado, usado tradicionalmente para nome próprio, erro de ortografia...

* * *

# **CSS**
## **Estrutura e Sintaxe**
Sua anatomia básica possui uma regra, composta por um seletor e um bloco de declaração.
*   O **seletor** indica a quem a regra se aplica, e o **bloco de declaração** contém uma ou mais declarações aplicadas ao elemento selecionado.
Uma **declaração** é composta por uma **propriedade** e um **valor**, exemplo:
```css
seletor {
    propriedade: valor;
}
```

### **Seletores CSS**
Eles vão à procura de elementos que correspondem ao padrão definido. Existem vários tipos de seletores, mas aqui estão os mais usados:
*   **Tipo:** seleciona elementos pelo nome do elemento, como `p`, `div`, `h1`, etc.
*   **Classe:** seleciona elementos pela classe, usando um ponto `.` seguido do nome da classe.
*   **ID:** seleciona elementos pelo ID, usando uma hashtag `#` seguida do nome do id.

#### **Propriedades**
Controlam tudo, desde a cor do texto até o tamanho da borda, passando pela fonte e espaçamento. O CSS possui centenas de propriedades diferentes, o que proporciona um amplo controle sobre a aparência da página web.
#### **Valores e Unidades**

Cada propriedade tem um conjunto específico de valores — alguns são simples como `auto` ou `none`. Outros podem ser números, cores ou mesmo uma string de texto.
*   Valores numéricos são acompanhados por unidades de medida. Por exemplo, é possível definir a largura de uma div em pixels `px`, porcentagem `%`, `em`, `rem` e várias outras — cada uma com suas próprias características e usos.

#### **Unidades**
*   **Medidas Absolutas:** não estão referenciadas a qualquer outra unidade e não dependem de valor de referência. São unidades definidas pela física, como pixel, centímetro, metro, etc.
*   **Medidas Relativas:** são calculadas tendo como base outra unidade de medida definida, como `em` e `rem`. Seu uso é mais apropriado para fazer ajustes em diferentes dispositivos, garantindo um layout consistente e fluido.

### **Box Model e Layout**
Cada elemento é considerado como uma caixa retangular, dividida em quatro áreas: Conteúdo `content`, Preenchimento `padding`, Borda `border` e Margem `margin`.
*   **margin:** é o espaço ao redor da caixa, que separa o elemento dos outros ao seu redor.
*   **border:** é a linha que envolve o preenchimento e o conteúdo.
*   **padding:** é o espaço entre a borda e o conteúdo — como uma almofada que protege o conteúdo da borda.
    *   Atribuição de valores: funciona como um relógio — o primeiro valor é o topo, o segundo é o lado direito, o terceiro é o bottom e o último é o lado esquerdo.
Existem várias propriedades para controlar o posicionamento dos elementos, por exemplo:
*   `position`, `top`, `right`, `bottom`, `left` e `z-index`
Com elas é possível mover elementos para cima e para baixo, esquerda e direita, e até mesmo controlar o que fica na frente e o que fica atrás.

### **Layouts Responsivos**
São layouts que se adaptam a diferentes tamanhos de tela e dispositivos. Para isso, utiliza-se o media queries, que permite alterar estilos com base no tamanho da tela, criando uma experiência que se adapta ao dispositivo do usuário.
*   `@media (min-width ou max-width: tamanho da tela em px)`

### **Estilização de Texto**
*   Temos opções diversas para moldar o texto, como `color` para alterar a cor, `text-decoration` para adicionar ou remover sublinhados (útil quando trabalhamos com links) e `text-transform` que altera a capitalização do texto (`uppercase`, `lowercase`).
*   Podemos também manipular a fonte com propriedades específicas: `font-family` para mudar a fonte, `font-size` para mudar o tamanho da letra em px, `font-weight` para mudar a espessura do texto e `font-style` para mudar para itálico ou oblíquo.
*   Também é possível importar fontes de arquivos externos, como o Google Fonts, que disponibiliza o código do `@font-face` para implementação.
*   Além de efeitos de texto como sombras, espaçamentos e alinhamentos para controlar a distribuição e organização. Exemplos: `text-align`, `line-height`, `letter-spacing` e `word-spacing`.

### **Cores**
*   Podemos usar nomes de cores predefinidos, ou também códigos hexadecimais `#`, RGB `(0, 0, 0)`, entre outros.
*   Também é possível criar variáveis de cores e nomeá-las no `:root` do `styles.css`. Para utilizá-las, usamos `var(--cor)`.
*   Para um background de cor sólida, usamos `background-color`; caso o background seja um gradiente linear, utilizamos apenas `background`.
Existem vários outros métodos de estilização — caso queira se aprofundar, recomendo consultar a documentação oficial.

## **Posicionamento de Elementos**
A propriedade `position` permite controlar onde e como os elementos serão posicionados na página. Pode ter os seguintes valores:
*   **static:** é o valor padrão, onde os elementos são posicionados de acordo com o fluxo normal do documento, ou seja, um após o outro.
*   **relative:** o elemento é posicionado em relação à sua posição normal. Por exemplo: se você definir `top: 10px`, o elemento se moverá 10 pixels para baixo de onde estaria.
*   **absolute:** é posicionado em relação ao elemento pai mais próximo que não seja `static`. Caso não exista tal elemento, será posicionado em relação ao documento.
*   **fixed:** posicionado em relação à janela do navegador — significa que sempre permanecerá no mesmo lugar, mesmo que a página seja rolada.
    *   `background-attachment: fixed` utilizado para prender a imagem no fundo (parallax);
*   **sticky:** é um híbrido de `relative` e `fixed`. Comporta-se como `relative` até que a janela do navegador atinja determinado ponto da rolagem, quando passa a se comportar como `fixed`.


**Nota:** é importante lembrar que as propriedades `top`, `right`, `bottom` e `left` só funcionam quando **position** é `relative`, `absolute`, `fixed` ou `sticky`.



## **Display**
Controla como um elemento é exibido e interage com os elementos ao seu redor.

### **display: block**
Ocupa toda a largura disponível, formando uma nova linha. Incluem elementos como `div`, `p`, `header`, `footer`, `section`, entre outros. É possível controlar altura e largura dos elementos.

### **display: inline**
Não começam uma nova linha e ocupam apenas o espaço necessário. Incluem elementos como `span`, `a`, `img`, entre outros. Não é possível definir largura ou altura.

### **display: inline-block**
São exibidos inline, permitindo que outros elementos fiquem ao lado, e é possível definir largura e altura.

### **display: none**
Remove completamente o elemento da página — não ocupa espaço, como se o elemento não existisse. Diferente de `visibility: hidden`, que oculta o elemento mas ainda reserva o espaço ocupado na página.
*   Muito utilizado para fazer a adaptação do layout para diferentes telas.

### **display: flex**
Usado para criar layouts flexíveis, para alinhar e distribuir espaço entre itens em um container, mesmo que seus tamanhos sejam desconhecidos ou dinâmicos.

#### **Termos associados ao Flexbox**
*   **flex container:** elemento pai que tem o `display: flex` aplicado.
*   **flex items:** os filhos diretos do flex container.

#### **Principais propriedades**
*   `justify-content` — alinha os itens ao longo do eixo principal.
*   `align-items` — alinha ao longo do eixo transversal.
*   `align-content` — alinha as linhas de flex quando há espaço extra no eixo transversal.
*   `flex` — define a capacidade de um item flex crescer ou encolher para preencher o espaço disponível.
*   `flex-wrap: wrap` — permite que itens flexíveis quebrem para uma nova linha automaticamente quando não há espaço suficiente no container pai.

## **Pseudo-classes**
Permitem aplicar um estilo a um elemento que sofre alguma ação. Exemplo:
```css
seletor:pseudo-classe {
    propriedade: valor;
}
```
*   `:active` — link que está ativo sendo clicado.
*   `:disabled` — elemento desativado que não pode ser preenchido.
*   `:focus` — elemento recebendo foco ao ser selecionado.
*   `:checked` — detecta se o elemento está marcado/preenchido.
*   `:link` — cor dos links.
*   `:visited` — muda a cor dos links que já foram visitados.
*   `:hover` — pode ser usado para alternar o estilo do elemento quando o mouse passar por ele.
*   `::placeholder` — utilizado para "guiar" o usuário sobre o que deve ser preenchido no campo.

### **Combinadores**
*   `+` — seleciona elementos que estão logo após o elemento especificado. Ex: `.container + .container__rotulo`
*   `~` — seleciona elementos que estão após, mas não necessariamente em seguida do elemento especificado. Ex: `.container__botao ~ .container__rotulo`
*   `>` — seleciona elementos que estão diretamente dentro do elemento especificado. Ex: `.container__rotulo > .cabecalho__menu-hamburguer`

## **Adaptando o Site**
*   Layout para Mobile: 428px.
*   Layout para Tablet: 1024px.
*   Layout para Desktop: 1728px.
Geralmente, quando utilizamos mobile-first, usa-se `min-width`. Caso faça desktop-first, começa-se no tamanho da tela do computador e vai diminuindo, usando `max-width`.
*   Também é possível criar media queries mais complexas usando operadores lógicos para incluir argumentos na condição: `not`, `and` e `only`.
    *   Usamos `screen` para especificar o tipo de mídia na declaração das media queries. Caso nenhum valor seja especificado, é utilizado o padrão (`all`).

### **Utilizando Swiper para Carrossel**
O Swiper é um plug-in e uma biblioteca que podemos importar externamente através das redes de distribuição CDN. Ou seja, é possível importar apenas dois arquivos, ao invés de ter que baixar vários arquivos que constroem o carrossel.
1. O arquivo de estilos é importado através de `<link>`.
2. Os arquivos JavaScript são importados através de `<script>`.
Ambos os arquivos foram retirados do site oficial do Swiper.js.
*   Usamos dois parâmetros: `speed` e `spaceBetween`.
*   `speed` — é a velocidade de troca do slide (não foi utilizado).
*   `spaceBetween` — é o espaço entre cada slide; para o mobile foi utilizado o valor `10`.

É importante verificar a documentação oficial sobre os plug-ins, pois nela constam todas as informações necessárias para construir o projeto.

### **Overlay de propriedades**
*   O z-index funciona como uma forma de definirmos a camada do nosso css, utilizando números positivos para mover para frente e números negativos para mover para trás.# **DOM** — _Document Object Model_
* * *

# **DOM** — _Document Object Model_

Modelo de Objeto de Documentos é uma interface de programação para documentos web. Ele representa a página de uma forma que os programas possam alterar a estrutura, o estilo e o conteúdo do documento.

## Conceitos Fundamentais
*   **Representação em nós e objetos:** as linguagens de programação podem interagir com a página. O elemento que antecede o `document` é a janela do navegador.
*   **Estrutura hierárquica:** o `document` está no topo como um objeto global e tem como elemento raiz a tag `html`, da qual todas as outras descendem.
*   **Árvore Genealógica:**
    *   Parent (Pai): O elemento acima (ex: `<html>` é pai do `<body>`).
    *   Child (Filho): Elementos nas ramificações abaixo.
    *   Atributos e Valores: Derivam diretamente das tags (ex: `src`, `class`, `id`).

## Importante
*   O DOM **não faz parte** do HTML ou do JavaScript! Ele é gerado pelo browser ao carregar a página, criando o documento e a interface. O JavaScript utiliza o DOM para se conectar ao HTML.
*   Para realizar a comunicação entre eles, é necessário inserir a tag `<script>` no arquivo HTML. Ela pode ser inserida no `head` ou no `body`, contudo, se o JS depende da estrutura HTML pronta e carregada, deve ser colocada logo antes do fechamento do **`body`**.

## Maneiras de Manipular o DOM
É possível manipular utilizando o **DevTools** do navegador na aba console. No JavaScript, utilizamos o objeto `document.` — através do ponto (`.`), acessamos propriedades e métodos, possibilitando selecionar, alterar, deletar e criar elementos.
### Métodos principais
*   `document.querySelector('seletor')` — Seleciona o primeiro elemento que encontrar (usa a mesma sintaxe do CSS).
*   `document.querySelectorAll('seletor')` — Seleciona todos os elementos com o seletor especificado e cria uma lista.
*   `element.addEventListener('evento', função)` — Executa uma ação quando determinado evento acontece (como um click).
* * *
# **JavaScript**

É uma linguagem orientada a objetos, interpretada pelo navegador, muito utilizada para manipulação do DOM, dados e interação com o backend.

## Variáveis Primitivas e Compostas
*   **Primitivas**: guardam valores únicos e diretos, como textos, números e booleans.
*   **Compostas**: são estruturas que guardam outras estruturas, como arrays `[]` (lista ordenada) e objetos `{}` (conjuntos de chave:valor).

## Declarações e Variáveis
No JavaScript, as instruções são chamadas de declarações e são separadas por ponto e vírgula (`;`). Existem três tipos principais:
*   **`var`**: declara uma variável, opcionalmente inicializando com um valor. Atualmente está em desuso e é utilizado em sistemas legados.
*   **`let`**: declara uma variável local de bloco, opcionalmente inicializando com um valor; pode ter seu valor alterado.
*   **`const`**: declara uma constante de escopo de bloco, apenas para leitura.
    *   _Regra:_ sempre use `const` a menos que o dado precise ser alterado.
    *   _Referência constante:_ utiliza `const` para armazenar todos os elementos atribuídos pelo `=` (ex: `const listaDeTeclas = document.querySelectorAll('')`).

### Escopo
Trata-se do contexto atual de execução, em que valores e expressões são visíveis ou podem ser referenciados. Se uma variável ou expressão não estiver no escopo atual, não estará disponível para uso.
*   **Variável Global:** declarada fora de qualquer função. Estará disponível para qualquer outro código no documento.
*   **Variável Local:** declarada dentro de uma função. Está disponível somente dentro dessa função.

## Manipulação de Texto
São métodos utilizados para "fatiar" variáveis, por exemplo:
*   `charAt(índice)`: retorna a letra/número em uma posição específica.
*   `substring(início, fim)`: recorta um pedaço do texto. Ex: no código construído, utilizamos para separar os primeiros 9 dígitos e depois os dígitos verificadores do CPF.

## Ferramentas de Lógica
*   `parseInt()`: transforma um texto em número inteiro — essencial para fazer cálculos com valores vindos do `input.value` (que sempre é lido como texto pelo JS).
*   `indexOf()`: verifica se um valor existe dentro de um array.
*   `validity`: objeto nativo do navegador que informa o estado do input (se está vazio, com padrão errado, etc.).
*   `replace()`: serve para trocar ou remover caracteres.
*   **Arrow function** `=>`: forma reduzida de escrever funções.
*   **Template literals** (crase `` ` ``): permitem misturar texto com variáveis usando `${variavel}`.
### Regex
Utilizado para expressões regulares, como o uso de _patterns_ para verificar se o formato de e-mail ou senha está correto.
*   `.replace(/\D/g, '')` — pega tudo que não for número e substitui por nada.
*   `\D`: representa "não-dígitos" (letras, pontos, traços).
*   `\d`: representa "dígitos" — apenas números de 0 a 9.
*   `g`: significa "global" — procura no texto inteiro.

### Eventos — Ações do Usuário
*   `click`: quando o usuário clica.
*   `blur`: quando sai do campo e perde o foco.
*   `focus`: quando entra no campo e ganha o foco.
*   `submit`: quando tenta enviar o formulário.
*   `input`: quando tenta enviar um input.
*   Exemplo de uso: `('blur', evento => valida(evento.target))`

## Validações e API
### Validação de Formulários
*   **`required`**: validação nativa do HTML para campos obrigatórios.
*   **Customização**: podemos usar `input.setCustomValidity('mensagem')` para criar avisos personalizados exibidos ao usuário.
*   **Regex**: uso de `patterns` para verificar se o formato (como e-mail ou senha) está correto.
*   **`.preventDefault`**: ele previne que os padrões sejam executados e só executa os que são definidos pelo script.

### Manipulando Datas
Usamos o `new Date()` para acessar informações de tempo. Métodos comuns:
*   `getUTCFullYear()` — Ano
*   `getMonth()` — Mês
*   `getDay()` — Dia

### Consumo de API (ViaCEP)
Para buscar dados externos (como endereços), usamos a função `fetch`, que recebe a URL e um objeto de opções (`options`).
```plain
const options = {
  method: 'GET',
  mode: 'cors',
  headers: { 'content-type': '......' }
}
```
O objeto `options` precisa das seguintes informações:
*   **`method`**: define o tipo de requisição (GET).
*   **`mode`**: `cors` indica que a comunicação será feita entre diferentes aplicações.
*   **`headers`**: `content-type` define como queremos receber as informações.

## Boas Práticas
*   Use sempre variáveis com nomes pronunciáveis e que façam sentido com o que armazenam.
*   Sempre use ponto e vírgula (`;`) ao final das instruções.
*   Uma função deve ter apenas uma responsabilidade.
*   JavaScript é sensível a letras maiúsculas e minúsculas — atenção ao escrever.
*   Para seletores de busca, utilize aspas `('')`.
* * *

# Bootstrap

É utilizado para facilitar a construção de páginas html, pois traz estilos de css prontos.
*   Para funcionar é necessário importar o link `<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"/>` na head do html.
*   Para chamar os padrões usamos as classes pré-definidas na documentação oficial. É muito importante utilizar essa documentação na construção. 

## Breakpoints
São pontos de quebra que utilizam abreviações no meio da classe utilitária e representam determinadas larguras de tela. 
Essenciais na hora de lidar com responsividade de diferentes dispositivos e tamanhos de viewport. 
*  `sm` ≥ 576px
*  `md` ≥ 768px
*  `lg` ≥ 992px
*  `xl` ≥ 1200px
*  `xxl` ≥ 1400px

## Classes 
*   Para definirmos valores de altura e largura utilizamos `h` para altura e `w`para largura, seus valores podem ser atribuídos somente as porcentagens 25%, 50%, 75%, 100% e auto que usa de referência a altura e largura de onde o item está inserido. 
*   Apenas com bootstrap não é possível definir os valores em pixeis. 

### Componentes
*   `list-group`: para exibir uma série conteúdos, muito bom para utilizar com collapse.
*   `collapse`: para mostrar e ocultar conteúdo, usa botões e âncoras(#) como gatilho.
*   `modal`: são posicionados sobre parte do documento e remove o foco do restante, é possível construir com header, body e footer, pode ser utilizado juntamente com breakpoints
    *   `modal-sm`, `modal-md`, `modal-lg`, `modal-xl`...
    *   `modal-fullscreen-md-down` é recomendado utilizar para celulares 
*   `nav`: para navegações entre páginas, muito utilizado como barra de navegação
    *  ` navbar-brand`: permite que seja colocado a logo da empresa na navbar.
    *   `navbar-expand`: utiliza collapse para um menu hamburguer quando mobile e expande quando a tela for maior.
*   `card`: é um container de conteúdo flexível para combinar diversos tipos de conteúdo como imagens e listas também possui cabeçalhos e rodapés.
*   off-canvas
*   accordion



### Espaçamento
Para aplicar a classe de espaçamento basta seguir a regra do **tipo + direção + valor**.

*   **Tipo**: indica se aquele valor que está sendo aplicado é referente ao margin ou padding. Representados pelas letras `m` e `p`.
*   **Direção**: compõe a classe para qual lado esse espaçamento será aplicado, como por exemplo:
    *   `t`: top é aplicado no topo ou superiormente;
    *   `b`: bottom é aplicado abaixo ou inferiormente;
    *   `s`: left se refere ao inicio (*start*);
    *   `e`: right se refere ao fim (*end*);
    *   `x`: horizontal (eixo x) é aplicado na esquerda e direita;
    *   `y`: vertical (eixo y) é aplicado acima e abaixo;
    *   `blank`: ao deixar vazio/sem direção especifica, aplica em todos os 4 lados.  
*   **Valor**: varia de 0 até 5 e utiliza rem como medida padrão, exemplo:
    *   0 elimina o espaçamento já definido;
    *   1 = 0.25rem
    *   2 = 0.5rem
    *   3 = 1rem
    *   4 = 1.5rem
    *   5 = 3rem
    *   auto: calcula automaticamente o valor para m (margin).
*   Também é possível utilizar a classe gap que deixa um espaço entre os itens, que pode ser utilizada pelo 
    *   `g-(n)` - modificar n para número desejado.

### Cores e Fontes 
Já possui alguns padrões de cores pré-definidos para botões e etc, caso não tenha definida na documentação é só estilizar no css.
*   `bg-color`: para mudar o background da imagem com a cor
*   `text-light`: para deixar a fonte clara para aparecer em fundos escuros. 
*   `btn-close-white`: para botões X em fundo escuro

### Texto e Alinhamento
*   `text-start`: para alinhar o texto a esquerda
*   `text-center`: para alinhar ao centro
*   `text-end`: para alinhar o texto a direita
Também é possível utilizar com os breakpoints, adicionando da seguinte forma, text-md-center.
*   `fs-(n)`: para definir o tamanho do campo, serve para icons também, vai de 1 a 6, sendo 6 a menor fonte disponível.
*   `fw-bold`: para texto em negrito
*   `fw-normal`: para texto normal

### Flexbox 
*   `d-flex` e `d-inline-flex` para criar um container ou linha que transforma os elementos filhos em itens flexíveis.
*   `flex-column` para definir direção vertical.
    *   o padrão de direção no flex é row ou linha e quando aplicado a classe d-flex, a flex-row é aplicada por padrão. 
*  `justify-content` para justificar no eixo principal (eixo x no padrão e eixo y no flex-column), utilize a classe e aplique uma das direções que gostaria de alinhar: start, end, center, between, around ou evenly. 
*  `align-items-` para alinhar no eixo cruzado (eixo y padrão e eixo x no flex-column), aplicamos uma das direções: start, end, center, baseline ou stretch. 
    *   essa propriedade alinha todos os itens de uma vez só.
*   `align-self-` para alinhar apenas um item flexível utilizamos a classe diretamente no elemento.
* `align-content-`: para alinhar o container em si, aplique também uma das direções citadas acima.
*   `flex-grow-` para fazer com que um item possa crescer e preencher o espaço disponível
    *   ex: flex-grow-1, o elemento usa todo o espaço disponível enquanto permite que outros itens flex ocupem o espaço restante.   
*   `flex-shrink-` para fazer com que um item encolha para dar espaço para outro, adicione o valor também.
*   `flex-wrap` para que após os elementos filhos ocupem a largura total do container a linha quebra para baixo.
*   `order-` para alterar ordem visual de itens, leva também uma valor de 0 a 5.
*   Para todos esses é possível adicionar uma abreviação de breakpoint para modificar a estilização de acordo com a responsividade.
    *   Ex: `.align-self-lg-start`.

### Grid
Utiliza uma série de containers, linhas e colunas para organizar o conteúdo.
*   `row` para linha
*   `col` para colunas, é possível definir breakpoints responsivos.
    *   o grid funciona em 12 partes, então para preenchermos a linha inteira precisamos separar essas doze partes por elemento.
*   `col-breakpoint-(n)`: para definir diferentes colunas para cada breakpoint, deve ser utilizado com números.

### Leitores de Tela
*   utiliza aria-label para especificar botões
*   também utilizada com visually-hidden, para que essa parte seja somente "vista" por leitores de tela.
