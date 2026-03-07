<?php
echo date("Y年m月d日 H時i分s秒") . "\n";
echo date("Y年m月d日 H時i分s秒", strtotime("+3 day")) . "\n";
echo date("Y年m月d日 H時i分s秒", strtotime("-12 hour")) . "\n";
$start = strtotime("2020-01-01");
$now = time();
$days = ($now - $start) / 86400;
echo floor($days) . "日" . "\n";
