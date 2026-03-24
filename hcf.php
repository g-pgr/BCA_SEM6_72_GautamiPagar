<?php 
function printHCF ($a, $b)
{
    $a = abs($a);
    $b = abs($b);

    while($b!=0)
        {
            $temp = $b ;
            $b = $a%$b ;
            $a = $temp ;
        }
        return $a ;
}
$num = 24 ;
$num2 = 36 ;
echo "HCf of $num & $num2 is : " , printHCF($num, $num2) ;
?>