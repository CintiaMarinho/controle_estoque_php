<?php
/**
 * Exemplo de aplicação: CONTROLE DE ESTOQUE
 * Demonstra o uso de:
 * - Estruturas de repetição: foreach, for e while
 * - Funções com retorno e sem retorno (void)
 *
 * Autor: (seu nome aqui)
 */

// ------------------------------------------------------------------
// "Banco de dados" simulado com um array associativo
// ------------------------------------------------------------------
$estoque = [
    ["nome" => "Teclado",     "quantidade" => 15, "preco" => 89.90],
    ["nome" => "Mouse",       "quantidade" => 3,  "preco" => 45.00],
    ["nome" => "Monitor",     "quantidade" => 8,  "preco" => 650.00],
    ["nome" => "Notebook",    "quantidade" => 2,  "preco" => 3200.00],
    ["nome" => "Headset",     "quantidade" => 20, "preco" => 120.00],
];

// ------------------------------------------------------------------
// FUNÇÃO COM RETORNO
// Percorre o estoque (foreach) e soma o valor total em reais
// ------------------------------------------------------------------
function calcularValorTotal($estoque)
{
    $total = 0;
    foreach ($estoque as $produto) {
        $total += $produto["quantidade"] * $produto["preco"];
    }
    return $total;
}

// ------------------------------------------------------------------
// FUNÇÃO COM RETORNO
// Busca um produto pelo nome usando um "for" tradicional
// Retorna o array do produto ou null se não encontrar
// ------------------------------------------------------------------
function buscarProduto($estoque, $nomeBuscado)
{
    for ($i = 0; $i < count($estoque); $i++) {
        if (strtolower($estoque[$i]["nome"]) == strtolower($nomeBuscado)) {
            return $estoque[$i];
        }
    }
    return null;
}

// ------------------------------------------------------------------
// FUNÇÃO SEM RETORNO (void)
// Usa "while" para varrer o estoque e imprimir (echo) os itens
// cuja quantidade está abaixo do limite mínimo definido
// ------------------------------------------------------------------
function listarEstoqueBaixo($estoque, $limiteMinimo)
{
    $i = 0;
    $totalItens = count($estoque);

    echo "<h3>Produtos com estoque baixo (menor que {$limiteMinimo} unidades):</h3>";
    echo "<ul>";
    while ($i < $totalItens) {
        if ($estoque[$i]["quantidade"] < $limiteMinimo) {
            echo "<li>" . $estoque[$i]["nome"] . " - " . $estoque[$i]["quantidade"] . " unidade(s)</li>";
        }
        $i++;
    }
    echo "</ul>";
}

// ==================== EXECUÇÃO / SAÍDA NA TELA ====================
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque - PHP</title>
</head>
<body>

    <h2>Relatório de Estoque</h2>

    <table border="1" cellpadding="6">
        <tr>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço (R$)</th>
            <th>Subtotal (R$)</th>
        </tr>
        <?php
        // Estrutura de repetição FOREACH para montar a tabela
        foreach ($estoque as $produto) {
            $subtotal = $produto["quantidade"] * $produto["preco"];
            echo "<tr>";
            echo "<td>" . $produto["nome"] . "</td>";
            echo "<td>" . $produto["quantidade"] . "</td>";
            echo "<td>" . number_format($produto["preco"], 2, ',', '.') . "</td>";
            echo "<td>" . number_format($subtotal, 2, ',', '.') . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <?php
    // Chamando a função com retorno
    $valorTotal = calcularValorTotal($estoque);
    echo "<p><strong>Valor total do estoque: R$ " . number_format($valorTotal, 2, ',', '.') . "</strong></p>";

    // Chamando a função de busca
    $produtoEncontrado = buscarProduto($estoque, "Mouse");
    if ($produtoEncontrado) {
        echo "<p>Produto encontrado: " . $produtoEncontrado["nome"] . " (" . $produtoEncontrado["quantidade"] . " unidades)</p>";
    }

    // Chamando a função void (sem retorno)
    listarEstoqueBaixo($estoque, 5);
    ?>

</body>
</html>
