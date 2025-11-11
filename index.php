<?php   

echo"<h1>Calculos Matemáticos</h1>";

$base = 5;
$expoente = 3;
$angulo = 45;
$num = 7.8;
$negativo = -8.4;

//Função ABS - Retorna valor absoluto
echo "abs($negativo) = " .abs($negativo). "<br><br>"; 

//Potencia
echo "pow($base,$expoente) = ".pow($base,$expoente)."<br><br>";

//Raiz Quadrada
echo "SQRT (81) = ".sqrt(81)."<br><br>";

//Funções de arredondamento 
echo"<h3>Arredondamento</h3>";
echo "ceil($num)= ".ceil($num). "(para cima)<br>";
echo "floor($num)= ".floor($num). "(para baixo)<br>";
echo "round($num)= ".round($num). "(mais proximo)<br>";

//Função número aleatório 
echo "rand (1,100) = ".rand(1,100). "<br><br>";


?>
