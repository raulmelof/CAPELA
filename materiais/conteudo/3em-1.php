<?php
// Guia de apoio: 3ª série EM, 1º bimestre (Programação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Listas em JavaScript: um jogo de cartas',
    'resumo' => 'A 3ª série usa listas (arrays) e objetos para montar um baralho completo, embaralhar, distribuir cartas, comparar valores e procurar combinações. É a mesma lógica de qualquer aplicativo que lida com coleções: playlists, carrinhos de compra, listas de chamada.',
    'ambiente' => 'Console do navegador, editor on-line do p5.js, VS Code com Node.js ou o ambiente indicado na plataforma',
    'unidade' => 'Listas: criação, acesso por posição, inclusão e retirada de itens, percurso e busca, aplicadas a um jogo de cartas.',
    'base' => 'Listas aplicadas a um jogo de cartas aparecem em projetos públicos de professores da rede para a 3ª série (feitos em blocos). Este guia leva o mesmo tema para JavaScript, linguagem prevista para o Ensino Médio no Guia de Apoio ao Planejamento Escolar 2025 (SEDUC-SP). Há indício, em comunicado de março de 2026, de mudança na oferta de Programação na 3ª série; a unidade exata do 1º bimestre de 2026 não pôde ser confirmada em fonte pública.',
    'conferir' => 'confirmar no escopo-sequência 2026 a oferta de Programação e a unidade do 1º bimestre da 3ª série',

    'visao_geral' => [
        'plataforma' => 'Os programas desta unidade rodam no console: não há desenho, e sim mensagens com `console.log`. O foco é a estrutura de dados: guardar muitas informações numa lista e manipulá-la com laços e métodos.',
        'conceitos' => [
            'Arrays: criar, acessar por índice, `length`',
            '`push()` e `pop()`: colocar e tirar itens',
            'Objetos com campos (`{ valor: "K", naipe: "copas" }`)',
            'Laços `for` e `for...of` sobre listas',
            '`indexOf()` para descobrir a posição de um item',
            '`filter()` e `slice()` para selecionar partes da lista',
        ],
        'projeto' => 'Um **mini-jogo de cartas no console**: baralho de 52 cartas, embaralhamento, “batalha” de cinco rodadas entre dois jogadores e um verificador de pares na mão.',
    ],

    'conceitos' => [
        [
            'nome' => 'Array (lista)',
            'explicacao' => 'Um array guarda vários valores em ordem: `const valores = ["2", "3", "4"];`. Cada item tem um **índice**, que começa em 0: `valores[0]` é `"2"`. `valores.length` diz quantos itens há.',
            'analogia' => 'Os armários numerados de um vestiário, só que o primeiro armário é o número 0.',
        ],
        [
            'nome' => '`push()` e `pop()`',
            'explicacao' => '`push(item)` coloca um item no fim da lista; `pop()` tira o último item e o devolve. Juntos, funcionam como uma pilha.',
            'analogia' => 'Um monte de cartas virado na mesa: você coloca e tira cartas sempre por cima.',
        ],
        [
            'nome' => 'Objeto',
            'explicacao' => 'Um objeto agrupa informações com nome: `{ valor: "Q", naipe: "ouros" }`. Acessamos cada campo com ponto: `carta.naipe`.',
            'analogia' => 'Uma ficha de cadastro: cada campo tem um rótulo (“nome”, “telefone”) e um valor.',
        ],
        [
            'nome' => 'Percorrer a lista',
            'explicacao' => '`for (const carta of mao) { ... }` passa por cada item, um de cada vez. É o jeito de contar, somar, procurar ou mostrar todos os itens.',
            'analogia' => 'Conferir a lista de chamada: nome por nome, do primeiro ao último.',
        ],
        [
            'nome' => '`indexOf()` e `filter()`',
            'explicacao' => '`indexOf(item)` diz em que posição o item está (ou −1 se não estiver). `filter()` cria uma nova lista só com os itens que passam num teste.',
            'analogia' => 'Procurar o seu nome na lista de aprovados (posição) e separar da pilha de provas só as da sua turma (filtro).',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Montando o baralho',
            'objetivo' => 'Criar uma lista de objetos com laços encaixados.',
            'enunciado' => 'Escreva a função `criarBaralho()`, que devolve as 52 cartas (13 valores × 4 naipes), e mostre no console o total, a primeira e a última carta.',
            'passos' => [
                'Crie as listas `naipes` (4 itens) e `valores` (13 itens, do “2” ao “A”).',
                'Na função, comece com uma lista vazia e, para cada naipe, percorra todos os valores, fazendo `push` de um objeto `{ valor, naipe }`.',
                'Crie também `nomeDaCarta(carta)`, que devolve um texto como “K de copas”.',
                'Mostre `baralho.length`, a carta de índice 0 e a de índice `length - 1`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => 'const naipes = ["copas", "ouros", "espadas", "paus"];
const valores = ["2", "3", "4", "5", "6", "7", "8", "9", "10", "J", "Q", "K", "A"];

function criarBaralho() {
  const baralho = [];
  for (const naipe of naipes) {        // para cada naipe...
    for (const valor of valores) {     // ...passa por todos os valores
      baralho.push({ valor: valor, naipe: naipe });
    }
  }
  return baralho;
}

function nomeDaCarta(carta) {
  return carta.valor + " de " + carta.naipe;
}

const baralho = criarBaralho();
console.log("Cartas no baralho:", baralho.length);
console.log("Primeira:", nomeDaCarta(baralho[0]));
console.log("Última:", nomeDaCarta(baralho[baralho.length - 1]));',
            'resultado' => 'O console mostra “Cartas no baralho: 52”, “Primeira: 2 de copas” e “Última: A de paus”.',
            'dica' => 'Pergunte por que a última carta é `baralho[51]` e não `baralho[52]`. O índice começando em 0 é a dúvida mais comum da unidade.',
        ],
        [
            'titulo' => 'Embaralhar e distribuir',
            'objetivo' => 'Trocar itens de lugar e usar `pop()` para retirar cartas.',
            'enunciado' => 'Escreva `embaralhar(cartas)` e use-a para distribuir 5 cartas para uma mão. Mostre a mão e quantas cartas sobraram no monte.',
            'passos' => [
                'Percorra a lista de trás para frente. Em cada posição `i`, sorteie uma posição `j` entre 0 e `i` e troque as duas cartas de lugar (usando uma variável temporária).',
                'Crie o monte com `embaralhar(criarBaralho())`.',
                'Num laço de 5 voltas, faça `mao.push(monte.pop())`.',
                'Mostre a mão com um `for...of` e o tamanho do monte.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => '// use também criarBaralho() e nomeDaCarta() da atividade 1

function embaralhar(cartas) {
  for (let i = cartas.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));  // posição sorteada de 0 até i
    const temp = cartas[i];                         // troca as cartas i e j
    cartas[i] = cartas[j];
    cartas[j] = temp;
  }
  return cartas;
}

const monte = embaralhar(criarBaralho());
const mao = [];
for (let k = 0; k < 5; k++) {
  mao.push(monte.pop());   // tira do topo do monte e põe na mão
}

console.log("Sua mão:");
for (const carta of mao) {
  console.log("-", nomeDaCarta(carta));
}
console.log("Sobraram no monte:", monte.length);',
            'resultado' => 'O console lista 5 cartas diferentes a cada execução (por exemplo, “- 7 de ouros”, “- Q de paus”…) e mostra “Sobraram no monte: 47”.',
            'dica' => 'Este método de embaralhar (troca do fim para o começo) é justo: toda ordem tem a mesma chance. Faça a turma embaralhar 5 cartas de papel seguindo os mesmos passos.',
        ],
        [
            'titulo' => 'Batalha de cartas',
            'objetivo' => 'Comparar itens usando a posição em outra lista (`indexOf`).',
            'enunciado' => 'Dois jogadores tiram uma carta por rodada; vence a maior. Depois de 5 rodadas, mostre o placar.',
            'passos' => [
                'A força de uma carta é a posição do seu valor na lista `valores`: “2” vale 0 e “A” vale 12. Crie a função `forca(carta)` com `indexOf`.',
                'Num laço de 5 rodadas, cada jogador faz `pop()` no monte.',
                'Compare as forças com `if / else if / else` e atualize o placar.',
                'Mostre cada rodada e o placar final.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => '// use também valores, criarBaralho(), nomeDaCarta() e embaralhar()

function forca(carta) {
  return valores.indexOf(carta.valor);   // "2" vale 0, ..., "A" vale 12
}

const monteJogo = embaralhar(criarBaralho());
let pontos1 = 0;
let pontos2 = 0;

for (let rodada = 1; rodada <= 5; rodada++) {
  const carta1 = monteJogo.pop();
  const carta2 = monteJogo.pop();
  let resultado;
  if (forca(carta1) > forca(carta2)) {
    pontos1++;
    resultado = "ponto do Jogador 1";
  } else if (forca(carta2) > forca(carta1)) {
    pontos2++;
    resultado = "ponto do Jogador 2";
  } else {
    resultado = "empate";
  }
  console.log("Rodada " + rodada + ": " + nomeDaCarta(carta1) + " x " + nomeDaCarta(carta2) + " = " + resultado);
}
console.log("Placar final: " + pontos1 + " x " + pontos2);',
            'resultado' => 'Cinco linhas como “Rodada 1: K de espadas x 9 de copas = ponto do Jogador 1” e o placar final (por exemplo, “Placar final: 3 x 2”). Cartas de mesmo valor dão empate.',
            'dica' => 'Pergunte: “por que não comparar `carta1.valor > carta2.valor` direto?”. Teste no console: `"K" > "A"` é verdadeiro e `"10" > "9"` é falso, porque textos são comparados letra por letra.',
        ],
        [
            'titulo' => 'Tem par na mão?',
            'objetivo' => 'Selecionar partes da lista com `slice()` e `filter()`.',
            'enunciado' => 'Pegue 7 cartas de um baralho embaralhado. Mostre quantas são de copas e quais valores aparecem duas vezes ou mais (pares).',
            'passos' => [
                'Use `slice(0, 7)` para copiar as 7 primeiras cartas do baralho embaralhado.',
                'Use `filter` para criar a lista só com as cartas de copas e mostre o `length`.',
                'Para cada valor da lista `valores`, filtre as cartas da mão com aquele valor. Se forem 2 ou mais, guarde o valor na lista `pares`.',
            ],
            'tipo_codigo' => 'javascript',
            'codigo' => '// use também valores, criarBaralho(), nomeDaCarta() e embaralhar()

const mao7 = embaralhar(criarBaralho()).slice(0, 7);   // 7 primeiras cartas
console.log("Mão:", mao7.map(nomeDaCarta).join(", "));

const copas = mao7.filter(carta => carta.naipe === "copas");
console.log("Cartas de copas:", copas.length);

const pares = [];
for (const valor of valores) {
  const iguais = mao7.filter(carta => carta.valor === valor);
  if (iguais.length >= 2) {
    pares.push(valor);
  }
}

if (pares.length > 0) {
  console.log("Pares de:", pares.join(", "));
} else {
  console.log("Nenhum par nesta mão.");
}',
            'resultado' => 'Algo como “Mão: 4 de paus, J de copas, 4 de ouros, …”, “Cartas de copas: 2” e “Pares de: 4”, ou “Nenhum par nesta mão.”. Rodando várias vezes, a turma percebe que pares são comuns em mãos de 7 cartas.',
            'dica' => '`carta => carta.naipe === "copas"` é uma função curta (arrow function) que responde “sim ou não” para cada carta. Se a turma estranhar, mostre a versão com `for...of` e `if`, que faz a mesma coisa.',
        ],
    ],

    'erros' => [
        [
            'erro' => '`undefined` aparece no lugar de uma carta.',
            'causa' => 'Acesso a um índice que não existe (por exemplo, `baralho[52]`) ou `pop()` num monte vazio.',
            'ajuda' => 'Relembre que os índices vão de 0 a `length - 1`. Antes de tirar cartas, confira `monte.length`.',
        ],
        [
            'erro' => 'O baralho tem 13 ou 4 cartas em vez de 52.',
            'causa' => 'Os laços não estão encaixados (um depois do outro em vez de um dentro do outro), ou o `push` ficou fora do laço de dentro.',
            'ajuda' => 'Use a indentação para verificar o que está dentro de quê.',
        ],
        [
            'erro' => 'A comparação diz que 9 é maior que 10.',
            'causa' => 'Os valores são textos, e textos são comparados letra por letra (“9” vem depois de “1”).',
            'ajuda' => 'Compare a força numérica (`indexOf` na lista `valores`), como na atividade 3.',
        ],
        [
            'erro' => '“Assignment to constant variable”.',
            'causa' => 'Tentativa de mudar uma variável criada com `const` (por exemplo, `pontos1 = pontos1 + 1` com `const pontos1`).',
            'ajuda' => 'Use `let` para o que muda e `const` para o que não muda. Uma lista `const` pode receber `push`; o que não pode é trocar a lista inteira.',
        ],
        [
            'erro' => 'O embaralhamento repete cartas ou some com algumas.',
            'causa' => 'A troca foi feita sem variável temporária (`cartas[i] = cartas[j]; cartas[j] = cartas[i];`), copiando a mesma carta duas vezes.',
            'ajuda' => 'Use a analogia de trocar o suco de dois copos: é preciso um terceiro copo vazio.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Rode a batalha de cartas no projetor e peça que a turma torça por um jogador. Objetivo: “hoje vamos montar esse jogo com listas”.'],
        ['tempo' => '5–13 min', 'etapa' => 'Desplugada: baralho de papel', 'descricao' => 'Com 6 a 8 cartas de papel numeradas, simule o embaralhamento da atividade 2 no quadro (índices, sorteio e troca) e depois `push`/`pop` num monte.'],
        ['tempo' => '13–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Atividades 1 e 2 com a turma, conferindo os resultados no console.'],
        ['tempo' => '27–44 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'Atividade 3 (batalha) e atividade 4 (pares). Desafio extra: contar trincas.'],
        ['tempo' => '44–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Pergunte: “onde vocês usam listas no celular todos os dias?” e “por que o índice começa em 0?”.'],
    ],

    'roteiro' => [
        'titulo' => '3ª série, 1º bimestre: listas e o jogo de cartas',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o jogo de cartas no console e o tema da unidade.', 'tela' => 'Título e uma batalha de 5 rodadas rodando.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Array e índice (armários), objeto (ficha de cadastro), `push`/`pop` (monte de cartas).', 'tela' => 'Slide com o array desenhado em caixinhas numeradas a partir de 0.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Montar o baralho com laços encaixados (atividade 1).', 'tela' => 'Console mostrando 52, a primeira e a última carta.'],
            ['tempo' => '04:00–06:30', 'parte' => 'Demonstração 2', 'fala' => 'Embaralhar com trocas e distribuir a mão (atividade 2).', 'tela' => 'Animação das trocas em 6 cartas, depois o código.'],
            ['tempo' => '06:30–08:30', 'parte' => 'Demonstração 3', 'fala' => 'Batalha de cartas com `indexOf` e a armadilha de comparar textos (atividade 3).', 'tela' => 'Console com `"10" > "9"` dando falso.'],
            ['tempo' => '08:30–10:30', 'parte' => 'Demonstração 4', 'fala' => 'Filtrar copas e encontrar pares (atividade 4).', 'tela' => 'Várias execuções lado a lado.'],
            ['tempo' => '10:30–11:20', 'parte' => 'Erros comuns', 'fala' => '`undefined` por índice inválido e troca sem variável temporária.', 'tela' => 'Código com erro e corrigido.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
