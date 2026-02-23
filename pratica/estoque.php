<?php
$estoque = [
["Produto" => "Camiseta",
"Quantidade" => 50,
"Preco" => 29.99],

["Produto" => "Calça Jeans",
"Quantidade" => 30,
"Preco" => 79.99 ],

["Produto" => "Tênis",
"Quantidade" => 20,
"Preco" => 149.99],


];
echo "<h2>Controle de Estoque<h2>";
echo "<hr>";
$totalgeral = 0;
foreach ($estoque as $item ) {


    if ($item['Quantidade'] < 6) {
        echo "Item com Estoque Baixo ";
    };

$totalproduto = $item['Quantidade'] * $item['Preco'];
$totalgeral += $totalproduto;

echo "Produtos:" . $item ['Produto'] . "<br>";
echo "Quantidade:" . $item ['Quantidade'] . "<br>";
echo "Preco:" . $item ['Preco'] . "<br>";
echo "Total em estoque: R$" .$totalproduto. "<br>";
echo "<hr>";
}
echo "<h3> Total Geral em Estoque: R$" .$totalgeral. "<h3>";
?>