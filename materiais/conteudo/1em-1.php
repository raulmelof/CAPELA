<?php
// Guia de apoio: 1ª série EM, 1º bimestre (Programação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Primeiros desenhos com código: JavaScript e p5.js',
    'resumo' => 'A 1ª série sai dos blocos e começa a escrever código de verdade. Com a biblioteca p5.js, cada linha de JavaScript desenha algo na tela: formas, cores e posições num sistema de coordenadas.',
    'ambiente' => 'Editor on-line do p5.js (editor.p5js.org) ou o ambiente indicado na plataforma',
    'unidade' => 'Introdução ao ambiente de programação e às primeiras instruções em JavaScript com p5.js.',
    'base' => 'O Guia de Apoio ao Planejamento Escolar 2025 (SEDUC-SP) indica o componente Programação nas 2ª e 3ª séries do Ensino Médio, e a plataforma trabalha JavaScript com p5.js no EM. Este guia parte do primeiro contato com o código, pensando em turmas (ou professores) que começam do zero. A oferta para a 1ª série em 2026 e a sequência exata não puderam ser confirmadas em fonte pública.',
    'conferir' => 'confirmar no escopo-sequência 2026 se há Programação na 1ª série e qual é a unidade do 1º bimestre',

    'visao_geral' => [
        'plataforma' => 'O p5.js é uma biblioteca de JavaScript feita para arte e ensino: com poucas linhas aparece um desenho na tela. Os alunos aprendem a estrutura básica de um programa p5.js e a pensar em coordenadas.',
        'conceitos' => [
            'Estrutura `setup()` e `draw()`',
            'Sistema de coordenadas da tela (origem no canto superior esquerdo)',
            'Formas: `rect`, `ellipse`, `line`, `triangle`',
            'Cores RGB: `background`, `fill`, `stroke`, `noStroke`',
            'Ordem das instruções (camadas)',
            '`console.log` e leitura de mensagens de erro',
        ],
        'projeto' => 'Um **autorretrato geométrico** (ou um robô) desenhado só com formas e cores, com o código comentado.',
    ],

    'conceitos' => [
        [
            'nome' => '`setup()` e `draw()`',
            'explicacao' => '`setup()` roda uma vez, no início: é onde criamos a tela com `createCanvas(largura, altura)`. `draw()` roda de novo e de novo, cerca de 60 vezes por segundo, e é onde fica o desenho.',
            'analogia' => 'Num teatro, `setup()` é montar o palco antes da peça; `draw()` é a peça acontecendo, quadro a quadro.',
        ],
        [
            'nome' => 'Coordenadas',
            'explicacao' => 'Cada ponto da tela tem um `x` (distância da borda esquerda) e um `y` (distância do topo). Diferente do plano cartesiano da escola, o `y` cresce **para baixo** e o ponto (0, 0) fica no canto superior esquerdo.',
            'analogia' => 'Ler um livro: começamos no canto de cima à esquerda; andar para a direita aumenta o x, descer para a próxima linha aumenta o y.',
        ],
        [
            'nome' => 'Funções de desenho e argumentos',
            'explicacao' => '`rect(x, y, largura, altura)` desenha um retângulo; `ellipse(x, y, largura, altura)` desenha uma elipse com centro em (x, y). Os números entre parênteses são os **argumentos**, e a ordem deles importa.',
            'analogia' => 'Pedir um táxi: “rua tal, número tal”. Se trocar a ordem das informações, o carro vai para outro lugar.',
        ],
        [
            'nome' => 'Cores RGB',
            'explicacao' => 'Cada cor é uma mistura de vermelho, verde e azul, de 0 a 255. `fill(255, 0, 0)` pinta o preenchimento de vermelho; `stroke()` muda a cor da borda; um número só (`background(220)`) é um tom de cinza.',
            'analogia' => 'Três lanternas coloridas apontadas para a mesma parede: a mistura das intensidades forma a cor.',
        ],
        [
            'nome' => 'Ordem das instruções',
            'explicacao' => 'O código roda de cima para baixo. Uma forma desenhada depois fica **por cima** da anterior, e um `fill()` vale para todas as formas que vêm depois dele, até o próximo `fill()`.',
            'analogia' => 'Colar figurinhas num caderno: a última colada cobre as de baixo.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Mapa da tela',
            'objetivo' => 'Entender o sistema de coordenadas desenhando nos quatro cantos e no centro.',
            'enunciado' => 'Numa tela de 400 × 400, desenhe um círculo pequeno em cada canto e um maior bem no centro.',
            'passos' => [
                'Crie a tela de 400 por 400 no `setup()`.',
                'No `draw()`, pinte o fundo de cinza claro.',
                'Desenhe as elipses: os cantos são (0, 0), (400, 0), (0, 400) e (400, 400); o centro é (200, 200).',
                'Peça que a turma preveja onde cada círculo vai aparecer antes de rodar.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(400, 400); // largura 400, altura 400
}

function draw() {
  background(220);        // fundo cinza claro
  ellipse(0, 0, 40, 40);     // canto superior esquerdo
  ellipse(400, 0, 40, 40);   // canto superior direito
  ellipse(0, 400, 40, 40);   // canto inferior esquerdo
  ellipse(400, 400, 40, 40); // canto inferior direito
  ellipse(200, 200, 100, 100); // centro da tela
}',
            'resultado' => 'Aparecem quatro “quartos de círculo” nos cantos (o resto do círculo fica fora da tela) e um círculo grande no meio.',
            'dica' => 'A surpresa dos quartos de círculo é ótima para explicar que `ellipse` usa o **centro** da forma. Desafio: mova os círculos para que fiquem inteiros nos cantos (por exemplo, (20, 20)).',
        ],
        [
            'titulo' => 'Bandeira de três faixas',
            'objetivo' => 'Usar `rect`, `fill` e `noStroke` com cores RGB.',
            'enunciado' => 'Desenhe uma bandeira inventada com três faixas verticais de cores diferentes, ocupando a tela toda (300 × 200).',
            'passos' => [
                'Crie a tela de 300 por 200.',
                'Cada faixa tem 100 de largura e 200 de altura. Os `x` das faixas são 0, 100 e 200.',
                'Antes de cada retângulo, escolha a cor com `fill(r, g, b)`. Use `noStroke()` para tirar as bordas.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(300, 200);
}

function draw() {
  noStroke();             // sem contorno nas formas
  fill(30, 90, 200);      // azul
  rect(0, 0, 100, 200);   // faixa da esquerda
  fill(255, 255, 255);    // branco
  rect(100, 0, 100, 200); // faixa do meio
  fill(240, 120, 30);     // laranja
  rect(200, 0, 100, 200); // faixa da direita
}',
            'resultado' => 'Uma bandeira com faixas azul, branca e laranja, sem linhas entre elas.',
            'dica' => 'Mostre o seletor de cores do editor (ou um site de cores) para os alunos descobrirem os valores RGB das cores que querem.',
        ],
        [
            'titulo' => 'Rosto de robô em camadas',
            'objetivo' => 'Perceber a importância da ordem das instruções.',
            'enunciado' => 'Desenhe a cabeça de um robô: um quadrado cinza, dois olhos brancos com pupilas pretas, uma boca e uma antena.',
            'passos' => [
                'Desenhe primeiro a cabeça (o que fica “atrás”).',
                'Depois os olhos brancos e, por último, as pupilas, que ficam por cima.',
                'Use `line` para a antena e `strokeWeight` para deixá-la mais grossa.',
                'Troque a ordem de duas linhas de propósito e observe o que some.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(400, 400);
}

function draw() {
  background(25, 30, 45);  // fundo azul-escuro

  // antena (desenhada antes, fica atrás da cabeça)
  stroke(200);
  strokeWeight(6);
  line(200, 60, 200, 120);
  noStroke();
  fill(240, 120, 30);
  ellipse(200, 55, 24, 24); // bolinha da antena

  // cabeça
  fill(170);
  rect(100, 110, 200, 180, 20); // o 5º número arredonda os cantos

  // olhos brancos
  fill(255);
  ellipse(160, 180, 50, 50);
  ellipse(240, 180, 50, 50);

  // pupilas (depois dos olhos, para ficar por cima)
  fill(0);
  ellipse(160, 180, 20, 20);
  ellipse(240, 180, 20, 20);

  // boca
  fill(240, 120, 30);
  rect(150, 240, 100, 20, 8);
}',
            'resultado' => 'Um robô cinza com antena laranja, olhos com pupilas e boca laranja sobre fundo escuro. Se as pupilas vierem antes dos olhos, elas somem (ficam escondidas atrás do branco).',
            'dica' => 'Comentários (`//`) explicam o código para humanos e não são executados. Peça que os alunos comentem cada parte do próprio desenho.',
        ],
        [
            'titulo' => 'Caçando erros com o console',
            'objetivo' => 'Ler mensagens de erro e usar `console.log` para conferir valores.',
            'enunciado' => 'O código abaixo tem dois erros. Rode, leia a mensagem no console, corrija e use `console.log` para mostrar a largura da tela.',
            'passos' => [
                'Copie o código com erro e rode. Leia a mensagem: ela diz o tipo de erro e a linha.',
                'Erro 1: falta fechar o parêntese em `createCanvas`.',
                'Erro 2: `Ellipse` foi escrito com E maiúsculo, e JavaScript diferencia maiúsculas de minúsculas.',
                'Depois de corrigir, acrescente `console.log(width)` no `setup()`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => '// VERSÃO COM ERROS (para a turma investigar):
// function setup() {
//   createCanvas(400, 300;
// }
// function draw() {
//   background(220);
//   Ellipse(200, 150, 80, 80);
// }

// VERSÃO CORRIGIDA:
function setup() {
  createCanvas(400, 300);
  console.log("Largura da tela:", width);  // mostra 400 no console
  console.log("Altura da tela:", height);  // mostra 300 no console
}

function draw() {
  background(220);
  ellipse(200, 150, 80, 80);
}',
            'resultado' => 'Com os erros, o console mostra um erro de sintaxe (parêntese) e, depois de corrigi-lo, um aviso de que `Ellipse` não está definido. Corrigido, aparece o círculo e o console mostra “Largura da tela: 400” e “Altura da tela: 300”.',
            'dica' => 'Normalize o erro: programadores experientes erram o tempo todo. O importante é ler a mensagem com calma, achar a linha e testar uma correção de cada vez.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'Nada aparece na tela.',
            'causa' => 'Falta `createCanvas` no `setup()`, ou o desenho está fora da área da tela (coordenadas maiores que a largura/altura).',
            'ajuda' => 'Confira primeiro o tamanho da tela e depois as coordenadas. Um `background(255, 0, 0)` provisório mostra se a tela existe.',
        ],
        [
            'erro' => '“... is not defined” no console.',
            'causa' => 'Nome de função digitado errado ou com maiúscula indevida (`Rect`, `elipse`, `createcanvas`).',
            'ajuda' => 'Compare com a referência do p5.js. JavaScript diferencia maiúsculas de minúsculas.',
        ],
        [
            'erro' => 'Erro de sintaxe (“Unexpected token”, “missing )”).',
            'causa' => 'Parênteses ou chaves sem par, vírgula faltando entre argumentos.',
            'ajuda' => 'Use a indentação para ver onde cada bloco abre e fecha. O editor destaca o par do parêntese em que o cursor está.',
        ],
        [
            'erro' => 'Todas as formas ficam da mesma cor.',
            'causa' => 'O `fill()` foi colocado só uma vez, ou depois da forma que deveria pintar.',
            'ajuda' => 'Lembre: o `fill()` vale para tudo o que vem **depois** dele. Coloque um `fill()` antes de cada forma que muda de cor.',
        ],
        [
            'erro' => 'A forma aparece “mais para cima” do que o esperado.',
            'causa' => 'O aluno pensou no plano cartesiano, em que o y cresce para cima.',
            'ajuda' => 'Retome o “mapa da tela” (atividade 1): no p5.js, aumentar o y desce a forma.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Mostre o robô da atividade 3 e o código ao lado: “hoje cada linha que vocês escreverem vai virar desenho”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: batalha das coordenadas', 'descricao' => 'Desenhe uma grade 400 × 400 no quadro com (0, 0) no canto superior esquerdo. Alunos dizem coordenadas e um colega marca o ponto.'],
        ['tempo' => '12–25 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Apresente o editor (código, botão de rodar, console) e faça as atividades 1 e 2 com a turma.'],
        ['tempo' => '25–43 min', 'etapa' => 'Desafio individual ou em duplas', 'descricao' => 'Atividade 3 (robô) e, para quem terminar, a atividade 4 (caçar erros). Quem quiser pode transformar o robô em autorretrato.'],
        ['tempo' => '43–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Dois alunos mostram o desenho e explicam uma linha do código. Pergunte: “por que as pupilas vêm depois dos olhos?”.'],
    ],

    'roteiro' => [
        'titulo' => '1ª série, 1º bimestre: primeiros desenhos com p5.js',
        'duracao' => '11 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o p5.js e o objetivo da aula: desenhar com código.', 'tela' => 'Título e o robô sendo desenhado linha por linha.'],
            ['tempo' => '00:40–02:00', 'parte' => 'O editor', 'fala' => 'Mostrar onde se escreve o código, o botão de rodar, a área de desenho e o console.', 'tela' => 'Editor do p5.js com setas indicando cada área.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Coordenadas', 'fala' => 'Explicar `setup`, `draw` e o sistema de coordenadas (atividade 1).', 'tela' => 'Grade sobreposta à tela com o (0, 0) marcado.'],
            ['tempo' => '04:00–05:40', 'parte' => 'Demonstração 1', 'fala' => 'Bandeira com `rect`, `fill` e cores RGB (atividade 2).', 'tela' => 'Seletor de cores e as faixas aparecendo.'],
            ['tempo' => '05:40–08:00', 'parte' => 'Demonstração 2', 'fala' => 'Robô em camadas, trocando a ordem das pupilas de propósito (atividade 3).', 'tela' => 'Antes e depois da troca de ordem.'],
            ['tempo' => '08:00–10:00', 'parte' => 'Demonstração 3', 'fala' => 'Ler os erros no console e usar `console.log` (atividade 4).', 'tela' => 'Zoom nas mensagens de erro e na linha indicada.'],
            ['tempo' => '10:00–11:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
