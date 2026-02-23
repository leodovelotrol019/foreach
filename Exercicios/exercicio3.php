<?php

$produtos = [
'Teclado',
'Mause',
'Robô',
'Monitor',
'Gabinete',


];
$contagem = 1;
echo "<h1>produtos:</h1> ";
foreach ($produtos as $produto ) {
    echo "$contagem $produto <br>" ;
    $contagem++;
}


