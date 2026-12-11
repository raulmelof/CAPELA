<?php
// Guia de apoio: 3ª série EM, 2º bimestre (Programação). Conteúdo original da CAPELA.
return [
    'titulo' => 'Funções em Python: um recomendador de filmes',
    'resumo' => 'A 3ª série organiza o código em funções com parâmetros e retorno e as usa para construir um pequeno sistema de recomendação, parecido (em versão simples) com os que sugerem filmes e músicas nos aplicativos.',
    'ambiente' => 'Google Colab (Python no navegador, sem instalar nada)',
    'unidade' => 'Funções: definição, parâmetros, retorno e reaproveitamento, aplicadas a dados em listas de dicionários.',
    'base' => 'O Guia de Apoio ao Planejamento Escolar 2025 (SEDUC-SP) prevê o uso do Google Colab nos projetos de Programação do Ensino Médio, e Python no Colab foi uma das ferramentas da formação da CAPELA na Expotech 2025. Há indício, em comunicado de março de 2026, de mudança na oferta de Programação na 3ª série; a unidade exata do 2º bimestre de 2026 não pôde ser confirmada em fonte pública.',
    'conferir' => 'confirmar no escopo-sequência 2026 a oferta de Programação e a unidade do 2º bimestre da 3ª série',

    'visao_geral' => [
        'plataforma' => 'No Google Colab, o código fica em células que rodam uma de cada vez (botão ▶ ou Shift+Enter). O que uma célula cria (variáveis, funções) fica disponível para as células seguintes. É uma forma prática de testar cada função separadamente.',
        'conceitos' => [
            'Funções com `def`, parâmetros e `return`',
            'Diferença entre `print` e `return`',
            'Parâmetros com valor padrão',
            'Listas de dicionários (tabelas simples)',
            'Filtrar e pontuar itens com funções',
            'Ordenar com `sorted(..., key=..., reverse=True)`',
        ],
        'projeto' => 'Um **recomendador de filmes**: a partir dos gêneros preferidos de uma pessoa, o programa dá uma nota de afinidade a cada filme do catálogo e sugere os três melhores.',
    ],

    'conceitos' => [
        [
            'nome' => 'Função',
            'explicacao' => 'Com `def nome(parâmetros):` damos nome a um trecho de código. Depois, basta chamar `nome(valores)` para executá-lo. Em Python, o que pertence à função é marcado pela **indentação** (4 espaços).',
            'analogia' => 'Uma receita de bolo com nome: quem conhece a receita só precisa dizer “faz o bolo de cenoura”.',
        ],
        [
            'nome' => '`return` × `print`',
            'explicacao' => '`print` só mostra algo na tela. `return` **devolve** um valor para quem chamou a função, que pode guardar, comparar ou usar em outra conta.',
            'analogia' => 'Falar o troco em voz alta (`print`) é diferente de entregar o troco na mão do cliente (`return`).',
        ],
        [
            'nome' => 'Parâmetro com valor padrão',
            'explicacao' => 'Em `def recomendar(catalogo, perfil, quantidade=3):`, se ninguém informar a quantidade, ela vale 3.',
            'analogia' => 'O café da padaria vem com açúcar, a não ser que você peça “sem açúcar”.',
        ],
        [
            'nome' => 'Lista de dicionários',
            'explicacao' => 'Cada filme é um dicionário (`{"titulo": ..., "genero": ..., "ano": ..., "nota": ...}`) e o catálogo é uma lista deles. Funciona como uma tabela: cada dicionário é uma linha e cada chave é uma coluna.',
            'analogia' => 'Uma planilha: cada linha é um filme, e as colunas são título, gênero, ano e nota.',
        ],
        [
            'nome' => 'Ordenar por critério',
            'explicacao' => '`sorted(lista, key=funcao, reverse=True)` devolve uma nova lista ordenada pelo valor que a função calcula para cada item, do maior para o menor.',
            'analogia' => 'A classificação de um campeonato: os times são ordenados pelos pontos, não pelo nome.',
        ],
    ],

    'atividades' => [
        [
            'titulo' => 'Primeiras funções',
            'objetivo' => 'Criar funções com parâmetros e perceber a diferença entre `print` e `return`.',
            'enunciado' => 'Crie `media(notas)`, que devolve a média de uma lista de números, e `situacao(notas, minimo=5)`, que usa `media` e devolve “aprovado” ou “recuperação”.',
            'passos' => [
                'Em uma célula, defina `media` com `sum(notas) / len(notas)` e `return`.',
                'Defina `situacao`, chamando `media` dentro dela e comparando com `minimo`.',
                'Em outra célula, teste com listas diferentes e com outro valor de `minimo`.',
            ],
            'tipo_codigo' => 'python',
            'codigo' => 'def media(notas):
    """Devolve a média de uma lista de números."""
    return sum(notas) / len(notas)


def situacao(notas, minimo=5):
    """Devolve a situação do estudante a partir das notas."""
    if media(notas) >= minimo:   # uma função usando outra
        return "aprovado"
    return "recuperação"


print(media([7, 8, 9]))                  # 8.0
print(situacao([4, 6, 5.5]))             # aprovado (média 5.17)
print(situacao([4, 6, 5.5], minimo=6))   # recuperação
print(round(media([4, 6, 5.5]), 2))      # 5.17',
            'resultado' => 'As quatro linhas mostram `8.0`, `aprovado`, `recuperação` e `5.17`.',
            'dica' => 'Peça que um aluno troque `return` por `print` dentro de `media` e rode `situacao`: aparece um erro, porque `media` passa a devolver `None`. É a forma mais clara de mostrar para que serve o `return`.',
        ],
        [
            'titulo' => 'O catálogo e o filtro por gênero',
            'objetivo' => 'Representar dados com lista de dicionários e escrever uma função que filtra.',
            'enunciado' => 'Monte um catálogo com 8 filmes fictícios e crie `filtrar_por_genero(catalogo, genero)`, que devolve só os filmes daquele gênero.',
            'passos' => [
                'Crie a lista `catalogo` com um dicionário por filme (título, gênero, ano, nota de 0 a 10).',
                'Na função, comece com uma lista vazia, percorra o catálogo e adicione (`append`) os filmes cujo gênero é igual ao pedido.',
                'Mostre os títulos encontrados com um `for`.',
            ],
            'tipo_codigo' => 'python',
            'codigo' => 'catalogo = [
    {"titulo": "Viagem a Marte", "genero": "ficção", "ano": 2021, "nota": 8.5},
    {"titulo": "O Mistério da Biblioteca", "genero": "mistério", "ano": 2018, "nota": 7.9},
    {"titulo": "Risadas no Recreio", "genero": "comédia", "ano": 2023, "nota": 6.8},
    {"titulo": "Código Secreto", "genero": "ficção", "ano": 2016, "nota": 7.2},
    {"titulo": "Dragões de Papel", "genero": "animação", "ano": 2022, "nota": 9.1},
    {"titulo": "A Última Fase", "genero": "aventura", "ano": 2024, "nota": 8.0},
    {"titulo": "Amigos de Verão", "genero": "comédia", "ano": 2019, "nota": 7.5},
    {"titulo": "Planeta Azul", "genero": "documentário", "ano": 2020, "nota": 8.8},
]


def filtrar_por_genero(catalogo, genero):
    """Devolve uma lista só com os filmes do gênero pedido."""
    encontrados = []
    for filme in catalogo:
        if filme["genero"] == genero:
            encontrados.append(filme)
    return encontrados


for filme in filtrar_por_genero(catalogo, "comédia"):
    print(filme["titulo"], "-", filme["ano"])',
            'resultado' => 'Aparecem duas linhas: “Risadas no Recreio - 2023” e “Amigos de Verão - 2019”.',
            'dica' => 'Os filmes são inventados para a atividade. A turma pode trocar pelo próprio catálogo (filmes, séries, músicas, jogos), mantendo as mesmas chaves.',
        ],
        [
            'titulo' => 'Nota de afinidade',
            'objetivo' => 'Escrever uma função que combina vários critérios e devolve um número.',
            'enunciado' => 'Crie `afinidade(filme, perfil)`, que soma pontos: +3 se o gênero está entre os favoritos da pessoa, +2 se a nota do filme é 8 ou mais e +1 se o filme é do ano mínimo da pessoa em diante.',
            'passos' => [
                'Represente o perfil como um dicionário com `"generos"` (lista) e `"ano_minimo"`.',
                'Na função, comece com `pontos = 0` e use três `if` independentes (não `elif`), porque um filme pode ganhar pontos em mais de um critério.',
                'Teste a função com um filme de cada vez, antes de usar no catálogo todo.',
            ],
            'tipo_codigo' => 'python',
            'codigo' => 'def afinidade(filme, perfil):
    """Devolve de 0 a 6 pontos de afinidade entre o filme e a pessoa."""
    pontos = 0
    if filme["genero"] in perfil["generos"]:
        pontos += 3
    if filme["nota"] >= 8:
        pontos += 2
    if filme["ano"] >= perfil["ano_minimo"]:
        pontos += 1
    return pontos


perfil_ana = {"generos": ["ficção", "animação"], "ano_minimo": 2020}

print(afinidade(catalogo[0], perfil_ana))   # Viagem a Marte: 3 + 2 + 1 = 6
print(afinidade(catalogo[3], perfil_ana))   # Código Secreto: 3 + 0 + 0 = 3
print(afinidade(catalogo[2], perfil_ana))   # Risadas no Recreio: 0 + 0 + 1 = 1',
            'resultado' => 'As três linhas mostram `6`, `3` e `1`, conforme as contas dos comentários.',
            'dica' => 'Antes de rodar, peça que a turma calcule à mão a afinidade de dois filmes. Depois, discuta: “que outro critério vocês incluiriam? E que peso dariam a ele?”. É uma boa porta para falar de como os algoritmos de recomendação fazem escolhas.',
        ],
        [
            'titulo' => 'As três melhores recomendações',
            'objetivo' => 'Ordenar o catálogo pela afinidade e devolver os primeiros colocados.',
            'enunciado' => 'Crie `recomendar(catalogo, perfil, quantidade=3)`, que devolve os filmes com maior afinidade, e mostre a recomendação para dois perfis diferentes.',
            'passos' => [
                'Use `sorted` com `key=lambda filme: afinidade(filme, perfil)` e `reverse=True`.',
                'Devolva só os primeiros itens com o fatiamento `[:quantidade]`.',
                'Crie uma função `mostrar(recomendacoes, perfil)` que imprime título e afinidade.',
                'Teste com o perfil da atividade 3 e com um perfil novo.',
            ],
            'tipo_codigo' => 'python',
            'codigo' => 'def recomendar(catalogo, perfil, quantidade=3):
    """Devolve os filmes de maior afinidade, do maior para o menor."""
    ordenados = sorted(catalogo, key=lambda filme: afinidade(filme, perfil), reverse=True)
    return ordenados[:quantidade]


def mostrar(recomendacoes, perfil):
    for posicao, filme in enumerate(recomendacoes, start=1):
        print(f"{posicao}. {filme[\'titulo\']} (afinidade {afinidade(filme, perfil)})")


perfil_ana = {"generos": ["ficção", "animação"], "ano_minimo": 2020}
perfil_beto = {"generos": ["comédia"], "ano_minimo": 2015}

print("Para Ana:")
mostrar(recomendar(catalogo, perfil_ana), perfil_ana)
print("Para Beto:")
mostrar(recomendar(catalogo, perfil_beto, quantidade=2), perfil_beto)',
            'resultado' => 'Para Ana: “1. Viagem a Marte (afinidade 6)”, “2. Dragões de Papel (afinidade 6)” e “3. Código Secreto (afinidade 3)”. Para Beto: “1. Risadas no Recreio (afinidade 4)” e “2. Amigos de Verão (afinidade 4)” (empatados, ficam na ordem do catálogo).',
            'dica' => 'Em caso de empate, `sorted` mantém a ordem original do catálogo. O mesmo programa em JavaScript usaria `function`, arrays de objetos e `sort`: a lógica é idêntica, só muda a escrita, o que ajuda a turma a separar “ideia” de “sintaxe”.',
        ],
    ],

    'erros' => [
        [
            'erro' => '`IndentationError` ou código que roda fora da função.',
            'causa' => 'As linhas de dentro da função não estão recuadas igualmente (misturando 2 e 4 espaços, ou tab e espaços).',
            'ajuda' => 'Padronize 4 espaços. No Colab, selecione as linhas e use Tab / Shift+Tab para ajustar o recuo.',
        ],
        [
            'erro' => 'A função devolve `None`.',
            'causa' => 'Usou `print` no lugar de `return`, ou o `return` ficou dentro de um `if` que não foi executado.',
            'ajuda' => 'Pergunte: “o que esta função entrega para quem a chamou?”. Toda saída esperada precisa de um `return`.',
        ],
        [
            'erro' => '`NameError: name ... is not defined`.',
            'causa' => 'A célula onde a função ou o catálogo foi criado não foi executada (ou foi executada depois).',
            'ajuda' => 'No Colab, rode as células de cima para baixo. Na dúvida, use “Ambiente de execução → Executar tudo”.',
        ],
        [
            'erro' => '`KeyError: \'Genero\'`.',
            'causa' => 'A chave foi escrita diferente do dicionário (maiúscula, acento ou espaço).',
            'ajuda' => 'Imprima um filme (`print(catalogo[0])`) e copie a chave exatamente como aparece.',
        ],
        [
            'erro' => 'Filmes recebem menos pontos do que deveriam.',
            'causa' => 'Uso de `elif` entre os critérios: depois do primeiro critério verdadeiro, os outros são ignorados.',
            'ajuda' => 'Critérios que se somam usam `if` separados; `elif` é para caminhos que se excluem.',
        ],
    ],

    'aula' => [
        ['tempo' => '0–5 min', 'etapa' => 'Acolhida e objetivo', 'descricao' => 'Pergunte como o aplicativo de vídeos “adivinha” o que cada um gosta. Objetivo: “hoje vamos construir um recomendador simples”.'],
        ['tempo' => '5–12 min', 'etapa' => 'Desplugada: recomendador humano', 'descricao' => 'Escreva no quadro 5 filmes com gênero e nota. Um aluno diz seus gêneros favoritos e a turma calcula a afinidade de cada filme com as regras da atividade 3.'],
        ['tempo' => '12–25 min', 'etapa' => 'Mão na massa guiada', 'descricao' => 'Apresente o Colab (células, ▶, ordem de execução) e faça as atividades 1 e 2 com a turma.'],
        ['tempo' => '25–44 min', 'etapa' => 'Desafio em duplas', 'descricao' => 'Atividades 3 e 4. As duplas criam o próprio perfil e um novo critério de afinidade.'],
        ['tempo' => '44–50 min', 'etapa' => 'Fechamento', 'descricao' => 'Duplas mostram a recomendação que receberam. Pergunte: “qual a diferença entre `print` e `return`?” e “quem decide os critérios de um algoritmo?”.'],
    ],

    'roteiro' => [
        'titulo' => '3ª série, 2º bimestre: funções em Python e o recomendador',
        'duracao' => '12 minutos',
        'cenas' => [
            ['tempo' => '00:00–00:40', 'parte' => 'Abertura', 'fala' => 'Apresentar o recomendador e o objetivo da aula.', 'tela' => 'Título e a recomendação final para dois perfis.'],
            ['tempo' => '00:40–02:00', 'parte' => 'O Colab', 'fala' => 'Mostrar como abrir um caderno novo, criar células e rodá-las em ordem.', 'tela' => 'Colab com setas indicando o botão ▶ e a ordem das células.'],
            ['tempo' => '02:00–04:00', 'parte' => 'Demonstração 1', 'fala' => 'Funções `media` e `situacao`; `return` × `print` (atividade 1).', 'tela' => 'Versão com `print` gerando erro e a versão correta.'],
            ['tempo' => '04:00–06:00', 'parte' => 'Demonstração 2', 'fala' => 'Catálogo como lista de dicionários e o filtro por gênero (atividade 2).', 'tela' => 'Catálogo exibido lado a lado com uma planilha equivalente.'],
            ['tempo' => '06:00–08:30', 'parte' => 'Demonstração 3', 'fala' => 'Função de afinidade com três critérios (atividade 3).', 'tela' => 'Contas feitas à mão conferidas com a saída.'],
            ['tempo' => '08:30–10:30', 'parte' => 'Demonstração 4', 'fala' => 'Ordenar com `sorted` e `lambda` e mostrar o top 3 (atividade 4).', 'tela' => 'Ranking completo e depois o fatiamento `[:3]`.'],
            ['tempo' => '10:30–11:20', 'parte' => 'Erros comuns', 'fala' => 'Indentação, `None` e célula não executada.', 'tela' => 'Mensagens de erro do Colab em zoom.'],
            ['tempo' => '11:20–12:00', 'parte' => 'Fechamento', 'fala' => 'Resumir e indicar o guia em PDF e o contato da equipe.', 'tela' => 'Tela final com o endereço da página de materiais.'],
        ],
    ],
];
