<?php
// Guia de apoio: 2ª série EM, 2º bimestre (Programação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Criando um jogo de raquetes e bola com p5.js',
    'resumo' => 'A 2ª série junta tudo o que aprendeu (variáveis, condicionais, funções e teclado) para programar um jogo de raquetes e bola para dois jogadores, com colisão, placar e aumento de dificuldade.',
    'ambiente' => 'Editor on-line do p5.js (editor.p5js.org), VS Code ou o ambiente indicado na plataforma',
    'unidade' => 'Desenvolvimento de jogos com JavaScript e p5.js: movimento, colisão e estado do jogo.',
    'base' => 'Jogos em JavaScript estão previstos para o Ensino Médio no Guia de Apoio ao Planejamento Escolar 2025 (SEDUC-SP), e projetos de jogo “estilo Pong” aparecem em turmas públicas de professores da rede. A unidade exata do 2º bimestre de 2026 não pôde ser confirmada em fonte pública.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade do 2º bimestre da 2ª série',

    'visao_geral' => [
        'plataforma' => 'O jogo é construído em camadas: primeiro a bola, depois a raquete, depois a colisão e, por fim, o placar. A cada camada o jogo funciona um pouco mais, o que ajuda a testar e a encontrar erros.',
        'conceitos' => [
            'Posição e velocidade (`x`, `y`, `vx`, `vy`)',
            'Teclado contínuo com `keyIsDown()`',
            'Limites com `constrain()`',
            'Colisão retângulo × círculo com `&&`',
            'Funções para organizar o jogo (`reiniciarBola`)',
            'Placar com `text()`',
        ],
        'projeto' => 'Um **jogo de raquetes para dois jogadores** (teclas W/S e setas), com placar, bola que acelera a cada rebatida e reinício no centro após cada ponto.',
    ],

    'conceitos' => [
        [
            'nome' => 'Velocidade',
            'explicacao' => '`vx` e `vy` dizem quantos pixels a bola anda por quadro em cada direção. Somar a velocidade à posição em todo `draw()` produz o movimento; trocar o sinal inverte o sentido.',
            'analogia' => 'Uma bola de sinuca: depois da tacada ela segue na mesma direção até bater na tabela e voltar.',
        ],
        [
            'nome' => '`keyIsDown()`',
            'explicacao' => 'Enquanto `keyPressed()` reage uma vez a cada toque, `keyIsDown(tecla)` responde, a cada quadro, se a tecla **está** apertada. Ideal para movimento contínuo.',
            'analogia' => 'A diferença entre tocar a campainha uma vez e segurar o botão do elevador apertado.',
        ],
        [
            'nome' => '`constrain()`',
            'explicacao' => '`constrain(valor, mínimo, máximo)` devolve o valor “preso” entre dois limites. Impede a raquete de sair da tela.',
            'analogia' => 'As grades de proteção da pista de boliche infantil: a bola pode ir para os lados, mas nunca sai da pista.',
        ],
        [
            'nome' => 'Colisão',
            'explicacao' => 'A bola encosta na raquete quando estão alinhadas na horizontal **e** a altura da bola está entre o topo e a base da raquete. Em JavaScript, “e” é `&&`.',
            'analogia' => 'Pegar um ônibus: você precisa estar no ponto certo **e** na hora certa. Só uma das duas não basta.',
        ],
        [
            'nome' => 'Organizar com funções',
            'explicacao' => 'Trechos que se repetem (como recolocar a bola no centro) viram funções com nome. O `draw()` fica curto e fácil de ler.',
            'analogia' => 'O apito do juiz que reinicia a partida: um gesto só, que todos entendem, em vez de explicar tudo de novo a cada gol.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'A bola em campo',
            'objetivo' => 'Retomar velocidade e criar a função que reinicia a bola.',
            'enunciado' => 'A bola sai do centro numa direção sorteada, quica no teto e no chão e, se sair pelas laterais, volta ao centro.',
            'passos' => [
                'Crie as variáveis da bola e a função `reiniciarBola()`, que coloca a bola no centro com velocidade sorteada.',
                'No `draw()`, some a velocidade à posição e inverta `vy` no teto e no chão.',
                'Se `x` sair da tela (menor que 0 ou maior que `width`), chame `reiniciarBola()`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'let x, y, vx, vy;
let r = 10;   // raio da bola

function setup() {
  createCanvas(600, 400);
  reiniciarBola();
}

function reiniciarBola() {
  x = width / 2;
  y = height / 2;
  vx = random([-5, 5]);   // sorteia: para a esquerda ou para a direita
  vy = random(-3, 3);     // inclinação sorteada
}

function draw() {
  background(15, 15, 20);
  fill(255);
  noStroke();
  ellipse(x, y, r * 2, r * 2);

  x = x + vx;
  y = y + vy;
  if (y < r || y > height - r) {
    vy = -vy;               // quica no teto e no chão
  }
  if (x < 0 || x > width) {
    reiniciarBola();        // saiu pela lateral: volta ao centro
  }
}',
            'resultado' => 'A bola branca sai do centro para um dos lados, quica em cima e embaixo e, ao sair por uma lateral, reaparece no centro com nova direção.',
            'dica' => '`random([-5, 5])` sorteia um item da lista. Mostre a diferença para `random(-5, 5)`, que sorteia qualquer número entre os dois (inclusive valores perto de zero, que deixariam a bola lenta).',
        ],
        [
            'titulo' => 'A raquete obediente',
            'objetivo' => 'Mover um retângulo com o teclado de forma contínua e limitada.',
            'enunciado' => 'Desenhe a raquete da esquerda e mova-a com W (sobe) e S (desce), sem deixá-la sair da tela.',
            'passos' => [
                'Crie a variável `esqY` (topo da raquete) e as medidas `alt` e `larg`.',
                'No `draw()`, use `keyIsDown(87)` para W e `keyIsDown(83)` para S (são os códigos dessas teclas).',
                'Limite a posição com `constrain(esqY, 0, height - alt)`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'let esqY = 160;   // topo da raquete esquerda
let alt = 80;     // altura da raquete
let larg = 12;    // largura da raquete

function setup() {
  createCanvas(600, 400);
}

function draw() {
  background(15, 15, 20);

  if (keyIsDown(87)) {   // tecla W
    esqY = esqY - 6;
  }
  if (keyIsDown(83)) {   // tecla S
    esqY = esqY + 6;
  }
  esqY = constrain(esqY, 0, height - alt);   // não sai da tela

  fill(240, 120, 30);
  noStroke();
  rect(20, esqY, larg, alt);
}',
            'resultado' => 'A raquete laranja sobe e desce suavemente enquanto W ou S estão apertadas e para nas bordas de cima e de baixo.',
            'dica' => 'Troque `keyIsDown` por `keyPressed` e compare: a raquete passa a andar “aos soquinhos”, um passo por toque.',
        ],
        [
            'titulo' => 'Rebatida!',
            'objetivo' => 'Detectar a colisão entre a bola e a raquete.',
            'enunciado' => 'Junte as atividades 1 e 2. Quando a bola, indo para a esquerda, encostar na raquete, ela volta para a direita.',
            'passos' => [
                'Copie a raquete da atividade 2 para o código da atividade 1.',
                'A bola encosta na raquete quando: está indo para a esquerda (`vx < 0`) **e** a borda esquerda da bola passou da frente da raquete (`x - r < 20 + larg`) **e** a bola ainda não passou da raquete (`x > 20`) **e** o `y` da bola está entre `esqY` e `esqY + alt`.',
                'Nesse caso, inverta `vx`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => '// dentro do draw(), depois de mover a bola:
if (vx < 0 && x - r < 20 + larg && x > 20 && y > esqY && y < esqY + alt) {
  vx = -vx;   // rebateu: agora vai para a direita
}',
            'resultado' => 'A bola que chega na altura da raquete volta para a direita; se a raquete estiver longe, a bola passa e reaparece no centro.',
            'dica' => 'Para testar a colisão com calma, diminua a velocidade (`vx` = 2) e desenhe a área da raquete com outra cor. A condição `vx < 0` evita que a bola “grude” na raquete.',
        ],
        [
            'titulo' => 'Jogo completo para dois jogadores',
            'objetivo' => 'Organizar o jogo inteiro: duas raquetes, placar e dificuldade crescente.',
            'enunciado' => 'Acrescente a raquete da direita (setas para cima e para baixo), o placar no topo e faça a bola ficar 5% mais rápida a cada rebatida.',
            'passos' => [
                'Crie `dirY` e repita a lógica da raquete com `UP_ARROW` e `DOWN_ARROW`.',
                'Crie a colisão espelhada para a raquete da direita (agora com `vx > 0`).',
                'Na rebatida, use `vx = -vx * 1.05` para acelerar.',
                'Quando a bola sair por um lado, o jogador do outro lado ganha ponto. Mostre o placar com `text()`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'let x, y, vx, vy;
let r = 10;
let esqY = 160;
let dirY = 160;
let alt = 80;
let larg = 12;
let pontosEsq = 0;
let pontosDir = 0;

function setup() {
  createCanvas(600, 400);
  textSize(32);
  textAlign(CENTER);
  reiniciarBola();
}

function reiniciarBola() {
  x = width / 2;
  y = height / 2;
  vx = random([-5, 5]);
  vy = random(-3, 3);
}

function draw() {
  background(15, 15, 20);
  stroke(70);
  line(width / 2, 0, width / 2, height);   // linha do meio
  noStroke();

  // raquetes
  if (keyIsDown(87)) { esqY = esqY - 6; }          // W
  if (keyIsDown(83)) { esqY = esqY + 6; }          // S
  if (keyIsDown(UP_ARROW)) { dirY = dirY - 6; }
  if (keyIsDown(DOWN_ARROW)) { dirY = dirY + 6; }
  esqY = constrain(esqY, 0, height - alt);
  dirY = constrain(dirY, 0, height - alt);

  // bola
  x = x + vx;
  y = y + vy;
  if (y < r || y > height - r) {
    vy = -vy;
  }

  // rebatidas (a bola fica 5% mais rápida)
  if (vx < 0 && x - r < 20 + larg && x > 20 && y > esqY && y < esqY + alt) {
    vx = -vx * 1.05;
  }
  let frenteDir = width - 20 - larg;               // frente da raquete direita
  if (vx > 0 && x + r > frenteDir && x < width - 20 && y > dirY && y < dirY + alt) {
    vx = -vx * 1.05;
  }

  // pontos
  if (x < 0) {
    pontosDir = pontosDir + 1;
    reiniciarBola();
  }
  if (x > width) {
    pontosEsq = pontosEsq + 1;
    reiniciarBola();
  }

  // desenho
  fill(240, 120, 30);
  rect(20, esqY, larg, alt);
  rect(frenteDir, dirY, larg, alt);
  fill(255);
  ellipse(x, y, r * 2, r * 2);
  text(pontosEsq, width / 2 - 60, 50);
  text(pontosDir, width / 2 + 60, 50);
}',
            'resultado' => 'Dois jogadores controlam as raquetes laranja (W/S e setas). A cada rebatida a bola acelera; quando alguém deixa passar, o adversário marca ponto, o placar no topo é atualizado e a bola volta ao centro.',
            'dica' => 'Desafios extras: terminar o jogo aos 5 pontos com uma mensagem de vitória, ou criar um modo de um jogador em que a raquete da direita segue o `y` da bola.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'A bola atravessa a raquete.',
            'causa' => 'A condição de colisão usa o centro da bola (`x`) em vez da borda (`x - r`), ou a velocidade ficou tão alta que a bola “pula” a raquete entre dois quadros.',
            'ajuda' => 'Use a borda da bola na condição e limite a velocidade máxima (por exemplo, só acelerar enquanto `abs(vx) < 12`).',
        ],
        [
            'erro' => 'A bola fica presa tremendo dentro da raquete.',
            'causa' => 'Falta conferir o sentido (`vx < 0` / `vx > 0`): a bola inverte, continua dentro da área e inverte de novo.',
            'ajuda' => 'Só rebata se a bola estiver indo **na direção** da raquete.',
        ],
        [
            'erro' => 'A raquete some da tela.',
            'causa' => 'Faltou o `constrain()`, ou ele foi aplicado sem guardar o resultado (`constrain(esqY, ...)` sozinho não muda `esqY`).',
            'ajuda' => 'Mostre que `constrain` devolve um valor: é preciso escrever `esqY = constrain(...)`.',
        ],
        [
            'erro' => 'As teclas W e S não funcionam.',
            'causa' => 'Uso de `keyIsDown("w")`: a função espera o código numérico da tecla, e o foco pode estar no editor.',
            'ajuda' => 'Use 87 (W) e 83 (S) e clique na tela do jogo antes de jogar.',
        ],
        [
            'erro' => 'O placar soma muitos pontos de uma vez.',
            'causa' => 'A bola não volta ao centro depois do ponto, então a condição `x < 0` continua verdadeira a cada quadro.',
            'ajuda' => 'Sempre chame `reiniciarBola()` logo depois de somar o ponto.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Convide dois alunos para uma partida rápida no projetor. Objetivo: “hoje vocês vão construir esse jogo em camadas”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: quando há colisão?', 'descricao' => 'Desenhe no quadro uma raquete e várias bolas em posições diferentes. A turma decide quais estão encostando e, juntos, escrevem a regra com “e”.'],
        ['tempo' => '12–26 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Atividades 1 e 2 com a turma, testando cada camada antes de seguir.'],
        ['tempo' => '26–44 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'Atividade 3 (rebatida) e atividade 4 (jogo completo). Duplas que terminarem escolhem um desafio extra.'],
        ['tempo' => '44–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Mini-torneio de uma partida entre duplas voluntárias. Pergunte: “por que a colisão precisa de `&&`?”.'],
    ],

    'roteiro' => [
        'titulo' => '2ª série, 2º bimestre: jogo de raquetes e bola com p5.js',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o jogo pronto e a ideia de construir em camadas.', 'tela' => 'Título e uma partida rápida.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Velocidade (sinuca), `keyIsDown` (botão do elevador) e colisão (ponto e hora certos).', 'tela' => 'Slide com a bola, a raquete e as medidas usadas na colisão.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Bola em campo e `reiniciarBola()` (atividade 1).', 'tela' => 'Bola quicando e reaparecendo no centro.'],
            ['tempo' => '04:00–05:30', 'parte' => 'Demonstração 2', 'fala' => 'Raquete com `keyIsDown` e `constrain` (atividade 2).', 'tela' => 'Teclas apertadas mostradas na tela.'],
            ['tempo' => '05:30–08:00', 'parte' => 'Demonstração 3', 'fala' => 'Colisão passo a passo, com a bola lenta (atividade 3).', 'tela' => 'Área de colisão destacada e a condição com `&&` em zoom.'],
            ['tempo' => '08:00–10:30', 'parte' => 'Demonstração 4', 'fala' => 'Segunda raquete, placar e aceleração (atividade 4).', 'tela' => 'Partida completa com placar mudando.'],
            ['tempo' => '10:30–11:20', 'parte' => 'Erros comuns', 'fala' => 'Bola atravessando e presa na raquete; placar disparando.', 'tela' => 'Código com erro e corrigido.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
