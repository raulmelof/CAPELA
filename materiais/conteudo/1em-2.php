<?php
// Guia de apoio: 1ª série EM, 2º bimestre (Programação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Arte interativa: variáveis, animação e mouse',
    'resumo' => 'Depois de desenhar formas paradas, a 1ª série faz o desenho se mexer e responder ao mouse e ao teclado. Entram em cena as variáveis, as condicionais `if` e os eventos.',
    'ambiente' => 'Editor on-line do p5.js (editor.p5js.org) ou o ambiente indicado na plataforma',
    'unidade' => 'Continuação de JavaScript com p5.js: variáveis, animação, interação e condicionais.',
    'base' => 'Sequência pensada como continuação do 1º bimestre, em linha com a orientação da rede de que os estudantes do Ensino Médio produzam projetos artísticos e jogos em JavaScript (Guia de Apoio ao Planejamento Escolar 2025, SEDUC-SP). A sequência exata de 2026 não pôde ser confirmada em fonte pública.',
    'conferir' => 'confirmar no escopo-sequência 2026 se há Programação na 1ª série e qual é a unidade do 2º bimestre',

    'visao_geral' => [
        'plataforma' => 'No p5.js, a função `draw()` se repete cerca de 60 vezes por segundo. Se uma variável muda um pouquinho a cada repetição, a forma se move: é assim que nasce a animação. O mouse e o teclado deixam o desenho interativo.',
        'conceitos' => [
            'Variáveis com `let` e atribuição',
            'Variáveis prontas do p5.js: `mouseX`, `mouseY`, `width`, `height`',
            'Animação: variável que muda a cada quadro',
            'Condicional `if` / `else` e comparação',
            'Eventos: `mouseIsPressed`, `keyPressed()`',
            'Números aleatórios com `random()`',
        ],
        'projeto' => 'Um **app de pintura**: o aluno desenha com o mouse, troca de cor pelo teclado e limpa a tela com uma tecla.',
    ],

    'conceitos' => [
        [
            'nome' => 'Variável',
            'explicacao' => 'É um nome que guarda um valor que pode mudar. Criamos com `let x = 0;` e mudamos com `x = x + 2;` (“o novo x é o x antigo mais 2”).',
            'analogia' => 'O marcador de um placar: o nome “Time A” fica, mas o número muda durante o jogo.',
        ],
        [
            'nome' => 'Variáveis prontas do p5.js',
            'explicacao' => '`mouseX` e `mouseY` guardam a posição atual do mouse; `width` e `height`, o tamanho da tela. O p5.js atualiza esses valores sozinho.',
            'analogia' => 'O velocímetro do carro: você não escreve nele, só lê o valor que o carro informa.',
        ],
        [
            'nome' => 'Animação',
            'explicacao' => 'Como o `draw()` se repete, basta desenhar a forma na posição da variável e mudar a variável um pouco a cada vez. O `background()` no começo do `draw()` apaga o quadro anterior.',
            'analogia' => 'Um flipbook (livrinho animado): cada página tem o desenho um pouquinho deslocado; folheando rápido, parece movimento.',
        ],
        [
            'nome' => 'Condicional `if`',
            'explicacao' => '`if (condição) { ... }` executa o bloco só quando a condição é verdadeira. Comparações: `>`, `<`, `>=`, `<=`, `===` (igual) e `!==` (diferente).',
            'analogia' => 'A porta automática do mercado: **se** alguém chega perto, ela abre; senão, fica fechada.',
        ],
        [
            'nome' => 'Eventos',
            'explicacao' => '`mouseIsPressed` é verdadeiro enquanto o botão do mouse está apertado. A função `keyPressed()` roda sozinha uma vez a cada tecla apertada, e a variável `key` diz qual foi.',
            'analogia' => 'A campainha da casa: ninguém fica olhando a porta o tempo todo; quando tocam, você reage.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'A bolinha que segue o mouse',
            'objetivo' => 'Usar `mouseX`/`mouseY` e entender o papel do `background()` no `draw()`.',
            'enunciado' => 'Faça um círculo acompanhar o mouse. Depois, mova o `background()` para o `setup()` e compare.',
            'passos' => [
                'No `draw()`, desenhe `ellipse(mouseX, mouseY, 50, 50)`.',
                'Rode e mexa o mouse sobre a tela.',
                'Agora tire `background(220)` do `draw()` e coloque no `setup()`. Rode de novo.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(400, 400);
  // Versão B: background(220); aqui em cima (e não no draw)
}

function draw() {
  background(220);  // Versão A: apaga o quadro anterior a cada repetição
  fill(240, 120, 30);
  noStroke();
  ellipse(mouseX, mouseY, 50, 50);
}',
            'resultado' => 'Versão A: uma bolinha laranja segue o mouse. Versão B: a bolinha deixa um rastro, como um pincel, porque o fundo não é mais apagado.',
            'dica' => 'Essa comparação explica de uma vez o que o `draw()` faz. Use a analogia do flipbook: na versão B, ninguém troca de página.',
        ],
        [
            'titulo' => 'O carro que atravessa a tela',
            'objetivo' => 'Criar uma animação com uma variável e reiniciá-la com `if`.',
            'enunciado' => 'Um “carro” (retângulo com duas rodas) anda da esquerda para a direita. Quando sai pela direita, volta a entrar pela esquerda.',
            'passos' => [
                'Antes do `setup()`, crie `let x = 0;`.',
                'No `draw()`, desenhe o carro usando `x` e some 3 a `x`.',
                'Com um `if`, quando `x` passar de `width`, volte `x` para um valor negativo (o carro entra aos poucos).',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'let x = 0;  // posição horizontal do carro

function setup() {
  createCanvas(400, 200);
}

function draw() {
  background(120, 190, 240);   // céu
  fill(90);
  rect(0, 150, width, 50);     // rua

  // carro: tudo depende de x
  fill(240, 120, 30);
  rect(x, 110, 80, 30, 6);
  fill(20);
  ellipse(x + 20, 142, 20, 20);  // roda de trás
  ellipse(x + 60, 142, 20, 20);  // roda da frente

  x = x + 3;                   // anda 3 pixels por quadro
  if (x > width) {
    x = -80;                   // volta para antes da borda esquerda
  }
}',
            'resultado' => 'O carro laranja cruza a tela em pouco mais de 2 segundos e reaparece suavemente pela esquerda, em ciclo.',
            'dica' => 'Mostre que as rodas usam `x + 20` e `x + 60`: todas as partes se movem juntas porque dependem da mesma variável. Desafio: faça o carro andar para a esquerda.',
        ],
        [
            'titulo' => 'Bola que quica nas paredes',
            'objetivo' => 'Usar duas variáveis de velocidade e inverter o sinal na colisão.',
            'enunciado' => 'Uma bola se move na diagonal e quica nas quatro bordas, sem nunca sair da tela.',
            'passos' => [
                'Crie as variáveis de posição (`x`, `y`) e de velocidade (`vx`, `vy`).',
                'No `draw()`, some a velocidade à posição.',
                'Se a bola encostar na borda esquerda ou direita, inverta `vx` (`vx = -vx`). Faça o mesmo com `vy` nas bordas de cima e de baixo.',
                'Use o raio (`r`) para a bola quicar na borda e não no centro.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'let x = 200;
let y = 150;
let vx = 4;   // velocidade horizontal
let vy = 3;   // velocidade vertical
let r = 20;   // raio da bola

function setup() {
  createCanvas(400, 300);
}

function draw() {
  background(25, 30, 45);
  fill(240, 120, 30);
  noStroke();
  ellipse(x, y, r * 2, r * 2);

  x = x + vx;
  y = y + vy;

  if (x > width - r || x < r) {
    vx = -vx;  // bateu na lateral: inverte o sentido horizontal
  }
  if (y > height - r || y < r) {
    vy = -vy;  // bateu em cima ou embaixo: inverte o vertical
  }
}',
            'resultado' => 'A bola percorre a tela em diagonal e muda de direção ao tocar cada borda, para sempre.',
            'dica' => 'O `||` significa “ou”. Peça que os alunos mudem `vx` e `vy` e descrevam o efeito: números maiores, bola mais rápida.',
        ],
        [
            'titulo' => 'App de pintura',
            'objetivo' => 'Combinar `mouseIsPressed`, `keyPressed()` e `random()`.',
            'enunciado' => 'Pinte com o mouse apertado. Teclas: `1` laranja, `2` azul, `3` cor aleatória, `c` limpa a tela.',
            'passos' => [
                'Coloque `background(255)` no `setup()` (para manter o desenho).',
                'Crie variáveis `r`, `g`, `b` para a cor atual.',
                'No `draw()`, se `mouseIsPressed` for verdadeiro, desenhe uma linha da posição anterior do mouse (`pmouseX`, `pmouseY`) até a atual.',
                'Na função `keyPressed()`, troque a cor ou limpe a tela conforme a tecla.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'let r = 240;
let g = 120;
let b = 30;   // começa laranja

function setup() {
  createCanvas(500, 400);
  background(255);
}

function draw() {
  if (mouseIsPressed) {
    stroke(r, g, b);
    strokeWeight(8);
    line(pmouseX, pmouseY, mouseX, mouseY);  // liga o ponto anterior ao atual
  }
}

function keyPressed() {
  if (key === "1") {
    r = 240; g = 120; b = 30;      // laranja
  } else if (key === "2") {
    r = 30; g = 90; b = 200;       // azul
  } else if (key === "3") {
    r = random(255); g = random(255); b = random(255);  // cor surpresa
  } else if (key === "c") {
    background(255);               // limpa a tela
  }
}',
            'resultado' => 'Com o botão apertado, o mouse deixa um traço contínuo e grosso. As teclas trocam a cor ou limpam a tela.',
            'dica' => 'Se o traço sair “pontilhado”, o aluno provavelmente usou `ellipse(mouseX, mouseY, ...)`: a linha entre a posição anterior e a atual resolve. Clique na tela antes de usar as teclas, para ela receber o teclado.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'A forma não se mexe.',
            'causa' => 'A variável foi criada dentro do `draw()` (`let x = 0;` lá dentro), então volta a zero a cada quadro.',
            'ajuda' => 'Variáveis que precisam “lembrar” o valor ficam fora das funções, no topo do código.',
        ],
        [
            'erro' => 'A bola fica presa tremendo na borda.',
            'causa' => 'A velocidade foi invertida, mas a posição já estava além da borda e continua passando da condição.',
            'ajuda' => 'Use o raio na condição (`width - r`) e, se precisar, reposicione a bola dentro da tela ao inverter.',
        ],
        [
            'erro' => 'As teclas não fazem nada.',
            'causa' => 'A tela não está em foco (o cursor está no editor), ou o nome da função está errado (`keypressed`).',
            'ajuda' => 'Clique na área de desenho antes de testar e confira maiúsculas: `keyPressed`.',
        ],
        [
            'erro' => '`if (x = 400)` sempre entra no bloco.',
            'causa' => 'Um sinal de `=` **atribui** valor; para comparar usamos `===` (ou `>`/`<`).',
            'ajuda' => 'Leia em voz alta: `x = 400` é “x recebe 400”; `x === 400` é “x é igual a 400?”.',
        ],
        [
            'erro' => 'O carro some e não volta.',
            'causa' => 'O `if` que reinicia a posição está fora do `draw()` ou a comparação está invertida (`x < width`).',
            'ajuda' => 'Use `console.log(x)` dentro do `draw()` para ver o valor mudando.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Mostre o app de pintura funcionando e convide um aluno a desenhar no projetor.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: flipbook', 'descricao' => 'Folheie um bloquinho com um desenho que muda de posição (ou mostre um vídeo curto de flipbook). Relacione cada página a uma execução do `draw()` e a posição a uma variável.'],
        ['tempo' => '12–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 com a turma, mudando valores juntos para ver o efeito.'],
        ['tempo' => '27–44 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'Atividade 3 (bola quicando) e, em seguida, o app de pintura (atividade 4), com uma tecla nova criada pela dupla.'],
        ['tempo' => '44–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Exposição rápida dos desenhos. Pergunte: “o que muda quando o `background` sai do `draw()`?”.'],
    ],

    'roteiro' => [
        'titulo' => '1ª série, 2º bimestre: animação e interação com p5.js',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o app de pintura e o objetivo da aula.', 'tela' => 'Título e uma pintura sendo feita ao vivo.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Variável (placar) e animação (flipbook).', 'tela' => 'Animação simples de flipbook e o código `x = x + 3`.'],
            ['tempo' => '02:00–03:30', 'parte' => 'Demonstração 1', 'fala' => 'Bolinha que segue o mouse e o efeito do `background` (atividade 1).', 'tela' => 'Versões A e B lado a lado.'],
            ['tempo' => '03:30–05:30', 'parte' => 'Demonstração 2', 'fala' => 'Carro atravessando a tela com `if` (atividade 2).', 'tela' => 'Console mostrando o valor de `x`.'],
            ['tempo' => '05:30–08:00', 'parte' => 'Demonstração 3', 'fala' => 'Bola quicando com `vx`, `vy` e `||` (atividade 3).', 'tela' => 'Desenho das setas de velocidade sobre a bola.'],
            ['tempo' => '08:00–10:30', 'parte' => 'Demonstração 4', 'fala' => 'App de pintura com `mouseIsPressed` e `keyPressed()` (atividade 4).', 'tela' => 'Teclas aparecendo na tela enquanto são apertadas.'],
            ['tempo' => '10:30–11:20', 'parte' => 'Erros comuns', 'fala' => 'Variável criada dentro do `draw()` e `=` no lugar de `===`.', 'tela' => 'Código com erro e corrigido.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
