<?php
require __DIR__ . '/conexiones/pdo.php';
$pdo = pdo_conn();
echo $pdo->query("SELECT 'PDO OK' AS ok")->fetch()['ok'];
