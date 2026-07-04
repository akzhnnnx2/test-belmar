<?php

// отдаём статусы лидов по фильтру
$cfg = require __DIR__ . '/config.php';
header('Content-Type: application/json');

$in = json_decode(file_get_contents('php://input'), true) ?: [];

echo crmRequest($cfg['API_URL'] . '/getstatuses', $cfg['TOKEN'], $in);
