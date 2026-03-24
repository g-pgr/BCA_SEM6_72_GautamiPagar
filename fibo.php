<?php
function printfibo($n)
{
    $num1 = 0;
    $num2 = 1;
    echo "Fibonacci series :";
    for ($i=0;$i<$n;$i++)
        {
            echo $num1, " " ;

            $next = $num1 + $num2 ;
            $num1 = $num2 ;
            $num2 = $next ;
        }
}
printfibo(10)
?>