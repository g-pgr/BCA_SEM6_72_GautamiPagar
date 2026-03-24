<?php
$num = (int) readline ("enter a number to check : ");
$sum = 0;
$temp = $num ;
$digits = strlen((string)$num);
while($temp>0)
    {
        $digit = $temp%10 ;
        $sum += pow($digit, $digits) ;
        $temp =(int) ($temp/10) ;
    }

if ($num==$sum)
    {
        echo "Result : $num is an armstrong number. \n" ;
    }
else 
    {
        echo "Result : $num is not an armstrong number. \n" ;
    }        
?>