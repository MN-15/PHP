<?php
$matura = new DateTime("2026-05-04");
$matura->modify("-100 days");
echo $matura->format("Y-m-d");
?>
