<?php
// Guia de apoio: 6º ano, 1º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Primeiros passos com blocos: exploração criativa',
    'resumo' => 'No primeiro bimestre, a turma conhece o ambiente de programação em blocos e cria as primeiras animações: um personagem que fala, anda pelo palco e dança quando a bandeira verde é clicada.',
    'ambiente' => 'StartLab (blocos no estilo Scratch)',
    'unidade' => '“Introdução à computação: iniciando meus estudos” (uso do mouse, do teclado e do StartLab) e “Lógica de programação: exploração criativa”.',
    'base' => '“Lógica de programação: exploração criativa” foi a unidade avaliada no 1º bimestre de 2025 no 6º ano (comunicado da SEDUC-SP sobre a avaliação de unidade da Start by Alura). Slides públicos de “Introdução à computação” aparecem marcados como 1º bimestre dos Anos Finais. Usamos a sequência mais recente encontrada (2025), porque a de 2026 não está disponível publicamente.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade do 1º bimestre do 6º ano',

    'visao_geral' => [
        'plataforma' => 'Na plataforma Start by Alura, os alunos seguem as aulas em sequência: praticam o uso do mouse e do teclado e montam programas encaixando blocos no StartLab, um ambiente de programação visual parecido com o Scratch. As aulas costumam terminar com um pequeno desafio salvo na plataforma, que vira parte do projeto do bimestre.',
        'conceitos' => [
            'Algoritmo e sequência de passos',
            'Eventos: o que faz o programa começar',
            'Movimento e posição no palco (x e y)',
            'Aparência: falas, fantasias e efeitos',
            'Repetição simples (`repita`)',
            'Depuração: encontrar e corrigir erros',
        ],
        'projeto' => 'Uma **cena animada**: um personagem se apresenta, passeia pelo cenário e faz uma pequena dança quando a bandeira verde é clicada. Cada aluno escolhe o personagem, o cenário e as falas.',
    ],

    'conceitos' => [
        [
            'nome' => 'Algoritmo',
            'explicacao' => 'Uma lista de passos, em ordem, para realizar uma tarefa. O computador segue os passos exatamente como foram escritos: nem mais, nem menos.',
            'analogia' => 'Uma receita de bolo. Se a ordem muda (“asse” antes de “misture”), o resultado sai errado, mesmo com os ingredientes certos.',
        ],
        [
            'nome' => 'Sequência',
            'explicacao' => 'Os blocos encaixados um embaixo do outro são executados de cima para baixo, um de cada vez. A ordem dos blocos é a ordem das ações.',
            'analogia' => 'A rotina da manhã: acordar, escovar os dentes, tomar café, sair. Cada etapa só começa quando a anterior termina.',
        ],
        [
            'nome' => 'Evento',
            'explicacao' => 'É o gatilho que faz um conjunto de blocos começar, como `quando a bandeira verde for clicada` ou `quando a tecla espaço for pressionada`. Sem um evento no topo, os blocos ficam parados.',
            'analogia' => 'O sinal da escola: quando ele toca (evento), a turma sai para o intervalo (ação).',
        ],
        [
            'nome' => 'Coordenadas x e y',
            'explicacao' => 'O palco funciona como um mapa. O `x` indica a posição na horizontal (esquerda e direita) e o `y`, na vertical (baixo e cima). O centro do palco é x: 0, y: 0; valores negativos ficam à esquerda (x) ou embaixo (y).',
            'analogia' => 'O lugar marcado no ingresso do cinema: fila e número da poltrona. Com dois números você encontra qualquer lugar.',
        ],
        [
            'nome' => 'Repetição',
            'explicacao' => 'O bloco `repita (n) vezes` executa os blocos que estão dentro dele várias vezes, sem precisar copiá-los. O programa fica menor e mais fácil de mudar.',
            'analogia' => 'Na educação física, “façam 10 polichinelos”: ninguém fala “polichinelo” dez vezes seguidas.',
        ],
        [
            'nome' => 'Depuração',
            'explicacao' => '“Bug” é um erro no programa. Depurar é testar, comparar o que aconteceu com o que era esperado e corrigir. Errar faz parte de programar, inclusive para profissionais.',
            'analogia' => 'Conferir uma conta refazendo passo a passo até achar a linha em que o número saiu errado.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'O personagem se apresenta',
            'objetivo' => 'Usar um evento e uma sequência de blocos de fala.',
            'enunciado' => 'Quando a bandeira verde for clicada, o personagem deve dizer o próprio nome, a idade e o que mais gosta de fazer, uma frase de cada vez.',
            'passos' => [
                'Escolha um ator (personagem) e um cenário.',
                'Na categoria **Eventos**, arraste `quando a bandeira verde for clicada` para a área de código.',
                'Na categoria **Aparência**, encaixe três blocos `diga [...] por (2) segundos` embaixo do evento.',
                'Escreva uma frase diferente em cada bloco.',
                'Clique na bandeira verde para testar. Se as frases passarem rápido demais, aumente o tempo.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
diga [Oi! Eu sou a Lua.] por (2) segundos
diga [Tenho 11 anos.] por (2) segundos
diga [Adoro desenhar e jogar bola!] por (2) segundos',
            'resultado' => 'Ao clicar na bandeira verde, aparece um balão de fala com cada frase, uma depois da outra, por 2 segundos cada.',
            'dica' => 'Peça que a turma troque a ordem de dois blocos e observe o que muda. É a forma mais rápida de mostrar que a ordem importa.',
        ],
        [
            'titulo' => 'Passeio pelo palco',
            'objetivo' => 'Entender as coordenadas x e y e o movimento entre pontos.',
            'enunciado' => 'O personagem deve começar no lado esquerdo do palco, ir até o centro, subir e depois voltar ao ponto de partida, sempre deslizando.',
            'passos' => [
                'Arraste o ator pelo palco e observe os valores de x e y mudando no painel do ator.',
                'Comece com o evento da bandeira verde e um bloco `vá para x: (-180) y: (0)`, que define o ponto de partida.',
                'Use `deslize por (1) segundos até x: (0) y: (0)` para ir até o centro.',
                'Use outro `deslize` até x: 0 e y: 120 para subir.',
                'Termine com um `deslize` de volta a x: -180 e y: 0.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
vá para x: (-180) y: (0)
diga [Vamos passear!] por (1) segundos
deslize por (1) segundos até x: (0) y: (0)
deslize por (1) segundos até x: (0) y: (120)
deslize por (1) segundos até x: (-180) y: (0)
diga [Voltei!] por (1) segundos',
            'resultado' => 'O personagem aparece à esquerda, desliza até o centro, sobe, volta ao ponto inicial e diz “Voltei!”. A cada clique na bandeira, ele recomeça do mesmo lugar.',
            'dica' => 'Sem o `vá para` no início, o personagem começa de onde parou da última vez. Retire o bloco de propósito e discuta o “bug” com a turma.',
        ],
        [
            'titulo' => 'Dança com repetição',
            'objetivo' => 'Usar o bloco de repetição no lugar de blocos copiados.',
            'enunciado' => 'Faça o personagem dançar: trocar de fantasia 8 vezes, com uma pequena pausa, mudando de cor a cada passo. No fim, ele volta à cor normal.',
            'passos' => [
                'Escolha um ator com duas ou mais fantasias (veja a aba **Fantasias**).',
                'Monte primeiro a versão “longa”: `próxima fantasia` e `espere (0.3) segundos`. Repare que seria preciso copiar esse par 8 vezes.',
                'Agora pegue `repita (8) vezes` (categoria **Controle**) e coloque o par de blocos dentro dele.',
                'Dentro da repetição, acrescente `adicione (25) ao efeito [cor]`.',
                'Depois da repetição (fora dela), coloque `remova os efeitos gráficos`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
diga [Olha a minha dança!] por (1) segundos
repita (8) vezes
    próxima fantasia
    adicione (25) ao efeito [cor]
    espere (0.3) segundos
fim
remova os efeitos gráficos',
            'resultado' => 'O personagem alterna as fantasias e muda de cor 8 vezes (cerca de 2,4 segundos de dança) e depois volta à aparência original.',
            'dica' => 'Pergunte: “e se eu quiser que ele dance 20 vezes?”. Com a repetição, basta trocar um número; na versão longa, seria preciso copiar mais 12 pares de blocos.',
        ],
        [
            'titulo' => 'Controle pelo teclado',
            'objetivo' => 'Usar eventos de teclado para criar interação.',
            'enunciado' => 'O personagem deve andar para a direita e para a esquerda com as setas do teclado e pular com a barra de espaço.',
            'passos' => [
                'Crie um conjunto de blocos para a bandeira verde que posiciona o personagem embaixo, no centro, e define o estilo de rotação “esquerda-direita” (assim ele não fica de cabeça para baixo ao virar).',
                'Use um evento para cada tecla: `quando a tecla [seta para a direita] for pressionada`, `quando a tecla [seta para a esquerda] for pressionada` e `quando a tecla [espaço] for pressionada`.',
                'Para andar, use `adicione (10) a x` (direita) e `adicione (-10) a x` (esquerda), virando o personagem para o lado certo com `aponte para a direção`.',
                'Para o pulo, suba com `adicione (60) a y`, espere um pouco e desça com `adicione (-60) a y`.',
                'Teste cada tecla separadamente.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
mude o estilo de rotação para [esquerda-direita]
vá para x: (0) y: (-100)

quando a tecla [seta para a direita] for pressionada
aponte para a direção (90)
adicione (10) a x

quando a tecla [seta para a esquerda] for pressionada
aponte para a direção (-90)
adicione (-10) a x

quando a tecla [espaço] for pressionada
adicione (60) a y
espere (0.3) segundos
adicione (-60) a y',
            'resultado' => 'As setas movem o personagem 10 passos para cada lado, sempre virado para onde está indo, e a barra de espaço faz um pulo curto, voltando à mesma altura.',
            'dica' => 'Mostre que vários conjuntos de blocos podem existir no mesmo ator, cada um com o seu evento. Cada tecla “acorda” só o seu conjunto.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'Clico na bandeira e nada acontece.',
            'causa' => 'Os blocos não estão encaixados no evento `quando a bandeira verde for clicada`, ou o código foi montado em outro ator.',
            'ajuda' => 'Peça para o aluno arrastar o bloco do evento: se o conjunto todo não se move junto, algum bloco está solto. Confira também se o ator selecionado é o mesmo do código.',
        ],
        [
            'erro' => 'As falas aparecem todas ao mesmo tempo ou somem rápido demais.',
            'causa' => 'Usou `diga` sem tempo, ou montou várias pilhas com o mesmo evento, que rodam ao mesmo tempo.',
            'ajuda' => 'Troque por `diga [...] por (2) segundos` e mantenha todas as falas em uma única pilha de blocos.',
        ],
        [
            'erro' => 'O personagem começa em um lugar diferente a cada vez.',
            'causa' => 'Falta definir a posição inicial: o programa continua de onde o personagem parou.',
            'ajuda' => 'Coloque `vá para x: () y: ()` logo depois do evento. Explique que todo programa precisa “arrumar a casa” no começo.',
        ],
        [
            'erro' => 'O personagem fica de cabeça para baixo ao ir para a esquerda.',
            'causa' => 'O estilo de rotação está em “girar em todas as direções”.',
            'ajuda' => 'Use `mude o estilo de rotação para [esquerda-direita]` no início do programa.',
        ],
        [
            'erro' => 'O aluno copia o mesmo bloco muitas vezes.',
            'causa' => 'Ainda não enxergou o padrão que se repete.',
            'ajuda' => 'Peça que leia o código em voz alta e conte quantas vezes o mesmo trecho aparece. Esse trecho vai para dentro do `repita`.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Projete a cena pronta da atividade 3 e apresente o objetivo: “hoje vamos fazer o computador seguir as nossas instruções”.'],
        ['tempo' => '5–15 min', 'etapa' => 'Atividade desplugada: robô humano', 'descricao' => 'Um aluno faz o papel de “robô” e só obedece a comandos exatos (“dê 2 passos”, “vire à direita”). A turma escreve no quadro o algoritmo para o robô chegar até a porta. Discuta o que acontece quando um passo falta ou está fora de ordem.'],
        ['tempo' => '15–30 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 junto com a turma, projetando a tela. Cada aluno personaliza as falas e o cenário.'],
        ['tempo' => '30–42 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a atividade 3 (dança com repetição). Quem terminar tenta a atividade 4 (teclado). Circule pela sala com a tabela de erros comuns em mãos.'],
        ['tempo' => '42–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Duas ou três duplas mostram o projeto. Pergunte: “qual bloco faz o programa começar?” e “por que usamos o repita?”. Registre as respostas no quadro.'],
    ],

    'roteiro' => [
        'titulo' => '6º ano, 1º bimestre: primeiras animações com blocos',
        'duracao' => '10 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o vídeo: vamos resolver juntos as atividades do 1º bimestre do 6º ano, as primeiras animações com blocos. Não é preciso saber programar: tudo será feito passo a passo.', 'tela' => 'Logotipo da CAPELA e título do vídeo; depois, a cena animada pronta rodando.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Explicar algoritmo com a analogia da receita e mostrar que o computador segue a ordem exata dos blocos.', 'tela' => 'Slide com uma receita fora de ordem e, ao lado, os mesmos passos em blocos.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Montar a apresentação do personagem (atividade 1), comentando cada bloco e o papel do evento.', 'tela' => 'StartLab em tela cheia, com zoom na área de blocos; destacar com o cursor o bloco do evento.'],
            ['tempo' => '04:00–06:00', 'parte' => 'Demonstração 2', 'fala' => 'Fazer o passeio pelo palco (atividade 2). Arrastar o ator e mostrar os valores de x e y mudando.', 'tela' => 'Palco com um cenário de grade de coordenadas e o painel de posição do ator visível.'],
            ['tempo' => '06:00–08:00', 'parte' => 'Demonstração 3 e erro comum', 'fala' => 'Construir a dança copiando blocos e depois com `repita`. Retirar de propósito o `vá para` da atividade 2 e mostrar o bug e a correção.', 'tela' => 'Comparação lado a lado: versão longa e versão com repetição.'],
            ['tempo' => '08:00–09:20', 'parte' => 'Dicas para a sala', 'fala' => 'Sugerir a atividade do robô humano e comentar dois erros comuns da tabela deste guia.', 'tela' => 'Página do guia no site da CAPELA, na seção “Erros comuns”.'],
            ['tempo' => '09:20–10:00', 'parte' => 'Fechamento', 'fala' => 'Resumir: evento, sequência, coordenadas e repetição. Indicar onde baixar o guia em PDF e como falar com a equipe.', 'tela' => 'Tela final com o endereço da página de materiais e o contato da CAPELA.'],
        ],
    ],
];
