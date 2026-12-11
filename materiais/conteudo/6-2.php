<?php
// Guia de apoio: 6º ano, 2º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Perguntas, respostas e decisões: jogos de adivinhação',
    'resumo' => 'No segundo bimestre, os programas passam a conversar com quem joga: o personagem faz perguntas, guarda informações em variáveis e decide o que fazer com blocos “se… então… senão”.',
    'ambiente' => 'StartLab (blocos no estilo Scratch)',
    'unidade' => 'Continuação da trilha de lógica de programação em blocos do 6º ano: entrada de dados (`pergunte e espere`), variáveis e condicionais.',
    'base' => 'Progressão da trilha de lógica do 6º ano observada em materiais públicos de 2025 (unidade “Lógica de programação: exploração criativa” no 1º bimestre e projetos de jogos de adivinhação, como “Palavra Secreta”, em turmas públicas de professores da rede no Scratch). A distribuição exata por bimestre em 2026 não pôde ser confirmada.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade e o projeto do 2º bimestre do 6º ano',

    'visao_geral' => [
        'plataforma' => 'Os alunos continuam no StartLab, agora criando programas interativos: o personagem faz perguntas, a pessoa digita a resposta e o programa reage de formas diferentes. As aulas introduzem variáveis para contar pontos e tentativas e terminam com um jogo de adivinhação.',
        'conceitos' => [
            'Entrada de dados: `pergunte [...] e espere` e `resposta`',
            'Condicional: `se <> então` e `se <> então… senão`',
            'Comparações: `=`, `>` e `<`',
            'Variáveis: guardar e atualizar um valor (pontos, tentativas)',
            'Repetição com condição de parada: `repita até que <>`',
            'Números aleatórios',
        ],
        'projeto' => 'Um **jogo de adivinhação**: o personagem “pensa” em um número ou em uma palavra secreta, dá dicas e conta as tentativas até o jogador acertar.',
    ],

    'conceitos' => [
        [
            'nome' => 'Entrada de dados',
            'explicacao' => 'O bloco `pergunte [...] e espere` mostra uma caixa de texto e para o programa até a pessoa digitar e apertar Enter. O que foi digitado fica guardado no bloco `resposta`.',
            'analogia' => 'Um atendente que pergunta “qual o seu nome?” e espera você responder antes de continuar o cadastro.',
        ],
        [
            'nome' => 'Condicional (se… então… senão)',
            'explicacao' => 'Permite que o programa escolha um caminho. Se a condição for verdadeira, executa os blocos de “então”; se for falsa, executa os de “senão”.',
            'analogia' => '“Se estiver chovendo, levo o guarda-chuva; senão, levo o boné.” A decisão depende de uma pergunta de sim ou não.',
        ],
        [
            'nome' => 'Comparação',
            'explicacao' => 'Os blocos verdes `( ) = ( )`, `( ) > ( )` e `( ) < ( )` respondem verdadeiro ou falso. São as condições usadas dentro do `se`.',
            'analogia' => 'Comparar dois preços no mercado: “este é maior que aquele?”. A resposta é sim ou não.',
        ],
        [
            'nome' => 'Variável',
            'explicacao' => 'Um espaço com nome onde o programa guarda um valor que pode mudar, como `pontos` ou `tentativas`. Usamos `mude [pontos] para (0)` para definir e `adicione (1) a [pontos]` para aumentar.',
            'analogia' => 'O placar de um jogo de futebol: tem nome (gols do time A) e o número muda durante a partida.',
        ],
        [
            'nome' => 'Repetir até uma condição',
            'explicacao' => '`repita até que <>` executa os blocos de dentro várias vezes e só para quando a condição fica verdadeira. Serve quando não sabemos de antemão quantas vezes será preciso repetir.',
            'analogia' => 'Mexer o brigadeiro até ele desgrudar da panela: você não sabe quantas voltas vai dar, mas sabe quando parar.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Quiz de uma pergunta',
            'objetivo' => 'Usar `pergunte e espere`, `resposta` e `se… então… senão`.',
            'enunciado' => 'O personagem pergunta “Qual é a capital do Brasil?”. Se a resposta for “Brasília”, ele comemora; senão, diz a resposta certa.',
            'passos' => [
                'Comece com `quando a bandeira verde for clicada`.',
                'Em **Sensores**, encaixe `pergunte [Qual é a capital do Brasil?] e espere`.',
                'Em **Controle**, encaixe `se <> então… senão`.',
                'Em **Operadores**, coloque o bloco `( ) = ( )` dentro do espaço da condição. No lado esquerdo, encaixe `resposta` (de **Sensores**); no direito, digite `Brasília`.',
                'Em “então”, coloque `diga [Acertou!] por (2) segundos`; em “senão”, `diga [Não foi dessa vez: é Brasília.] por (2) segundos`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
pergunte [Qual é a capital do Brasil?] e espere
se <(resposta) = [Brasília]> então
    diga [Acertou!] por (2) segundos
senão
    diga [Não foi dessa vez: é Brasília.] por (2) segundos
fim',
            'resultado' => 'Digitando “Brasília” (ou “brasília”), o personagem diz “Acertou!”. Qualquer outra resposta mostra a resposta correta.',
            'dica' => 'No Scratch, a comparação `=` não diferencia maiúsculas de minúsculas, mas diferencia acentos e espaços extras: “Brasilia” sem acento conta como erro. Vale testar com a turma.',
        ],
        [
            'titulo' => 'Placar com variável',
            'objetivo' => 'Criar uma variável e usá-la como contador de pontos.',
            'enunciado' => 'Faça um quiz com três perguntas. Cada acerto vale 1 ponto e, no final, o personagem diz quantos pontos a pessoa fez.',
            'passos' => [
                'Em **Variáveis**, clique em “Criar uma variável” e dê o nome `pontos`.',
                'Logo depois do evento, use `mude [pontos] para (0)`: todo jogo começa do zero.',
                'Monte três perguntas seguidas, cada uma com o seu `se <> então` (aqui não é preciso o “senão”).',
                'Dentro de cada “então”, coloque `adicione (1) a [pontos]`.',
                'No final, use `junte` (de **Operadores**) para montar a frase com o valor da variável.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
mude [pontos] para (0)
pergunte [Quanto é 7 x 8?] e espere
se <(resposta) = (56)> então
    adicione (1) a [pontos]
fim
pergunte [Quantos lados tem um triângulo?] e espere
se <(resposta) = (3)> então
    adicione (1) a [pontos]
fim
pergunte [Qual planeta é conhecido como planeta vermelho?] e espere
se <(resposta) = [Marte]> então
    adicione (1) a [pontos]
fim
diga (junte [Você fez ] (junte (pontos) [ ponto(s)!])) por (3) segundos',
            'resultado' => 'Ao final, aparece por exemplo “Você fez 2 ponto(s)!”. O contador de `pontos` no palco mostra o valor subindo a cada acerto.',
            'dica' => 'Se a pontuação “continua” da partida anterior, falta o `mude [pontos] para (0)` no início. Mostre isso jogando duas vezes seguidas.',
        ],
        [
            'titulo' => 'Adivinhe o número',
            'objetivo' => 'Combinar número aleatório, repetição com condição e dicas com condicional.',
            'enunciado' => 'O personagem sorteia um número de 1 a 20. O jogador tenta adivinhar; a cada tentativa errada, o personagem diz se o número secreto é maior ou menor.',
            'passos' => [
                'Crie as variáveis `secreto` e `tentativas`.',
                'Use `mude [secreto] para (número aleatório entre (1) e (20))` e `mude [tentativas] para (1)` (o primeiro palpite já conta como tentativa).',
                'Pergunte o primeiro palpite antes da repetição.',
                'Use `repita até que <(resposta) = (secreto)>`. Dentro dela: conte a tentativa, dê a dica (maior ou menor) e pergunte de novo.',
                'Depois da repetição, comemore e diga quantas tentativas foram necessárias.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
mude [secreto] para (número aleatório entre (1) e (20))
mude [tentativas] para (1)
pergunte [Pensei em um número de 1 a 20. Qual é?] e espere
repita até que <(resposta) = (secreto)>
    adicione (1) a [tentativas]
    se <(resposta) < (secreto)> então
        pergunte [É maior! Tente de novo:] e espere
    senão
        pergunte [É menor! Tente de novo:] e espere
    fim
fim
diga (junte [Acertou em ] (junte (tentativas) [ tentativa(s)!])) por (3) segundos',
            'resultado' => 'O jogo dá dicas de “maior” ou “menor” até o acerto e então mostra o total de tentativas, contando o primeiro palpite.',
            'dica' => 'Para testar mais rápido, mostre a variável `secreto` no palco (marque a caixinha ao lado dela) e esconda depois. Isso também ajuda a explicar o que é depurar.',
        ],
        [
            'titulo' => 'Palavra secreta com três chances',
            'objetivo' => 'Usar uma variável de controle e a condição composta `ou`.',
            'enunciado' => 'O personagem guarda um cofre com uma palavra secreta (“girassol”). A pessoa tem 3 chances. Se acertar, o cofre abre; se errar as 3, o cofre trava.',
            'passos' => [
                'Crie a variável `chances` e comece com `mude [chances] para (3)`.',
                'Faça a primeira pergunta antes da repetição.',
                'A repetição para quando a pessoa acerta **ou** quando as chances acabam: use `repita até que <<(resposta) = [girassol]> ou <(chances) = (1)>>`.',
                'Dentro da repetição, diminua uma chance e pergunte de novo, mostrando quantas restam.',
                'Depois da repetição, use `se… então… senão` para decidir se o cofre abriu ou travou.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
mude [chances] para (3)
pergunte [Qual é a palavra secreta?] e espere
repita até que <<(resposta) = [girassol]> ou <(chances) = (1)>>
    adicione (-1) a [chances]
    pergunte (junte [Errou! Chances restantes: ] (chances)) e espere
fim
se <(resposta) = [girassol]> então
    diga [Cofre aberto!] por (2) segundos
senão
    diga [Cofre travado!] por (2) segundos
fim',
            'resultado' => 'Com a palavra certa, o cofre abre na hora. Com três respostas erradas, aparece “Cofre travado!”. O número de chances restantes é mostrado a cada erro.',
            'dica' => 'Peça que a turma explique por que a condição usa `chances = 1` e não `chances = 0`: a primeira pergunta é feita antes da repetição. Simular em voz alta, tentativa por tentativa, ajuda muito.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'O jogo diz que errei, mas a resposta estava certa.',
            'causa' => 'Acento, espaço a mais ou palavra diferente na comparação (por exemplo, “Brasilia” sem acento ou “ Brasília” com espaço).',
            'ajuda' => 'Mostre o texto exato digitado com `diga (resposta)`. Combine com a turma como a resposta deve ser escrita ou aceite duas versões usando `ou`.',
        ],
        [
            'erro' => 'A pontuação começa com o valor da partida anterior.',
            'causa' => 'A variável não foi zerada no início do programa.',
            'ajuda' => 'Logo depois do evento, coloque `mude [pontos] para (0)`. Toda variável precisa de um valor inicial.',
        ],
        [
            'erro' => 'O bloco `resposta` aparece em branco.',
            'causa' => 'O `pergunte e espere` está em outra pilha ou depois do bloco que usa a resposta.',
            'ajuda' => 'Leia a pilha de cima para baixo com o aluno: primeiro perguntar, depois usar a resposta.',
        ],
        [
            'erro' => 'O jogo nunca termina (repetição infinita).',
            'causa' => 'A condição do `repita até que` nunca fica verdadeira, por exemplo porque a pergunta não está dentro da repetição e a resposta não muda.',
            'ajuda' => 'Pergunte: “o que muda a cada volta?”. Se nada muda, a condição nunca muda. A pergunta precisa estar dentro da repetição.',
        ],
        [
            'erro' => 'O aluno cria a variável com o nome errado ou cria duas parecidas.',
            'causa' => 'Nomes como `ponto` e `pontos` geram variáveis diferentes.',
            'ajuda' => 'Na categoria **Variáveis**, apague as variáveis que sobraram (botão direito → apagar) e escolha nomes curtos e claros.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Jogue com a turma o jogo “adivinhe o número” já pronto (atividade 3), projetado. Objetivo: “hoje o programa vai tomar decisões”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: “se… então… senão” no corpo', 'descricao' => 'Diga frases como “se você está de tênis, levante a mão; senão, cruze os braços”. Depois, peça que os alunos criem as próprias regras. Escreva duas delas no quadro no formato de bloco.'],
        ['tempo' => '12–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 junto com a turma. Pare para mostrar a variável `pontos` mudando no palco.'],
        ['tempo' => '27–43 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a atividade 3 (adivinhe o número). Quem terminar faz a atividade 4 (palavra secreta) com uma palavra escolhida pela dupla.'],
        ['tempo' => '43–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Uma dupla joga o jogo de outra. Pergunte: “onde está a decisão no código?” e “o que a variável guarda?”.'],
    ],

    'roteiro' => [
        'titulo' => '6º ano, 2º bimestre: perguntas, variáveis e decisões',
        'duracao' => '11 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o tema: programas que fazem perguntas e tomam decisões. Mostrar o jogo de adivinhação funcionando.', 'tela' => 'Título do vídeo e o jogo “adivinhe o número” rodando.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Explicar o “se… então… senão” com o exemplo do guarda-chuva e a variável com o exemplo do placar de futebol.', 'tela' => 'Slide com o fluxograma do guarda-chuva e um placar com nome e número.'],
            ['tempo' => '02:00–03:50', 'parte' => 'Demonstração 1', 'fala' => 'Montar o quiz de uma pergunta (atividade 1) e testar com resposta certa, errada e sem acento.', 'tela' => 'StartLab com zoom nos blocos `pergunte`, `resposta` e `=`.'],
            ['tempo' => '03:50–05:40', 'parte' => 'Demonstração 2', 'fala' => 'Criar a variável `pontos` e montar o placar (atividade 2). Jogar duas vezes para mostrar a importância de zerar a variável.', 'tela' => 'Palco com o mostrador da variável visível.'],
            ['tempo' => '05:40–08:40', 'parte' => 'Demonstração 3', 'fala' => 'Construir o “adivinhe o número” (atividade 3), explicando o `repita até que` e as dicas de maior e menor.', 'tela' => 'Código completo; a variável `secreto` visível durante o teste e escondida no final.'],
            ['tempo' => '08:40–10:10', 'parte' => 'Erros comuns', 'fala' => 'Mostrar a repetição infinita (pergunta fora do laço) e como corrigir.', 'tela' => 'Versão com o bug ao lado da versão corrigida.'],
            ['tempo' => '10:10–11:00', 'parte' => 'Fechamento', 'fala' => 'Resumir: pergunta, resposta, variável e decisão. Indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
