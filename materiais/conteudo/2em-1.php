<?php
// Guia de apoio: 2ª série EM, 1º bimestre (Programação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Arte generativa com p5.js: repetição e funções',
    'resumo' => 'A 2ª série usa laços de repetição e funções próprias para criar padrões, grades e “obras” que mudam a cada execução. É arte feita por regras: o programador define as regras e o computador gera a imagem.',
    'ambiente' => 'Editor on-line do p5.js (editor.p5js.org), VS Code ou o ambiente indicado na plataforma',
    'unidade' => 'Arte interativa com JavaScript e p5.js: laços `for`, funções com parâmetros e aleatoriedade.',
    'base' => 'O Guia de Apoio ao Planejamento Escolar 2025 (SEDUC-SP) coloca o componente Programação na 2ª série e prevê projetos artísticos e jogos em JavaScript; arte interativa com p5.js também foi o tema trabalhado pela CAPELA na formação da Expotech 2025. A unidade exata do 1º bimestre de 2026 não pôde ser confirmada em fonte pública.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade do 1º bimestre da 2ª série',

    'visao_geral' => [
        'plataforma' => 'Os alunos já conhecem formas, cores e variáveis. Agora aprendem a repetir instruções com `for` e a criar as próprias funções, duas ferramentas que transformam dezenas de linhas repetidas em poucas linhas organizadas.',
        'conceitos' => [
            'Laço `for` (contador, condição, incremento)',
            'Laços encaixados para grades',
            'Funções próprias com parâmetros',
            '`push()`, `pop()`, `translate()` e `rotate()`',
            '`random()`, `noLoop()` e `redraw()`',
            'Salvar a imagem com `saveCanvas()`',
        ],
        'projeto' => 'Um **jardim generativo**: a cada tecla, o programa cria uma composição nova de flores com posições, tamanhos e cores sorteados, que pode ser salva como imagem.',
    ],

    'conceitos' => [
        [
            'nome' => 'Laço `for`',
            'explicacao' => '`for (let i = 0; i < 10; i++) { ... }` repete o bloco 10 vezes. A variável `i` conta as voltas (0, 1, 2, … 9) e pode ser usada dentro do bloco, por exemplo para calcular posições.',
            'analogia' => 'Fazer 10 voltas na quadra contando nos dedos: você sabe em que volta está e quando parar.',
        ],
        [
            'nome' => 'Laços encaixados',
            'explicacao' => 'Um `for` dentro de outro percorre linhas e colunas: para cada linha, o laço de dentro passa por todas as colunas.',
            'analogia' => 'Uma caixa de ovos: para cada fileira, você passa por todas as cavidades daquela fileira.',
        ],
        [
            'nome' => 'Função própria',
            'explicacao' => 'Com `function desenharFlor(x, y, tamanho) { ... }` damos nome a um desenho. Os parâmetros deixam a mesma função desenhar flores em lugares e tamanhos diferentes.',
            'analogia' => 'Um carimbo: você faz o carimbo uma vez e depois carimba onde quiser, com a tinta que quiser.',
        ],
        [
            'nome' => '`translate`, `rotate`, `push` e `pop`',
            'explicacao' => '`translate(x, y)` muda o ponto (0, 0) de lugar; `rotate(ângulo)` gira o sistema de coordenadas. `push()` guarda a configuração atual e `pop()` a devolve, para que um desenho não bagunce os outros.',
            'analogia' => 'Girar a folha de papel para desenhar uma pétala e depois desvirar a folha, deixando tudo como estava.',
        ],
        [
            'nome' => 'Aleatoriedade',
            'explicacao' => '`random(10, 50)` sorteia um número entre 10 e 50. Com `noLoop()` o `draw()` roda só uma vez, e `redraw()` pede um novo desenho quando quisermos.',
            'analogia' => 'Um caleidoscópio: as regras são sempre as mesmas, mas cada giro mostra uma imagem diferente.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Fila de círculos com `for`',
            'objetivo' => 'Substituir repetição manual por um laço que calcula posições.',
            'enunciado' => 'Desenhe 10 círculos em fila, igualmente espaçados, cada um um pouco mais claro que o anterior.',
            'passos' => [
                'Escreva o laço `for (let i = 0; i < 10; i++)`.',
                'Calcule o `x` de cada círculo com `20 + i * 40` (o primeiro em 20, o segundo em 60…).',
                'Use o próprio `i` para mudar a cor: `fill(i * 25)` vai do preto ao quase branco.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(400, 120);
}

function draw() {
  background(25, 30, 45);
  noStroke();
  for (let i = 0; i < 10; i++) {
    fill(i * 25);                   // 0, 25, 50, ... 225: do escuro ao claro
    ellipse(20 + i * 40, 60, 30, 30); // x = 20, 60, 100, ... 380
  }
}',
            'resultado' => 'Dez círculos em linha, do preto ao cinza bem claro, atravessando a tela de ponta a ponta.',
            'dica' => 'Monte com a turma uma tabela com `i`, `x` e a cor antes de rodar. Prever a saída é a melhor forma de entender o laço.',
        ],
        [
            'titulo' => 'Grade de cores',
            'objetivo' => 'Usar laços encaixados e cores que dependem da posição.',
            'enunciado' => 'Preencha uma tela de 400 × 400 com quadrados de 40 × 40, em que a cor muda conforme a linha e a coluna.',
            'passos' => [
                'O laço de fora percorre o `x` de 0 a 360, de 40 em 40; o de dentro, o `y`.',
                'Use `fill(x / 2, y / 2, 180)`: o vermelho cresce para a direita e o verde para baixo.',
                'Desenhe cada quadrado com `rect(x, y, 40, 40)`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(400, 400);
}

function draw() {
  stroke(15, 15, 20);
  for (let x = 0; x < width; x = x + 40) {      // colunas
    for (let y = 0; y < height; y = y + 40) {   // linhas
      fill(x / 2, y / 2, 180);
      rect(x, y, 40, 40);
    }
  }
}',
            'resultado' => 'Um mosaico de 100 quadrados (10 × 10), indo do azul (canto superior esquerdo) ao roxo (canto superior direito), ao verde-água (canto inferior esquerdo) e ao cinza-claro (canto inferior direito).',
            'dica' => 'Desafio: troque `rect` por `ellipse(x + 20, y + 20, 30, 30)` ou faça o tamanho depender da distância até o mouse com `dist(x, y, mouseX, mouseY)`.',
        ],
        [
            'titulo' => 'O carimbo de flor',
            'objetivo' => 'Criar uma função com parâmetros e usar `translate`/`rotate` com `push`/`pop`.',
            'enunciado' => 'Crie a função `desenharFlor(x, y, tamanho, r, g, b)`, que desenha 8 pétalas em volta de um miolo amarelo, e use-a para desenhar três flores diferentes.',
            'passos' => [
                'Comece a função com `push()` e `translate(x, y)`: o centro da flor vira o ponto (0, 0).',
                'Num `for` de 8 voltas, desenhe uma pétala (elipse alongada) e gire `TWO_PI / 8` (um oitavo de volta).',
                'Desenhe o miolo e termine com `pop()`.',
                'Chame a função três vezes com valores diferentes.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(400, 300);
}

function draw() {
  background(25, 30, 45);
  desenharFlor(100, 150, 60, 240, 120, 30);   // laranja
  desenharFlor(220, 110, 40, 200, 80, 160);   // rosa
  desenharFlor(320, 200, 80, 60, 120, 230);   // azul
}

function desenharFlor(x, y, tamanho, r, g, b) {
  push();                 // guarda a configuração atual
  translate(x, y);        // o centro da flor vira o (0, 0)
  noStroke();
  fill(r, g, b);
  for (let i = 0; i < 8; i++) {
    ellipse(0, tamanho / 2, tamanho / 3, tamanho);  // uma pétala
    rotate(TWO_PI / 8);                             // gira 1/8 de volta
  }
  fill(255, 210, 60);
  ellipse(0, 0, tamanho / 2, tamanho / 2);          // miolo
  pop();                  // devolve a configuração guardada
}',
            'resultado' => 'Três flores de 8 pétalas (laranja, rosa e azul), de tamanhos diferentes, cada uma com miolo amarelo.',
            'dica' => 'Tire o `push()` e o `pop()` e rode: as flores seguintes aparecem fora do lugar, porque o `translate` se acumula. É a melhor forma de mostrar para que eles servem.',
        ],
        [
            'titulo' => 'Jardim generativo',
            'objetivo' => 'Gerar composições aleatórias e salvar o resultado.',
            'enunciado' => 'Use a função da atividade 3 para espalhar 25 flores com posição, tamanho e cor sorteados. Qualquer tecla gera um jardim novo; a tecla S salva a imagem.',
            'passos' => [
                'No `setup()`, chame `noLoop()` para o `draw()` rodar uma vez só.',
                'No `draw()`, use um `for` de 25 voltas com `random()` para cada característica.',
                'Na função `keyPressed()`, use `saveCanvas` se a tecla for `s`; senão, `redraw()`.',
                'Mantenha a função `desenharFlor` da atividade 3 no mesmo arquivo.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'function setup() {
  createCanvas(500, 400);
  noLoop();   // o draw() roda uma vez; redraw() pede outra
}

function draw() {
  background(20, 25, 40);
  for (let i = 0; i < 25; i++) {
    let x = random(width);
    let y = random(height);
    let tamanho = random(20, 70);
    desenharFlor(x, y, tamanho, random(150, 255), random(50, 150), random(100, 255));
  }
}

function keyPressed() {
  if (key === "s") {
    saveCanvas("meu-jardim", "png");  // baixa a imagem
  } else {
    redraw();                         // gera um jardim novo
  }
}

// cole aqui a função desenharFlor da atividade 3',
            'resultado' => 'Um jardim com 25 flores em tons quentes e roxos espalhadas pela tela. Cada tecla gera uma composição diferente; a tecla S baixa um arquivo “meu-jardim.png”.',
            'dica' => 'Faça uma “exposição” com as imagens salvas pela turma. Pergunte: “quem é o autor da obra: o aluno ou o computador?”. Rende uma boa conversa sobre regras e criatividade.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'O navegador trava.',
            'causa' => 'Laço infinito: a condição nunca fica falsa (por exemplo, `i--` no lugar de `i++`, ou `x = x` sem somar).',
            'ajuda' => 'Leia as três partes do `for` em voz alta: “começa em…, continua enquanto…, a cada volta…”. Salve o código antes de rodar.',
        ],
        [
            'erro' => 'Todos os círculos aparecem no mesmo lugar.',
            'causa' => 'A posição não usa a variável do laço (`ellipse(20, 60, 30, 30)`).',
            'ajuda' => 'Pergunte: “o que muda de um círculo para o outro?”. A resposta precisa estar no código, ligada ao `i`.',
        ],
        [
            'erro' => 'As flores aparecem fora do lugar.',
            'causa' => 'Faltou `push()`/`pop()`, então cada `translate` se soma ao anterior.',
            'ajuda' => 'Sempre que usar `translate` ou `rotate` dentro de uma função, envolva com `push()` no começo e `pop()` no fim.',
        ],
        [
            'erro' => '“desenharFlor is not defined”.',
            'causa' => 'A função não foi copiada para o arquivo, ou o nome foi escrito diferente (maiúsculas contam).',
            'ajuda' => 'Use a busca do editor (Ctrl+F) para conferir se o nome é idêntico na definição e na chamada.',
        ],
        [
            'erro' => 'O jardim fica piscando e mudando sem parar.',
            'causa' => 'Faltou `noLoop()` no `setup()`, então o `draw()` sorteia tudo de novo 60 vezes por segundo.',
            'ajuda' => 'Relembre: o `draw()` se repete sozinho. `noLoop()` congela o desenho até o próximo `redraw()`.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Mostre o jardim generativo e aperte teclas para gerar vários jardins. Pergunte: “quantas linhas de código vocês acham que tem?”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: o carimbo', 'descricao' => 'Com um carimbo (ou uma moldura recortada), desenhe flores em posições ditadas pela turma. Relacione o carimbo à função e as posições aos parâmetros.'],
        ['tempo' => '12–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Atividades 1 e 2 com a turma, prevendo a saída antes de rodar.'],
        ['tempo' => '27–44 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'Atividade 3 (carimbo de flor) e atividade 4 (jardim). Quem terminar cria um segundo tipo de elemento (estrela, folha).'],
        ['tempo' => '44–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Exposição relâmpago das imagens salvas. Pergunte: “o que o `push()` e o `pop()` evitam?”.'],
    ],

    'roteiro' => [
        'titulo' => '2ª série, 1º bimestre: arte generativa com p5.js',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar a arte generativa e o jardim que muda a cada tecla.', 'tela' => 'Título e uma sequência rápida de jardins gerados.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Laço `for` (voltas na quadra) e função (carimbo).', 'tela' => 'As três partes do `for` destacadas em cores diferentes.'],
            ['tempo' => '02:00–03:30', 'parte' => 'Demonstração 1', 'fala' => 'Fila de círculos e a tabela `i`/`x`/cor (atividade 1).', 'tela' => 'Tabela ao lado do desenho.'],
            ['tempo' => '03:30–05:30', 'parte' => 'Demonstração 2', 'fala' => 'Grade de cores com laços encaixados (atividade 2).', 'tela' => 'Grade sendo preenchida em câmera lenta (usar `frameRate` baixo só na gravação).'],
            ['tempo' => '05:30–08:30', 'parte' => 'Demonstração 3', 'fala' => 'Função `desenharFlor` com `translate`/`rotate`, e o que acontece sem `push`/`pop` (atividade 3).', 'tela' => 'Eixos desenhados sobre a flor para mostrar a rotação.'],
            ['tempo' => '08:30–10:40', 'parte' => 'Demonstração 4', 'fala' => 'Jardim generativo com `noLoop`, `redraw` e `saveCanvas` (atividade 4).', 'tela' => 'Arquivo PNG baixado e aberto.'],
            ['tempo' => '10:40–11:20', 'parte' => 'Erros comuns', 'fala' => 'Laço infinito e flores fora do lugar.', 'tela' => 'Código com erro e corrigido.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
