<?php
//طرح الايام
$dt = new DateTime();
$dt->modify("-2 weeks");
echo $dt->format("Y-m-d");
?>
