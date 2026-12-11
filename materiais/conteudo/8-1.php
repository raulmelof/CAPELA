<?php
// Guia de apoio: 8º ano, 1º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Listas: lógica e magia na programação',
    'resumo' => 'O 8º ano aprende a guardar muitos valores em uma única estrutura, a lista. Com o tema da magia, o personagem tem um livro de feitiços que pode ser sorteado, ampliado e lido do começo ao fim.',
    'ambiente' => 'StartLab (blocos no estilo Scratch)',
    'unidade' => '“Listas: lógica e magia na programação”.',
    'base' => 'Unidade “Listas” indicada para a avaliação bimestral do 8º ano no 1º bimestre de 2025 (comunicado da SEDUC-SP sobre a avaliação de unidade da Start by Alura), com o tema “lógica e magia na programação”. Usamos a sequência mais recente encontrada (2025); a de 2026 não está disponível publicamente.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade do 1º bimestre do 8º ano',

    'visao_geral' => [
        'plataforma' => 'Na Start, os alunos criam listas no StartLab, adicionam e removem itens, sorteiam elementos e percorrem a lista item por item. As aulas usam o tema de magia (feitiços, poções, ingredientes) para dar sentido às operações com listas.',
        'conceitos' => [
            'O que é uma lista e por que usar',
            'Posição (índice) de um item: no Scratch, começa em 1',
            'Adicionar, apagar e substituir itens',
            '`tamanho de [lista]` e item sorteado',
            '`[lista] contém [ ]?` para evitar repetidos',
            'Percorrer a lista com um contador',
        ],
        'projeto' => 'Um **livro de feitiços interativo**: o mago sorteia feitiços, aprende novos sem repetir os que já conhece, lê o livro inteiro em ordem e prepara poções com ingredientes que vão sendo gastos.',
    ],

    'conceitos' => [
        [
            'nome' => 'Lista',
            'explicacao' => 'Uma lista guarda vários valores em ordem, sob um único nome. Em vez de criar `feitiço1`, `feitiço2`, `feitiço3`…, criamos uma lista `feitiços` que pode crescer e diminuir.',
            'analogia' => 'A lista de compras na porta da geladeira: um papel só, com vários itens, e você pode riscar ou acrescentar.',
        ],
        [
            'nome' => 'Posição (índice)',
            'explicacao' => 'Cada item tem uma posição: 1, 2, 3… O bloco `item (2) de [feitiços]` pega o segundo item. No Scratch e no StartLab a contagem começa em 1 (em JavaScript e Python, começa em 0).',
            'analogia' => 'A numeração das cadeiras na fila do banco: “senha 3” é sempre a terceira pessoa a ser chamada.',
        ],
        [
            'nome' => 'Tamanho',
            'explicacao' => '`tamanho de [lista]` diz quantos itens existem agora. É usado para sortear um item qualquer e para saber quando a lista terminou.',
            'analogia' => 'Contar quantos alunos estão na chamada do dia: o número muda conforme quem veio.',
        ],
        [
            'nome' => 'Contém',
            'explicacao' => '`[lista] contém [coisa]?` responde verdadeiro ou falso. Serve para não adicionar um item repetido ou para verificar se algo existe.',
            'analogia' => 'Conferir se o seu nome está na lista de convidados antes de entrar na festa.',
        ],
        [
            'nome' => 'Percorrer a lista',
            'explicacao' => 'Para fazer algo com cada item, usamos uma variável contador (`i`) que começa em 1 e aumenta de 1 em 1 dentro de um `repita (tamanho de [lista]) vezes`.',
            'analogia' => 'O professor fazendo a chamada: começa no número 1 e vai até o último da lista, um de cada vez.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'O grimório e o feitiço sorteado',
            'objetivo' => 'Criar uma lista, preenchê-la e sortear um item.',
            'enunciado' => 'O mago tem um livro com quatro feitiços. Ao clicar nele, ele sorteia e anuncia um feitiço do livro.',
            'passos' => [
                'Em **Variáveis**, clique em “Criar uma lista” e dê o nome `feitiços`.',
                'Na bandeira verde, esvazie a lista com `apague todos os itens de [feitiços]` (evita itens duplicados quando o programa roda de novo).',
                'Use quatro blocos `adicione [...] a [feitiços]` com nomes de feitiços inventados pela turma.',
                'Em `quando este ator for clicado`, sorteie a posição com `número aleatório entre (1) e (tamanho de [feitiços])` e use-a no bloco `item ( ) de [feitiços]`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
apague todos os itens de [feitiços]
adicione [Faísca de luz] a [feitiços]
adicione [Escudo de bolhas] a [feitiços]
adicione [Chuva de estrelas] a [feitiços]
adicione [Voo da pena] a [feitiços]
diga (junte [Meu livro tem ] (junte (tamanho de [feitiços]) [ feitiços.])) por (2) segundos

quando este ator for clicado
diga (junte [Feitiço sorteado: ] (item (número aleatório entre (1) e (tamanho de [feitiços])) de [feitiços])) por (2) segundos',
            'resultado' => 'Ao clicar na bandeira, o mago diz “Meu livro tem 4 feitiços.” e a lista aparece no palco. Cada clique no mago anuncia um dos quatro feitiços, escolhido ao acaso.',
            'dica' => 'Deixe o mostrador da lista visível no palco: a turma vê os itens e as posições (1, 2, 3, 4), o que ajuda muito a entender o índice.',
        ],
        [
            'titulo' => 'Aprendendo um feitiço novo (sem repetir)',
            'objetivo' => 'Adicionar itens digitados pelo usuário e usar `contém`.',
            'enunciado' => 'Ao apertar a tecla N, o mago pergunta o nome de um feitiço novo. Se ele já estiver no livro, o mago avisa; senão, acrescenta e comemora.',
            'passos' => [
                'Use o evento `quando a tecla [n] for pressionada`.',
                'Pergunte o nome do feitiço com `pergunte [...] e espere`.',
                'Use `se <[feitiços] contém (resposta)?> então… senão`.',
                'No “então”, avise que já conhece; no “senão”, `adicione (resposta) a [feitiços]` e diga o novo tamanho do livro.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a tecla [n] for pressionada
pergunte [Qual feitiço devo aprender?] e espere
se <[feitiços] contém (resposta)?> então
    diga [Esse eu já conheço!] por (2) segundos
senão
    adicione (resposta) a [feitiços]
    diga (junte [Aprendi! Agora são ] (junte (tamanho de [feitiços]) [ feitiços.])) por (2) segundos
fim',
            'resultado' => 'Um nome novo aparece no fim da lista no palco e o mago diz o novo total. Repetir um nome existente mostra “Esse eu já conheço!” e a lista não muda.',
            'dica' => 'Teste com “faísca de luz” em minúsculas: o `contém` do Scratch não diferencia maiúsculas de minúsculas, então o mago reconhece o feitiço.',
        ],
        [
            'titulo' => 'Lendo o livro inteiro',
            'objetivo' => 'Percorrer a lista com uma variável contador.',
            'enunciado' => 'Ao apertar a tecla L, o mago lê todos os feitiços do livro, em ordem, numerados.',
            'passos' => [
                'Crie a variável `i` (o contador).',
                'Comece com `mude [i] para (1)`.',
                'Use `repita (tamanho de [feitiços]) vezes`: assim o laço se ajusta sozinho se o livro crescer.',
                'Dentro do laço, diga o número e o item da posição `i`, e depois `adicione (1) a [i]`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a tecla [l] for pressionada
mude [i] para (1)
repita (tamanho de [feitiços]) vezes
    diga (junte (i) (junte [. ] (item (i) de [feitiços]))) por (1.5) segundos
    adicione (1) a [i]
fim
diga [Fim do livro!] por (1) segundos',
            'resultado' => 'O mago diz “1. Faísca de luz”, “2. Escudo de bolhas” e assim por diante, incluindo os feitiços aprendidos na atividade 2, e termina com “Fim do livro!”.',
            'dica' => 'Peça que um aluno “seja o computador”: escreva a lista no quadro e anote o valor de `i` a cada volta. Essa simulação no papel resolve a maior parte das dúvidas sobre contadores.',
        ],
        [
            'titulo' => 'Poção misteriosa: ingredientes que acabam',
            'objetivo' => 'Sortear uma posição, usá-la e apagar o item da lista.',
            'enunciado' => 'O mago tem uma lista de ingredientes. Cada vez que a tecla P é apertada, ele sorteia um ingrediente, prepara a poção e gasta aquele ingrediente. Quando a lista ficar vazia, ele avisa.',
            'passos' => [
                'Crie a lista `ingredientes` e a variável `sorteio`; preencha a lista na bandeira verde (sempre esvaziando antes).',
                'Em `quando a tecla [p] for pressionada`, verifique primeiro se a lista está vazia: `se <(tamanho de [ingredientes]) = (0)> então`.',
                'Se não estiver vazia, guarde a posição sorteada na variável `sorteio`: ela será usada duas vezes (para dizer e para apagar).',
                'Diga o nome da poção e, por último, `apague (sorteio) de [ingredientes]`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
apague todos os itens de [ingredientes]
adicione [lágrima de dragão] a [ingredientes]
adicione [pó de cometa] a [ingredientes]
adicione [folha de hortelã] a [ingredientes]
adicione [gota de orvalho] a [ingredientes]

quando a tecla [p] for pressionada
se <(tamanho de [ingredientes]) = (0)> então
    diga [Acabaram os ingredientes!] por (2) segundos
senão
    mude [sorteio] para (número aleatório entre (1) e (tamanho de [ingredientes]))
    diga (junte [Poção de ] (item (sorteio) de [ingredientes])) por (2) segundos
    apague (sorteio) de [ingredientes]
fim',
            'resultado' => 'Cada P prepara uma poção com um ingrediente diferente, que some da lista no palco. Depois de quatro poções, o mago avisa que os ingredientes acabaram.',
            'dica' => 'Pergunte: “por que guardar o sorteio em uma variável?”. Se sortearmos duas vezes (uma para dizer e outra para apagar), o ingrediente apagado pode não ser o mesmo que foi anunciado.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'A lista fica com itens repetidos cada vez que clico na bandeira.',
            'causa' => 'A lista não é esvaziada antes de ser preenchida, então os itens se acumulam a cada execução.',
            'ajuda' => 'Coloque `apague todos os itens de [lista]` logo depois do evento da bandeira verde.',
        ],
        [
            'erro' => 'O sorteio às vezes devolve um item em branco.',
            'causa' => 'O número aleatório vai além do tamanho da lista (por exemplo, “entre 1 e 10” numa lista de 4 itens) ou começa em 0.',
            'ajuda' => 'Use sempre `número aleatório entre (1) e (tamanho de [lista])`.',
        ],
        [
            'erro' => 'Na leitura do livro, aparece sempre o mesmo item.',
            'causa' => 'O contador `i` não aumenta dentro do laço, ou o bloco `item` usa um número fixo em vez de `i`.',
            'ajuda' => 'Faça a simulação no quadro anotando o valor de `i` a cada volta.',
        ],
        [
            'erro' => 'A turma confunde lista com variável.',
            'causa' => 'Os dois ficam na mesma categoria e aparecem como mostradores no palco.',
            'ajuda' => 'Compare: a variável é uma caixinha com um valor; a lista é uma gaveta com várias caixinhas numeradas.',
        ],
        [
            'erro' => 'O ingrediente anunciado não é o que sumiu da lista.',
            'causa' => 'Foram feitos dois sorteios diferentes: um para dizer e outro para apagar.',
            'ajuda' => 'Guarde o sorteio em uma variável e use a mesma variável nos dois blocos.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Mostre o mago sorteando feitiços. Objetivo: “hoje vamos guardar muitas informações em um só lugar”.'],
        ['tempo' => '5–13 min', 'etapa' => 'Desplugada: a gaveta numerada', 'descricao' => 'Escreva uma lista de 5 itens no quadro, numerada. Peça aos alunos: “qual é o item 3?”, “quantos itens há?”, “apague o item 2: o que acontece com a numeração?”. Mostre que os itens de baixo sobem uma posição.'],
        ['tempo' => '13–28 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 com a turma, com a lista visível no palco.'],
        ['tempo' => '28–43 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a atividade 3 (percorrer) e a 4 (poções). Quem terminar cria uma segunda lista, de efeitos (“brilhante”, “gelada”…), e junta os dois sorteios no nome da poção.'],
        ['tempo' => '43–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Pergunte: “o que acontece com as posições quando apagamos um item?” e “para que serve o contador `i`?”.'],
    ],

    'roteiro' => [
        'titulo' => '8º ano, 1º bimestre: listas e o livro de feitiços',
        'duracao' => '11 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o tema das listas com o livro de feitiços e mostrar o projeto funcionando.', 'tela' => 'Título e o mago sorteando feitiços, com a lista visível no palco.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Explicar lista (lista de compras) e posição (senha do banco), destacando que no Scratch começa em 1.', 'tela' => 'Slide com uma lista numerada e as setas “item 1”, “item 2”…'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Criar a lista, preencher e sortear um feitiço (atividade 1).', 'tela' => 'StartLab: janela “Criar uma lista” e o mostrador da lista no palco.'],
            ['tempo' => '04:00–05:40', 'parte' => 'Demonstração 2', 'fala' => 'Aprender um feitiço novo com `contém` (atividade 2), testando um nome repetido.', 'tela' => 'Caixa de pergunta no palco e a lista crescendo.'],
            ['tempo' => '05:40–07:40', 'parte' => 'Demonstração 3', 'fala' => 'Percorrer a lista com o contador `i` (atividade 3), mostrando o valor de `i` a cada volta.', 'tela' => 'Mostrador da variável `i` ao lado da lista.'],
            ['tempo' => '07:40–09:40', 'parte' => 'Demonstração 4', 'fala' => 'Preparar poções e apagar ingredientes (atividade 4), explicando por que guardar o sorteio.', 'tela' => 'Lista de ingredientes diminuindo no palco.'],
            ['tempo' => '09:40–10:20', 'parte' => 'Erros comuns', 'fala' => 'Mostrar a lista que acumula itens repetidos e a correção com `apague todos os itens`.', 'tela' => 'Lista com itens duplicados e depois corrigida.'],
            ['tempo' => '10:20–11:00', 'parte' => 'Fechamento', 'fala' => 'Resumir: lista, posição, tamanho, contém e contador. Indicar o guia em PDF.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
