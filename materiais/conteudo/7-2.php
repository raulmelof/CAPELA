<?php
// Guia de apoio: 7º ano, 2º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Jogo de coleta: pontos, fases e mensagens entre atores',
    'resumo' => 'Depois do labirinto, a turma cria um jogo com vários atores que conversam entre si: objetos caem do céu, o jogador coleta com uma cesta, ganha pontos e muda de fase. Entram em cena as mensagens, os números aleatórios e as condições combinadas.',
    'ambiente' => 'StartLab (blocos no estilo Scratch)',
    'unidade' => 'Continuação da trilha de jogos em blocos do 7º ano: variáveis compartilhadas, mensagens (`transmita` / `quando eu receber`) e aleatoriedade.',
    'base' => 'Progressão da trilha de lógica para jogos do 7º ano a partir da unidade “missão labirinto” (1º bimestre de 2025) e de projetos de jogos em turmas públicas de professores da rede no Scratch. A distribuição exata por bimestre em 2026 não pôde ser confirmada.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade e o projeto do 2º bimestre do 7º ano',

    'visao_geral' => [
        'plataforma' => 'Os alunos seguem as aulas da Start e montam, no StartLab, um jogo com três partes que trabalham juntas: o palco (regras gerais), o objeto que cai e a cesta do jogador. As aulas mostram como um ator avisa os outros que algo aconteceu.',
        'conceitos' => [
            'Vários atores com códigos próprios',
            'Variáveis “para todos os atores” (pontos, velocidade)',
            'Números aleatórios para variar o jogo',
            'Mensagens: `transmita` e `quando eu receber`',
            'Esperar uma condição: `espere até que <>`',
            'Condições combinadas com `e` / `ou`',
        ],
        'projeto' => 'Um **jogo de coleta com fases**: frutas caem em posições aleatórias, o jogador as apanha com uma cesta e, ao chegar a 10 pontos, o jogo passa para a fase 2, mais rápida. O jogo termina quando três frutas caem no chão ou o tempo acaba.',
    ],

    'conceitos' => [
        [
            'nome' => 'Atores e palco',
            'explicacao' => 'Cada ator tem o seu próprio código. O palco também pode ter código, e é um bom lugar para as regras gerais do jogo (preparar variáveis, trocar de fase, controlar o tempo).',
            'analogia' => 'Numa peça de teatro, cada ator decora as suas falas, e o diretor (palco) cuida da troca de cenário.',
        ],
        [
            'nome' => 'Mensagens',
            'explicacao' => '`transmita [mensagem]` envia um aviso para todos os atores; quem tiver `quando eu receber [mensagem]` reage. Assim um ator faz outro agir sem que um mexa no código do outro.',
            'analogia' => 'O aviso no alto-falante da escola: “turma do 7º A, dirigir-se à quadra”. Só quem é do 7º A se levanta.',
        ],
        [
            'nome' => 'Número aleatório',
            'explicacao' => '`número aleatório entre (1) e (10)` sorteia um número diferente a cada vez. Deixa o jogo imprevisível: a fruta cai cada hora em um lugar.',
            'analogia' => 'Jogar um dado ou tirar um papel de um saquinho no amigo secreto.',
        ],
        [
            'nome' => 'Esperar até que',
            'explicacao' => '`espere até que <>` pausa aquele conjunto de blocos até a condição ficar verdadeira. É útil para “quando os pontos chegarem a 10, faça algo uma única vez”.',
            'analogia' => 'Esperar o semáforo ficar verde para atravessar: você fica parado até a condição acontecer.',
        ],
        [
            'nome' => 'Condições combinadas (e / ou)',
            'explicacao' => 'Com `<> e <>`, as duas condições precisam ser verdadeiras. Com `<> ou <>`, basta uma delas. O jogo termina se três frutas caírem **ou** o tempo acabar.',
            'analogia' => '“Só entra no cinema quem tem ingresso **e** é maior de 12 anos.” × “Ganha desconto quem é estudante **ou** idoso.”',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'A fruta que cai do céu',
            'objetivo' => 'Usar número aleatório e posição para criar um objeto em queda contínua.',
            'enunciado' => 'Uma maçã aparece no alto do palco em uma posição horizontal sorteada, cai até o chão e volta para o alto em outra posição, sem parar.',
            'passos' => [
                'Adicione um ator “Maçã” (ou outra fruta) e diminua o seu tamanho, se precisar.',
                'Comece posicionando a fruta no alto: `vá para x: (número aleatório entre (-220) e (220)) y: (170)`.',
                'Dentro de um `sempre`, faça a fruta descer com `adicione (-4) a y`.',
                'Ainda dentro do `sempre`, teste se ela passou do chão com `se <(posição y) < (-170)> então` e, nesse caso, mande-a de volta para o alto em um x sorteado.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => '(no ator Maçã)
quando a bandeira verde for clicada
vá para x: (número aleatório entre (-220) e (220)) y: (170)
sempre
    adicione (-4) a y
    se <(posição y) < (-170)> então
        vá para x: (número aleatório entre (-220) e (220)) y: (170)
    fim
fim',
            'resultado' => 'A maçã cai sem parar e, a cada volta, reaparece no alto em uma posição horizontal diferente.',
            'dica' => 'Peça que a turma mude o `-4` para `-10` e observe. Esse número é a velocidade, e logo vai virar uma variável.',
        ],
        [
            'titulo' => 'Cesta e pontuação',
            'objetivo' => 'Controlar um ator pelo teclado e contar pontos com uma variável compartilhada.',
            'enunciado' => 'Uma cesta anda na parte de baixo do palco com as setas. Cada maçã apanhada vale 1 ponto e volta para o alto.',
            'passos' => [
                'Crie as variáveis `pontos` e `velocidade` marcando “para todos os atores”.',
                'No **Palco**, prepare o jogo: `mude [pontos] para (0)` e `mude [velocidade] para (4)`.',
                'Na **Cesta**, posicione embaixo e use `sempre` com dois `se` para as setas da esquerda e da direita.',
                'Na **Maçã**, troque `adicione (-4) a y` por `adicione ((0) - (velocidade)) a y` e acrescente o teste de toque na cesta.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => '(no Palco)
quando a bandeira verde for clicada
mude [pontos] para (0)
mude [velocidade] para (4)

(no ator Cesta)
quando a bandeira verde for clicada
vá para x: (0) y: (-150)
sempre
    se <tecla [seta para a direita] pressionada?> então
        adicione (8) a x
    fim
    se <tecla [seta para a esquerda] pressionada?> então
        adicione (-8) a x
    fim
fim

(no ator Maçã, dentro do sempre)
    adicione ((0) - (velocidade)) a y
    se <tocando em [Cesta]?> então
        adicione (1) a [pontos]
        vá para x: (número aleatório entre (-220) e (220)) y: (170)
    fim',
            'resultado' => 'A cesta se move para os lados; cada maçã apanhada soma 1 ponto no mostrador e reaparece no alto.',
            'dica' => 'Explique a diferença entre variável “para todos os atores” (a maçã e o palco enxergam `pontos`) e “apenas para este ator”. Se a maçã não consegue usar a variável, ela foi criada do jeito errado.',
        ],
        [
            'titulo' => 'Fase 2 com mensagem',
            'objetivo' => 'Usar `espere até que`, `transmita` e `quando eu receber`.',
            'enunciado' => 'Ao chegar a 10 pontos, o jogo avisa “Fase 2!”, troca o cenário e as maçãs passam a cair mais rápido.',
            'passos' => [
                'Crie um segundo cenário no palco (por exemplo, com cores de fim de tarde) e dê nomes aos dois: “Fase 1” e “Fase 2”.',
                'No palco, complete o conjunto da bandeira verde: depois de zerar as variáveis, escolha o cenário “Fase 1”, espere os pontos chegarem a 10 e então `transmita [fase 2]`. Deixar tudo no mesmo conjunto garante que os pontos sejam zerados antes da espera.',
                'Ainda no palco, `quando eu receber [fase 2]`, troque o cenário e aumente a `velocidade`.',
                'Na cesta, `quando eu receber [fase 2]`, faça o anúncio.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => '(no Palco: o conjunto da bandeira verde fica assim)
quando a bandeira verde for clicada
mude [pontos] para (0)
mude [velocidade] para (4)
mude para o cenário [Fase 1]
espere até que <(pontos) = (10)>
transmita [fase 2]

quando eu receber [fase 2]
mude para o cenário [Fase 2]
mude [velocidade] para (7)

(no ator Cesta)
quando eu receber [fase 2]
diga [Fase 2!] por (2) segundos',
            'resultado' => 'No 10º ponto, a cesta anuncia “Fase 2!”, o cenário muda e as maçãs caem visivelmente mais rápido.',
            'dica' => 'Pergunte por que não colocar o teste `pontos = 10` dentro do `sempre` da maçã. Resposta: a mensagem poderia ser enviada várias vezes. O `espere até que` garante que ela vai uma vez só.',
        ],
        [
            'titulo' => 'Fim de jogo com “ou”',
            'objetivo' => 'Combinar duas condições de derrota com o operador `ou`.',
            'enunciado' => 'O jogo termina quando três maçãs caírem no chão **ou** quando passar 1 minuto. A cesta mostra a pontuação final.',
            'passos' => [
                'Crie a variável `perdidas` (para todos os atores) e zere-a no palco junto com as outras; acrescente `zere o cronômetro`.',
                'Na maçã, dentro do `se` que testa o chão, acrescente `adicione (1) a [perdidas]` antes de mandá-la para o alto.',
                'No palco, crie mais um conjunto: espere até que três tenham caído **ou** o cronômetro passe de 60, e então `transmita [fim de jogo]`.',
                'Na cesta, ao receber `fim de jogo`, diga a pontuação e pare tudo.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => '(no ator Maçã, dentro do sempre)
    se <(posição y) < (-170)> então
        adicione (1) a [perdidas]
        vá para x: (número aleatório entre (-220) e (220)) y: (170)
    fim

(no Palco)
quando a bandeira verde for clicada
mude [perdidas] para (0)
zere o cronômetro
espere até que <<(perdidas) = (3)> ou <(cronômetro) > (60)>>
transmita [fim de jogo]

(no ator Cesta)
quando eu receber [fim de jogo]
diga (junte [Fim de jogo! Pontos: ] (pontos)) por (3) segundos
pare [todos]',
            'resultado' => 'O jogo acaba na terceira maçã perdida ou depois de 60 segundos, o que acontecer primeiro, e a cesta mostra, por exemplo, “Fim de jogo! Pontos: 12”.',
            'dica' => 'Teste as duas formas de perder com a turma. Depois, desafie: “como seria se o jogo só acabasse quando as duas coisas acontecessem?” (trocar `ou` por `e`).',
        ],
    ],

    'erros' => [
        [
            'erro' => 'A maçã não soma pontos ao tocar a cesta.',
            'causa' => 'O nome no bloco `tocando em [ ]?` não é o do ator certo, ou a variável foi criada “apenas para este ator” em outro ator.',
            'ajuda' => 'Confira o menu do bloco `tocando em` e recrie a variável como “para todos os atores”.',
        ],
        [
            'erro' => 'A fase 2 começa várias vezes ou nunca começa.',
            'causa' => 'O teste está dentro de um `sempre` (repete a mensagem) ou os pontos pularam o 10 (por exemplo, contando de 2 em 2).',
            'ajuda' => 'Use `espere até que` fora do `sempre`. Se a pontuação pode pular valores, troque `=` por `>`: `pontos > 9`.',
        ],
        [
            'erro' => 'A velocidade não muda na fase 2.',
            'causa' => 'A maçã ainda usa o número fixo (`-4`) em vez da variável `velocidade`.',
            'ajuda' => 'Mostre que a mudança precisa estar no bloco que move a maçã: `adicione ((0) - (velocidade)) a y`.',
        ],
        [
            'erro' => 'O jogo começa com pontos ou maçãs perdidas da partida anterior.',
            'causa' => 'Alguma variável não foi zerada quando a bandeira é clicada.',
            'ajuda' => 'Concentre todos os valores iniciais no palco, em um único conjunto de blocos.',
        ],
        [
            'erro' => 'A mensagem é enviada, mas ninguém reage.',
            'causa' => 'O nome da mensagem no `quando eu receber` é diferente (por exemplo, “fase2” e “fase 2”).',
            'ajuda' => 'Escolha a mensagem no menu do bloco em vez de digitar de novo.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Projete o jogo pronto e peça a um aluno que jogue até a fase 2. Objetivo: “hoje os atores vão conversar entre si”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: o alto-falante', 'descricao' => 'Distribua papéis (palco, maçã, cesta). O “palco” anuncia mensagens (“fase 2!”, “fim de jogo!”) e cada papel reage de acordo com um cartão de instruções.'],
        ['tempo' => '12–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 com a turma, criando as variáveis “para todos os atores”.'],
        ['tempo' => '27–43 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a atividade 3 (fase 2) e depois a 4 (fim de jogo). Variação para quem terminar: uma fruta “podre” que tira pontos.'],
        ['tempo' => '43–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Pergunte: “quem envia e quem recebe a mensagem de fase 2?” e “qual a diferença entre e e ou?”.'],
    ],

    'roteiro' => [
        'titulo' => '7º ano, 2º bimestre: jogo de coleta com fases',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o jogo de coleta e dizer que hoje os atores vão conversar entre si por mensagens.', 'tela' => 'Título e uma partida rápida chegando à fase 2.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Explicar mensagens (alto-falante da escola) e número aleatório (dado).', 'tela' => 'Slide com o palco, a maçã e a cesta ligados por setas de mensagem.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Programar a maçã que cai em posições sorteadas (atividade 1).', 'tela' => 'Código da maçã e o palco lado a lado.'],
            ['tempo' => '04:00–06:30', 'parte' => 'Demonstração 2', 'fala' => 'Criar as variáveis compartilhadas, a cesta e a pontuação (atividade 2).', 'tela' => 'Janela de criação de variável com a opção “para todos os atores” destacada.'],
            ['tempo' => '06:30–08:30', 'parte' => 'Demonstração 3', 'fala' => 'Montar a fase 2 com `espere até que` e mensagens (atividade 3).', 'tela' => 'Código do palco e da cesta; troca de cenário acontecendo.'],
            ['tempo' => '08:30–10:30', 'parte' => 'Demonstração 4', 'fala' => 'Programar o fim de jogo com `ou` e testar as duas formas de perder (atividade 4).', 'tela' => 'Mostradores de `perdidas` e do cronômetro visíveis.'],
            ['tempo' => '10:30–11:20', 'parte' => 'Erros comuns', 'fala' => 'Mostrar a mensagem com nome diferente e a variável criada só para um ator.', 'tela' => 'Versão com o bug e a correção.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir os conceitos e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
