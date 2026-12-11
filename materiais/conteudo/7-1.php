<?php
// Guia de apoio: 7º ano, 1º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Missão labirinto: lógica para criar um jogo',
    'resumo' => 'O 7º ano começa construindo um jogo de labirinto: o personagem anda com as setas, não pode encostar nas paredes e precisa chegar ao objetivo. É a primeira vez que a turma junta movimento, sensores e decisões em um jogo completo.',
    'ambiente' => 'StartLab (blocos no estilo Scratch)',
    'unidade' => '“Lógica de programação: desenvolvendo a missão labirinto”.',
    'base' => 'Turma pública de professor da rede no Scratch identificada como “Lógica de programação: desenvolvendo a missão labirinto, 7º ano, 1º trimestre”, e tema da avaliação bimestral do 7º ano (“missão labirinto”). Usamos a sequência mais recente encontrada (2025); a de 2026 não está disponível publicamente.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade do 1º bimestre do 7º ano',

    'visao_geral' => [
        'plataforma' => 'Na Start by Alura, as aulas da unidade levam o aluno a montar o jogo por partes: primeiro o movimento do personagem, depois as paredes, a chegada e, por fim, regras como vidas e tempo. Cada parte é testada no StartLab antes de seguir para a próxima.',
        'conceitos' => [
            'Coordenadas e movimento contínuo',
            'Laço `sempre` (o “motor” do jogo)',
            'Sensores: `tocando na cor?`, `tocando em [ator]?`, `tecla pressionada?`',
            'Condicionais para regras do jogo',
            'Variáveis: vidas e tempo',
            'Estados de início e fim de jogo',
        ],
        'projeto' => 'Um **jogo de labirinto**: o jogador guia o personagem com as setas até a saída. Encostar na parede faz voltar ao início e perder uma vida; chegar à saída mostra a vitória e o tempo gasto.',
    ],

    'conceitos' => [
        [
            'nome' => 'Laço “sempre”',
            'explicacao' => 'O bloco `sempre` repete os blocos de dentro sem parar, muitas vezes por segundo, até o jogo acabar. É ele que fica “olhando” o teclado e as colisões o tempo todo.',
            'analogia' => 'Um juiz de futebol durante a partida: o tempo todo ele observa o jogo e reage quando acontece uma falta.',
        ],
        [
            'nome' => 'Sensor',
            'explicacao' => 'Blocos da categoria **Sensores** respondem perguntas de sim ou não sobre o que está acontecendo: “estou tocando na cor azul?”, “a seta para cima está apertada?”. Combinados com o `se`, viram regras do jogo.',
            'analogia' => 'O sensor de presença da porta automática do mercado: ele percebe alguém chegando e a porta reage.',
        ],
        [
            'nome' => 'Colisão por cor',
            'explicacao' => '`tocando na cor [ ]?` fica verdadeiro quando qualquer parte do personagem encosta naquela cor do cenário. Por isso as paredes do labirinto precisam ter uma cor só, que não apareça em outro lugar.',
            'analogia' => 'A brincadeira de “chão é lava”: pisar na cor proibida tem consequência.',
        ],
        [
            'nome' => 'Variável como regra do jogo',
            'explicacao' => 'Variáveis como `vidas` guardam o estado do jogo. Começam com um valor (3 vidas), mudam durante a partida e são testadas em condições (“se vidas = 0, fim de jogo”).',
            'analogia' => 'As vidas de um videogame mostradas no canto da tela: cada erro tira uma, e quando acabam o jogo termina.',
        ],
        [
            'nome' => 'Início e fim de jogo',
            'explicacao' => 'Todo jogo precisa preparar o cenário no começo (posição, vidas, cronômetro) e saber parar (vitória ou derrota). O bloco `pare [todos]` encerra o programa.',
            'analogia' => 'Arrumar o tabuleiro antes da partida e guardar as peças quando alguém vence.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Movimento suave com as setas',
            'objetivo' => 'Usar o laço `sempre` com sensores de teclado.',
            'enunciado' => 'O personagem começa na entrada do labirinto (canto inferior esquerdo) e se move nas quatro direções enquanto as setas estiverem apertadas.',
            'passos' => [
                'Desenhe ou escolha um cenário de labirinto com paredes de uma cor só (por exemplo, azul).',
                'Diminua o personagem com `mude o tamanho para (40) %` para ele caber nos corredores.',
                'Defina a posição inicial com `vá para x: (-200) y: (-150)` (ajuste para a entrada do seu labirinto).',
                'Coloque um `sempre` e, dentro dele, quatro blocos `se <tecla [...] pressionada?> então`, um para cada seta.',
                'Em cada `se`, use `adicione (3) a x` ou `adicione (3) a y` (valores negativos para esquerda e para baixo).',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
mude o tamanho para (40) %
vá para x: (-200) y: (-150)
sempre
    se <tecla [seta para cima] pressionada?> então
        adicione (3) a y
    fim
    se <tecla [seta para baixo] pressionada?> então
        adicione (-3) a y
    fim
    se <tecla [seta para a direita] pressionada?> então
        adicione (3) a x
    fim
    se <tecla [seta para a esquerda] pressionada?> então
        adicione (-3) a x
    fim
fim',
            'resultado' => 'O personagem desliza suavemente enquanto a seta está apertada e para quando ela é solta. Apertar duas setas juntas move na diagonal.',
            'dica' => 'Compare com a versão que usa eventos `quando a tecla for pressionada` (6º ano): ela anda “aos pulinhos”. O `sempre` deixa o movimento contínuo, como nos jogos de verdade.',
        ],
        [
            'titulo' => 'Paredes que mandam de volta',
            'objetivo' => 'Criar uma regra de colisão com `tocando na cor?`.',
            'enunciado' => 'Se o personagem encostar em uma parede, ele avisa e volta para a entrada do labirinto.',
            'passos' => [
                'Dentro do mesmo `sempre`, depois dos quatro `se` de movimento, acrescente um novo `se`.',
                'Como condição, use `tocando na cor [ ]?` e clique no quadradinho de cor; depois clique em uma parede no palco para copiar a cor exata.',
                'Dentro do `se`, coloque uma fala curta e `vá para x: (-200) y: (-150)`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => '(dentro do bloco sempre, depois dos movimentos)
    se <tocando na cor [azul da parede]?> então
        diga [Ops! Bati na parede.] por (0.5) segundos
        vá para x: (-200) y: (-150)
    fim',
            'resultado' => 'Ao encostar em qualquer parede azul, o personagem fala “Ops!” e reaparece na entrada.',
            'dica' => 'Se a colisão não funciona, quase sempre a cor escolhida é ligeiramente diferente da parede. Use o conta-gotas do bloco em vez de escolher a cor “no olho”.',
        ],
        [
            'titulo' => 'A saída do labirinto',
            'objetivo' => 'Detectar colisão entre atores e encerrar o jogo com vitória.',
            'enunciado' => 'Coloque uma estrela na saída. Quando o personagem tocar nela, ele comemora e o jogo termina.',
            'passos' => [
                'Adicione um segundo ator (por exemplo, uma estrela) e posicione-o na saída do labirinto.',
                'No código do personagem, dentro do `sempre`, acrescente `se <tocando em [Estrela]?> então`.',
                'Dentro dele, coloque `diga [Saí do labirinto!] por (2) segundos` e, em seguida, `pare [todos]`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => '(dentro do bloco sempre)
    se <tocando em [Estrela]?> então
        diga [Saí do labirinto!] por (2) segundos
        pare [todos]
    fim',
            'resultado' => 'Ao alcançar a estrela, o personagem comemora por 2 segundos e todos os scripts param (as setas deixam de funcionar).',
            'dica' => 'Pergunte à turma o que aconteceria sem o `pare [todos]`: o `sempre` continuaria rodando e o personagem repetiria a comemoração sem parar.',
        ],
        [
            'titulo' => 'Vidas e cronômetro',
            'objetivo' => 'Usar variáveis para criar regras de derrota e mostrar o tempo da vitória.',
            'enunciado' => 'O jogador tem 3 vidas. Cada batida na parede tira uma vida. Sem vidas, o jogo termina com “Fim de jogo”. Na vitória, o personagem diz em quantos segundos terminou.',
            'passos' => [
                'Crie a variável `vidas` e, no início, use `mude [vidas] para (3)` e `zere o cronômetro`.',
                'No `se` da parede, acrescente `adicione (-1) a [vidas]`.',
                'Logo depois, ainda dentro do `se` da parede, teste se as vidas acabaram: `se <(vidas) = (0)> então` → fala de derrota e `pare [todos]`.',
                'Na vitória, use `junte` e `arredonde (cronômetro)` para dizer o tempo.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
mude o tamanho para (40) %
vá para x: (-200) y: (-150)
mude [vidas] para (3)
zere o cronômetro
sempre
    (os quatro se de movimento da atividade 1)
    se <tocando na cor [azul da parede]?> então
        adicione (-1) a [vidas]
        se <(vidas) = (0)> então
            diga [Fim de jogo!] por (2) segundos
            pare [todos]
        fim
        diga [Ops! Bati na parede.] por (0.5) segundos
        vá para x: (-200) y: (-150)
    fim
    se <tocando em [Estrela]?> então
        diga (junte [Venci em ] (junte (arredonde (cronômetro)) [ segundos!])) por (3) segundos
        pare [todos]
    fim
fim',
            'resultado' => 'O mostrador de `vidas` desce a cada batida. Na terceira, aparece “Fim de jogo!”. Ao chegar à estrela, o personagem diz, por exemplo, “Venci em 23 segundos!”.',
            'dica' => 'Este é um bom momento para pedir que as duplas proponham uma regra nova (um item que dá vida extra, uma porta que só abre com uma chave). Criar regras é o coração do projeto.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'O personagem atravessa as paredes.',
            'causa' => 'A cor no bloco `tocando na cor?` não é exatamente a da parede, ou a parede tem várias tonalidades (sombra, borda).',
            'ajuda' => 'Use o conta-gotas do bloco direto na parede. Se o cenário for desenhado pela turma, peça paredes de uma cor única, sem degradê.',
        ],
        [
            'erro' => 'O personagem começa “preso” na parede e perde todas as vidas de uma vez.',
            'causa' => 'A posição inicial fica em cima da parede ou o personagem é grande demais para o corredor.',
            'ajuda' => 'Ajuste o `vá para` para um ponto livre e diminua o tamanho. Arrastar o ator no palco mostra o x e o y certos.',
        ],
        [
            'erro' => 'As setas só funcionam uma vez ou o personagem anda aos pulos.',
            'causa' => 'Os `se` de movimento estão fora do `sempre`, ou foram usados eventos de tecla.',
            'ajuda' => 'Coloque todos os testes de tecla dentro de um único `sempre`.',
        ],
        [
            'erro' => 'As vidas ficam negativas.',
            'causa' => 'O teste `vidas = 0` está fora do `se` da parede ou não tem `pare [todos]`.',
            'ajuda' => 'Faça o teste logo depois de tirar a vida, dentro do mesmo `se`, e termine com `pare [todos]`.',
        ],
        [
            'erro' => 'O jogo continua depois da vitória.',
            'causa' => 'Falta `pare [todos]` depois da comemoração.',
            'ajuda' => 'Explique que o `sempre` só termina quando alguém manda parar.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Projete o labirinto pronto e peça a um aluno para jogar. Objetivo: “hoje vamos construir as regras deste jogo”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: as regras do jogo', 'descricao' => 'No quadro, a turma lista as regras do labirinto em linguagem do dia a dia (“se encostar na parede, volta para o começo”). Depois, transforme cada regra em um “se… então”.'],
        ['tempo' => '12–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 com a turma: movimento com `sempre` e colisão com a parede.'],
        ['tempo' => '27–43 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a atividade 3 (saída) e começam a atividade 4 (vidas e cronômetro). Quem terminar cria uma regra nova.'],
        ['tempo' => '43–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Troca de jogos entre duplas. Cada dupla diz uma regra do jogo da outra e aponta onde ela está no código.'],
    ],

    'roteiro' => [
        'titulo' => '7º ano, 1º bimestre: construindo a missão labirinto',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:45', 'parte' => 'Abertura', 'fala' => 'Apresentar o jogo de labirinto pronto e dizer que o vídeo vai construí-lo do zero, parte por parte.', 'tela' => 'Título do vídeo e uma partida rápida do jogo.'],
            ['tempo' => '00:45–02:00', 'parte' => 'Conceitos', 'fala' => 'Explicar o laço `sempre` (o juiz que observa a partida) e os sensores (a porta automática).', 'tela' => 'Slide com as regras do jogo escritas em português ao lado dos blocos correspondentes.'],
            ['tempo' => '02:00–04:30', 'parte' => 'Demonstração 1', 'fala' => 'Montar o movimento com as setas (atividade 1) e comparar com a versão por eventos.', 'tela' => 'StartLab com o cenário do labirinto; zoom nos blocos de sensor de tecla.'],
            ['tempo' => '04:30–06:30', 'parte' => 'Demonstração 2', 'fala' => 'Criar a colisão com a parede usando o conta-gotas (atividade 2). Mostrar o erro de escolher a cor “no olho”.', 'tela' => 'Cursor sobre o conta-gotas e a parede; teste com a cor errada e com a certa.'],
            ['tempo' => '06:30–08:00', 'parte' => 'Demonstração 3', 'fala' => 'Adicionar a estrela e a vitória com `pare [todos]` (atividade 3).', 'tela' => 'Palco com a estrela na saída e o código do personagem.'],
            ['tempo' => '08:00–10:30', 'parte' => 'Demonstração 4', 'fala' => 'Adicionar vidas e cronômetro (atividade 4), testando a derrota e a vitória.', 'tela' => 'Mostradores de `vidas` e do cronômetro visíveis no palco.'],
            ['tempo' => '10:30–11:20', 'parte' => 'Dicas para a sala', 'fala' => 'Comentar os erros mais comuns (personagem preso na parede, cor errada) e sugerir o desafio de criar uma regra nova.', 'tela' => 'Tabela de erros comuns deste guia.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir: laço, sensores, regras e variáveis. Indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
