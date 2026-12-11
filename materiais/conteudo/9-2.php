<?php
// Guia de apoio: 9º ano, 2º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Geometria com a caneta e recursão',
    'resumo' => 'O 9º ano desenha figuras geométricas com a extensão Caneta, generaliza o desenho com blocos personalizados e descobre a recursão, um bloco que usa a si mesmo, para criar espirais e uma árvore fractal.',
    'ambiente' => 'StartLab (blocos no estilo Scratch, extensão Caneta)',
    'unidade' => 'Referência: curso “Scratch: aventuras geométricas com Recursão”, citado pela Alura como conteúdo do 9º ano.',
    'base' => 'A Alura cita esse curso como parte da trilha do 9º ano (artigo atualizado em abril de 2026). Não foi possível confirmar em fonte pública em qual bimestre de 2026 ele é trabalhado.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade do 2º bimestre do 9º ano',

    'visao_geral' => [
        'plataforma' => 'A extensão **Caneta** faz o personagem deixar um rastro por onde passa. Com ela, a turma junta Matemática (ângulos, polígonos, proporção) e programação (repetição, blocos personalizados, recursão).',
        'conceitos' => [
            'Extensão Caneta: abaixar, levantar, cor e espessura',
            'Polígonos regulares e o ângulo de giro (360 ÷ lados)',
            'Blocos personalizados com parâmetros',
            'Recursão: um bloco que chama a si mesmo',
            'Caso base (condição de parada)',
            'Fractais',
        ],
        'projeto' => 'Uma **galeria geométrica**: polígonos, uma rosácea colorida, uma espiral e uma árvore fractal, todas geradas por blocos personalizados.',
    ],

    'conceitos' => [
        [
            'nome' => 'Extensão Caneta',
            'explicacao' => 'Adicionada pelo botão de extensões (canto inferior esquerdo). `abaixe a caneta` começa a desenhar, `levante a caneta` para de desenhar e `apague tudo` limpa o palco.',
            'analogia' => 'Um carrinho com um pincel embaixo: com o pincel abaixado, tudo por onde ele passa fica pintado.',
        ],
        [
            'nome' => 'Ângulo de giro do polígono',
            'explicacao' => 'Para fechar um polígono regular, o personagem dá uma volta completa (360°) somando todos os giros. Por isso cada giro vale `360 / lados`: 90° no quadrado, 120° no triângulo, 60° no hexágono.',
            'analogia' => 'Dar a volta no quarteirão: depois de virar em todas as esquinas, você está olhando para a mesma direção em que começou.',
        ],
        [
            'nome' => 'Recursão',
            'explicacao' => 'Um bloco personalizado que usa ele mesmo dentro da própria definição, cada vez com um valor menor (ou maior), até chegar a um ponto de parada.',
            'analogia' => 'As bonecas russas (matrioscas): você abre uma e encontra outra menor, igual, que também abre, até chegar à menorzinha.',
        ],
        [
            'nome' => 'Caso base',
            'explicacao' => 'É a condição em que a recursão para de chamar a si mesma. Sem caso base, o programa nunca termina.',
            'analogia' => 'A boneca russa menor, que é maciça e não abre. É ela que encerra a brincadeira.',
        ],
        [
            'nome' => 'Fractal',
            'explicacao' => 'Figura em que cada parte se parece com o todo, em tamanho menor. A recursão é a forma natural de desenhar fractais.',
            'analogia' => 'Um galho de samambaia ou um brócolis: cada pedacinho parece uma cópia pequena da planta inteira.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Um bloco para qualquer polígono',
            'objetivo' => 'Usar a caneta e criar um bloco personalizado com dois parâmetros.',
            'enunciado' => 'Crie o bloco `polígono (lados) (tamanho)` e use-o para desenhar um triângulo, um quadrado e um hexágono, lado a lado.',
            'passos' => [
                'Adicione a extensão Caneta.',
                'Em Meus Blocos, crie `polígono (lados) (tamanho)` com duas entradas numéricas.',
                'Na definição: `repita (lados) vezes`, `mova (tamanho) passos` e `gire ↻ (360 / lados) graus`.',
                'Na bandeira verde, limpe o palco e desenhe as três figuras, levantando a caneta para mudar de lugar.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'defina polígono (lados) (tamanho)
abaixe a caneta
repita (lados) vezes
    mova (tamanho) passos
    gire ↻ ((360) / (lados)) graus
fim
levante a caneta

quando a bandeira verde for clicada
apague tudo
mude o tamanho da caneta para (3)
aponte para a direção (90)
vá para x: (-200) y: (-40)
polígono (3) (80)
vá para x: (-60) y: (-40)
polígono (4) (80)
vá para x: (80) y: (-40)
polígono (6) (50)',
            'resultado' => 'Aparecem um triângulo, um quadrado e um hexágono, todos fechados. Trocar só os números da chamada desenha qualquer outro polígono regular.',
            'dica' => 'Antes de rodar, peça que a turma calcule os ângulos (120°, 90°, 60°). Depois, pergunte: “o que acontece com 36 lados de tamanho 10?” (parece um círculo).',
        ],
        [
            'titulo' => 'Rosácea colorida',
            'objetivo' => 'Repetir um bloco personalizado girando entre as repetições.',
            'enunciado' => 'Usando o bloco `polígono`, desenhe 12 hexágonos a partir do centro do palco, girando 30° entre eles e mudando a cor a cada repetição.',
            'passos' => [
                'Vá para o centro (x: 0, y: 0) com a caneta levantada.',
                'Use `repita (12) vezes` com `polígono (6) (60)`, `gire ↻ (30) graus` e um bloco que muda a cor da caneta.',
                'Calcule com a turma: 12 × 30° = 360°, uma volta completa.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
apague tudo
vá para x: (0) y: (0)
aponte para a direção (90)
mude o tamanho da caneta para (2)
repita (12) vezes
    polígono (6) (60)
    gire ↻ (30) graus
    adicione (8) a [cor] da caneta
fim',
            'resultado' => 'Uma flor geométrica com 12 hexágonos sobrepostos, em cores que vão mudando aos poucos.',
            'dica' => 'Varie em grupo: 8 repetições com 45°, 18 com 20°. A regra “repetições × ângulo = 360” aparece sozinha.',
        ],
        [
            'titulo' => 'Espiral recursiva',
            'objetivo' => 'Criar o primeiro bloco recursivo, identificando o caso base.',
            'enunciado' => 'Crie o bloco `espiral (lado)`: ele anda `lado` passos, gira 90° e chama `espiral` de novo com o lado 6 passos maior, parando quando o lado chegar a 200.',
            'passos' => [
                'Crie o bloco `espiral (lado)` em Meus Blocos.',
                'Dentro dele, coloque um `se <(lado) < (200)> então`. Tudo fica dentro desse `se`: quando ele for falso, é o caso base e nada mais acontece.',
                'Dentro do `se`: mova, gire e chame `espiral ((lado) + (6))`.',
                'Na bandeira verde: limpe, vá ao centro, abaixe a caneta e chame `espiral (5)`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'defina espiral (lado)
se <(lado) < (200)> então
    mova (lado) passos
    gire ↻ (90) graus
    espiral ((lado) + (6))
fim

quando a bandeira verde for clicada
apague tudo
levante a caneta
vá para x: (0) y: (0)
aponte para a direção (90)
abaixe a caneta
espiral (5)',
            'resultado' => 'Uma espiral quadrada que cresce do centro para fora e para sozinha quando o lado chega a 200 (cerca de 33 voltas do bloco).',
            'dica' => 'Troque `gire ↻ (90)` por `gire ↻ (91)` ou `(121)`: pequenas mudanças geram espirais bem diferentes. Pergunte o que aconteceria sem o `se` (o bloco nunca pararia).',
        ],
        [
            'titulo' => 'Árvore fractal',
            'objetivo' => 'Usar recursão com duas chamadas para desenhar um fractal.',
            'enunciado' => 'Crie o bloco `galho (tamanho)`: desenha um tronco, faz dois galhos menores (70% do tamanho), um para cada lado, e volta ao ponto de partida.',
            'passos' => [
                'Crie o bloco `galho (tamanho)`. Caso base: só desenha se `tamanho` for maior que 8.',
                'Desenhe o tronco (`mova (tamanho) passos`).',
                'Gire 25° para a esquerda e chame `galho` com `tamanho * 0.7`; gire 50° para a direita e chame de novo; gire 25° para a esquerda (volta à direção original).',
                'Volte pelo tronco com `mova ((0) - (tamanho)) passos`, para que cada galho termine onde começou.',
                'Na bandeira verde, comece na parte de baixo do palco, apontando para cima (direção 0).',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'defina galho (tamanho)
se <(tamanho) > (8)> então
    mova (tamanho) passos
    gire ↺ (25) graus
    galho ((tamanho) * (0.7))
    gire ↻ (50) graus
    galho ((tamanho) * (0.7))
    gire ↺ (25) graus
    mova ((0) - (tamanho)) passos
fim

quando a bandeira verde for clicada
apague tudo
levante a caneta
vá para x: (0) y: (-150)
aponte para a direção (0)
mude a cor da caneta para [marrom]
abaixe a caneta
galho (90)',
            'resultado' => 'Uma árvore simétrica com 7 níveis de galhos (127 traços), cada nível menor que o anterior. No fim, o personagem está de volta à base do tronco.',
            'dica' => 'Se a árvore sair torta, confira se os giros somam zero (25 − 50 + 25) e se o `mova` de volta está no fim. Para desenhar mais rápido, marque a opção de executar sem atualizar a tela na janela do bloco personalizado.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'O polígono não fecha.',
            'causa' => 'O giro usado foi o ângulo interno (por exemplo, 60° no triângulo) ou um número fixo em vez de `360 / lados`.',
            'ajuda' => 'Faça a turma “andar o polígono” no chão da sala, contando os giros. O personagem gira o ângulo externo.',
        ],
        [
            'erro' => 'Aparece um risco ligando as figuras.',
            'causa' => 'A caneta ficou abaixada enquanto o personagem ia para outra posição.',
            'ajuda' => 'Sempre `levante a caneta` antes do `vá para` e abaixe só na hora de desenhar.',
        ],
        [
            'erro' => 'O programa não para ou o desenho sai do palco sem fim.',
            'causa' => 'Recursão sem caso base, ou com uma condição que nunca fica falsa (por exemplo, `lado > 200` numa espiral que cresce).',
            'ajuda' => 'Pergunte: “quando esse bloco para de chamar a si mesmo?”. Se não houver resposta, falta o caso base.',
        ],
        [
            'erro' => 'A árvore fica torta ou os galhos saem de lugares errados.',
            'causa' => 'Faltou voltar pelo tronco (`mova ((0) - (tamanho))`) ou os giros não se compensam.',
            'ajuda' => 'Teste com `galho (90)` e caso base alto (`tamanho > 60`): com só dois níveis fica fácil ver onde o personagem se perde.',
        ],
        [
            'erro' => 'A entrada `tamanho` não muda nas chamadas.',
            'causa' => 'O aluno escreveu o número fixo (`galho (63)`) em vez de usar a conta com a entrada.',
            'ajuda' => 'Mostre que a entrada precisa ser arrastada do chapéu `defina` para dentro do operador `*`.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Mostre a árvore fractal pronta e desafie: “quantos blocos vocês acham que desenham isso?” (são menos de 20).'],
        ['tempo' => '5–13 min', 'etapa' => 'Desplugada: polígonos e bonecas', 'descricao' => 'Um aluno “anda” um quadrado no chão contando os giros. Depois, use a imagem das bonecas russas para apresentar recursão e caso base.'],
        ['tempo' => '13–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 3 com a turma (polígono e espiral recursiva).'],
        ['tempo' => '27–44 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a rosácea (atividade 2) e tentam a árvore fractal (atividade 4), mudando ângulos e proporções.'],
        ['tempo' => '44–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Galeria: cada dupla mostra a figura mais bonita. Pergunte: “o que é o caso base da árvore?”.'],
    ],

    'roteiro' => [
        'titulo' => '9º ano, 2º bimestre: geometria com caneta e recursão',
        'duracao' => '11 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar a galeria geométrica e o desafio da árvore.', 'tela' => 'Título e a árvore fractal sendo desenhada.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Ângulo de giro (volta no quarteirão), recursão (bonecas russas) e caso base.', 'tela' => 'Slide com um quadrado e suas setas de giro; foto ilustrativa de bonecas russas.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Bloco `polígono (lados) (tamanho)` (atividade 1).', 'tela' => 'Janela de criação do bloco e as três figuras.'],
            ['tempo' => '04:00–05:30', 'parte' => 'Demonstração 2', 'fala' => 'Rosácea com 12 hexágonos (atividade 2).', 'tela' => 'Desenho aparecendo aos poucos.'],
            ['tempo' => '05:30–07:30', 'parte' => 'Demonstração 3', 'fala' => 'Espiral recursiva e o papel do caso base (atividade 3).', 'tela' => 'Código ao lado do desenho; versão sem o `se` sendo interrompida pelo botão de parar.'],
            ['tempo' => '07:30–09:50', 'parte' => 'Demonstração 4', 'fala' => 'Árvore fractal passo a passo, primeiro com caso base alto e depois com 8 (atividade 4).', 'tela' => 'Árvore com 2 níveis e depois com 7 níveis.'],
            ['tempo' => '09:50–10:30', 'parte' => 'Erros comuns', 'fala' => 'Polígono que não fecha e risco entre as figuras.', 'tela' => 'Exemplos com erro e corrigidos.'],
            ['tempo' => '10:30–11:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
