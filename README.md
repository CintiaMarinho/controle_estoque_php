# Controle de Estoque em PHP

Exemplo simples de aplicação desenvolvido para praticar **estruturas de repetição** (`for`, `foreach`, `while`) e **funções** (com e sem retorno) em PHP.

## O que o código faz

Simula um controle de estoque de produtos, exibindo:
- Uma tabela com todos os produtos, quantidades e preços;
- O valor total do estoque;
- A busca de um produto específico pelo nome;
- Uma lista de produtos com estoque baixo.

## Estruturas de repetição utilizadas

- **`foreach`** — percorre o array de produtos para montar a tabela e somar o valor total do estoque.
- **`for`** — percorre o array por índice para buscar um produto pelo nome.
- **`while`** — percorre o array para verificar quais produtos estão com estoque abaixo do limite mínimo.

## Funções utilizadas

- **`calcularValorTotal()`** — função com retorno, soma o valor total do estoque.
- **`buscarProduto()`** — função com retorno, devolve o produto encontrado ou `null`.
- **`listarEstoqueBaixo()`** — função void (sem retorno), apenas imprime o resultado na tela.

## Como executar

1. Coloque o arquivo em um servidor local com PHP (ex: XAMPP, Laragon ou `php -S localhost:8000`).
2. Acesse `controleEstoque.php` pelo navegador.

## Autor

Cintia Marinho
