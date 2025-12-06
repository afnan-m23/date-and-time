<?php
//حساب الفرق بين تايخين
$d1 = new DateTime("2025-01-01");
$d2 = new DateTime("2025-02-01");

$diff = $d1->diff($d2);
echo $diff->days . " يوم";
?>
