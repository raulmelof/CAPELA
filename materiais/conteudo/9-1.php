<?php
// Guia de apoio: 9º ano, 1º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Autômatos: simulando um robô explorador em Marte',
    'resumo' => 'O 9º ano aprende a pensar em estados: um robô que está parado, andando, desviando ou sem energia, e que muda de estado conforme eventos. É a ideia por trás de semáforos, catracas, elevadores e personagens de jogos.',
    'ambiente' => 'StartLab (blocos no estilo Scratch)',
    'unidade' => 'Autômatos: criando uma simulação de um robô em Marte',
    'base' => 'Unidade avaliada no 1º bimestre de 2025, segundo comunicado da rede sobre a avaliação da unidade da Start by Alura (2025). A sequência exata de 2026 não pôde ser confirmada em fonte pública.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade do 1º bimestre do 9º ano',

    'visao_geral' => [
        'plataforma' => 'Os alunos usam blocos para simular um robô (um “rover”) que explora a superfície de Marte. A novidade do bimestre não é um bloco novo, e sim uma forma de organizar o programa: uma variável guarda o **estado** atual, e regras claras dizem quando trocar de estado.',
        'conceitos' => [
            'Autômato (máquina de estados)',
            'Estado, evento e transição',
            'Variável de estado (texto)',
            'Diagrama de estados no papel',
            'Condicionais e operadores lógicos (`e`, `ou`)',
            'Sensores: `tocando em [ator]?` e teclas',
        ],
        'projeto' => 'Um **rover em Marte** que anda e para com o teclado, desvia de rochas sozinho, gasta bateria enquanto anda e precisa ser recarregado.',
    ],

    'conceitos' => [
        [
            'nome' => 'Autômato (máquina de estados)',
            'explicacao' => 'É um sistema que está sempre em **um** estado de cada vez e muda de estado seguindo regras. Muitos aparelhos do dia a dia funcionam assim.',
            'analogia' => 'A máquina de lavar: ela está em “molho”, “lavagem”, “enxágue” ou “centrifugação”, nunca em dois ao mesmo tempo, e passa de uma fase à outra numa ordem definida.',
        ],
        [
            'nome' => 'Estado',
            'explicacao' => 'É a situação em que o sistema se encontra agora. O estado decide o que o sistema faz: um robô “andando” se move; um robô “parado”, não.',
            'analogia' => 'O celular pode estar bloqueado, desbloqueado ou em ligação. O mesmo toque na tela faz coisas diferentes em cada caso.',
        ],
        [
            'nome' => 'Evento e transição',
            'explicacao' => 'Evento é algo que acontece (uma tecla, um toque, a bateria acabar). Transição é a mudança de um estado para outro provocada por um evento.',
            'analogia' => 'A catraca do ônibus: travada → (passar o cartão) → liberada → (girar) → travada de novo.',
        ],
        [
            'nome' => 'Variável de estado',
            'explicacao' => 'No StartLab, guardamos o estado numa variável de texto, por exemplo `estado`, com valores como `parado` ou `andando`. Mostrar essa variável no palco ajuda muito a entender o que está acontecendo.',
            'analogia' => 'A plaquinha “aberto/fechado” na porta de uma loja: quem passa sabe na hora em que situação a loja está.',
        ],
        [
            'nome' => 'Diagrama de estados',
            'explicacao' => 'Desenho com um círculo para cada estado e uma seta para cada transição, com o evento escrito na seta. Fazer o diagrama antes de programar evita muitos erros.',
            'analogia' => 'O mapa das linhas do metrô: as estações são os estados e os trilhos mostram para onde dá para ir a partir de cada uma.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'O semáforo da base marciana',
            'objetivo' => 'Programar o primeiro autômato, com três estados que se repetem em ciclo.',
            'enunciado' => 'Um ator “Semáforo” tem três fantasias: `verde`, `amarelo` e `vermelho`. Faça-o trocar de estado sozinho: 3 segundos no verde, 1 no amarelo e 3 no vermelho, para sempre.',
            'passos' => [
                'Desenhe no papel o diagrama: verde → amarelo → vermelho → verde, com o tempo escrito em cada seta.',
                'Crie a variável `estado` e mostre-a no palco.',
                'Dentro de um `sempre`, use um `se` para cada estado: mude a fantasia, espere o tempo e troque o valor de `estado` para o próximo.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada (no ator Semáforo)
mude [estado] para [verde]
sempre
    se <(estado) = [verde]> então
        mude para a fantasia [verde]
        espere (3) segundos
        mude [estado] para [amarelo]
    fim
    se <(estado) = [amarelo]> então
        mude para a fantasia [amarelo]
        espere (1) segundos
        mude [estado] para [vermelho]
    fim
    se <(estado) = [vermelho]> então
        mude para a fantasia [vermelho]
        espere (3) segundos
        mude [estado] para [verde]
    fim
fim',
            'resultado' => 'O semáforo fica 3 s verde, 1 s amarelo e 3 s vermelho, repetindo. O mostrador da variável `estado` acompanha cada troca.',
            'dica' => 'Pergunte à turma: “e se o amarelo levasse para o verde?”. É só mudar uma transição, e o diagrama mostra isso antes de mexer no código.',
        ],
        [
            'titulo' => 'Rover parado ou andando',
            'objetivo' => 'Criar transições disparadas por um evento do teclado, válidas só em certos estados.',
            'enunciado' => 'O ator Rover começa parado à esquerda do palco. A tecla espaço faz o rover andar; apertando de novo, ele para.',
            'passos' => [
                'Diagrama: parado → (espaço) → andando; andando → (espaço) → parado.',
                'Na bandeira verde: posição inicial, direção 90 e `estado` = `parado`. Depois, um `sempre` que só move o rover quando o estado for `andando`.',
                'Num segundo roteiro, `quando a tecla [espaço] for pressionada`, verifique o estado atual antes de trocar.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada (no ator Rover)
vá para x: (-180) y: (0)
aponte para a direção (90)
mude [estado] para [parado]
sempre
    se <(estado) = [andando]> então
        mova (2) passos
        se tocar na borda, volte
    fim
fim

quando a tecla [espaço] for pressionada
se <(estado) = [parado]> então
    mude [estado] para [andando]
senão
    se <(estado) = [andando]> então
        mude [estado] para [parado]
    fim
fim',
            'resultado' => 'Espaço uma vez: o rover anda e quica nas bordas. Espaço de novo: ele para onde estiver. O mostrador indica `parado` ou `andando`.',
            'dica' => 'O segundo `se` parece desnecessário agora, mas ele evita que o espaço “ressuscite” o rover nos estados que virão nas próximas atividades.',
        ],
        [
            'titulo' => 'Desviando das rochas',
            'objetivo' => 'Criar uma transição automática disparada por um sensor.',
            'enunciado' => 'Coloque um ator Rocha no caminho. Quando o rover andando encostar nela, ele entra no estado `desviando`: recua, contorna a rocha e volta a `andando`.',
            'passos' => [
                'Acrescente ao diagrama: andando → (tocou na rocha) → desviando → (terminou a manobra) → andando.',
                'Dentro do `sempre` da atividade 2, depois de mover, teste `tocando em [Rocha]?`.',
                'Acrescente um `se` para o estado `desviando` com a manobra: recuar, virar, avançar, desvirar.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada (no ator Rover)
vá para x: (-180) y: (0)
aponte para a direção (90)
mude [estado] para [parado]
sempre
    se <(estado) = [andando]> então
        mova (2) passos
        se tocar na borda, volte
        se <tocando em [Rocha]?> então
            mude [estado] para [desviando]
        fim
    fim
    se <(estado) = [desviando]> então
        mova (-10) passos
        gire ↻ (90) graus
        mova (60) passos
        gire ↺ (90) graus
        mude [estado] para [andando]
    fim
fim',
            'resultado' => 'O rover anda, encosta na rocha, recua um pouco, desce, passa ao lado dela e segue em frente, sem ninguém apertar tecla. Por um instante o mostrador exibe `desviando`.',
            'dica' => 'Se a rocha for grande, o rover encosta nela de novo e fica preso. Ajuste o `mova (60)` ao tamanho da rocha: é um bom momento para testar e corrigir com a turma.',
        ],
        [
            'titulo' => 'Bateria, pane e recarga',
            'objetivo' => 'Juntar estados, uma variável numérica e o operador `e`.',
            'enunciado' => 'O rover gasta bateria enquanto anda. Quando ela chega a zero, ele entra em `sem energia` e não obedece ao espaço. A tecla R inicia a recarga (`recarregando`), que termina em 100% e deixa o rover `parado`.',
            'passos' => [
                'Complete o diagrama: andando → (bateria zerou) → sem energia → (tecla R) → recarregando → (bateria cheia) → parado.',
                'Crie a variável `bateria` e mostre-a no palco.',
                'Num novo roteiro do Rover, controle a bateria conforme o estado.',
                'Crie o evento da tecla R, que só funciona no estado `sem energia`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada (no ator Rover)
mude [bateria] para (100)
sempre
    se <(estado) = [andando]> então
        adicione (-1) a [bateria]
    fim
    se <<(bateria) < (1)> e <(estado) = [andando]>> então
        mude [estado] para [sem energia]
        diga [Bateria esgotada! Aperte R para recarregar.] por (2) segundos
    fim
    se <(estado) = [recarregando]> então
        adicione (5) a [bateria]
        se <(bateria) > (99)> então
            mude [bateria] para (100)
            mude [estado] para [parado]
        fim
    fim
    espere (0.2) segundos
fim

quando a tecla [r] for pressionada
se <(estado) = [sem energia]> então
    mude [estado] para [recarregando]
fim',
            'resultado' => 'Andando, a bateria cai cerca de 5 pontos por segundo; em uns 20 segundos ela zera e o rover para com o aviso. O espaço não faz nada até a recarga. Com R, a bateria sobe em uns 4 segundos e o rover fica `parado`, pronto para andar de novo.',
            'dica' => 'Desafio extra: dê às fantasias do rover os mesmos nomes dos estados e use um só bloco `mude para a fantasia (estado)` dentro do `sempre`. O visual passa a acompanhar o estado automaticamente.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'O rover nunca muda de estado, mesmo com a condição certa.',
            'causa' => 'O texto do estado foi digitado diferente em dois lugares, por exemplo com um espaço sobrando no fim (`andando ` e `andando`).',
            'ajuda' => 'Mostre a variável no palco e compare letra por letra. Uma boa prática é combinar os nomes dos estados no diagrama e copiá-los de lá.',
        ],
        [
            'erro' => 'O espaço faz o rover andar mesmo sem bateria.',
            'causa' => 'O evento do teclado troca o estado sem verificar qual é o estado atual.',
            'ajuda' => 'Volte ao diagrama: de `sem energia` não sai seta com “espaço”. Cada evento só vale nos estados que têm aquela seta.',
        ],
        [
            'erro' => 'O rover fica preso tremendo na rocha.',
            'causa' => 'A manobra de desvio é curta e o rover continua encostado na rocha, voltando a `desviando` sem parar.',
            'ajuda' => 'Aumente o recuo e o deslocamento lateral, ou diminua a fantasia da rocha. Teste devagar, observando o mostrador do estado.',
        ],
        [
            'erro' => 'A bateria fica negativa ou passa de 100.',
            'causa' => 'Faltou a condição que encerra a descarga ou a recarga.',
            'ajuda' => 'Toda variável com limite precisa de uma regra de “parada”. Peça que o aluno escreva os limites no diagrama.',
        ],
        [
            'erro' => 'Comportamentos estranhos com vários roteiros mudando o estado ao mesmo tempo.',
            'causa' => 'Há muitos `quando a bandeira verde for clicada` alterando `estado` em paralelo, sem uma ordem clara.',
            'ajuda' => 'Concentre as transições automáticas em um único `sempre` e deixe nos eventos de teclado só as transições do teclado.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Mostre uma foto pública de um rover de Marte e pergunte: “como um robô decide o que fazer sem ninguém controlando o tempo todo?”.'],
        ['tempo' => '5–15 min', 'etapa' => 'Desplugada: a catraca humana', 'descricao' => 'Um aluno é a “catraca” e só deixa passar quem mostrar um cartão de papel. Desenhe no quadro o diagrama travada/liberada e depois o do semáforo.'],
        ['tempo' => '15–28 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 com a turma, sempre começando pelo diagrama no caderno.'],
        ['tempo' => '28–44 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a atividade 3 e, se der tempo, começam a 4. Cada nova transição deve aparecer primeiro no diagrama.'],
        ['tempo' => '44–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Duas duplas mostram o rover e o diagrama. Pergunte: “que outro aparelho da sua casa funciona por estados?”.'],
    ],

    'roteiro' => [
        'titulo' => '9º ano, 1º bimestre: autômatos e o robô em Marte',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o rover e a ideia de estados.', 'tela' => 'Título e o rover completo funcionando, com o mostrador de estado visível.'],
            ['tempo' => '00:40–02:30', 'parte' => 'Conceitos', 'fala' => 'Explicar estado, evento e transição com a catraca e a máquina de lavar.', 'tela' => 'Slide com o diagrama da catraca sendo desenhado.'],
            ['tempo' => '02:30–04:30', 'parte' => 'Demonstração 1', 'fala' => 'Montar o semáforo (atividade 1), lendo o diagrama em voz alta.', 'tela' => 'Diagrama à esquerda e código à direita.'],
            ['tempo' => '04:30–06:30', 'parte' => 'Demonstração 2', 'fala' => 'Rover parado/andando com o espaço (atividade 2), explicando por que conferir o estado atual.', 'tela' => 'Palco com o mostrador `estado` em destaque.'],
            ['tempo' => '06:30–08:30', 'parte' => 'Demonstração 3', 'fala' => 'Transição automática ao tocar na rocha (atividade 3).', 'tela' => 'Rover desviando em câmera lenta (reduzir os passos para filmar).'],
            ['tempo' => '08:30–10:40', 'parte' => 'Demonstração 4', 'fala' => 'Bateria, pane e recarga (atividade 4), completando o diagrama.', 'tela' => 'Diagrama final com cinco estados e o rover em ação.'],
            ['tempo' => '10:40–11:20', 'parte' => 'Erros comuns', 'fala' => 'Mostrar o espaço “ressuscitando” o rover sem bateria e a correção.', 'tela' => 'Código com o bug e a versão corrigida.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
