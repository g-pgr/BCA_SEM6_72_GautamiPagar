<?php
$nos = [17,1,20,19,69,54];
$big = $nos[0];

foreach ($nos as $n)
{
    if ($n>$big)
        {
            $big = $n;
        }
}
echo "The biggest number is : " ,$big;
?>