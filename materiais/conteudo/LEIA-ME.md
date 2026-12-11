# Conteúdo dos guias de apoio

Cada arquivo `{serie}-{bimestre}.php` (ex.: `6-1.php`, `1em-2.php`) retorna um array PHP
que é renderizado por `material.php`. Só as combinações listadas em `includes/materiais.php`
podem ser abertas (lista permitida); este diretório não é acessado diretamente pelo usuário.

Campos de cada guia:

- `titulo`, `resumo`, `ambiente`
- `unidade`: unidade/curso de referência na plataforma
- `base`: de onde veio o mapeamento do bimestre (fonte e ano)
- `conferir`: o que falta confirmar (vira uma marca `[PREENCHER: ...]`)
- `visao_geral`: `plataforma`, `conceitos` (lista) e `projeto`
- `conceitos`: lista de `nome`, `explicacao`, `analogia`
- `atividades`: lista de `titulo`, `objetivo`, `enunciado`, `passos`, `tipo_codigo`
  (`blocos`, `javascript` ou `python`), `codigo`, `resultado`, `dica`
- `erros`: lista de `erro`, `causa`, `ajuda`
- `aula`: lista de `tempo`, `etapa`, `descricao` (total de 50 minutos)
- `roteiro`: `titulo`, `duracao` e `cenas` (`tempo`, `parte`, `fala`, `tela`)

Nos textos, `` `trecho` `` vira código e `**trecho**` vira destaque.
As atividades são originais da CAPELA: não copie enunciados nem textos da Alura.
