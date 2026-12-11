<?php
// Guia de apoio: 8º ano, 2º bimestre (Tecnologia e Inovação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Blocos personalizados e listas: o quiz mágico',
    'resumo' => 'No segundo bimestre, o 8º ano aprende a criar os próprios blocos, com parâmetros, e usa duas listas “em par” (perguntas e respostas) para montar um quiz que se adapta sozinho a qualquer quantidade de perguntas.',
    'ambiente' => 'StartLab (blocos no estilo Scratch)',
    'unidade' => 'Continuação da trilha de listas do 8º ano: blocos personalizados (“Meus Blocos”), parâmetros e listas usadas em conjunto.',
    'base' => 'Progressão da unidade “Listas: lógica e magia na programação” (1º bimestre de 2025) para procedimentos com parâmetros, conteúdo que aparece na trilha dos Anos Finais (por exemplo, nos cursos de recursão do 9º ano, que dependem de blocos personalizados). A distribuição exata por bimestre em 2026 não pôde ser confirmada.',
    'conferir' => 'confirmar no escopo-sequência 2026 a unidade e o projeto do 2º bimestre do 8º ano',

    'visao_geral' => [
        'plataforma' => 'Os alunos continuam o tema das listas e passam a organizar o código em blocos próprios, criados na categoria **Meus Blocos** do StartLab. O projeto do bimestre reúne listas, contador, variáveis e blocos personalizados em um quiz.',
        'conceitos' => [
            'Bloco personalizado (procedimento): dar nome a um conjunto de blocos',
            'Parâmetros: informações que o bloco recebe',
            'Listas paralelas (posição 1 da pergunta ↔ posição 1 da resposta)',
            'Percorrer listas com contador',
            'Cálculo de porcentagem com operadores',
            'Condicionais encaixadas (faixas de resultado)',
        ],
        'projeto' => 'Um **quiz mágico**: as perguntas e respostas ficam em listas, um bloco personalizado faz cada pergunta e, no fim, o programa mostra a porcentagem de acertos com uma mensagem que depende do desempenho.',
    ],

    'conceitos' => [
        [
            'nome' => 'Bloco personalizado (procedimento)',
            'explicacao' => 'Em **Meus Blocos → Criar um bloco**, damos um nome a um conjunto de blocos. Depois, basta usar o bloco novo, quantas vezes quiser. O código fica mais curto e mais fácil de ler.',
            'analogia' => 'Uma tecla de atalho no celular: em vez de fazer cinco toques, um toque só executa tudo.',
        ],
        [
            'nome' => 'Parâmetro',
            'explicacao' => 'É uma informação que o bloco recebe para trabalhar, como o número da pergunta. O mesmo bloco faz coisas diferentes dependendo do valor recebido.',
            'analogia' => 'Pedir um lanche “sem cebola” ou “com bacon”: a receita é a mesma, mas o pedido muda o resultado.',
        ],
        [
            'nome' => 'Listas paralelas',
            'explicacao' => 'Duas listas que andam juntas: o item 1 de `perguntas` combina com o item 1 de `respostas`, o item 2 com o item 2, e assim por diante. A mesma posição liga as duas.',
            'analogia' => 'A chamada da turma com duas colunas: nome do aluno e número de telefone do responsável, na mesma linha.',
        ],
        [
            'nome' => 'Porcentagem',
            'explicacao' => 'Acertos divididos pelo total de perguntas, multiplicado por 100. O bloco `arredonde` tira as casas decimais (por exemplo, 66,666… vira 67).',
            'analogia' => 'A nota de uma prova: acertar 6 de 8 questões é 75% da prova.',
        ],
        [
            'nome' => 'Condicional encaixada',
            'explicacao' => 'Um `se… senão` dentro de outro permite mais de dois caminhos: “se for 80% ou mais…, senão, se for 50% ou mais…, senão…”.',
            'analogia' => 'A classificação de uma corrida: ouro, prata ou bronze, dependendo do tempo de chegada.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Meu primeiro bloco personalizado',
            'objetivo' => 'Criar um bloco com dois parâmetros e usá-lo mais de uma vez.',
            'enunciado' => 'Crie o bloco “apresente (nome) com o poder (poder)” e use-o para apresentar dois magos diferentes.',
            'passos' => [
                'Em **Meus Blocos**, clique em “Criar um bloco”. Escreva `apresente`, clique em “adicionar uma entrada” e chame-a de `nome`; depois “adicionar um rótulo” com o texto `com o poder` e mais uma entrada chamada `poder`.',
                'Embaixo do chapéu `defina apresente (nome) com o poder (poder)`, monte as falas usando as entradas `nome` e `poder` (arraste-as do próprio chapéu).',
                'Na bandeira verde, use o bloco novo duas vezes, com valores diferentes.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'defina apresente (nome) com o poder (poder)
diga (junte [Eu sou ] (nome)) por (1.5) segundos
diga (junte [Meu poder é ] (poder)) por (1.5) segundos

quando a bandeira verde for clicada
apresente [Merlina] com o poder [fazer chover]
apresente [Teo] com o poder [falar com os gatos]',
            'resultado' => 'O personagem se apresenta duas vezes: primeiro como Merlina, depois como Teo, cada um com o seu poder. O código das falas foi escrito uma só vez.',
            'dica' => 'Mostre que, ao mudar a frase dentro do `defina`, as duas apresentações mudam juntas. Essa é a maior vantagem do bloco personalizado.',
        ],
        [
            'titulo' => 'Banco de perguntas em listas paralelas',
            'objetivo' => 'Guardar perguntas e respostas em duas listas e criar o bloco que faz uma pergunta.',
            'enunciado' => 'Crie as listas `perguntas` e `respostas` com quatro itens cada e um bloco `faça a pergunta (n)` que pergunta o item `n` e confere a resposta do mesmo número.',
            'passos' => [
                'Crie as listas `perguntas` e `respostas` e a variável `pontos`.',
                'Na bandeira verde, esvazie as duas listas e preencha-as na mesma ordem: a pergunta 1 com a resposta 1, e assim por diante.',
                'Crie o bloco `faça a pergunta (n)` com uma entrada numérica `n`.',
                'Dentro dele: pergunte o `item (n) de [perguntas]` e compare a `resposta` com o `item (n) de [respostas]`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
apague todos os itens de [perguntas]
apague todos os itens de [respostas]
adicione [Quanto é 3 x 7?] a [perguntas]
adicione [21] a [respostas]
adicione [Que cor surge ao misturar azul e amarelo?] a [perguntas]
adicione [verde] a [respostas]
adicione [Quantas patas tem uma aranha?] a [perguntas]
adicione [8] a [respostas]
adicione [Nas lendas, que animal tem um chifre na testa?] a [perguntas]
adicione [unicórnio] a [respostas]

defina faça a pergunta (n)
pergunte (item (n) de [perguntas]) e espere
se <(resposta) = (item (n) de [respostas])> então
    adicione (1) a [pontos]
    diga [Resposta mágica!] por (1) segundos
senão
    diga (junte [A resposta era: ] (item (n) de [respostas])) por (2) segundos
fim',
            'resultado' => 'As duas listas aparecem no palco, lado a lado, com 4 itens cada. Chamar `faça a pergunta (2)` pergunta sobre as cores e aceita “verde” como certa.',
            'dica' => 'Para testar o bloco sozinho, clique nele na área de código com um número preenchido. Testar partes pequenas antes de juntar tudo é um hábito importante.',
        ],
        [
            'titulo' => 'O quiz percorre todas as perguntas',
            'objetivo' => 'Usar o bloco personalizado dentro de um laço com contador.',
            'enunciado' => 'Ao clicar na bandeira, o quiz faz todas as perguntas da lista, em ordem, e no final diz a pontuação. Deve funcionar sem mudanças se a lista ganhar mais perguntas.',
            'passos' => [
                'Crie a variável `i`.',
                'Depois de preencher as listas (atividade 2), zere `pontos` e comece `i` em 1.',
                'Use `repita (tamanho de [perguntas]) vezes` e, dentro dele, `faça a pergunta (i)` e `adicione (1) a [i]`.',
                'Depois do laço, diga a pontuação.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'quando a bandeira verde for clicada
(… blocos que preenchem as listas, da atividade 2 …)
mude [pontos] para (0)
mude [i] para (1)
repita (tamanho de [perguntas]) vezes
    faça a pergunta (i)
    adicione (1) a [i]
fim
diga (junte [Pontos: ] (pontos)) por (2) segundos',
            'resultado' => 'O quiz faz as quatro perguntas em sequência e termina com “Pontos: 3”, por exemplo. Acrescentando uma quinta pergunta e resposta nas listas, o quiz passa a ter cinco perguntas sem mexer no laço.',
            'dica' => 'Peça que cada dupla acrescente duas perguntas de outra disciplina (Ciências, Geografia). É uma ótima conexão com os colegas professores.',
        ],
        [
            'titulo' => 'Resultado em porcentagem com faixas',
            'objetivo' => 'Calcular porcentagem e usar condicionais encaixadas.',
            'enunciado' => 'Crie o bloco `mostre o resultado`, que calcula a porcentagem de acertos e mostra uma mensagem: 80% ou mais, “mestre da magia”; de 50% a 79%, “bom aprendiz”; abaixo de 50%, “continue treinando”.',
            'passos' => [
                'Crie a variável `percentual` e o bloco `mostre o resultado` (sem entradas).',
                'Calcule com os operadores: `arredonde (((pontos) / (tamanho de [perguntas])) * (100))`.',
                'Use um `se… senão` com outro `se… senão` dentro do “senão” para as três faixas.',
                'No fim do programa da atividade 3, troque a fala da pontuação por `mostre o resultado`.',
            ],
            'tipo_codigo' => 'blocos',
            'codigo' => 'defina mostre o resultado
mude [percentual] para (arredonde (((pontos) / (tamanho de [perguntas])) * (100)))
se <(percentual) > (79)> então
    diga (junte (percentual) [% de acertos: mestre da magia!]) por (3) segundos
senão
    se <(percentual) > (49)> então
        diga (junte (percentual) [% de acertos: bom aprendiz!]) por (3) segundos
    senão
        diga (junte (percentual) [% de acertos: continue treinando!]) por (3) segundos
    fim
fim',
            'resultado' => 'Com 3 acertos em 4 perguntas aparece “75% de acertos: bom aprendiz!”; com 4 em 4, “100% de acertos: mestre da magia!”.',
            'dica' => 'Use valores inteiros na condição (`> 79` equivale a “80 ou mais” quando o percentual é arredondado). Simule com a turma os casos 2, 3 e 4 acertos antes de rodar.',
        ],
    ],

    'erros' => [
        [
            'erro' => 'O bloco personalizado “não faz nada”.',
            'causa' => 'O aluno montou os blocos embaixo do `defina`, mas não usou o bloco novo em nenhum lugar, ou usou e esqueceu de montar o `defina`.',
            'ajuda' => 'Explique que o `defina` é a receita e o bloco roxo é o pedido. Sem pedido, a receita não é feita.',
        ],
        [
            'erro' => 'A entrada `n` não funciona dentro do bloco.',
            'causa' => 'O aluno digitou “n” ou criou uma variável `n` em vez de arrastar a entrada do chapéu `defina`.',
            'ajuda' => 'Mostre que a entrada deve ser arrastada do próprio chapéu do `defina` para dentro dos blocos.',
        ],
        [
            'erro' => 'O quiz diz que a resposta certa está errada.',
            'causa' => 'As listas estão desalinhadas: uma pergunta foi adicionada sem a resposta correspondente, ou fora de ordem.',
            'ajuda' => 'Deixe as duas listas visíveis no palco e confira linha por linha. Preencher sempre em pares (pergunta, resposta) evita o problema.',
        ],
        [
            'erro' => 'O percentual aparece com muitas casas decimais.',
            'causa' => 'Faltou o `arredonde` no cálculo.',
            'ajuda' => 'Envolva toda a conta no bloco `arredonde`.',
        ],
        [
            'erro' => 'Sempre aparece a mesma mensagem final.',
            'causa' => 'As condições estão na ordem errada (por exemplo, testar `> 49` antes de `> 79`).',
            'ajuda' => 'Teste da faixa mais alta para a mais baixa, como numa escada.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Rode o quiz pronto com a turma respondendo em voz alta. Objetivo: “hoje vamos criar os nossos próprios blocos”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: a receita com variações', 'descricao' => 'Escreva no quadro a “receita” de uma apresentação (“diga: eu sou ___; diga: meu poder é ___”) e peça que três alunos a executem com valores diferentes. Mostre que os espaços em branco são os parâmetros.'],
        ['tempo' => '12–27 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Faça as atividades 1 e 2 com a turma, criando os blocos personalizados passo a passo.'],
        ['tempo' => '27–43 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'As duplas fazem a atividade 3, acrescentam duas perguntas próprias e, se der tempo, a atividade 4.'],
        ['tempo' => '43–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Duplas trocam de computador e respondem ao quiz da outra. Pergunte: “o que é um parâmetro?” e “o que liga a pergunta à resposta?”.'],
    ],

    'roteiro' => [
        'titulo' => '8º ano, 2º bimestre: blocos personalizados e o quiz mágico',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o quiz mágico e o objetivo de criar blocos próprios.', 'tela' => 'Título e o quiz rodando até a mensagem final.'],
            ['tempo' => '00:40–02:00', 'parte' => 'Conceitos', 'fala' => 'Explicar bloco personalizado (tecla de atalho) e parâmetro (pedido do lanche).', 'tela' => 'Slide com uma receita com espaços em branco.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Criar o bloco `apresente (nome) com o poder (poder)` (atividade 1).', 'tela' => 'Janela “Criar um bloco” com as entradas e o rótulo sendo adicionados.'],
            ['tempo' => '04:00–06:30', 'parte' => 'Demonstração 2', 'fala' => 'Montar as listas paralelas e o bloco `faça a pergunta (n)` (atividade 2), testando o bloco sozinho.', 'tela' => 'As duas listas lado a lado no palco.'],
            ['tempo' => '06:30–08:30', 'parte' => 'Demonstração 3', 'fala' => 'Percorrer todas as perguntas com o contador (atividade 3) e acrescentar uma quinta pergunta ao vivo.', 'tela' => 'Mostradores de `i` e `pontos` visíveis.'],
            ['tempo' => '08:30–10:30', 'parte' => 'Demonstração 4', 'fala' => 'Calcular a porcentagem e as faixas de resultado (atividade 4).', 'tela' => 'Zoom no bloco de cálculo e no `se… senão` encaixado.'],
            ['tempo' => '10:30–11:20', 'parte' => 'Erros comuns', 'fala' => 'Mostrar listas desalinhadas e a entrada `n` digitada em vez de arrastada.', 'tela' => 'Versão com o bug e a correção.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
