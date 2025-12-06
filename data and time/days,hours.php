<?php
$dt = new DateTime();
$dt->modify("+3 days"); 
echo $dt->format("Y-m-d");
?>
