<?php
$dob = "2003-02-05";

$birth = new DateTime($dob);
$today = new DateTime();

$age = $today->diff($birth)->y;

echo "Age = $age years";
?>