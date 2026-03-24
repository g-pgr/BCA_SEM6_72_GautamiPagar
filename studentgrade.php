<?php 
echo "Enter student marks (1-100) : " ;
$marks = trim (fgetc(STDIN)
if (! is_numeric ($marks) || $marks<0 || $marks>100)
    {
        echo "invalid input \n" ;
    }
 
?>